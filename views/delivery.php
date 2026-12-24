<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Delivery Management</h2>

<?php if (!empty($message)): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Address</th>
            <th>Courier</th>
            <th>Update</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <form method="post" action="index.php?page=delivery">
                    <td>
                        <?= htmlspecialchars($order['id']) ?>
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
                    </td>
                    <td><?= htmlspecialchars($order['customer']) ?></td>
                    <td><input type="text" name="address" value="<?= htmlspecialchars($order['address']) ?>"></td>
                    <td>
                        <select name="courier">
                            <option value="Pathao" <?= $order['courier'] === 'Pathao' ? 'selected' : '' ?>>Pathao</option>
                            <option value="Steadfast" <?= $order['courier'] === 'Steadfast' ? 'selected' : '' ?>>Steadfast</option>
                            <option value="RedX" <?= $order['courier'] === 'RedX' ? 'selected' : '' ?>>RedX</option>
                        </select>
                    </td>
                    <td><button type="submit">Save</button></td>
                </form>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require __DIR__ . '/layout/footer.php'; ?>
