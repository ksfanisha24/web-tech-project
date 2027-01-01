<?php
require_once __DIR__ . "/../Database.php";

class StaffOrderModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getOrders($statusFilter = "") {
        $sql = "SELECT o.*, u.full_name AS customer_name FROM orders o INNER JOIN users u ON o.customer_id = u.user_id";
        if ($statusFilter !== "") { $sql .= " WHERE o.order_status = ?"; }
        $sql .= " ORDER BY o.order_date DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        if ($statusFilter !== "") { $stmt->bind_param("s", $statusFilter); }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getCompletedOrders() {
        $r = $this->conn->query(
            "SELECT o.*, u.full_name AS customer_name, d.courier, d.tracking_number, d.delivery_date
             FROM orders o
             INNER JOIN users u ON o.customer_id = u.user_id
             LEFT JOIN deliveries d ON o.order_id = d.order_id
             WHERE o.order_status = 'Delivered' ORDER BY o.updated_at DESC"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getOrderItems($orderId) {
        $stmt = $this->conn->prepare("SELECT product_name, size, color, quantity, unit_price, subtotal FROM order_items WHERE order_id = ? ORDER BY order_item_id");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $orderId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function updateOrderStatus($orderId, $orderStatus, $paymentStatus) {
        $stmt = $this->conn->prepare("UPDATE orders SET order_status = ?, payment_status = ? WHERE order_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("ssi", $orderStatus, $paymentStatus, $orderId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }
}
