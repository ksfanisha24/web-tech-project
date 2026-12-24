<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Staff Profile</h2>

<?php if (!empty($message)): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="index.php?page=profile">
    <table>
        <tr>
            <td><label for="name">Full Name</label></td>
            <td><input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></td>
        </tr>
        <tr>
            <td><label for="email">Email</label></td>
            <td><input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></td>
        </tr>
        <tr>
            <td><label for="phone">Phone</label></td>
            <td><input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required></td>
        </tr>
        <tr>
            <td>Role</td>
            <td><?= htmlspecialchars($user['role']) ?></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Update Profile</button></td>
        </tr>
    </table>
</form>

<?php require __DIR__ . '/layout/footer.php'; ?>
