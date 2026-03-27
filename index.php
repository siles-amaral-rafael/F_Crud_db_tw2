<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// sesión segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// rutas base
define('BASE_URL', '/');
define('BASE_PATH', __DIR__);

// parámetros
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// controlador
require_once BASE_PATH . '/controllers/UsuarioController.php';

$controller = new UsuarioController();

// router
switch ($action) {
    case 'index':
        $controller->index();
        break;

    case 'view':
        if ($id) {
            $controller->show($id);
        } else {
            header('Location: ' . BASE_URL);
            exit;
        }
        break;

    case 'create':
        $controller->create();
        break;

    case 'store':
        $controller->store();
        break;

    case 'edit':
        if ($id) {
            $controller->edit($id);
        } else {
            header('Location: ' . BASE_URL);
            exit;
        }
        break;

    case 'update':
        if ($id) {
            $controller->update($id);
        } else {
            header('Location: ' . BASE_URL);
            exit;
        }
        break;

    case 'delete':
        if ($id) {
            $controller->destroy($id);
        } else {
            header('Location: ' . BASE_URL);
            exit;
        }
        break;

    default:
        $controller->index();
        break;
}