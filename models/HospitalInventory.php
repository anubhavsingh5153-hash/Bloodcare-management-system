<?php
require_once 'config/Database.php';

class HospitalInventory {
    private $conn;
    private $table_name = "hospital_inventory";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /**
     * Get stock for all blood groups for a specific hospital.
     */
    public function getByHospital($hospital_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE hospital_id = :h_id ORDER BY blood_group ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':h_id', $hospital_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all stock levels for a specific blood group across all hospitals.
     */
    public function getHospitalsByBloodGroup($blood_group) {
        $query = "SELECT h.name, h.city, hi.quantity, h.id as hospital_id 
                  FROM " . $this->table_name . " hi 
                  JOIN hospitals h ON hi.hospital_id = h.id 
                  WHERE hi.blood_group = :bg AND hi.quantity > 0 
                  ORDER BY hi.quantity DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':bg', $blood_group);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Update stock for a specific blood group at a specific hospital.
     */
    public function updateStock($hospital_id, $blood_group, $quantity, $mode = 'set') {
        if ($mode === 'add') {
            $query = "UPDATE " . $this->table_name . " SET quantity = quantity + :qty, updated_at = CURRENT_TIMESTAMP WHERE hospital_id = :h_id AND blood_group = :bg";
        } elseif ($mode === 'sub') {
            $query = "UPDATE " . $this->table_name . " SET quantity = quantity - :qty, updated_at = CURRENT_TIMESTAMP WHERE hospital_id = :h_id AND blood_group = :bg AND quantity >= :qty";
        } else {
            $query = "UPDATE " . $this->table_name . " SET quantity = :qty, updated_at = CURRENT_TIMESTAMP WHERE hospital_id = :h_id AND blood_group = :bg";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':qty', $quantity);
        $stmt->bindParam(':h_id', $hospital_id);
        $stmt->bindParam(':bg', $blood_group);
        
        return $stmt->execute();
    }

    /**
     * Get aggregate global stock (shortcut).
     */
    public function getGlobalStock() {
        $query = "SELECT blood_group, SUM(quantity) as total_quantity FROM " . $this->table_name . " GROUP BY blood_group ORDER BY blood_group ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
