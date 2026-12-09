<?php
function getPDO(): PDO {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=library_mvc;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
