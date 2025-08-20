<?php
session_start();

// Simple routing for a beginner project
$page = $_GET['page'] ?? 'home';

// Include configuration
require_once '../config.php';
require_once '../app/core/Database.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Model.php';

// Basic routing
switch($page) {
    case 'home':
    case 'search':
        require_once '../app/controllers/SearchController.php';
        $controller = new SearchController();
        $controller->index();
        break;
    
    case 'book':
        require_once '../app/controllers/SearchController.php';
        $controller = new SearchController();
        $controller->details();
        break;
    
    case 'favorites':
        require_once '../app/controllers/FavoritesController.php';
        $controller = new FavoritesController();
        $controller->index();
        break;
    
    case 'login':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->login();
        break;
    
    case 'register':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->register();
        break;
    
    case 'profile':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->profile();
        break;
    
    case 'logout':
        require_once '../app/controllers/UserController.php';
        $controller = new UserController();
        $controller->logout();
        break;
    
    default:
        require_once '../app/controllers/SearchController.php';
        $controller = new SearchController();
        $controller->index();
        break;
}
?>
