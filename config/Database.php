<?php

class Database {
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            // Using SQLite to ensure it runs out of the box without MySQL configuration
            $this->conn = new PDO('sqlite:' . __DIR__ . '/bloodcare.sqlite');
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo 'Connection Error: ' . $e->getMessage();
        }

        return $this->conn;
    }
}
?>
