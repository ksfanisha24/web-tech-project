<?php
require_once __DIR__ . "/../Database.php";

class SalesReportModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    private function dateWhere($sql, $startDate, $endDate) {
        if ($startDate !== "") { $sql .= " AND DATE(o.order_date) >= ?"; }
        if ($endDate !== "") { $sql .= " AND DATE(o.order_date) <= ?"; }
        return $sql;
    }

    private function bindDates($stmt, $startDate, $endDate) {
        if ($startDate !== "" && $endDate !== "") { $stmt->bind_param("ss", $startDate, $endDate); }
        elseif ($startDate !== "") { $stmt->bind_param("s", $startDate); }
        elseif ($endDate !== "") { $stmt->bind_param("s", $endDate); }
    }

    public function getSummary($startDate = "", $endDate = "") {
        $sql = "SELECT COUNT(*) AS total_orders,
                       COALESCE(SUM(CASE WHEN order_status != 'Cancelled' THEN total_amount ELSE 0 END), 0) AS total_sales,
                       COALESCE(SUM(CASE WHEN order_status = 'Delivered' THEN total_amount ELSE 0 END), 0) AS delivered_sales,
                       COALESCE(SUM(CASE WHEN order_status = 'Pending' THEN 1 ELSE 0 END), 0) AS pending_orders,
                       COALESCE(SUM(CASE WHEN order_status = 'Delivered' THEN 1 ELSE 0 END), 0) AS delivered_orders,
                       COALESCE(SUM(CASE WHEN order_status = 'Cancelled' THEN 1 ELSE 0 END), 0) AS cancelled_orders
                FROM orders o WHERE 1=1";
        $sql = $this->dateWhere($sql, $startDate, $endDate);
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $this->bindDates($stmt, $startDate, $endDate);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getSalesByCategory($startDate = "", $endDate = "") {
        $sql = "SELECT c.category_name, SUM(oi.quantity) AS units_sold, SUM(oi.subtotal) AS revenue
                FROM order_items oi
                INNER JOIN orders o ON oi.order_id = o.order_id
                INNER JOIN products p ON oi.product_id = p.product_id
                INNER JOIN categories c ON p.category_id = c.category_id
                WHERE o.order_status != 'Cancelled'";
        $sql = $this->dateWhere($sql, $startDate, $endDate);
        $sql .= " GROUP BY c.category_id ORDER BY revenue DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $this->bindDates($stmt, $startDate, $endDate);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getTopProducts($limit = 5, $startDate = "", $endDate = "") {
        $sql = "SELECT oi.product_name, SUM(oi.quantity) AS units_sold, SUM(oi.subtotal) AS revenue
                FROM order_items oi INNER JOIN orders o ON oi.order_id = o.order_id
                WHERE o.order_status != 'Cancelled'";
        $sql = $this->dateWhere($sql, $startDate, $endDate);
        $sql .= " GROUP BY oi.product_id, oi.product_name ORDER BY units_sold DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        if ($startDate !== "" && $endDate !== "") { $stmt->bind_param("ssi", $startDate, $endDate, $limit); }
        elseif ($startDate !== "") { $stmt->bind_param("si", $startDate, $limit); }
        elseif ($endDate !== "") { $stmt->bind_param("si", $endDate, $limit); }
        else { $stmt->bind_param("i", $limit); }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getOrdersReport($startDate = "", $endDate = "") {
        $sql = "SELECT o.*, u.full_name AS customer_name FROM orders o
                INNER JOIN users u ON o.customer_id = u.user_id WHERE 1=1";
        $sql = $this->dateWhere($sql, $startDate, $endDate);
        $sql .= " ORDER BY o.order_date DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $this->bindDates($stmt, $startDate, $endDate);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }
}
