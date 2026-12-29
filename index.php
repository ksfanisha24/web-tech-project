<?php
/**
 * File: index.php
 * Purpose: Main entry pointsimple switch-case router for the
 * Clothing Brand Management System.
 */

require_once __DIR__ . '/Controller/Shared/AuthController.php';
require_once __DIR__ . '/Controller/Shared/functions.php';

$page = isset($_GET['page']) ? cleanInput($_GET['page']) : 'home';

switch ($page) {
    case 'login':
        redirect('/ClothingBrandManagementSystem/View/Customer/login.php');
        break;

    case 'register':
        redirect('/ClothingBrandManagementSystem/View/Customer/register.php');
        break;

    case 'logout':
        redirect('/ClothingBrandManagementSystem/Controller/Shared/LogoutController.php');
        break;

    case 'dashboard':
        if (isLoggedIn()) {
            redirect(getRoleHomeUrl(getCurrentUserRole()));
        } else {
            redirect('/ClothingBrandManagementSystem/View/Customer/login.php');
        }
        break;

    case 'home':
    default:
        $pageTitle = 'Clothing Brand Management System';
        require_once __DIR__ . '/View/Shared/Header.php';
        ?>
        <section class="welcome-section">
            <h1>Welcome to the Clothing Brand Management System</h1>
            <?php if (isLoggedIn()): ?>
                <p>Hello<?php echo e(getCurrentUserName()); ?>. You are logged in as <strong><?php echo e(getCurrentUserRole()); ?></strong>.</p>
                <p><a class="btn" href="<?php echo e(getRoleHomeUrl(getCurrentUserRole())); ?>">Go to Dashboard</a></p>
            <?php else: ?>
                <p>Please log in or register to continue.</p>
                <p>
                    <a class="btn" href="/ClothingBrandManagementSystem/View/Customer/login.php">Login</a>
                    <a class="btn btn-secondary" href="/ClothingBrandManagementSystem/View/Customer/register.php">Register</a>
                </p>
            <?php endif; ?>
        </section>
        <?php
        require_once __DIR__ . '/View/Shared/Footer.php';
        break;
}
