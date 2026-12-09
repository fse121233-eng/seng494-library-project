<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2>Admin Login</h2>
<?php if (!empty($error)): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST" action="index.php?action=login_post">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
