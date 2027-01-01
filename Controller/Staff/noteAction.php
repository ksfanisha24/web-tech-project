<?php
require_once __DIR__ . "/../Shared/AuthController.php";
require_once __DIR__ . "/OrderNoteController.php";

postOnly();
requireRole(["Staff"]);

$controller = new OrderNoteController();
$controller->handlePost((int) $_SESSION["user_id"]);

header("Location: ../../View/Staff/processing_notes.php");
exit;
