<?php
/**
 * File: View/Customer/profile.php
 * Purpose: Customer profile page matching reference syntax.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Model/UserModel.php";

requireRole(["Customer"]);

$userId = (int) ($_SESSION["user_id"] ?? 0);
$userModel = new UserModel();
$profile = $userModel->getUserById($userId);

$pageTitle = "Customer Profile";
$extraCss = "../../assets/Customer/css/customer.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="page-header">
    <h1>My Profile</h1>
    <p>Update your personal details, shipping address, and account password.</p>
</div>

<div class="card">
    <h2>Personal Information</h2>
    <form method="post" action="../../Controller/Shared/ProfileController.php">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="profile">
        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars((string) ($profile["full_name"]), ENT_QUOTES, "UTF-8"); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?php echo htmlspecialchars((string) ($profile["email"]), ENT_QUOTES, "UTF-8"); ?>" disabled>
            </div>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars((string) ($profile["phone"] ?? ""), ENT_QUOTES, "UTF-8"); ?>">
        </div>
        <div class="form-group">
            <label>Default Shipping Address</label>
            <textarea name="address"><?php echo htmlspecialchars((string) ($profile["address"] ?? ""), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>
        <button type="submit" class="btn btn-green">Save Profile</button>
    </form>
</div>

<div class="card">
    <h2>Change Password</h2>
    <form method="post" action="../../Controller/Shared/ProfileController.php">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="password">
        <div class="form-row">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" maxlength="72" required>
            </div>
            <div class="form-group">
                <label>New Password (min 8 chars + 1 number)</label>
                <input type="password" name="new_password" maxlength="72" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" maxlength="72" required>
            </div>
        </div>
        <button type="submit" class="btn">Update Password</button>
    </form>
</div>

<div class="card">
    <h2>Deactivate Account</h2>
    <p class="text-muted">Deactivating your account will log you out immediately. You can contact an Admin to reactivate it later.</p>
    <form method="post" action="../../Controller/Shared/ProfileController.php" onsubmit="return confirm('Are you sure you want to deactivate your account?');">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="action" value="deactivate">
        <button type="submit" class="btn btn-danger">Deactivate My Account</button>
    </form>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>
