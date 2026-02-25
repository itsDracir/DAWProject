<?php
session_start();
require_once 'business.php'; 

$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'login':
        include 'controllers/login_controller.php';
        break;
        
    case 'register':
        include 'controllers/register_controller.php';
        break;
        
    case 'logout':
        session_destroy();
        header("Location: index.php?action=login");
        exit;

    case 'upload':
        include 'views/upload_view.php';
        break;

    case 'upload_file':
        include 'controllers/upload_controller.php';
        break;

    case 'cart':
        include 'controllers/cart_controller.php';
        break;

    case 'cart_action':
        include 'controllers/cart_controller.php';
        break;

    case 'gallery':
        include 'controllers/gallery_controller.php';
        break;

    case 'home':
    default:
        include 'views/home_view.php';
        break;
}


?>