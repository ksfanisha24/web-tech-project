<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/CheckoutController.php";

postOnly();
requireRole(["Customer"]);

$controller = new CheckoutController();
$error = $controller->placeOrder((int) $_SESSION["user_id"], $_POST);

$_SESSION["CheckoutError"] = $error;
$_SESSION["CheckoutData"] = [
    "receiver_name" => (isset($_POST["receiver_name"]) && is_string($_POST["receiver_name"]) ? trim($_POST["receiver_name"]) : ""),
    "phone" => (isset($_POST["phone"]) && is_string($_POST["phone"]) ? trim($_POST["phone"]) : ""),
    "shipping_address" => (isset($_POST["shipping_address"]) && is_string($_POST["shipping_address"]) ? trim($_POST["shipping_address"]) : ""),
    "payment_method" => (isset($_POST["payment_method"]) && is_string($_POST["payment_method"]) ? trim($_POST["payment_method"]) : ""),
    "transaction_reference" => (isset($_POST["transaction_reference"]) && is_string($_POST["transaction_reference"]) ? trim($_POST["transaction_reference"]) : "")
];
header("Location: ../../View/Customer/checkout.php");
exit;
