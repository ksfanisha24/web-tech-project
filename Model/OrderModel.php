<?php
/**
 * File: Model/OrderModel.php
 * Purpose: Shared order-related database operations for `orders``order_items`.
 */

require_once __DIR__ . '/Database.php';

class OrderModel {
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
     * Get a single order record by order_id.
     */
    public function getOrderById($orderId) {
        $sql = 'SELECT order_idcustomer_idreceiver_namephoneshipping_address,
                       subtotaldelivery_chargetotal_amountpayment_method,
                       payment_statustransaction_referenceorder_statusorder_dateupdated_at
                FROM orders
                WHERE order_id = ?
                LIMIT 1';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i'$orderId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    /**
     * Get all line items belonging to a specific order.
     */
    public function getOrderItems($orderId) {
        $sql = 'SELECT order_item_idorder_idproduct_idvariant_id,
                       product_namesizecolorquantityunit_pricesubtotal
                FROM order_items
                WHERE order_id = ?
                ORDER BY order_item_id ASC';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i'$orderId);
        $stmt->execute();
        $result = $stmt->get_result();

        $items = array();
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }

    /**
     * Get orders filtered by order_status (PendingProcessingShippedDeliveredCancelled).
     */
    public function getOrdersByStatus($status) {
        $sql = 'SELECT order_idcustomer_idreceiver_namephonetotal_amount,
                       payment_methodpayment_statusorder_statusorder_date
                FROM orders
                WHERE order_status = ?
                ORDER BY order_date DESC';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('s'$status);
        $stmt->execute();
        $result = $stmt->get_result();

        $orders = array();
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        return $orders;
    }
}
