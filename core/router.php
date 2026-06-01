<?php
require_once __DIR__ . '/../controllers/GameController.php';

$controller = new GameController();
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $controller->home();
        break;
    case 'add':
        $controller->add();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'delete_all':
        $controller->deleteAll();
        break;
    case 'search':
        $controller->search();
        break;
    case 'generate':
        $controller->generate();
        break;
    case 'stats':
        $controller->stats();
        break;
    default:
        $pageTitle = 'Stránka neexistuje';
        require __DIR__ . '/../views/not-found.php';
        break;
}
