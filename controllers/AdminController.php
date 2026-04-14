<?php
require_once 'models/BloodStock.php';
require_once 'models/BloodRequest.php';
require_once 'models/Donor.php';
require_once 'models/Hospital.php';
require_once 'models/HospitalInventory.php';

class AdminController {
    
    public function dashboard() {
        if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header("Location: ?action=login");
            exit;
        }

        $stockModel = new BloodStock();
        $requestModel = new BloodRequest();
        $hospitalModel = new Hospital();
        $inventoryModel = new HospitalInventory();

        // Handle Stock Updates if any
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_hospital_stock'])) {
            $h_id = $_POST['hospital_id'];
            $bg = $_POST['blood_group'];
            $qty = (int)$_POST['quantity'];
            $mode = $_POST['mode']; // 'add', 'sub', or 'set'

            $inventoryModel->updateStock($h_id, $bg, $qty, $mode);
            $_SESSION['success'] = "Inventory protocol updated.";
            header("Location: ?action=dashboard");
            exit;
        }

        $stocks = $stockModel->getAllStock();
        $requests = $requestModel->getAll();
        $hospitals = $hospitalModel->getAll()->fetchAll(PDO::FETCH_ASSOC);

        // Map inventory for dash view
        foreach($hospitals as &$h) {
            $h['inventory'] = $inventoryModel->getByHospital($h['id']);
        }
        
        $success = $_SESSION['success'] ?? '';
        unset($_SESSION['success']);
        
        require 'views/admin/dashboard.php';
    }

    /**
     * Public blood availability page — accessible to everyone.
     * Shows live-refreshing blood stock levels.
     */
    public function availability() {
        $stockModel = new BloodStock();
        $hospitalModel = new Hospital();
        $inventoryModel = new HospitalInventory();

        $stmt = $stockModel->getAllStock();
        $stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $hospitals = $hospitalModel->getAll()->fetchAll(PDO::FETCH_ASSOC);
        foreach($hospitals as &$h) {
            $h['inventory'] = $inventoryModel->getByHospital($h['id']);
        }

        $totalUnits = 0;
        foreach($stocks as $s) {
            $totalUnits += (int)$s['quantity'];
        }

        require 'views/blood/availability.php';
    }
}
?>
