<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2>Books Catalog</h2>
<table>
    <tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Copies</th><th>Actions</th></tr>
    <?php foreach ($books as $b): ?>
    <tr>
        <td><?= (int)$b['id'] ?></td>
        <td><?= htmlspecialchars($b['title']) ?></td>
        <td><?= htmlspecialchars($b['author']) ?></td>
        <td><?= htmlspecialchars($b['isbn']) ?></td>
        <td><?= (int)$b['copies'] ?></td>
        <td>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="index.php?action=edit&id=<?= (int)$b['id'] ?>">Edit</a> |
                <a href="index.php?action=delete&id=<?= (int)$b['id'] ?>" onclick="return confirm('Delete this book?')">Delete</a>
            <?php else: ?>
                <em>Login to manage</em>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
