<?php
require_once __DIR__ . "/../Database.php";

class AdminModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getDashboardStats() {
        $r = $this->conn->query(
            "SELECT
                (SELECT COUNT(*) FROM users) AS total_users,
                (SELECT COUNT(*) FROM users WHERE account_status = 'Pending') AS pending_users,
                (SELECT COUNT(*) FROM products) AS total_products,
                (SELECT COUNT(*) FROM categories) AS total_categories,
                (SELECT COUNT(*) FROM orders) AS total_orders,
                (SELECT COUNT(*) FROM orders WHERE order_status = 'Pending') AS pending_orders,
                (SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status = 'Delivered') AS delivered_revenue,
                (SELECT COUNT(*) FROM product_variants WHERE stock_quantity <= 5) AS low_stock"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        return $r->fetch_assoc();
    }

    public function getRecentOrders($limit = 8) {
        $stmt = $this->conn->prepare(
            "SELECT o.order_id, u.full_name AS customer_name, o.receiver_name,
                    o.total_amount, o.payment_method, o.order_status, o.order_date
             FROM orders o INNER JOIN users u ON o.customer_id = u.user_id
             ORDER BY o.order_date DESC LIMIT ?"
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

    public function getPendingUsers() {
        $r = $this->conn->query(
            "SELECT user_id, full_name, email, phone, role, account_status, created_at
             FROM users WHERE account_status = 'Pending' ORDER BY created_at ASC"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }
}
