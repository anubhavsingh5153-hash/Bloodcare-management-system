<?php
require_once 'config/Database.php';

class BloodRequest {
    private $conn;
    private $table_name = "blood_requests";

    public $id;
    public $user_id;
    public $patient_name;
    public $blood_group;
    public $units_needed;
    public $status;
    public $request_date;
    public $is_emergency;
    public $hospital_name;
    public $contact_phone;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  (user_id, patient_name, blood_group, units_needed, is_emergency, hospital_name, contact_phone)
                  VALUES (:ui, :pn, :bg, :un, :emg, :hosp, :phone)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":ui",    $this->user_id);
        $stmt->bindParam(":pn",    $this->patient_name);
        $stmt->bindParam(":bg",    $this->blood_group);
        $stmt->bindParam(":un",    $this->units_needed);
        $stmt->bindParam(":emg",   $this->is_emergency);
        $stmt->bindParam(":hosp",  $this->hospital_name);
        $stmt->bindParam(":phone", $this->contact_phone);

        return $stmt->execute();
    }

    public function getAll() {
        // Emergency requests bubble to the top, then sorted by date
        $query = "SELECT br.*, u.name as requester_name
                  FROM " . $this->table_name . " br
                  LEFT JOIN users u ON br.user_id = u.id
                  ORDER BY br.is_emergency DESC, br.request_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getByUser($user_id) {
        $query = "SELECT * FROM " . $this->table_name . "
                  WHERE user_id = :ui
                  ORDER BY is_emergency DESC, request_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":ui", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    /** Count pending emergency requests — used by admin dashboard badge */
    public function countPendingEmergencies() {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " WHERE is_emergency = 1 AND status = 'Pending'";
        return (int) $this->conn->query($query)->fetchColumn();
    }
}
?>
