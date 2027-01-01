<?php
require_once __DIR__ . "/../Database.php";

class CartModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getCartItems($customerId) {
        $stmt = $this->conn->prepare(
            "SELECT c.cart_id, c.variant_id, c.quantity, v.product_id, v.size, v.color, v.stock_quantity,
                    p.product_name, p.price, p.image_url, p.product_status, cat.category_status,
                    (c.quantity * p.price) AS line_total
             FROM cart c
             INNER JOIN product_variants v ON c.variant_id = v.variant_id
             INNER JOIN products p ON v.product_id = p.product_id
             INNER JOIN categories cat ON p.category_id = cat.category_id
             WHERE c.customer_id = ? ORDER BY c.added_at DESC"
        );
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $customerId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getCartItemById($cartId, $customerId) {
        $stmt = $this->conn->prepare("SELECT cart_id, variant_id, quantity FROM cart WHERE cart_id = ? AND customer_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("ii", $cartId, $customerId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getCartItemByVariant($customerId, $variantId) {
        $stmt = $this->conn->prepare("SELECT cart_id, quantity FROM cart WHERE customer_id = ? AND variant_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("ii", $customerId, $variantId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function addToCart($customerId, $variantId, $quantity) {
        $existing = $this->getCartItemByVariant($customerId, $variantId);
        if ($existing) {
            return $this->updateQuantity($existing["cart_id"], $customerId, (int) $existing["quantity"] + $quantity);
        }
        $stmt = $this->conn->prepare("INSERT INTO cart (customer_id, variant_id, quantity) VALUES (?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("iii", $customerId, $variantId, $quantity);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function updateQuantity($cartId, $customerId, $quantity) {
        $stmt = $this->conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ? AND customer_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("iii", $quantity, $cartId, $customerId);
        $ok = $stmt->execute(); $stmt->close();
        return $ok;
    }

    public function removeItem($cartId, $customerId) {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE cart_id = ? AND customer_id = ?");
        if (!$stmt) { return false; }
        $stmt->bind_param("ii", $cartId, $customerId);
        $ok = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $ok;
    }
}
