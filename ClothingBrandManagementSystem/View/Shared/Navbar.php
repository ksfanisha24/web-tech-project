<?php
/**
 * File: View/Shared/Navbar.php
 * Purpose: Shared role-aware navigation bar for all four user rolesguests.
 */

require_once dirname(__DIR__2) . '/Controller/Shared/AuthController.php';
require_once dirname(__DIR__2) . '/Controller/Shared/functions.php';
?>
<header class="site-header">
    <div class="header-container">
        <div class="brand-name">
            <a href="/ClothingBrandManagementSystem/index.php">Clothing Brand Management System</a>
        </div>

        <nav class="main-nav">
            <a href="/ClothingBrandManagementSystem/index.php">Home</a>

            <?php if (isLoggedIn()): ?>
                <?php $currentRole = getCurrentUserRole(); ?>

                <?php if ($currentRole === 'Admin'): ?>
                    <a href="/ClothingBrandManagementSystem/View/Admin/dashboard.php">Dashboard</a>
                    <a href="/ClothingBrandManagementSystem/View/Admin/manage_users.php">Users</a>
                    <a href="/ClothingBrandManagementSystem/View/Admin/manage_products.php">Products</a>
                    <a href="/ClothingBrandManagementSystem/View/Admin/manage_categories.php">Categories</a>
                <?php elseif ($currentRole === 'Manager'): ?>
                    <a href="/ClothingBrandManagementSystem/View/Manager/dashboard.php">Dashboard</a>
                    <a href="/ClothingBrandManagementSystem/View/Manager/inventory.php">Inventory</a>
                    <a href="/ClothingBrandManagementSystem/View/Manager/sales_report.php">Sales Report</a>
                <?php elseif ($currentRole === 'Staff'): ?>
                    <a href="/ClothingBrandManagementSystem/View/Staff/dashboard.php">Dashboard</a>
                    <a href="/ClothingBrandManagementSystem/View/Staff/orders.php">Orders</a>
                    <a href="/ClothingBrandManagementSystem/View/Staff/delivery.php">Delivery</a>
                <?php elseif ($currentRole === 'Customer'): ?>
                    <a href="/ClothingBrandManagementSystem/View/Customer/home.php">Shop</a>
                    <a href="/ClothingBrandManagementSystem/View/Customer/products.php">Products</a>
                    <a href="/ClothingBrandManagementSystem/View/Customer/cart.php">Cart</a>
                    <a href="/ClothingBrandManagementSystem/View/Customer/order_history.php">My Orders</a>
                <?php endif; ?>

                <span class="user-info">
                    <?php echo e(getCurrentUserName()); ?> (<?php echo e($currentRole); ?>)
                </span>
                <a href="/ClothingBrandManagementSystem/Controller/Shared/LogoutController.php">Logout</a>
            <?php else: ?>
                <a href="/ClothingBrandManagementSystem/View/Customer/login.php">Login</a>
                <a href="/ClothingBrandManagementSystem/View/Customer/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
