<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/ProductController.php";

postOnly();
requireRole(["Admin"]);

$controller = new ProductController();
$controller->handlePost((int) $_SESSION["user_id"]);

header("Location: ../../View/Admin/manage_products.php");
exit;
