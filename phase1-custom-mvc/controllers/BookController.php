<?php
require_once __DIR__ . '/../models/Book.php';

class BookController {
    private Book $bookModel;
    public function __construct() {
        $this->bookModel = new Book();
    }
    private function requireAuth(): void {
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }
    public function index(): void {
        $books = $this->bookModel->all();
        require __DIR__ . '/../views/books/index.php';
    }
    public function create(): void {
        $this->requireAuth();
        $errors = [];
        require __DIR__ . '/../views/books/create.php';
    }
    public function store(): void {
        $this->requireAuth();
        $errors = $this->validate($_POST);
        if ($errors) {
            require __DIR__ . '/../views/books/create.php';
            return;
        }
        $this->bookModel->create($_POST);
        header("Location: index.php?action=index");
        exit;
    }
    public function edit(int $id): void {
        $this->requireAuth();
        $book = $this->bookModel->find($id);
        $errors = [];
        require __DIR__ . '/../views/books/edit.php';
    }
    public function update(int $id): void {
        $this->requireAuth();
        $errors = $this->validate($_POST);
        if ($errors) {
            $book = array_merge(['id' => $id], $_POST);
            require __DIR__ . '/../views/books/edit.php';
            return;
        }
        $this->bookModel->update($id, $_POST);
        header("Location: index.php?action=index");
        exit;
    }
    public function delete(int $id): void {
        $this->requireAuth();
        $this->bookModel->delete($id);
        header("Location: index.php?action=index");
        exit;
    }
    private function validate(array $data): array {
        $errors = [];
        if (trim($data['title'] ?? '') === '') $errors[] = 'Title is required.';
        if (trim($data['author'] ?? '') === '') $errors[] = 'Author is required.';
        if (trim($data['isbn'] ?? '') === '') $errors[] = 'ISBN is required.';
        if (!filter_var($data['copies'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors[] = 'Copies must be a positive integer.';
        }
        return $errors;
    }
}
