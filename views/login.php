<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Staff Login</h2>
<p>Welcome back! Please login to your account.</p>

<?php if (!empty($message)): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="index.php?page=login">
    <table>
        <tr>
            <td><label for="username">Username</label></td>
            <td><input type="text" id="username" name="username" placeholder="Enter username" required></td>
        </tr>
        <tr>
            <td><label for="password">Password</label></td>
            <td><input type="password" id="password" name="password" placeholder="Enter password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Login</button></td>
        </tr>
    </table>
</form>

<p>Don't have an account? <a href="index.php?page=register">Register as New Staff</a></p>

<?php require __DIR__ . '/layout/footer.php'; ?>
