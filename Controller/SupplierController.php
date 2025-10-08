<?php
require_once 'Model/Product.php';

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
