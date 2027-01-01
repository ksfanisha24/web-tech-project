<?php
require_once __DIR__ . "/../Database.php";

class CustomerModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getCustomerStats($customerId) {
        $stmt = $this->conn->prepare(
            "SELECT
                (SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE customer_id = ?) AS cart_items,
                (SELECT COUNT(*) FROM orders WHERE customer_id = ?) AS total_orders,
                (SELECT COUNT(*) FROM orders WHERE customer_id = ? AND order_status IN ('Pending','Processing','Shipped')) AS pending_orders,
                (SELECT COUNT(*) FROM orders WHERE customer_id = ? AND order_status = 'Delivered') AS delivered_orders"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("iiii", $customerId, $customerId, $customerId, $customerId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $result = $stmt->get_result();
        $stats = $result ? $result->fetch_assoc() : [];
        $stmt->close();
        return $stats;
    }

    public function deactivateAccount($customerId) {
        $stmt = $this->conn->prepare("UPDATE users SET account_status = 'Inactive' WHERE user_id = ? AND role = 'Customer' AND account_status = 'Active'");
        if (!$stmt) { return false; }
        $stmt->bind_param("i", $customerId);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }
}
