<?php
require_once __DIR__ . "/../Database.php";

class UserManagementModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllUsers($roleFilter = "", $search = "") {
        $sql = "SELECT user_id, full_name, email, phone, role, account_status, address, created_at FROM users WHERE 1=1";
        if ($roleFilter !== "") { $sql .= " AND role = ?"; }
        if ($search !== "") { $sql .= " AND (full_name LIKE ? OR email LIKE ?)"; }
        $sql .= " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $like = "%" . $search . "%";
        if ($roleFilter !== "" && $search !== "") {
            $stmt->bind_param("sss", $roleFilter, $like, $like);
        } elseif ($roleFilter !== "") {
            $stmt->bind_param("s", $roleFilter);
        } elseif ($search !== "") {
            $stmt->bind_param("ss", $like, $like);
        }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getUserById($userId) {
        $stmt = $this->conn->prepare("SELECT user_id, full_name, email, phone, role, account_status, address, created_at FROM users WHERE user_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $userId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function emailExists($email, $excludeUserId = 0) {
        $stmt = $excludeUserId > 0
            ? $this->conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ? LIMIT 1")
            : $this->conn->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        if ($excludeUserId > 0) { $stmt->bind_param("si", $email, $excludeUserId); }
        else { $stmt->bind_param("s", $email); }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createUser($fullName, $email, $phone, $hashedPassword, $role, $status, $address) {
        $stmt = $this->conn->prepare("INSERT INTO users (full_name, email, phone, password, role, account_status, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("sssssss", $fullName, $email, $phone, $hashedPassword, $role, $status, $address);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function updateUser($userId, $fullName, $email, $phone, $role, $status, $address) {
        $stmt = $this->conn->prepare("UPDATE users SET full_name=?, email=?, phone=?, role=?, account_status=?, address=? WHERE user_id=?");
        if (!$stmt) { return false; }
        $stmt->bind_param("ssssssi", $fullName, $email, $phone, $role, $status, $address, $userId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function updateStatus($userId, $status) {
        $stmt = $this->conn->prepare("UPDATE users SET account_status = ? WHERE user_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("si", $status, $userId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function deleteUser($userId) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE user_id = ?");
        if (!$stmt) { return "failed"; }
        $stmt->bind_param("i", $userId);
        $ok = $stmt->execute(); $errno = $stmt->errno; $stmt->close();
        if ($ok) { return "deleted"; }
        if ($errno === 1451) { $this->updateStatus($userId, "Inactive"); return "deactivated"; }
        return "failed";
    }
}
