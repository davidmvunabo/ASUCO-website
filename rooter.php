<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'index';

switch ($page) {
    case 'index':
        include './index.php';
        break;
    case 'contact':
        include 'contact.php';
        break;
    case 'gesiBlogDetails':
        include 'gesiBlogDetails.php';
        break;
    case 'login':
        include 'login.php';
        break;
    case 'signUp':
        include 'signUp.php';
        break; 
    case '/admin/index':
        include './admin/index.php';
        break;
    case 'modification':
        include './admin/modification.php';
        break;           
    default:
        include 'error404.php'; // Page de gestion des erreurs 404
        break;
}
?>
