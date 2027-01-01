<?php
require_once __DIR__ . "/../Database.php";

class ManagerModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getDashboardStats() {
        $r = $this->conn->query(
            "SELECT
                (SELECT COUNT(*) FROM products) AS total_products,
                (SELECT COUNT(*) FROM categories WHERE category_status = 'Active') AS active_categories,
                (SELECT COALESCE(SUM(stock_quantity), 0) FROM product_variants) AS total_stock_units,
                (SELECT COUNT(*) FROM product_variants WHERE stock_quantity <= 5) AS low_stock_variants,
                (SELECT COUNT(*) FROM orders) AS total_orders,
                (SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status != 'Cancelled') AS total_revenue"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        return $r->fetch_assoc();
    }

    public function getLowStockAlerts($threshold = 5) {
        $stmt = $this->conn->prepare(
            "SELECT v.variant_id, v.sku, v.size, v.color, v.stock_quantity,
                    p.product_id, p.product_name, p.price, c.category_name
             FROM product_variants v
             INNER JOIN products p ON v.product_id = p.product_id
             INNER JOIN categories c ON p.category_id = c.category_id
             WHERE v.stock_quantity <= ?
             ORDER BY v.stock_quantity ASC, p.product_name ASC"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $threshold);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $result = $stmt->get_result();
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        }
        $stmt->close();
        return $rows;
    }
}
