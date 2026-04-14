<?php
require_once 'config/Database.php';

class BloodStock {
    private $conn;
    private $table_name = "blood_stock";

    public $blood_group;
    public $quantity;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAllStock() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY blood_group ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function addStock($blood_group, $quantity) {
        // Since we have all groups inserted with INSERT IGNORE, it just updates
        $query = "UPDATE " . $this->table_name . " SET quantity = quantity + :qty WHERE blood_group = :bg";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":qty", $quantity);
        $stmt->bindParam(":bg", $blood_group);
        return $stmt->execute();
    }

    public function subStock($blood_group, $quantity) {
        // Ensure quantity doesn't go below zero
        $query = "UPDATE " . $this->table_name . " SET quantity = quantity - :qty WHERE blood_group = :bg AND quantity >= :qty";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":qty", $quantity);
        $stmt->bindParam(":bg", $blood_group);
        
        if($stmt->execute()) {
            return $stmt->rowCount() > 0; // return false if it didn't update because qty was too low
        }
        return false;
    }
}
?>
