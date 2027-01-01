<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/InventoryController.php";

postOnly();
requireRole(["Manager"]);

$controller = new InventoryController();
$controller->handlePost((int) $_SESSION["user_id"]);

header("Location: ../../View/Manager/inventory.php");
exit;
