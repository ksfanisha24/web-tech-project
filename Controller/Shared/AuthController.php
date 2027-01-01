<?php
require_once __DIR__ . "/functions.php";

session_name("ClothingBrandSession");
session_set_cookie_params(["path" => "/", "httponly" => true, "samesite" => "Lax"]);
session_start();

// 15-minute idle timeout
if (isset($_SESSION["last_activity"]) && time() - $_SESSION["last_activity"] >= 900) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
    $_SESSION["flash_messages"][] = ["type" => "info", "message" => "Session expired. Please log in again."];
    header("Location: " . (basename($_SERVER["SCRIPT_FILENAME"] ?? "") === "index.php" ? "index.php" : "../../index.php"));
    exit;
}
$_SESSION["last_activity"] = time();

if (!isset($_SESSION["CsrfToken"])) {
    $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
}

function checkCsrf() {
    $token = $_POST["csrf"] ?? "";
    if (!is_string($token) || !isset($_SESSION["CsrfToken"]) || !hash_equals($_SESSION["CsrfToken"], $token)) {
        http_response_code(403);
        die("Invalid form request. Reload the page and try again.");
    }
}

function postOnly() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        exit("POST required.");
    }
    checkCsrf();
}

function getRoleHomeUrl($role, $base = "../../") {
    $paths = [
        "Admin" => "View/Admin/dashboard.php",
        "Manager" => "View/Manager/dashboard.php",
        "Staff" => "View/Staff/dashboard.php",
        "Customer" => "View/Customer/home.php"
    ];
    return $base . ($paths[$role] ?? $paths["Customer"]);
}

function requireRole($allowedRoles) {
    if (empty($_SESSION["user_id"])) {
        $loginRole = count($allowedRoles) === 1 ? $allowedRoles[0] : "Customer";
        $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Please log in to access this page."];
        header("Location: ../../View/" . $loginRole . "/login.php");
        exit;
    }

    // Recheck live account status so deactivated/pending users cannot keep using an old session
    require_once __DIR__ . "/../../Model/UserModel.php";
    $currentUser = (new UserModel())->getUserById((int) $_SESSION["user_id"]);
    if (!$currentUser || $currentUser["account_status"] !== "Active") {
        $loginRole = $allowedRoles[0] ?? "Customer";
        session_unset();
        session_regenerate_id(true);
        $_SESSION["CsrfToken"] = bin2hex(random_bytes(32));
        $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Your account is unavailable."];
        header("Location: ../../View/" . $loginRole . "/login.php");
        exit;
    }
    $_SESSION["role"] = $currentUser["role"];
    $_SESSION["full_name"] = $currentUser["full_name"];

    header("Cache-Control: no-store");
    if (!in_array($_SESSION["role"], $allowedRoles, true)) {
        http_response_code(403);
        die("403 Forbidden - You do not have permission to access this page.");
    }
}

function handleLogin($email, $password, $expectedRole = null) {
    require_once __DIR__ . "/../../Model/UserModel.php";
    $email = trim((string) $email);
    if ($email === "" || !is_string($password) || $password === "") {
        return "Please enter both email and password.";
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address.";
    }

    $user = (new UserModel())->getUserByEmail($email);
    if (!$user || !password_verify($password, $user["password"])) {
        return "Invalid email or password.";
    }
    if ($expectedRole !== null && $user["role"] !== $expectedRole) {
        return "This login page is for " . $expectedRole . " accounts only.";
    }
    if ($user["account_status"] !== "Active") {
        return $user["account_status"] === "Pending"
            ? "Your account is pending Admin approval."
            : "Your account is inactive.";
    }

    session_regenerate_id(true);
    $_SESSION = [
        "user_id" => (int) $user["user_id"],
        "full_name" => $user["full_name"],
        "role" => $user["role"],
        "CsrfToken" => bin2hex(random_bytes(32)),
        "last_activity" => time()
    ];

    if (isset($_POST["RememberEmail"])) {
        setcookie("RememberedEmail", $email, time() + 86400 * 7, "/", "", false, true);
    } else {
        setcookie("RememberedEmail", "", time() - 3600, "/", "", false, true);
    }

    $_SESSION["flash_messages"][] = ["type" => "success", "message" => "Welcome back, " . $user["full_name"] . "!"];
    header("Location: " . getRoleHomeUrl($user["role"], "../../"));
    exit;
}

