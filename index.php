<?php

require_once 'Controller/PublicController.php';
<<<<<<< Updated upstream


$request = $_GET['page'] ?? '';



switch ($request) {
    case '':
    case 'products':
        showProductList();
        break;
    case 'login':
        showLogin();
        break;
    default:
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        break;
}

?>
=======
require_once 'Controller/AuthController.php';
require_once 'Controller/BuyerController.php';
require_once 'Controller/SupplierController.php';
require_once 'Controller/ProfileController.php';
require_once 'Controller/AdminController.php';


$action = $_GET['action'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email']) && isset($_POST['password']) && !isset($_POST['name'])) {
        handleLogin();
    } elseif ($action === 'signup') {
        handleSignup();
    } elseif ($action === 'add_product') {
        handleAddProduct();
    } elseif ($action === 'add_to_quotation') {
        handleAddToQuotation();
    } elseif ($action === 'place_order') {
        handlePlaceOrder();
    } elseif ($action === 'update_profile') {
        handleUpdateProfile();
    } elseif ($action === 'add_category') {
        handleAddCategory();
    }
} else {

    if ($action) {
        switch ($action) {
            case 'logout':
                handleLogout();
                break;
            case 'remove_from_quotation':
                handleRemoveFromQuotation();
                break;
            case 'remove_user':
                handleRemoveUser();
                break;
            case 'remove_category':
                handleRemoveCategory();
                break;
        }
    }

    $page = $_GET['page'] ?? 'products';

    switch ($page) {
        case 'products':
            showProductList();
            break;
        case 'product_details':
            showProductDetails();
            break;
        case 'order_request':
            showOrderRequest();
            break;
        case 'login':
            showLogin();
            break;
        case 'signup':
            showSignup();
            break;
        case 'buyer_dashboard':
            showBuyerDashboard();
            break;
        case 'profile':
            showProfile();
            break;
        case 'supplier_dashboard':
            include 'View/Supplier/dashboard.php';
            break;
        case 'add_product':
            showAddProductForm();
            break;
        case 'admin_dashboard':
            showUsers();
            break;
        case 'admin_products':
            showAdminProducts();
            break;
        case 'admin_categories':
            showAdminCategories();
            break;
        default:
            http_response_code(404);
            echo "<h1>404 Not Found</h1>";
            break;
    }
}

>>>>>>> Stashed changes
