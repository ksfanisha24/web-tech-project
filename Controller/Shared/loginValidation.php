<?php
require_once __DIR__ . "/AuthController.php";
postOnly();

$role = (isset($_POST["role"]) && is_string($_POST["role"]) ? trim($_POST["role"]) : "");
if (!in_array($role, ["Admin", "Manager", "Customer", "Staff"], true)) {
    http_response_code(400);
    exit("Invalid role.");
}

$email = (isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "");
$password = $_POST["password"] ?? "";

$error = handleLogin($email, $password, $role);

$_SESSION["LoginError"] = $error;
$_SESSION["LoginEmail"] = $email;
header("Location: ../../View/" . $role . "/login.php");
exit;
