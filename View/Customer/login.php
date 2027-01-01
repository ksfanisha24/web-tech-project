<?php
require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: " . getRoleHomeUrl($_SESSION["role"] ?? "Customer", "../../"));
    exit;
}

$error = $_SESSION["LoginError"] ?? "";
$email = $_SESSION["LoginEmail"] ?? (isset($_COOKIE["RememberedEmail"]) && is_string($_COOKIE["RememberedEmail"]) ? trim($_COOKIE["RememberedEmail"]) : "");
unset($_SESSION["LoginError"], $_SESSION["LoginEmail"]);

$pageTitle = "Customer Login";
$extraCss = "../../assets/Customer/css/customer.css";
require_once __DIR__ . "/../Shared/Header.php";
?>
<div class="auth-box">
    <h1>Customer Login</h1>
    <p class="auth-subtitle">Sign in to browse clothing, manage your cart, and place orders.</p>

    <?php if ($error !== "") { ?>
        <div class="alert alert-error"><?php echo htmlspecialchars((string) ($error), ENT_QUOTES, "UTF-8"); ?></div>
    <?php } ?>
    <div id="js-form-error" class="js-error"></div>

    <form method="post" action="../../Controller/Shared/loginValidation.php" onsubmit="return validateLoginForm(this);" novalidate>
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
        <input type="hidden" name="role" value="Customer">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars((string) ($email), ENT_QUOTES, "UTF-8"); ?>" maxlength="150" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="72" required>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="RememberEmail" value="yes" style="width:auto;"> Remember my email</label>
        </div>
        <button type="submit" class="btn">Login as Customer</button>
    </form>

    <div class="auth-links">
        Need an account? <a href="../../View/Customer/register.php">Register here</a><br>
        <a href="../../index.php">Back to Home</a>
    </div>
</div>
<?php require_once __DIR__ . "/../Shared/Footer.php"; ?>
