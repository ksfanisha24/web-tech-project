<?php
require_once __DIR__ . "/Database.php";

class UserModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("s", $email);
        if (!$stmt->execute()) { $stmt->close(); return null; }
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function getUserById($userId) {
        $stmt = $this->conn->prepare("SELECT user_id, full_name, email, phone, role, account_status, address, created_at, updated_at FROM users WHERE user_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $userId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function countUsersByRole($role) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = ?");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("s", $role);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? (int) $row["total"] : 0;
    }

    public function createUser($fullName, $email, $phone, $hashedPassword, $role, $address = null, $accountStatus = "Active") {
        $stmt = $this->conn->prepare("INSERT INTO users (full_name, email, phone, password, role, account_status, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("sssssss", $fullName, $email, $phone, $hashedPassword, $role, $accountStatus, $address);
        $ok = $stmt->execute();
        $id = $ok ? $this->conn->insert_id : false;
        $stmt->close();
        return $id;
    }

    public function updateProfile($userId, $fullName, $phone, $address) {
        $stmt = $this->conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE user_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("sssi", $fullName, $phone, $address, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updatePassword($userId, $hashedPassword) {
        $stmt = $this->conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("si", $hashedPassword, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
