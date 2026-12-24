<?php require __DIR__ . '/layout/header.php'; ?>

<h2>Staff Registration</h2>

<?php if (!empty($message)): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="post" action="index.php?page=register">
    <table>
        <tr>
            <td><label for="name">Full Name</label></td>
            <td><input type="text" id="name" name="name" required></td>
        </tr>
        <tr>
            <td><label for="username">Username</label></td>
            <td><input type="text" id="username" name="username" required></td>
        </tr>
        <tr>
            <td><label for="email">Email</label></td>
            <td><input type="email" id="email" name="email" required></td>
        </tr>
        <tr>
            <td><label for="password">Password</label></td>
            <td><input type="password" id="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Register</button></td>
        </tr>
    </table>
</form>

<p>Already have an account? <a href="index.php?page=login">Back to Login</a></p>

<?php require __DIR__ . '/layout/footer.php'; ?>
