<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/StaffOrderController.php";

postOnly();
requireRole(["Staff"]);

$controller = new StaffOrderController();
$controller->handleStatusUpdate();

header("Location: ../../View/Staff/orders.php");
exit;
