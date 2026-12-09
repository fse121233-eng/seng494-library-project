<?php
session_start();
require_once __DIR__ . '/../controllers/BookController.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$action = $_GET['action'] ?? 'index';
$id = (int)($_GET['id'] ?? 0);

$bookCtrl = new BookController();
$authCtrl = new AuthController();

match ($action) {
    'login'      => $authCtrl->showLogin(),
    'login_post' => $authCtrl->login(),
    'logout'     => $authCtrl->logout(),
    'create'     => $bookCtrl->create(),
    'store'      => $bookCtrl->store(),
    'edit'       => $bookCtrl->edit($id),
    'update'     => $bookCtrl->update($id),
    'delete'     => $bookCtrl->delete($id),
    default      => $bookCtrl->index(),
};
