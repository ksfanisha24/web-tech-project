<?php
require_once __DIR__ . "/../Database.php";

class ProductManagementModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllProducts($search = "", $categoryId = 0) {
        $sql = "SELECT p.*, c.category_name, COALESCE(SUM(v.stock_quantity), 0) AS total_stock,
                       COUNT(v.variant_id) AS variant_count,
                       GROUP_CONCAT(DISTINCT v.size ORDER BY FIELD(v.size,'S','M','L','XL','XXL','XXXL','Free Size'), v.size SEPARATOR ', ') AS sizes_list
                FROM products p
                INNER JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_variants v ON p.product_id = v.product_id WHERE 1=1";
        if ($categoryId > 0) { $sql .= " AND p.category_id = ?"; }
        if ($search !== "") { $sql .= " AND (p.product_name LIKE ? OR c.category_name LIKE ?)"; }
        $sql .= " GROUP BY p.product_id ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $like = "%" . $search . "%";
        if ($categoryId > 0 && $search !== "") {
            $stmt->bind_param("iss", $categoryId, $like, $like);
        } elseif ($categoryId > 0) {
            $stmt->bind_param("i", $categoryId);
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

    public function getProductById($productId) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE product_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $productId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function createProduct($productName, $categoryId, $description, $price, $imageUrl, $createdBy, $status) {
        $stmt = $this->conn->prepare("INSERT INTO products (product_name, category_id, description, price, image_url, created_by, product_status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) { return 0; }
        $stmt->bind_param("sisdsis", $productName, $categoryId, $description, $price, $imageUrl, $createdBy, $status);
        $ok = $stmt->execute();
        $id = $ok ? $this->conn->insert_id : 0;
        $stmt->close();
        return $id;
    }

    public function updateProduct($productId, $productName, $categoryId, $description, $price, $imageUrl, $status) {
        $stmt = $this->conn->prepare("UPDATE products SET product_name=?, category_id=?, description=?, price=?, image_url=?, product_status=? WHERE product_id=?");
        if (!$stmt) { return false; }
        $stmt->bind_param("sisdssi", $productName, $categoryId, $description, $price, $imageUrl, $status, $productId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function deleteProduct($productId) {
        $dv = $this->conn->prepare("DELETE FROM product_variants WHERE product_id = ?");
        if ($dv) { $dv->bind_param("i", $productId); $dv->execute(); $dv->close(); }
        $stmt = $this->conn->prepare("DELETE FROM products WHERE product_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $productId);
            $ok = $stmt->execute(); $stmt->close();
            if ($ok) { return "deleted"; }
        }
        $soft = $this->conn->prepare("UPDATE products SET product_status = 'Inactive' WHERE product_id = ?");
        if ($soft) { $soft->bind_param("i", $productId); $soft->execute(); $soft->close(); }
        return "deactivated";
    }

    public function addVariant($productId, $sku, $size, $color, $stockQuantity) {
        $stmt = $this->conn->prepare("INSERT INTO product_variants (product_id, sku, size, color, stock_quantity) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("isssi", $productId, $sku, $size, $color, $stockQuantity);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }
}
