<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: " . getRoleHomeUrl($_SESSION["role"] ?? "Customer", "../../"));
    exit;
}

$error = $_SESSION["RegisterError"] ?? "";
$data = $_SESSION["RegisterData"] ?? [];
$fullName = $data["full_name"] ?? "";
$email = $data["email"] ?? "";
$phone = $data["phone"] ?? "";
$address = $data["address"] ?? "";
unset($_SESSION["RegisterError"], $_SESSION["RegisterData"]);

$pageTitle = "Manager Registration";
$extraCss = "../../assets/Manager/css/manager.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="auth-box">
    <h1>Manager Registration</h1>
    <p class="auth-subtitle">Request a Manager account.</p>
    <div class="auth-note">For role security, Manager accounts are created as <strong>Pending</strong> until approved by an Admin.</div>

    <?php if ($error !== "") { ?>
        <div class="alert alert-error"><?php echo htmlspecialchars((string) ($error), ENT_QUOTES, "UTF-8"); ?></div>
    <?php } ?>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Shared/registerValidation.php" onsubmit="return validateRegisterForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="role" value="Manager">
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars((string) ($fullName), ENT_QUOTES, "UTF-8"); ?>" maxlength="100" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars((string) ($email), ENT_QUOTES, "UTF-8"); ?>" maxlength="150" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars((string) ($phone), ENT_QUOTES, "UTF-8"); ?>" placeholder="01XXXXXXXXX">
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars((string) ($address), ENT_QUOTES, "UTF-8"); ?></textarea>
        </div>
        <div class="form-group">
            <label for="password">Password (min 8 chars + 1 number)</label>
            <input type="password" id="password" name="password" maxlength="72" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" maxlength="72" required>
        </div>
        <button type="submit" class="btn">Register Manager</button>
    </form>

    <div class="auth-links">
        Already have an account? <a href="../../View/Manager/login.php">Login here</a>
    </div>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>
