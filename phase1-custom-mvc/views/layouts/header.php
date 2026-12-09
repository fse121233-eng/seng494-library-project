<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library MVC — Phase 1</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 15px; }
        nav { display: flex; justify-content: space-between; background: #1e293b; color: #fff; padding: 12px 18px; border-radius: 6px; margin-bottom: 20px; }
        nav a { color: #38bdf8; text-decoration: none; margin-left: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: left; }
        th { background: #f1f5f9; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; }
        input { display: block; width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; }
        button { padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
<nav>
    <strong>Library System (Custom MVC)</strong>
    <div>
        <a href="index.php?action=index">Books</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="index.php?action=create">+ Add Book</a>
            <a href="index.php?action=logout">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        <?php else: ?>
            <a href="index.php?action=login">Login</a>
        <?php endif; ?>
    </div>
</nav>
