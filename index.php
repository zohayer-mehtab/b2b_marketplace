<?php


session_start();



require_once 'Controller/PublicController.php';
require_once 'Controller/AuthController.php';
require_once 'Controller/BuyerController.php';

$action = $_GET['action'] ?? null;
if ($action === 'logout') {
    handleLogout();

}

if ($action === 'signup') {
    handleSignup();

}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleLogin();
} else {

    $page = $_GET['page'] ?? 'products';


    switch ($page) {
        case 'products':
            showProductList();
            break;
        case 'order':
            makeOrder();
            break;
        case 'login':
            showLogin();
            break;
        case 'signup':
            showSignup();
            break;
        case 'buyer_dashboard':
            include 'View/Buyer/dashboard.php';
            break;
        case 'supplier_dashboard':
            include 'View/Supplier/dashboard.php';
            break;
        case 'admin_dashboard':
            include 'View/Admin/dashboard.php';
            break;
        default:
            http_response_code(404);
            echo "<h1>404 Not Found</h1>";
            break;
    }
}
