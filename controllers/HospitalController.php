<?php
require_once 'models/Hospital.php';
require_once 'models/HospitalInventory.php';

class HospitalController {
    
    public function index() {
        $hospitalModel = new Hospital();
        $inventoryModel = new HospitalInventory();
        
        $stmt = $hospitalModel->getAll();
        $hospitals = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Attach inventory to each hospital
        foreach($hospitals as &$h) {
            $h['inventory'] = $inventoryModel->getByHospital($h['id']);
        }

        require 'views/hospitals.php';
    }

    public function adminList() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        $hospitalModel = new Hospital();
        $stmt = $hospitalModel->getAll();
        $hospitals = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $success = $_SESSION['success'] ?? '';
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['success'], $_SESSION['error']);

        require 'views/admin/hospitals.php';
    }

    public function create() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hospital = new Hospital();
            $hospital->name = trim($_POST['name']);
            $hospital->address = trim($_POST['address']);
            $hospital->city = trim($_POST['city']);
            $hospital->phone = trim($_POST['phone']);
            $hospital->email = trim($_POST['email']);
            $hospital->website = trim($_POST['website']);
            $hospital->image_url = trim($_POST['image_url']);

            if($hospital->create()) {
                $_SESSION['success'] = "Hospital added successfully!";
            } else {
                $_SESSION['error'] = "Failed to add hospital.";
            }
            header("Location: ?action=admin_hospitals");
            exit;
        }
    }

    public function delete() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        $id = $_GET['id'] ?? null;
        if($id) {
            $hospital = new Hospital();
            if($hospital->delete($id)) {
                $_SESSION['success'] = "Hospital removed successfully!";
            } else {
                $_SESSION['error'] = "Failed to remove hospital.";
            }
        }
        header("Location: ?action=admin_hospitals");
        exit;
    }
}
?>
