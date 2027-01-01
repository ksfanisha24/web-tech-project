<?php
$base = $base ?? "";
$pageTitle = $pageTitle ?? "Clothing Brand Management System";
require_once __DIR__ . "/Shared/Header.php";
?>
<section class="hero-banner">
    <h1>Clothing Brand Management System</h1>
    <p>A simple platform to manage clothing products, orders, inventory, and customer shopping.</p>
    <?php if (!empty($_SESSION["user_id"])) { ?>
        <p class="hero-actions">
            <a class="btn btn-green" href="<?php echo htmlspecialchars((string) (getRoleHomeUrl($_SESSION["role"] ?? "Customer", "")), ENT_QUOTES, "UTF-8"); ?>">Go to <?php echo htmlspecialchars((string) ($_SESSION["role"] ?? ""), ENT_QUOTES, "UTF-8"); ?> Dashboard</a>
        </p>
    <?php } ?>
</section>

<section class="portal-grid">
    <div class="portal-slot">
        <img class="portal-avatar" src="assets/common/images/illustrations/mim.png?v=2" alt="Mim - Customer">
        <div class="portal-box">
            <h2>Customer</h2>
            <span class="portal-owner">Mim</span>
            <p>Browse clothing, search by category, manage your cart, place orders, and view order history.</p>
            <div class="portal-actions">
                <a class="btn" href="View/Customer/login.php">Customer Login</a>
                <a class="btn btn-green" href="View/Customer/register.php">Register</a>
            </div>
        </div>
    </div>

    <div class="portal-slot">
        <img class="portal-avatar" src="assets/common/images/illustrations/anisha.png" alt="Anisha - Admin">
        <div class="portal-box">
            <h2>Admin</h2>
            <span class="portal-owner">Anisha</span>
            <p>Manage all users, approve accounts, oversee products, categories, and monitor system statistics.</p>
            <div class="portal-actions">
                <a class="btn" href="View/Admin/login.php">Admin Login</a>
                <a class="btn btn-green" href="View/Admin/register.php">Register</a>
            </div>
        </div>
    </div>

    <div class="portal-slot">
        <img class="portal-avatar" src="assets/common/images/illustrations/urbi.png?v=2" alt="Urbi - Manager">
        <div class="portal-box">
            <h2>Manager</h2>
            <span class="portal-owner">Urbi</span>
            <p>Maintain products and stock quantities, update prices, and review sales reports.</p>
            <div class="portal-actions">
                <a class="btn" href="View/Manager/login.php">Manager Login</a>
                <a class="btn btn-green" href="View/Manager/register.php">Register</a>
            </div>
        </div>
    </div>

    <div class="portal-slot">
        <img class="portal-avatar" src="assets/common/images/illustrations/rafin.png" alt="Rafin - Staff">
        <div class="portal-box">
            <h2>Staff</h2>
            <span class="portal-owner">Rafin</span>
            <p>Process customer orders, add processing notes, update delivery details, and view completed orders.</p>
            <div class="portal-actions">
                <a class="btn" href="View/Staff/login.php">Staff Login</a>
                <a class="btn btn-green" href="View/Staff/register.php">Register</a>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . "/Shared/Footer.php"; ?>
