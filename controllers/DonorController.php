<?php
require_once 'models/Donor.php';
require_once 'models/BloodStock.php';

class DonorController {
    
    public function index() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        $donorModel = new Donor();
        $stmt = $donorModel->getAll();
        $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require 'views/donor/list.php';
    }

    public function create() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        $error = '';
        $success = '';

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $donor = new Donor();
            $donor->name = $_POST['name'];
            $donor->age = $_POST['age'];
            $donor->gender = $_POST['gender'];
            $donor->blood_group = $_POST['blood_group'];
            $donor->contact_number = $_POST['contact_number'];
            $donor->address = $_POST['address'];
            $donor->city = isset($_POST['city']) ? trim($_POST['city']) : '';
            $donor->last_donation_date = $_POST['last_donation_date'];

            if($donor->create()) {
                // Update blood stock automatically based on donation (1 unit per donation)
                $stock = new BloodStock();
                $stock->addStock($donor->blood_group, 1);
                
                $success = "Donor added successfully and 1 Unit of {$donor->blood_group} added to stock.";
            } else {
                $error = "Failed to add donor.";
            }
        }

        require 'views/donor/form.php';
    }

    /**
     * Location-Based Donor Finder — accessible to all users.
     */
    public function finder() {
        $donors = [];
        $searched = false;
        $blood_group = '';
        $city = '';
        $eligible_only = false;

        $donorModel = new Donor();
        $available_cities = $donorModel->getAllCities();

        if($_SERVER['REQUEST_METHOD'] == 'GET' && (isset($_GET['blood_group']) || isset($_GET['city']))) {
            $searched = true;
            $blood_group    = isset($_GET['blood_group']) ? trim($_GET['blood_group']) : '';
            $city           = isset($_GET['city'])        ? trim($_GET['city'])        : '';
            $eligible_only  = isset($_GET['eligible_only']) && $_GET['eligible_only'] == '1';

            $stmt = $donorModel->searchByLocation($blood_group, $city, $eligible_only);
            $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require 'views/donor/finder.php';
    }
}
?>
