<?php
session_start();

require_once __DIR__ . '/controllers/StaffController.php';

$controller = new StaffController();
$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'login':
        $controller->login();
        break;
    case 'register':
        $controller->register();
        break;
    case 'dashboard':
        $controller->dashboard();
        break;
    case 'orders':
        $controller->orders();
        break;
    case 'notes':
        $controller->notes();
        break;
    case 'delivery':
        $controller->delivery();
        break;
    case 'completed':
        $controller->completed();
        break;
    case 'profile':
        $controller->profile();
        break;
    case 'logout':
        $controller->logout();
        break;
    default:
        $controller->login();
        break;
}
