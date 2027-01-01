<?php
require_once __DIR__ . "/../Database.php";

class InventoryModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllCategories() {
        $r = $this->conn->query("SELECT category_id, category_name, category_status FROM categories ORDER BY category_name");
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getAllProducts() {
        $r = $this->conn->query(
            "SELECT p.product_id, p.product_name, p.category_id, c.category_name, p.price, p.product_status, p.image_url,
                    COALESCE(SUM(v.stock_quantity), 0) AS total_stock,
                    GROUP_CONCAT(DISTINCT v.size ORDER BY FIELD(v.size,'S','M','L','XL','XXL','XXXL','Free Size'), v.size SEPARATOR ', ') AS sizes_list
             FROM products p
             INNER JOIN categories c ON p.category_id = c.category_id
             LEFT JOIN product_variants v ON p.product_id = v.product_id
             GROUP BY p.product_id ORDER BY p.product_name"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getInventoryVariants($categoryId = 0, $search = "", $lowStockOnly = false, $sizeFilter = "") {
        $sql = "SELECT v.*, p.product_name, p.price, p.product_status, c.category_name
                FROM product_variants v
                INNER JOIN products p ON v.product_id = p.product_id
                INNER JOIN categories c ON p.category_id = c.category_id WHERE 1=1";
        if ($categoryId > 0) { $sql .= " AND p.category_id = ?"; }
        if ($sizeFilter !== "") { $sql .= " AND v.size = ?"; }
        if ($search !== "") { $sql .= " AND (p.product_name LIKE ? OR v.sku LIKE ? OR v.color LIKE ?)"; }
        if ($lowStockOnly) { $sql .= " AND v.stock_quantity <= 5"; }
        $sql .= " ORDER BY p.product_name, FIELD(v.size,'S','M','L','XL','XXL','XXXL','Free Size')";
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

    public function updateStock($variantId, $stockQuantity) {
        $stmt = $this->conn->prepare("UPDATE product_variants SET stock_quantity = ? WHERE variant_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("ii", $stockQuantity, $variantId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function addVariant($productId, $sku, $size, $color, $stockQuantity) {
        $stmt = $this->conn->prepare("INSERT INTO product_variants (product_id, sku, size, color, stock_quantity) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("isssi", $productId, $sku, $size, $color, $stockQuantity);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function deleteVariant($variantId) {
        $stmt = $this->conn->prepare("DELETE FROM product_variants WHERE variant_id = ?");
        if (!$stmt) { return "in_use"; }
        $stmt->bind_param("i", $variantId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok ? "deleted" : "in_use";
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

    public function updateProductPriceAndStatus($productId, $price, $status) {
        $stmt = $this->conn->prepare("UPDATE products SET price = ?, product_status = ? WHERE product_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("dsi", $price, $status, $productId);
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
}
