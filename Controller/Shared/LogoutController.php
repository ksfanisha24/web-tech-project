<?php
require_once __DIR__ . "/AuthController.php";
postOnly();

session_unset();
setcookie(session_name(), "", time() - 3600, "/");
session_destroy();

session_start();
$_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
$_SESSION["flash_messages"][] = ["type" => "success", "message" => "You have been logged out successfully."];
header("Location: ../../index.php");
exit;
