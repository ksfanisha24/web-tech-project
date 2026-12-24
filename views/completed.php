<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Completed Orders</h2>

<?php if (empty($completedOrders)): ?>
    <p>No completed orders yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Courier</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($completedOrders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['customer']) ?></td>
                    <td><?= htmlspecialchars($order['items']) ?></td>
                    <td>$<?= number_format($order['total'], 2) ?></td>
                    <td><?= htmlspecialchars($order['courier']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>
