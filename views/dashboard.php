<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Staff Dashboard</h2>
<p>Welcome, <strong><?= htmlspecialchars($user['name']) ?></strong>!</p>

<div class="cards">
    <div class="card">
        <h3>Pending Orders</h3>
        <div class="count"><?= $counts['Pending'] ?></div>
        <a href="index.php?page=orders">View Orders</a>
    </div>
    <div class="card">
        <h3>Processing Orders</h3>
        <div class="count"><?= $counts['Processing'] ?></div>
        <a href="index.php?page=orders">View Orders</a>
    </div>
    <div class="card">
        <h3>Delivered Orders</h3>
        <div class="count"><?= $counts['Delivered'] ?></div>
        <a href="index.php?page=completed">View Completed</a>
    </div>
</div>

<?php require __DIR__ . '/layout/footer.php'; ?>
