<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Staff/StaffOrderModel.php";

class StaffOrderController {
    private $orderModel;
    private $allowedOrderStatuses = ["Pending", "Processing", "Shipped", "Delivered", "Cancelled"];
    private $allowedPaymentStatuses = ["Pending", "Paid", "Failed", "Refunded"];

    public function __construct() {
        $this->orderModel = new StaffOrderModel();
    }

    public function getOrders($statusFilter = "") {
        if ($statusFilter !== "" && !in_array($statusFilter, $this->allowedOrderStatuses, true)) { $statusFilter = ""; }
        $orders = $this->orderModel->getOrders($statusFilter);
        foreach ($orders as $i => $order) {
            $orders[$i]["items"] = $this->orderModel->getOrderItems((int) $order["order_id"]);
        }
        return $orders;
    }

    public function getCompletedOrders() {
        return $this->orderModel->getCompletedOrders();
    }

    public function handleStatusUpdate() {
        postOnly();
        $orderId = ((int) ($_POST["order_id"] ?? 0) > 0 ? (int) ($_POST["order_id"] ?? 0) : 0);
        $orderStatus = (isset($_POST["order_status"]) && is_string($_POST["order_status"]) ? trim($_POST["order_status"]) : "");
        $paymentStatus = (isset($_POST["payment_status"]) && is_string($_POST["payment_status"]) ? trim($_POST["payment_status"]) : "");

        if ($orderId === 0 || !in_array($orderStatus, $this->allowedOrderStatuses, true) || !in_array($paymentStatus, $this->allowedPaymentStatuses, true)) {
            $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid order or payment status."];
        } elseif ($this->orderModel->updateOrderStatus($orderId, $orderStatus, $paymentStatus)) {
            $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Order #" . $orderId . " updated to " . $orderStatus . "."];
        } else {
            $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Could not update order status."];
        }
        header("Location: ../../View/Staff/orders.php"); exit;
    }
}
