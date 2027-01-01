<?php
require_once __DIR__ . "/AuthController.php";
postOnly();

$role = (isset($_POST["role"]) && is_string($_POST["role"]) ? trim($_POST["role"]) : "");
if (!in_array($role, ["Admin", "Manager", "Customer", "Staff"], true)) {
    http_response_code(400);
    exit("Invalid role.");
}

$fullName = (isset($_POST["full_name"]) && is_string($_POST["full_name"]) ? trim($_POST["full_name"]) : "");
$email = (isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "");
$phone = (isset($_POST["phone"]) && is_string($_POST["phone"]) ? trim($_POST["phone"]) : "");
$address = (isset($_POST["address"]) && is_string($_POST["address"]) ? trim($_POST["address"]) : "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$error = handleRegister($fullName, $email, $phone, $password, $confirmPassword, $role, $address);

$_SESSION["RegisterError"] = $error;
$_SESSION["RegisterData"] = [
    "full_name" => $fullName,
    "email" => $email,
    "phone" => $phone,
    "address" => $address
];
header("Location: ../../View/" . $role . "/register.php");
exit;
