<?php
require_once 'config/Database.php';

class Donor {
    private $conn;
    private $table_name = "donors";

    public $id;
    public $name;
    public $age;
    public $gender;
    public $blood_group;
    public $contact_number;
    public $address;
    public $city;
    public $last_donation_date;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (name, age, gender, blood_group, contact_number, address, city, last_donation_date) VALUES (:name, :age, :gender, :bg, :contact, :address, :city, :ldd)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":age", $this->age);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":bg", $this->blood_group);
        $stmt->bindParam(":contact", $this->contact_number);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":city", $this->city);
        $stmt->bindParam(":ldd", $this->last_donation_date);

        return $stmt->execute();
    }

    /**
     * Search donors by blood group and/or city.
     * Returns donors ordered by eligibility (eligible first), then by city match closeness.
     */
    public function searchByLocation($blood_group = '', $city = '', $eligible_only = false) {
        $query = "SELECT *, 
                    CASE 
                        WHEN last_donation_date IS NULL OR last_donation_date = '' THEN 1
                        WHEN julianday('now') - julianday(last_donation_date) >= 90 THEN 1
                        ELSE 0
                    END as is_eligible,
                    CASE 
                        WHEN last_donation_date IS NULL OR last_donation_date = '' THEN 0
                        WHEN julianday('now') - julianday(last_donation_date) >= 90 THEN 0
                        ELSE CAST(90 - (julianday('now') - julianday(last_donation_date)) AS INTEGER)
                    END as days_until_eligible
                  FROM " . $this->table_name . " WHERE 1=1";

        $params = [];

        if (!empty($blood_group)) {
            $query .= " AND blood_group = :blood_group";
            $params[':blood_group'] = $blood_group;
        }

        if (!empty($city)) {
            $query .= " AND LOWER(city) LIKE :city";
            $params[':city'] = '%' . strtolower($city) . '%';
        }

        if ($eligible_only) {
            $query .= " AND (last_donation_date IS NULL OR last_donation_date = '' OR julianday('now') - julianday(last_donation_date) >= 56)";
        }

        $query .= " ORDER BY is_eligible DESC, days_until_eligible ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * SMART MATCHING LOGIC
     * Returns a list of compatible donors based on the recipient's blood group.
     */
    public function getSmartMatches($recipient_bg, $city = '') {
        $compatibilityMap = [
            'A+'  => ['A+', 'A-', 'O+', 'O-'],
            'A-'  => ['A-', 'O-'],
            'B+'  => ['B+', 'B-', 'O+', 'O-'],
            'B-'  => ['B-', 'O-'],
            'AB+' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            'AB-' => ['AB-', 'A-', 'B-', 'O-'],
            'O+'  => ['O+', 'O-'],
            'O-'  => ['O-']
        ];

        $compatibleGroups = isset($compatibilityMap[$recipient_bg]) ? $compatibilityMap[$recipient_bg] : [$recipient_bg];
        
        // Prepare IN clause for blood groups
        $placeholders = implode(',', array_fill(0, count($compatibleGroups), '?'));

        $query = "SELECT *, 
                    CASE 
                        WHEN last_donation_date IS NULL OR last_donation_date = '' THEN 1
                        WHEN julianday('now') - julianday(last_donation_date) >= 90 THEN 1
                        ELSE 0
                    END as is_eligible,
                    CASE 
                        WHEN last_donation_date IS NULL OR last_donation_date = '' THEN 0
                        WHEN julianday('now') - julianday(last_donation_date) >= 90 THEN 0
                        ELSE CAST(90 - (julianday('now') - julianday(last_donation_date)) AS INTEGER)
                    END as days_until_eligible
                  FROM " . $this->table_name . " 
                  WHERE blood_group IN ($placeholders)";

        $params = $compatibleGroups;

        if (!empty($city)) {
            $query .= " AND LOWER(city) LIKE ?";
            $params[] = '%' . strtolower($city) . '%';
        }

        // Sort by eligibility first, then by city match, then by closest to being eligible
        $query .= " ORDER BY is_eligible DESC, days_until_eligible ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all distinct cities for the autocomplete/dropdown.
     */
    public function getAllCities() {
        $query = "SELECT DISTINCT city FROM " . $this->table_name . " WHERE city IS NOT NULL AND city != '' ORDER BY city ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>

