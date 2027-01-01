<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";
require_once __DIR__ . "/../../Model/Admin/UserManagementModel.php";

class UserController {
    private $userModel;
    private $allowedRoles = ["Admin", "Manager", "Staff", "Customer"];
    private $allowedStatuses = ["Active", "Inactive", "Pending"];

    public function __construct() {
        $this->userModel = new UserManagementModel();
    }

    public function index($roleFilter = "", $search = "") {
        if ($roleFilter !== "" && !in_array($roleFilter, $this->allowedRoles, true)) { $roleFilter = ""; }
        return $this->userModel->getAllUsers($roleFilter, $search);
    }

    public function getUser($userId) {
        return $this->userModel->getUserById($userId);
    }

    public function handlePost($currentAdminId) {
        postOnly();
        $action = (isset($_POST["action"]) && is_string($_POST["action"]) ? trim($_POST["action"]) : "");

        if ($action === "save") {
            $userId = ((int) ($_POST["user_id"] ?? 0) > 0 ? (int) ($_POST["user_id"] ?? 0) : 0);
            $fullName = (isset($_POST["full_name"]) && is_string($_POST["full_name"]) ? trim($_POST["full_name"]) : "");
            $email = (isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "");
            $phone = (isset($_POST["phone"]) && is_string($_POST["phone"]) ? trim($_POST["phone"]) : "");
            $role = (isset($_POST["role"]) && is_string($_POST["role"]) ? trim($_POST["role"]) : "");
            $status = (isset($_POST["account_status"]) && is_string($_POST["account_status"]) ? trim($_POST["account_status"]) : "");
            $address = (isset($_POST["address"]) && is_string($_POST["address"]) ? trim($_POST["address"]) : "");
            $password = $_POST["password"] ?? "";

            if ($fullName === "" || strlen($fullName) > 100 || !preg_match("/^[\\p{L} '.-]+$/u", $fullName)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Enter a valid full name."];
                header("Location: ../../View/Admin/manage_users.php"); exit;
            }
            if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Enter a valid email address."];
                header("Location: ../../View/Admin/manage_users.php"); exit;
            }
            if ($phone !== "" && !preg_match("/^[0-9+\\-\\s]{7,20}$/", $phone)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Enter a valid phone number."];
                header("Location: ../../View/Admin/manage_users.php"); exit;
            }
            if (!in_array($role, $this->allowedRoles, true) || !in_array($status, $this->allowedStatuses, true)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid role or account status."];
                header("Location: ../../View/Admin/manage_users.php"); exit;
            }
            if ($this->userModel->emailExists($email, $userId)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "That email address is already registered."];
                header("Location: ../../View/Admin/manage_users.php"); exit;
            }

            if ($userId > 0) {
                $ok = $this->userModel->updateUser($userId, $fullName, $email, $phone !== "" ? $phone : null, $role, $status, $address !== "" ? $address : null);
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "User updated successfully." : "Could not update user."];
            } else {
                if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false || !preg_match("/[0-9]/", $password)) {
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Password must be 8–72 characters with at least one number."];
                    header("Location: ../../View/Admin/manage_users.php"); exit;
                }
                $ok = $this->userModel->createUser($fullName, $email, $phone !== "" ? $phone : null, password_hash($password, PASSWORD_DEFAULT), $role, $status, $address !== "" ? $address : null);
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "New user account created successfully." : "Could not create user account."];
            }
            header("Location: ../../View/Admin/manage_users.php"); exit;
        }

        if ($action === "update_status") {
            $userId = ((int) ($_POST["user_id"] ?? 0) > 0 ? (int) ($_POST["user_id"] ?? 0) : 0);
            $status = (isset($_POST["account_status"]) && is_string($_POST["account_status"]) ? trim($_POST["account_status"]) : "");
            if ($userId === 0 || !in_array($status, $this->allowedStatuses, true)) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid status update request."];
            } elseif ($userId === $currentAdminId && $status !== "Active") {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "You cannot deactivate your own active Admin account."];
            } else {
                $ok = $this->userModel->updateStatus($userId, $status);
                $_SESSION["flash_messages"][] = ["type" => $ok ? "success" : "error", "message" => $ok ? "User status updated to " . $status . "." : "Could not update user status."];
            }
            header("Location: ../../View/Admin/" . ((isset($_POST["return_to"]) && is_string($_POST["return_to"]) ? trim($_POST["return_to"]) : "") === "dashboard" ? "dashboard.php" : "manage_users.php")); exit;
        }

        if ($action === "delete") {
            $userId = ((int) ($_POST["user_id"] ?? 0) > 0 ? (int) ($_POST["user_id"] ?? 0) : 0);
            if ($userId === 0) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Invalid user ID."];
            } elseif ($userId === $currentAdminId) {
                $_SESSION["flash_messages"][] = ["type" => "error", "message" => "You cannot delete your own Admin account."];
            } else {
                $res = $this->userModel->deleteUser($userId);
                if ($res === "deleted") {
                    $_SESSION["flash_messages"][] = ["type" => "success", "message" => "User account deleted."];
                } elseif ($res === "deactivated") {
                    $_SESSION["flash_messages"][] = ["type" => "info", "message" => "User has existing orders, so the account was set to Inactive instead."];
                } else {
                    $_SESSION["flash_messages"][] = ["type" => "error", "message" => "Delete failed."];
                }
            }
            header("Location: ../../View/Admin/manage_users.php"); exit;
        }
    }
}
