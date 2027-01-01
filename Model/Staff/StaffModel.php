<?php
require_once __DIR__ . "/../Database.php";

class StaffModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getDashboardStats() {
        $r = $this->conn->query(
            "SELECT
                (SELECT COUNT(*) FROM orders WHERE order_status = 'Pending') AS pending_orders,
                (SELECT COUNT(*) FROM orders WHERE order_status = 'Processing') AS processing_orders,
                (SELECT COUNT(*) FROM orders WHERE order_status = 'Shipped') AS shipped_orders,
                (SELECT COUNT(*) FROM orders WHERE order_status = 'Delivered') AS delivered_orders,
                (SELECT COUNT(*) FROM deliveries WHERE delivery_status IN ('Pending','Out for Delivery')) AS active_deliveries,
                (SELECT COUNT(*) FROM order_notes) AS total_notes"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        return $r->fetch_assoc();
    }

    public function getRecentOrdersToProcess($limit = 6) {
        $stmt = $this->conn->prepare(
            "SELECT o.order_id, u.full_name AS customer_name, o.receiver_name,
                    o.phone, o.total_amount, o.order_status, o.order_date
             FROM orders o INNER JOIN users u ON o.customer_id = u.user_id
             WHERE o.order_status IN ('Pending','Processing','Shipped')
             ORDER BY o.order_date ASC LIMIT ?"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $limit);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $result = $stmt->get_result();
        $orders = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) { $orders[] = $row; }
        }
        $stmt->close();
        return $orders;
    }
}
