<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Customer/CustomerOrderModel.php";
require_once __DIR__ . "/../../Model/Customer/CartModel.php";

class CheckoutController {
    private $orderModel;
    private $cartModel;
    private $allowedPayments = ["COD", "bKash", "Nagad", "Card", "Bank Transfer"];

    public function __construct() {
        $this->orderModel = new CustomerOrderModel();
        $this->cartModel = new CartModel();
    }

    public function getCheckoutSummary($customerId) {
        $items = $this->cartModel->getCartItems($customerId);
        $subtotal = 0.0;
        foreach ($items as $item) { $subtotal += (float) $item["line_total"]; }
        $deliveryCharge = count($items) > 0 ? 80.00 : 0.00;
        return [
            "items" => $items,
            "subtotal" => $subtotal,
            "delivery_charge" => $deliveryCharge,
            "total" => $subtotal + $deliveryCharge
        ];
    }

    public function placeOrder($customerId, $postData) {
        postOnly();
        $receiverName = (isset($postData["receiver_name"]) && is_string($postData["receiver_name"]) ? trim($postData["receiver_name"]) : "");
        $phone = (isset($postData["phone"]) && is_string($postData["phone"]) ? trim($postData["phone"]) : "");
        $shippingAddress = (isset($postData["shipping_address"]) && is_string($postData["shipping_address"]) ? trim($postData["shipping_address"]) : "");
        $paymentMethod = (isset($postData["payment_method"]) && is_string($postData["payment_method"]) ? trim($postData["payment_method"]) : "");
        $transactionRef = (isset($postData["transaction_reference"]) && is_string($postData["transaction_reference"]) ? trim($postData["transaction_reference"]) : "");

        if ($receiverName === "" || $phone === "" || $shippingAddress === "") {
            return "Receiver name, phone, and shipping address are required.";
        }
        if (strlen($receiverName) > 100) {
            return "Receiver name is too long (max 100 characters).";
        }
        $digitCount = 0;
        for ($i = 0; $i < strlen($phone); $i++) {
            if ($phone[$i] >= "0" && $phone[$i] <= "9") { $digitCount++; }
        }
        if (!preg_match("/^[0-9+\\-\\s]{7,20}$/", $phone) || $digitCount < 7) {
            return "Please enter a valid phone number.";
        }
        if (!in_array($paymentMethod, $this->allowedPayments, true)) {
            return "Invalid payment method selected.";
        }
        if ($paymentMethod !== "COD" && $transactionRef === "") {
            return "Please provide a transaction reference for " . $paymentMethod . ".";
        }
        if (strlen($transactionRef) > 150) {
            return "Transaction reference is too long (max 150 characters).";
        }

        $result = $this->orderModel->placeOrder(
            $customerId, $receiverName, $phone, $shippingAddress,
            $paymentMethod, $transactionRef !== "" ? $transactionRef : null
        );
        if ($result["ok"]) {
            $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Order #" . (int) $result["order_id"] . " placed successfully!"];
            header("Location: ../../View/Customer/order_history.php"); exit;
        }
        return $result["message"];
    }
}
