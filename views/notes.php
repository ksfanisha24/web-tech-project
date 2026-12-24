<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Order Notes</h2>

<?php if (!empty($message)): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Current Note</th>
            <th>Edit Note</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['id']) ?></td>
                <td><?= htmlspecialchars($order['customer']) ?></td>
                <td><?= htmlspecialchars($order['note'] ?: 'No note yet') ?></td>
                <td>
                    <form method="post" action="index.php?page=notes">
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
                        <input type="text" name="note" value="<?= htmlspecialchars($order['note']) ?>" placeholder="Add note">
                        <button type="submit">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/layout/footer.php'; ?>
