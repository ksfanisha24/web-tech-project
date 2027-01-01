<?php
require_once __DIR__ . "/../Database.php";

class CategoryModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllCategories() {
        $r = $this->conn->query(
            "SELECT c.*, COUNT(p.product_id) AS product_count FROM categories c
             LEFT JOIN products p ON c.category_id = p.category_id
             GROUP BY c.category_id ORDER BY c.category_name"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getCategoryById($categoryId) {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE category_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $categoryId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function nameExists($name, $excludeId = 0) {
        $stmt = $excludeId > 0
            ? $this->conn->prepare("SELECT category_id FROM categories WHERE category_name = ? AND category_id != ? LIMIT 1")
            : $this->conn->prepare("SELECT category_id FROM categories WHERE category_name = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        if ($excludeId > 0) { $stmt->bind_param("si", $name, $excludeId); }
        else { $stmt->bind_param("s", $name); }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function createCategory($name, $description, $status) {
        $stmt = $this->conn->prepare("INSERT INTO categories (category_name, description, category_status) VALUES (?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("sss", $name, $description, $status);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function updateCategory($categoryId, $name, $description, $status) {
        $stmt = $this->conn->prepare("UPDATE categories SET category_name=?, description=?, category_status=? WHERE category_id=?");
        if (!$stmt) { return false; }
        $stmt->bind_param("sssi", $name, $description, $status, $categoryId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function deleteCategory($categoryId) {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE category_id = ?");
        if (!$stmt) { return "in_use"; }
        $stmt->bind_param("i", $categoryId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok ? "deleted" : "in_use";
    }
}
