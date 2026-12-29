<?php
/**
 * File: View/Shared/Header.php
 * Purpose: Common reusable HTML header for all four user roles.
 *
 * Optional variables that a calling page can set before including this file:
 * - $pageTitle  (string) Title shown in the browser tab.
 * - $extraCss   (string) Path to a role-specific stylesheet.
 */

require_once dirname(__DIR__2) . '/Controller/Shared/AuthController.php';
require_once dirname(__DIR__2) . '/Controller/Shared/functions.php';

if (!isset($pageTitle)) {
    $pageTitle = 'Clothing Brand Management System';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-widthinitial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="/ClothingBrandManagementSystem/assets/common/css/common.css">
    <?php if (isset($extraCss) && !empty($extraCss)): ?>
        <link rel="stylesheet" href="<?php echo e($extraCss); ?>">
    <?php endif; ?>
</head>
<body>
    <?php require_once __DIR__ . '/Navbar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/Messages.php'; ?>
