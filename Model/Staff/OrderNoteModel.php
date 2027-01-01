<?php
require_once __DIR__ . "/../Database.php";

class OrderNoteModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllOrdersShort() {
        $r = $this->conn->query("SELECT order_id, receiver_name, order_status FROM orders ORDER BY order_date DESC");
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getAllNotes($orderIdFilter = 0) {
        $sql = "SELECT n.*, u.full_name AS staff_name, o.receiver_name, o.order_status
                FROM order_notes n
                INNER JOIN orders o ON n.order_id = o.order_id
                LEFT JOIN users u ON n.staff_id = u.user_id";
        if ($orderIdFilter > 0) { $sql .= " WHERE n.order_id = ?"; }
        $sql .= " ORDER BY n.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        if ($orderIdFilter > 0) { $stmt->bind_param("i", $orderIdFilter); }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function addNote($orderId, $staffId, $noteText) {
        $stmt = $this->conn->prepare("INSERT INTO order_notes (order_id, staff_id, note_text) VALUES (?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("iis", $orderId, $staffId, $noteText);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function deleteNote($noteId) {
        $stmt = $this->conn->prepare("DELETE FROM order_notes WHERE note_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("i", $noteId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }
}
