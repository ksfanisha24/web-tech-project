<?php
/**
 * File: View/Shared/Navbar.php
 * Purpose: Simple role-aware navigation bar using plain relative paths.
 */

require_once __DIR__ . "/../../Controller/Shared/AuthController.php";
require_once __DIR__ . "/../../Controller/Shared/functions.php";

$base = $base ?? "../../";
?>
<header class="site-header">
    <div class="header-container">
        <div class="brand-name">
            <a href="<?php echo $base; ?>index.php">
                <img class="site-logo" src="<?php echo $base; ?>assets/common/images/logo/logo.png" alt="Logo">
                <span>Clothing Brand Management System</span>
            </a>
        </div>

        <nav class="main-nav">
            <a href="<?php echo $base; ?>index.php">Home</a>

            <?php if (!empty($_SESSION["user_id"])) { ?>
                <?php $currentRole = $_SESSION["role"] ?? ""; ?>

                <?php if ($currentRole === "Admin") { ?>
                    <a href="<?php echo $base; ?>View/Admin/dashboard.php">Dashboard</a>
                    <a href="<?php echo $base; ?>View/Admin/manage_users.php">Users</a>
                    <a href="<?php echo $base; ?>View/Admin/manage_products.php">Products</a>
                    <a href="<?php echo $base; ?>View/Admin/manage_categories.php">Categories</a>
                    <a href="<?php echo $base; ?>View/Admin/profile.php">Profile</a>
                <?php } elseif ($currentRole === "Manager") { ?>
                    <a href="<?php echo $base; ?>View/Manager/dashboard.php">Dashboard</a>
                    <a href="<?php echo $base; ?>View/Manager/inventory.php">Inventory</a>
                    <a href="<?php echo $base; ?>View/Manager/sales_report.php">Sales Report</a>
                    <a href="<?php echo $base; ?>View/Manager/profile.php">Profile</a>
                <?php } elseif ($currentRole === "Staff") { ?>
                    <a href="<?php echo $base; ?>View/Staff/dashboard.php">Dashboard</a>
                    <a href="<?php echo $base; ?>View/Staff/orders.php">Orders</a>
                    <a href="<?php echo $base; ?>View/Staff/processing_notes.php">Notes</a>
                    <a href="<?php echo $base; ?>View/Staff/delivery.php">Delivery</a>
                    <a href="<?php echo $base; ?>View/Staff/completed_orders.php">Completed</a>
                    <a href="<?php echo $base; ?>View/Staff/profile.php">Profile</a>
                <?php } elseif ($currentRole === "Customer") { ?>
                    <a href="<?php echo $base; ?>View/Customer/home.php">Shop</a>
                    <a href="<?php echo $base; ?>View/Customer/products.php">Products</a>
                    <a href="<?php echo $base; ?>View/Customer/cart.php">Cart</a>
                    <a href="<?php echo $base; ?>View/Customer/order_history.php">My Orders</a>
                    <a href="<?php echo $base; ?>View/Customer/profile.php">Profile</a>
                <?php } ?>

                <span class="user-info">
                    <?php echo htmlspecialchars((string) ($_SESSION["full_name"] ?? ""), ENT_QUOTES, "UTF-8"); ?> (<?php echo htmlspecialchars((string) ($currentRole), ENT_QUOTES, "UTF-8"); ?>)
                </span>
                <form class="inline-form" action="<?php echo $base; ?>Controller/Shared/LogoutController.php" method="post">
                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars((string) ($_SESSION["CsrfToken"]), ENT_QUOTES, "UTF-8"); ?>">
                    <button type="submit" class="nav-logout-btn">Logout</button>
                </form>
            <?php } else { ?>
                <a href="<?php echo $base; ?>View/Customer/login.php">Customer</a>
                <a href="<?php echo $base; ?>View/Admin/login.php">Admin</a>
                <a href="<?php echo $base; ?>View/Manager/login.php">Manager</a>
                <a href="<?php echo $base; ?>View/Staff/login.php">Staff</a>
            <?php } ?>
        </nav>
    </div>
</header>
