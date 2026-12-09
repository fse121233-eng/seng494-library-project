<?php
require_once __DIR__ . '/../core/Model.php';

class Book extends Model {
    public function all(): array {
        return $this->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
    }
    public function find(int $id): ?array {
        $res = $this->query("SELECT * FROM books WHERE id = ?", [$id])->fetch();
        return $res ?: null;
    }
    public function create(array $data): bool {
        $this->query("INSERT INTO books (title, author, isbn, copies) VALUES (?, ?, ?, ?)", [
            trim($data['title']), trim($data['author']), trim($data['isbn']), (int)$data['copies']
        ]);
        return true;
    }
    public function update(int $id, array $data): bool {
        $this->query("UPDATE books SET title=?, author=?, isbn=?, copies=? WHERE id=?", [
            trim($data['title']), trim($data['author']), trim($data['isbn']), (int)$data['copies'], $id
        ]);
        return true;
    }
    public function delete(int $id): bool {
        $this->query("DELETE FROM books WHERE id = ?", [$id]);
        return true;
    }
}
