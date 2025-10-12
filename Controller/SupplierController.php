<?php
require_once 'Model/Product.php';
require_once 'Model/Order.php';

function showSupplierDashboard()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login');
        exit();
    }

    $supplier_id = $_SESSION['id'];
    $products = getProductsBySupplierId($supplier_id);

    include 'View/Supplier/my_products.php';
}

function showSupplierOrders()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login');
        exit();
    }

    $supplier_id = $_SESSION['id'];
    $orders = getOrdersBySupplierId($supplier_id);

    include 'View/Supplier/dashboard.php';
}


function handleUpdateOrderStatus()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login');
        exit();
    }

    $order_id = $_POST['order_id'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($order_id && $status) {
        updateOrderStatus($order_id, $status);

        if ($status === 'Confirmed') {
            $orderItems = getOrderItems($order_id);
            foreach ($orderItems as $item) {
                updateProductQuantity($item['Product_id'], $item['Quantity']);
                $product = getProductById($item['Product_id']);
                if ($product && $product['Quantity'] == 0) {
                    updateProductStatus($item['Product_id'], 'Stockout');
                }
            }
        }
    }

    header('Location: index.php?page=supplier_orders');
    exit();
}


function showAddProductForm()
{
    $categories = getCategories();
    include 'View/Supplier/add_product.php';
}

function handleAddProduct()
{
    if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login&error=unauthorized');
        exit();
    }

    $supplier_id = $_SESSION['id'];
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $status = $_POST['status'] ?? 'Available';
    $image = $_FILES['product_image'] ?? null;


    if (empty($title) || empty($price) || empty($quantity) || empty($category_id) || $image === null) {
        header('Location: index.php?page=add_product&error=empty');
        exit();
    }

    if ($image['error'] !== 0) {
        header('Location: index.php?page=add_product&error=upload_failed');
        exit();
    }

    $isCreated = createProduct($supplier_id, $category_id, $title, $description, $price, $quantity, $status, $image);

    if ($isCreated) {
        header('Location: index.php?page=add_product&success=true');
    } else {
        header('Location: index.php?page=add_product&error=creation_failed');
    }
    exit();
}

function handleRemoveProduct()
{
    if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login');
        exit();
    }

    $product_id = $_GET['id'] ?? null;
    $supplier_id = $_SESSION['id'];

    if ($product_id) {
        $product = getProductById($product_id);
        if ($product && $product['Supplier_id'] == $supplier_id && $product['ApprovalStatus'] == 'Approved') {
            $isDeleted = deleteProduct($product_id, $supplier_id);
            if ($isDeleted) {
                header('Location: index.php?page=supplier_dashboard&success=product_removed');
            } else {
                header('Location: index.php?page=supplier_dashboard&error=delete_failed');
            }
        } else {
            header('Location: index.php?page=supplier_dashboard&error=permission_denied');
        }
    } else {
        header('Location: index.php?page=supplier_dashboard&error=invalid_product');
    }
    exit();
}

function showRestockProducts()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login');
        exit();
    }
    $supplier_id = $_SESSION['id'];
    $all_products = getProductsBySupplierId($supplier_id);

    $products = array_filter($all_products, function ($product) {
        return $product['ApprovalStatus'] == 'Approved';
    });

    include 'View/Supplier/restock_products.php';
}

function handleUpdateProductQuantity()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 2) {
        header('Location: index.php?page=login');
        exit();
    }

    $product_id = $_POST['product_id'] ?? null;
    $quantity = $_POST['quantity'] ?? null;

    if ($product_id !== null && $quantity !== null) {
        $product = getProductById($product_id);
        if ($product && $product['Supplier_id'] == $_SESSION['id'] && $product['ApprovalStatus'] == 'Approved') {
            restockProductQuantity($product_id, $quantity, $_SESSION['id']);
            header('Location: index.php?page=restock_products&success=true');
        } else {
            header('Location: index.php?page=restock_products&error=permission_denied');
        }
    } else {
        header('Location: index.php?page=restock_products&error=invalid_data');
    }
    exit();
}
