<?php
require_once __DIR__ . "/../Database.php";

class DeliveryModel {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: (new Database())->getConnection();
    }

    public function getAllDeliveries() {
        $r = $this->conn->query(
            "SELECT d.*, u.full_name AS staff_name, o.receiver_name, o.phone, o.order_status
             FROM deliveries d
             INNER JOIN orders o ON d.order_id = o.order_id
             LEFT JOIN users u ON d.staff_id = u.user_id
             ORDER BY d.updated_at DESC"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function getDeliveryById($deliveryId) {
        $stmt = $this->conn->prepare("SELECT * FROM deliveries WHERE delivery_id = ? LIMIT 1");
        if (!$stmt) { http_response_code(500); die("Database operation failed."); }
        $stmt->bind_param("i", $deliveryId);
        if (!$stmt->execute()) { http_response_code(500); die("Database operation failed."); }
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getOrdersWithoutDelivery() {
        $r = $this->conn->query(
            "SELECT o.order_id, o.receiver_name, o.shipping_address, o.order_status
             FROM orders o LEFT JOIN deliveries d ON o.order_id = d.order_id
             WHERE d.delivery_id IS NULL AND o.order_status != 'Cancelled' ORDER BY o.order_date DESC"
        );
        if (!$r) { http_response_code(500); die("Database operation failed."); }
        $rows = []; while ($row = $r->fetch_assoc()) { $rows[] = $row; } return $rows;
    }

    public function createDelivery($orderId, $staffId, $address, $courier, $trackingNumber, $status, $deliveryDate, $notes) {
        $stmt = $this->conn->prepare("INSERT INTO deliveries (order_id, staff_id, delivery_address, courier, tracking_number, delivery_status, delivery_date, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) { return false; }
        $stmt->bind_param("iissssss", $orderId, $staffId, $address, $courier, $trackingNumber, $status, $deliveryDate, $notes);
        $ok = $stmt->execute(); $stmt->close();
        if ($ok && $status === "Delivered") {
            $u = $this->conn->prepare("UPDATE orders SET order_status = 'Delivered' WHERE order_id = ?");
            if ($u) { $u->bind_param("i", $orderId); $u->execute(); $u->close(); }
        }
        return $ok;
    }

    public function updateDelivery($deliveryId, $staffId, $address, $courier, $trackingNumber, $status, $deliveryDate, $notes) {
        $stmt = $this->conn->prepare("UPDATE deliveries SET staff_id=?, delivery_address=?, courier=?, tracking_number=?, delivery_status=?, delivery_date=?, notes=? WHERE delivery_id=?");
        if (!$stmt) { return false; }
        $stmt->bind_param("issssssi", $staffId, $address, $courier, $trackingNumber, $status, $deliveryDate, $notes, $deliveryId);
        $ok = $stmt->execute(); $stmt->close();
        if ($ok && $status === "Delivered") {
            $row = $this->getDeliveryById($deliveryId);
            if ($row) {
                $u = $this->conn->prepare("UPDATE orders SET order_status = 'Delivered' WHERE order_id = ?");
                if ($u) { $u->bind_param("i", $row["order_id"]); $u->execute(); $u->close(); }
            }
        }
        return $ok;
    }
}
