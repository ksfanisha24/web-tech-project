<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/UserController.php";

postOnly();
requireRole(["Admin"]);

$controller = new UserController();
$controller->handlePost((int) $_SESSION["user_id"]);

header("Location: ../../View/Admin/manage_users.php");
exit;
