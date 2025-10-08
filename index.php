<?php

session_start();

require_once 'Controller/PublicController.php';
require_once 'Controller/AuthController.php';
require_once 'Controller/BuyerController.php';
require_once 'Controller/BuyerController.php';
require_once 'Controller/SupplierController.php';


$action = $_GET['action'] ?? null;
if ($action === 'logout') {
    handleLogout();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email']) && isset($_POST['password']) && $action !== 'signup') {
        handleLogin();
    } elseif ($action === 'signup') {
        handleSignup();
    } elseif ($action === 'add_product') {
        handleAddProduct();
    }
} else {

    $page = $_GET['page'] ?? 'products';

    switch ($page) {
        case 'products':
            showProductList();
            break;
        //case 'order':
        ///makeOrder();
        //break;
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
        case 'add_product':
            showAddProductForm();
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
