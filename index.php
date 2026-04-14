<?php
session_start();
require_once 'config/Database.php';

// Simple routing based on the 'action' query parameter
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

// Basic router switch
switch ($action) {
    case 'home':
        require 'views/home.php';
        break;

    // ─── Real-Time API: returns JSON blood stock ───────────────────────────
    case 'api_stock':
        require 'api/stock.php';
        exit;

    // ─── Public blood availability page ────────────────────────────────────
    case 'blood_availability':
        require 'controllers/AdminController.php';
        $admin = new AdminController();
        $admin->availability();
        break;

        
    case 'login':
        require 'controllers/AuthController.php';
        $auth = new AuthController();
        $auth->login();
        break;
        
    case 'register':
        require 'controllers/AuthController.php';
        $auth = new AuthController();
        $auth->register();
        break;
        
    case 'logout':
        require 'controllers/AuthController.php';
        $auth = new AuthController();
        $auth->logout();
        break;
        
    case 'dashboard':
        require 'controllers/AdminController.php';
        $admin = new AdminController();
        $admin->dashboard();
        break;

    case 'donors':
        require 'controllers/DonorController.php';
        $donor = new DonorController();
        $donor->index();
        break;

    case 'add_donor':
        require 'controllers/DonorController.php';
        $donor = new DonorController();
        $donor->create();
        break;

    case 'find_donors':
        require 'controllers/DonorController.php';
        $donor = new DonorController();
        $donor->finder();
        break;

    case 'requests':
        require 'controllers/RequestController.php';
        $req = new RequestController();
        $req->index();
        break;

    case 'add_request':
        require 'controllers/RequestController.php';
        $req = new RequestController();
        $req->create();
        break;

    case 'update_request':
        require 'controllers/RequestController.php';
        $req = new RequestController();
        $req->updateStatus();
        break;
    
    // ─── Smart Matching Action ─────────────────────────────────────────────
    case 'view_matches':
        require 'controllers/RequestController.php';
        $req = new RequestController();
        $req->viewMatches();
        break;

    // ─── Notification System ───────────────────────────────────────────────
    case 'notifications':
        require 'controllers/NotificationController.php';
        $notif = new NotificationController();
        $notif->index();
        break;

    case 'mark_notif_read':
        require 'controllers/NotificationController.php';
        $notif = new NotificationController();
        $notif->markRead();
        break;

    case 'mark_all_notifs_read':
        require 'controllers/NotificationController.php';
        $notif = new NotificationController();
        $notif->markAllRead();
        break;

    case 'awareness':
        require 'views/awareness.php';
        break;

    // ─── Hospital Management & Directory ───────────────────────────────────
    case 'hospitals':
        require 'controllers/HospitalController.php';
        $hosp = new HospitalController();
        $hosp->index();
        break;

    case 'admin_hospitals':
        require 'controllers/HospitalController.php';
        $hosp = new HospitalController();
        $hosp->adminList();
        break;

    case 'add_hospital':
        require 'controllers/HospitalController.php';
        $hosp = new HospitalController();
        $hosp->create();
        break;

    case 'delete_hospital':
        require 'controllers/HospitalController.php';
        $hosp = new HospitalController();
        $hosp->delete();
        break;



    default:
        require 'views/home.php';
        break;
}
?>
