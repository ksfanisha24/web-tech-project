<?php
require_once __DIR__ . "/AuthController.php";
require_once __DIR__ . "/../../Model/UserModel.php";
require_once __DIR__ . "/../../Model/Customer/CustomerModel.php";

postOnly();
requireRole(["Admin", "Manager", "Customer", "Staff"]);

$role = $_SESSION["role"];
$userId = (int) $_SESSION["user_id"];
$action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");
$userModel = new UserModel();
$profile = $userModel->getUserById($userId);

if (!$profile) {
    session_unset();
    session_destroy();
    header("Location: ../../index.php");
    exit;
}

if ($action === "profile") {
    $result = handleProfileUpdate(
        $userId,
        $_POST["full_name"] ?? "",
        $_POST["phone"] ?? "",
        $_POST["address"] ?? ""
    );
    $_SESSION["flash_messages"][] = ["type" => $result["ok"] ? "success" : "error", "message" => $result["message"]];
    header("Location: ../../View/" . $role . "/profile.php");
    exit;
}

if ($action === "password") {
    $result = handlePasswordChange(
        $userId,
        $profile["email"],
        $_POST["current_password"] ?? "",
        $_POST["new_password"] ?? "",
        $_POST["confirm_password"] ?? ""
    );
    $_SESSION["flash_messages"][] = ["type" => $result["ok"] ? "success" : "error", "message" => $result["message"]];
    header("Location: ../../View/" . $role . "/profile.php");
    exit;
}

if ($action === "deactivate" && $role === "Customer") {
    $customerModel = new CustomerModel();
    if (!$customerModel->deactivateAccount($userId)) {
        $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Account deactivation failed."];
        header("Location: ../../View/Customer/profile.php");
        exit;
    }
    session_unset();
    session_regenerate_id(true);
    $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    $_SESSION["flash_messages"][] = ["type" => "info", "message" => "Your account has been deactivated."];
    header("Location: ../../index.php");
    exit;
}

http_response_code(400);
exit("Invalid profile action.");
