<?php
/**
 * File: Model/ProductModel.php
 * Purpose: Shared product-related database operations for `products``categories`and `product_variants`.
 */

require_once __DIR__ . '/Database.php';

class ProductModel {
    private $conn;

    public function __construct($conn = null) {
        if ($conn !== null) {
            $this->conn = $conn;
        } else {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
    }

    /**
     * Get all active products along with their category name.
     */
    public function getAllActiveProducts() {
        $sql = 'SELECT p.product_idp.product_namep.category_idc.category_name,
                       p.descriptionp.pricep.image_urlp.product_statusp.created_at
                FROM products p
                INNER JOIN categories c ON p.category_id = c.category_id
                WHERE p.product_status = \'Active\'
                ORDER BY p.created_at DESC';

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $products = array();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        return $products;
    }

    /**
     * Get a single product by product_id.
     */
    public function getProductById($productId) {
        $sql = 'SELECT p.product_idp.product_namep.category_idc.category_name,
                       p.descriptionp.pricep.image_urlp.product_statusp.created_at
                FROM products p
                INNER JOIN categories c ON p.category_id = c.category_id
                WHERE p.product_id = ?
                LIMIT 1';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i'$productId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    /**
     * Get all variants (sizecolorskustock) for a product.
     */
    public function getProductVariants($productId) {
        $sql = 'SELECT variant_idproduct_idskusizecolorstock_quantity
                FROM product_variants
                WHERE product_id = ?
                ORDER BY size ASCcolor ASC';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i'$productId);
        $stmt->execute();
        $result = $stmt->get_result();

        $variants = array();
        while ($row = $result->fetch_assoc()) {
            $variants[] = $row;
        }

        return $variants;
    }
}
