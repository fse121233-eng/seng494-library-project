<?php
require_once __DIR__ . '/../config/database.php';

class AuthController {
    public function showLogin(): void {
        $error = null;
        require __DIR__ . '/../views/auth/login.php';
    }
    public function login(): void {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([trim($_POST['username'] ?? '')]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php?action=index");
            exit;
        }
        $error = "Invalid username or password.";
        require __DIR__ . '/../views/auth/login.php';
    }
    public function logout(): void {
        session_destroy();
        header("Location: index.php?action=index");
        exit;
    }
}
