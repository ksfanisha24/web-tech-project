<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Portal - MVC</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <div class="header">
        <h1>Clothing Brand Management System</h1>
        <p>Staff Portal (Basic PHP MVC)</p>
    </div>

    <?php if (!empty($_SESSION['logged_in'])): ?>
        <?php $current = $_GET['page'] ?? 'dashboard'; ?>
        <div class="navbar">
            <a href="index.php?page=dashboard" class="<?= $current === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="index.php?page=orders" class="<?= $current === 'orders' ? 'active' : '' ?>">Orders</a>
            <a href="index.php?page=notes" class="<?= $current === 'notes' ? 'active' : '' ?>">Notes</a>
            <a href="index.php?page=delivery" class="<?= $current === 'delivery' ? 'active' : '' ?>">Delivery</a>
            <a href="index.php?page=completed" class="<?= $current === 'completed' ? 'active' : '' ?>">Completed</a>
            <a href="index.php?page=profile" class="<?= $current === 'profile' ? 'active' : '' ?>">Profile</a>
            <a href="index.php?page=logout">Logout</a>
        </div>
    <?php endif; ?>

    <div class="main">
