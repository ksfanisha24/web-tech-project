<?php
require_once __DIR__ . "/../Database.php";

class CustomerOrderModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function placeOrder($customerId, $receiverName, $phone, $shippingAddress, $paymentMethod, $transactionRef) {
        $deliveryCharge = 80.00;
        if (!$this->conn->begin_transaction()) {
            return ["ok" => false, "message" => "Could not start transaction."];
        }

        $stmt = $this->conn->prepare(
            "SELECT c.variant_id, c.quantity, v.product_id, v.size, v.color, v.stock_quantity,
                    p.product_name, p.price, p.product_status, cat.category_status
             FROM cart c
             INNER JOIN product_variants v ON c.variant_id = v.variant_id
             INNER JOIN products p ON v.product_id = p.product_id
             INNER JOIN categories cat ON p.category_id = cat.category_id
             WHERE c.customer_id = ? FOR UPDATE"
        );
        if (!$stmt || !$stmt->bind_param("i", $customerId) || !$stmt->execute()) {
            if ($stmt) { $stmt->close(); }
            $this->conn->rollback();
            return ["ok" => false, "message" => "Could not read cart."];
        }
        $result = $stmt->get_result();
        if (!$result) {
            $stmt->close();
            $this->conn->rollback();
            return ["ok" => false, "message" => "Could not read cart."];
        }
        $items = []; while ($row = $result->fetch_assoc()) { $items[] = $row; }
        $stmt->close();

        if (empty($items)) {
            $this->conn->rollback();
            return ["ok" => false, "message" => "Your cart is empty."];
        }

        $subtotal = 0.0;
        foreach ($items as $item) {
            if ($item["product_status"] !== "Active" || $item["category_status"] !== "Active") {
                $this->conn->rollback();
                return ["ok" => false, "message" => $item["product_name"] . " is unavailable."];
            }
            if ((int) $item["quantity"] > (int) $item["stock_quantity"]) {
                $this->conn->rollback();
                return ["ok" => false, "message" => "Not enough stock for " . $item["product_name"] . "."];
            }
            $subtotal += (float) $item["price"] * (int) $item["quantity"];
        }

        $total = $subtotal + $deliveryCharge;
        $orderStmt = $this->conn->prepare(
            "INSERT INTO orders (customer_id, receiver_name, phone, shipping_address, subtotal, delivery_charge, total_amount, payment_method, transaction_reference)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$orderStmt || !$orderStmt->bind_param("isssdddss", $customerId, $receiverName, $phone, $shippingAddress, $subtotal, $deliveryCharge, $total, $paymentMethod, $transactionRef) || !$orderStmt->execute()) {
            if ($orderStmt) { $orderStmt->close(); }
            $this->conn->rollback();
            return ["ok" => false, "message" => "Failed to save order."];
        }
        $orderId = $this->conn->insert_id;
        $orderStmt->close();

        $itemStmt = $this->conn->prepare("INSERT INTO order_items (order_id, product_id, variant_id, product_name, size, color, quantity, unit_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stockStmt = $this->conn->prepare("UPDATE product_variants SET stock_quantity = stock_quantity - ? WHERE variant_id = ?");
        if (!$itemStmt || !$stockStmt) {
            if ($itemStmt) { $itemStmt->close(); }
            if ($stockStmt) { $stockStmt->close(); }
            $this->conn->rollback();
            return ["ok" => false, "message" => "Could not prepare order items."];
        }

        foreach ($items as $item) {
            $ok1 = $itemStmt->bind_param("iiisssid", $orderId, $item["product_id"], $item["variant_id"], $item["product_name"], $item["size"], $item["color"], $item["quantity"], $item["price"]) && $itemStmt->execute();
            $ok2 = $stockStmt->bind_param("ii", $item["quantity"], $item["variant_id"]) && $stockStmt->execute();
            if (!$ok1 || !$ok2) {
                $itemStmt->close();
                $stockStmt->close();
                $this->conn->rollback();
                return ["ok" => false, "message" => "Failed to save order items."];
            }
        }
        $itemStmt->close();
        $stockStmt->close();

        $clear = $this->conn->prepare("DELETE FROM cart WHERE customer_id = ?");
        if (!$clear || !$clear->bind_param("i", $customerId) || !$clear->execute()) {
            if ($clear) { $clear->close(); }
            $this->conn->rollback();
            return ["ok" => false, "message" => "Failed to clear cart."];
        }
        $clear->close();

        if (!$this->conn->commit()) {
            $this->conn->rollback();
            return ["ok" => false, "message" => "Could not complete order."];
        }
        return ["ok" => true, "order_id" => $orderId];
    }

    public function getOrdersByCustomer($customerId) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY order_date DESC");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $customerId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getOrderItems($orderId) {
        $stmt = $this->conn->prepare("SELECT product_name, size, color, quantity, unit_price, subtotal FROM order_items WHERE order_id = ? ORDER BY order_item_id");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $orderId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $rows = []; $result = $stmt->get_result(); while ($row = $result->fetch_assoc()) { $rows[] = $row; }
        $stmt->close();
        return $rows;
    }

    public function getDeliveryInfo($orderId) {
        $stmt = $this->conn->prepare("SELECT courier, tracking_number, delivery_status, delivery_date FROM deliveries WHERE order_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $orderId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }
}
