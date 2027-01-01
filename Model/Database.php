<?php
mysqli_report(MYSQLI_REPORT_OFF);

class Database {
    private $conn;

    public function __construct() {
        global $conn;
        if (!$conn || $conn->connect_error) {
            $conn = new mysqli("localhost", "root", "", "clothing_brand_db");
            if ($conn->connect_error) {
                http_response_code(500);
                die("Database connection failed.");
            }
            $conn->set_charset("utf8mb4");
        }
        $this->conn = $conn;
    }

    public function getConnection() {
        return $this->conn;
    }
}
