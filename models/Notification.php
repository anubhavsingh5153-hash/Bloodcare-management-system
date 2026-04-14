<?php
require_once 'config/Database.php';

class Notification {
    private $conn;
    private $table_name = "notifications";

    public $id;
    public $user_id;
    public $title;
    public $message;
    public $type;
    public $is_read;
    public $created_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /**
     * Create a new notification for a specific user.
     */
    public function create($user_id, $title, $message, $type = 'info') {
        $query = "INSERT INTO " . $this->table_name . " (user_id, title, message, type) VALUES (:user_id, :title, :message, :type)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":message", $message);
        $stmt->bindParam(":type", $type);

        return $stmt->execute();
    }

    /**
     * Notify all administrators.
     */
    public function notifyAdmins($title, $message, $type = 'info') {
        $query = "SELECT id FROM users WHERE role = 'admin'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $success = true;
        foreach ($admins as $admin) {
            if (!$this->create($admin['id'], $title, $message, $type)) {
                $success = false;
            }
        }
        return $success;
    }

    /**
     * Get all notifications for a user.
     */
    public function getByUser($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get unread notification count for a user.
     */
    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " WHERE user_id = :user_id AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead($id) {
        $query = "UPDATE " . $this->table_name . " SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    /**
     * Mark all notifications as read for a user.
     */
    public function markAllAsRead($user_id) {
        $query = "UPDATE " . $this->table_name . " SET is_read = 1 WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }
}
?>
