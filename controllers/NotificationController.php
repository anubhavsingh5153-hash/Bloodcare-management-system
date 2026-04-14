<?php
require_once 'models/Notification.php';

class NotificationController {

    public function index() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?action=login");
            exit;
        }

        $notifModel = new Notification();
        $stmt = $notifModel->getByUser($_SESSION['user_id']);
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require 'views/notification/list.php';
    }

    public function markRead() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?action=login");
            exit;
        }

        if(isset($_GET['id'])) {
            $notifModel = new Notification();
            $notifModel->markAsRead($_GET['id']);
        }

        if(isset($_GET['redirect'])) {
            header("Location: " . $_GET['redirect']);
        } else {
            header("Location: ?action=notifications");
        }
        exit;
    }

    public function markAllRead() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: ?action=login");
            exit;
        }

        $notifModel = new Notification();
        $notifModel->markAllAsRead($_SESSION['user_id']);

        header("Location: ?action=notifications");
        exit;
    }
}
?>
