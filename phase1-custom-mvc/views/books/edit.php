<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2>Edit Book</h2>
<?php if (!empty($errors)): ?>
    <div class="err"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?action=update&id=<?= (int)$book['id'] ?>">
    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($book['title'] ?? '') ?>">
    <label>Author</label>
    <input type="text" name="author" value="<?= htmlspecialchars($book['author'] ?? '') ?>">
    <label>ISBN</label>
    <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn'] ?? '') ?>">
    <label>Copies</label>
    <input type="number" name="copies" value="<?= htmlspecialchars($book['copies'] ?? '1') ?>">
    <button type="submit">Update Book</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
