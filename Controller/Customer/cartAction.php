<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/CartController.php";

postOnly();
requireRole(["Customer"]);

$controller = new CartController();
$controller->handlePost((int) $_SESSION["user_id"]);

header("Location: ../../View/Customer/cart.php");
exit;
