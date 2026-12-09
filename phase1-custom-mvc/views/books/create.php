<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2>Add New Book</h2>
<?php if (!empty($errors)): ?>
    <div class="err"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?action=store">
    <label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
    <label>Author</label>
    <input type="text" name="author" value="<?= htmlspecialchars($_POST['author'] ?? '') ?>">
    <label>ISBN</label>
    <input type="text" name="isbn" value="<?= htmlspecialchars($_POST['isbn'] ?? '') ?>">
    <label>Copies</label>
    <input type="number" name="copies" value="<?= htmlspecialchars($_POST['copies'] ?? '1') ?>">
    <button type="submit">Save Book</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
