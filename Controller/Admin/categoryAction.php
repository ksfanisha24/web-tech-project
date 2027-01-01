<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/CategoryController.php";

postOnly();
requireRole(["Admin", "Manager"]);

$controller = new CategoryController();
$controller->handlePost();

header("Location: ../../View/Admin/manage_categories.php");
exit;