function handleRegister($fullName, $email, $phone, $password, $confirmPassword, $role = "Customer", $address = "") {
    require_once __DIR__ . "/../../Model/UserModel.php";
    $fullName = trim((string) $fullName);
    $email = trim((string) $email);
    $phone = trim((string) $phone);
    $address = trim((string) $address);

    if (!in_array($role, ["Admin", "Manager", "Staff", "Customer"], true)) { $role = "Customer"; }
    if ($fullName === "" || $email === "" || $password === "") { return "Full name, email, and password are required."; }
    if (strlen($fullName) > 100 || !preg_match("/^[\\p{L} '.-]+$/u", $fullName)) { return "Enter a valid name."; }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { return "Enter a valid email address."; }
    if ($phone !== "") {
        $digitCount = 0;
        for ($i = 0; $i < strlen($phone); $i++) {
            if ($phone[$i] >= "0" && $phone[$i] <= "9") { $digitCount++; }
        }
        if (!preg_match("/^[0-9+\\-\\s]{7,20}$/", $phone) || $digitCount < 7) {
            return "Enter a valid phone number.";
        }
    }
    if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false || !preg_match("/[0-9]/", $password)) {
        return "Password must be 8–72 characters with at least one number.";
    }
    if ($password !== $confirmPassword) { return "Passwords do not match."; }

    $userModel = new UserModel();
    if ($userModel->getUserByEmail($email)) { return "An account with this email already exists."; }

    $status = ($role === "Customer" || ($role === "Admin" && $userModel->countUsersByRole("Admin") === 0)) ? "Active" : "Pending";
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (!$userModel->createUser($fullName, $email, $phone !== "" ? $phone : null, $hash, $role, $address !== "" ? $address : null, $status)) {
        return "Registration failed. Please try again.";
    }

    $_SESSION["flash_messages"][] = [
        "type" => $status === "Pending" ? "info" : "success",
        "message" => $status === "Pending" ? "Registration submitted! Pending Admin approval." : "Registration successful! Please log in."
    ];
    header("Location: ../../View/" . $role . "/login.php");
    exit;
}

function handleProfileUpdate($userId, $fullName, $phone, $address) {
    require_once __DIR__ . "/../../Model/UserModel.php";
    $fullName = trim((string) $fullName);
    $phone = trim((string) $phone);
    $address = trim((string) $address);
    if ($fullName === "" || strlen($fullName) > 100 || !preg_match("/^[\\p{L} '.-]+$/u", $fullName)) {
        return ["ok" => false, "message" => "Enter a valid name."];
    }
    if ($phone !== "") {
        $digitCount = 0;
        for ($i = 0; $i < strlen($phone); $i++) {
            if ($phone[$i] >= "0" && $phone[$i] <= "9") { $digitCount++; }
        }
        if (!preg_match("/^[0-9+\\-\\s]{7,20}$/", $phone) || $digitCount < 7) {
            return ["ok" => false, "message" => "Enter a valid phone number."];
        }
    }
    if ((new UserModel())->updateProfile($userId, $fullName, $phone !== "" ? $phone : null, $address !== "" ? $address : null)) {
        $_SESSION["full_name"] = $fullName;
        return ["ok" => true, "message" => "Profile updated."];
    }
    return ["ok" => false, "message" => "Could not update profile."];
}


function handlePasswordChange($userId, $email, $currentPassword, $newPassword, $confirmPassword) {
    require_once __DIR__ . "/../../Model/UserModel.php";
    if (!is_string($currentPassword) || !is_string($newPassword) || !is_string($confirmPassword) || $currentPassword === "" || $newPassword === "") {
        return ["ok" => false, "message" => "All password fields are required."];
    }
    $userModel = new UserModel();
    $user = $userModel->getUserByEmail($email);
    if (!$user || !password_verify($currentPassword, $user["password"])) {
        return ["ok" => false, "message" => "Current password is incorrect."];
    }
    if (strlen($newPassword) < 8 || strlen($newPassword) > 72 || strpos($newPassword, "\0") !== false || !preg_match("/[0-9]/", $newPassword)) {
        return ["ok" => false, "message" => "Password must be 8–72 characters with at least one number."];
    }
    if ($newPassword !== $confirmPassword) {
        return ["ok" => false, "message" => "New passwords do not match."];
    }
    if ($userModel->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT))) {
        return ["ok" => true, "message" => "Password changed."];
    }
    return ["ok" => false, "message" => "Could not change password."];
}
