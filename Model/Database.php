<?php
/**
 * File: Model/Database.php
 * Purpose: Shared MySQLi Object-Oriented database connection class.
 *
 * All four roles (AdminManagerCustomerStaff) reuse this class
 * instead of creating separate database connections.
 */

class Database {
    private $host = 'localhost';
    private $username = 'root';
    private $password = '';
    private $database = 'clothing_brand_db';
    private $conn;

    public function __construct() {
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->conn->connect_error) {
            die('Database connection failed: ' . $this->conn->connect_error);
        }

        // Set charset to utf8mb4 for full Unicode support
        $this->conn->set_charset('utf8mb4');
    }

    public function getConnection() {
        return $this->conn;
    }
}
