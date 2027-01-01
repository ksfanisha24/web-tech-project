<?php
require_once __DIR__ . "/Controller/Shared/AuthController.php";
require_once __DIR__ . "/Controller/Shared/functions.php";

$page = (isset($_GET["page"]) && is_string($_GET["page"]) ? trim($_GET["page"]) : "");
if ($page === "login") {
    header("Location: View/Customer/login.php");
    exit;
}
if ($page === "register") {
    header("Location: View/Customer/register.php");
    exit;
}
if ($page === "dashboard") {
    if (!empty($_SESSION["user_id"])) {
        header("Location: " . getRoleHomeUrl($_SESSION["role"] ?? "Customer", ""));
        exit;
    }
    header("Location: View/Customer/login.php");
    exit;
}

$base = "";
$pageTitle = "Clothing Brand Management System";
require __DIR__ . "/View/portal.php";
