<?php
require_once 'models/BloodRequest.php';
require_once 'models/BloodStock.php';
require_once 'models/Donor.php';
require_once 'models/Notification.php';
require_once 'models/Hospital.php';


class RequestController {
    
    public function index() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?action=login");
            exit;
        }

        $reqModel = new BloodRequest();
        
        if($_SESSION['user_role'] === 'admin') {
            $stmt = $reqModel->getAll();
        } else {
            $stmt = $reqModel->getByUser($_SESSION['user_id']);
        }
        
        $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $pendingEmergencies = $reqModel->countPendingEmergencies();

        require 'views/request/list.php';
    }

    public function create() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?action=login");
            exit;
        }

        $error   = '';
        $success = '';
        $hospitalModel = new Hospital();
        $hospitals = $hospitalModel->getAll();

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $req = new BloodRequest();
            $req->user_id       = $_SESSION['user_id'];
            $req->patient_name  = trim($_POST['patient_name']);
            $req->blood_group   = $_POST['blood_group'];
            $req->units_needed  = (int)$_POST['units_needed'];
            $req->is_emergency  = isset($_POST['is_emergency']) ? 1 : 0;
            $req->hospital_name = trim($_POST['hospital_name'] ?? '');
            $req->contact_phone = trim($_POST['contact_phone'] ?? '');

            if($req->create()) {
                // NOTIFY ADMINS
                $notif = new Notification();
                $notif->notifyAdmins(
                    "New Blood Request", 
                    "Patient: " . $req->patient_name . " needs " . $req->blood_group . " (" . $req->units_needed . " units).", 
                    'request'
                );

                if($req->is_emergency) {
                    $success = "🚨 Emergency request submitted! Our team has been alerted and will respond immediately.";
                } else {
                    $success = "Blood request submitted successfully. Waiting for admin approval.";
                }
            } else {

                $error = "Failed to submit request.";
            }
        }

        require 'views/request/form.php';
    }

    public function updateStatus() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        if(isset($_POST['request_id']) && isset($_POST['status'])) {
            $req_id = $_POST['request_id'];
            $status = $_POST['status']; // 'Approved' or 'Rejected'

            $reqModel = new BloodRequest();
            $request  = $reqModel->getById($req_id);

            if($request && $request['status'] === 'Pending') {
                if($status === 'Approved') {
                    $stock = new BloodStock();
                    if($stock->subStock($request['blood_group'], $request['units_needed'])) {
                        $reqModel->updateStatus($req_id, 'Approved');
                        
                        // NOTIFY USER
                        $notif = new Notification();
                        $notif->create(
                            $request['user_id'], 
                            "Request Approved! 🎉", 
                            "Your request for " . $request['blood_group'] . " has been approved and units have been allocated.", 
                            'success'
                        );
                    } else {
                        header("Location: ?action=requests&error=not_enough_stock");
                        exit;
                    }
                } elseif($status === 'Rejected') {
                    $reqModel->updateStatus($req_id, 'Rejected');

                    // NOTIFY USER
                    $notif = new Notification();
                    $notif->create(
                        $request['user_id'], 
                        "Request Update", 
                        "We're sorry, but your request for " . $request['blood_group'] . " could not be fulfilled at this time.", 
                        'error'
                    );
                }
            }

        }
        header("Location: ?action=requests");
        exit;
    }

    public function viewMatches() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        if(!isset($_GET['id'])) {
            header("Location: ?action=requests");
            exit;
        }

        $req_id = (int)$_GET['id'];
        $reqModel = new BloodRequest();
        $request = $reqModel->getById($req_id);

        if(!$request) {
            header("Location: ?action=requests");
            exit;
        }

        $donorModel = new Donor();
        
        // Use matching city if available in hospital description, otherwise empty
        $cityFilter = $_GET['city'] ?? ''; 
        $donors = $donorModel->getSmartMatches($request['blood_group'], $cityFilter);
        $allCities = $donorModel->getAllCities();

        require 'views/request/matches.php';
    }
}

?>
