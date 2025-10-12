<?php
require_once 'Model/Product.php';
require_once 'Model/Order.php';
require_once 'Model/User.php';


function showBuyerDashboard()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 1) {
        header('Location: index.php?page=login');
        exit();
    }
    $orders = getOrdersByBuyerId($_SESSION['id']);

    include 'View/Buyer/dashboard.php';
}

function showOrderRequest()
{
    $quotation_cart = $_SESSION['quotation_cart'] ?? [];
    $products = $quotation_cart['products'] ?? [];
    $supplier_info = null;

    if (!empty($products)) {
        $first_product_id = key($products);
        $supplier_info = getSupplierByProductId($first_product_id);
    }

    include 'View/Buyer/order_request.php';
    include 'View/Shared/footer.php';
}

function handleAddToQuotation()
{

    session_start();


    if (!isset($_SESSION['id']) || $_SESSION['role'] != 1) {
        header('Location: index.php?page=login');
        exit();
    }

    $product_id = $_GET['product_id'] ?? null;
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;

    if (!$product_id || $quantity < 1) {
        header('Location: index.php?page=products');
        exit();
    }

    $product = getProductById($product_id);
    if (!$product) {
        header('Location: index.php?page=products&error=notfound');
        exit();
    }

    $supplier_id = $product['Supplier_id'];

    if (!isset($_SESSION['quotation_cart']) || empty($_SESSION['quotation_cart']['products']) || $_SESSION['quotation_cart']['supplier_id'] != $supplier_id) {
        $_SESSION['quotation_cart'] = [
            'supplier_id' => $supplier_id,
            'products' => []
        ];
    }


    if (isset($_SESSION['quotation_cart']['products'][$product_id])) {
        $_SESSION['quotation_cart']['products'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['quotation_cart']['products'][$product_id] = [
            'ID' => $product['ID'],
            'Title' => $product['Title'],
            'Price' => $product['Price'],
            'quantity' => $quantity
        ];
    }

    header('Location: index.php?page=order_request');
    exit();
}

function handleRemoveFromQuotation()
{
    session_start();
    $product_id = $_GET['product_id'] ?? null;
    if ($product_id && isset($_SESSION['quotation_cart']['products'][$product_id])) {
        unset($_SESSION['quotation_cart']['products'][$product_id]);
    }
    header('Location: index.php?page=order_request');
    exit();
}


function handlePlaceOrder()
{
    session_start();
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 1 || empty($_SESSION['quotation_cart']['products'])) {
        header('Location: index.php?page=login');
        exit();
    }

    $buyer_id = $_SESSION['id'];
    $supplier_id = $_SESSION['quotation_cart']['supplier_id'];
    $message = $_POST['message'] ?? '';
    $quantities = $_POST['quantities'] ?? [];

    if (empty($message)) {
        header('Location: index.php?page=order_request&error=Message is required.');
        exit();
    }

    $order_id = createOrder($buyer_id, $supplier_id);

    if ($order_id) {
        foreach ($_SESSION['quotation_cart']['products'] as $product_id => $product) {
            $quantity = $quantities[$product_id] ?? $product['quantity'];
            if ($quantity > 0) {
                createOrderItem($order_id, $product_id, $quantity, $product['Price']);
            }
        }

        createMessage($order_id, $buyer_id, $supplier_id, $message);

        unset($_SESSION['quotation_cart']);
        header('Location: index.php?page=order_request&success=Quotation request sent successfully!');
    } else {
        header('Location: index.php?page=order_request&error=Failed to place order.');
    }
    exit();
}
