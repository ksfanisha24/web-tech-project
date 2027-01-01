<?php
require_once __DIR__ . "/Database.php";

class ProductModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllCategories($activeOnly = true) {
        $sql = $activeOnly
            ? "SELECT category_id, category_name, description, category_status FROM categories WHERE category_status = 'Active' ORDER BY category_name"
            : "SELECT category_id, category_name, description, category_status FROM categories ORDER BY category_name";
        $r = $this->conn->query($sql);
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getAllActiveProducts($categoryId = 0, $search = "", $sizeFilter = "") {
        $sql = "SELECT p.product_id, p.product_name, p.category_id, c.category_name,
                       p.description, p.price, p.image_url, p.product_status,
                       COALESCE(SUM(v.stock_quantity), 0) AS total_stock,
                       GROUP_CONCAT(DISTINCT v.size ORDER BY FIELD(v.size,'S','M','L','XL','XXL','XXXL','Free Size'), v.size SEPARATOR ', ') AS sizes_list
                FROM products p
                INNER JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_variants v ON p.product_id = v.product_id
                WHERE p.product_status = 'Active' AND c.category_status = 'Active'";
        if ($categoryId > 0) { $sql .= " AND p.category_id = ?"; }
        if ($sizeFilter !== "") {
            $sql .= " AND EXISTS (SELECT 1 FROM product_variants vf WHERE vf.product_id = p.product_id AND vf.size = ? AND vf.stock_quantity > 0)";
        }
        if ($search !== "") {
            $sql .= " AND (p.product_name LIKE ? OR p.description LIKE ? OR c.category_name LIKE ?)";
        }
        $sql .= " GROUP BY p.product_id ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $like = "%" . $search . "%";
        $hasCat = $categoryId > 0;
        $hasSize = $sizeFilter !== "";
        $hasSearch = $search !== "";
        if ($hasCat && $hasSize && $hasSearch) { $stmt->bind_param("issss", $categoryId, $sizeFilter, $like, $like, $like); }
        elseif ($hasCat && $hasSize) { $stmt->bind_param("is", $categoryId, $sizeFilter); }
        elseif ($hasCat && $hasSearch) { $stmt->bind_param("isss", $categoryId, $like, $like, $like); }
        elseif ($hasSize && $hasSearch) { $stmt->bind_param("ssss", $sizeFilter, $like, $like, $like); }
        elseif ($hasCat) { $stmt->bind_param("i", $categoryId); }
        elseif ($hasSize) { $stmt->bind_param("s", $sizeFilter); }
        elseif ($hasSearch) { $stmt->bind_param("sss", $like, $like, $like); }
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getFeaturedProducts($limit = 4) {
        $stmt = $this->conn->prepare(
            "SELECT p.product_id, p.product_name, c.category_name, p.description, p.price, p.image_url,
                    COALESCE(SUM(v.stock_quantity), 0) AS total_stock
             FROM products p
             INNER JOIN categories c ON p.category_id = c.category_id
             LEFT JOIN product_variants v ON p.product_id = v.product_id
             WHERE p.product_status = 'Active' AND c.category_status = 'Active'
             GROUP BY p.product_id ORDER BY p.created_at DESC LIMIT ?"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $limit);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getProductById($productId) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, c.category_name, c.category_status FROM products p
             INNER JOIN categories c ON p.category_id = c.category_id
             WHERE p.product_id = ? LIMIT 1"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $productId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getProductVariants($productId) {
        $stmt = $this->conn->prepare(
            "SELECT variant_id, product_id, sku, size, color, stock_quantity FROM product_variants
             WHERE product_id = ? ORDER BY FIELD(size,'S','M','L','XL','XXL','XXXL','Free Size'), color"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $productId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getVariantById($variantId) {
        $stmt = $this->conn->prepare(
            "SELECT v.*, p.product_name, p.price, p.product_status, c.category_status
             FROM product_variants v
             INNER JOIN products p ON v.product_id = p.product_id
             INNER JOIN categories c ON p.category_id = c.category_id
             WHERE v.variant_id = ? LIMIT 1"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $variantId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }
}
