<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/DeliveryController.php";

postOnly();
requireRole(["Staff"]);

$controller = new DeliveryController();
$controller->handlePost((int) $_SESSION["user_id"]);

header("Location: ../../View/Staff/delivery.php");
exit;
