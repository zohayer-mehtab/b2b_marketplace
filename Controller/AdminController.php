<?php
require_once 'Model/User.php';
require_once 'Model/Product.php';

function showUsers()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }
    $users = getUsers();
    include 'View/Admin/dashboard.php';
}

function showAdminProducts()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }
    $products = getAllProducts();
    include 'View/Admin/admin_products.php';
}

function showAdminCategories()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }
    $categories = getCategories();
    include 'View/Admin/admin_categories.php';
}

function handleUpdateProductApprovalStatus()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }

    $product_id = $_POST['product_id'] ?? null;
    $status = $_POST['approval_status'] ?? null;

    if ($product_id && $status) {
        updateProductApprovalStatus($product_id, $status);
        header('Location: index.php?page=admin_products&success=status_updated');
    } else {
        header('Location: index.php?page=admin_products&error=update_failed');
    }
    exit();
}

function handleRemoveUser()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }

    $user_id = $_GET['id'] ?? null;

    if ($user_id && $user_id != $_SESSION['id']) {
        deleteUser($user_id);
        header('Location: index.php?page=admin_dashboard&success=user_removed');
    } else {
        header('Location: index.php?page=admin_dashboard&error=cannot_remove');
    }
    exit();
}

function handleAddCategory()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }

    $category_name = $_POST['category_name'] ?? null;

    if ($category_name) {
        createCategory($category_name);
        header('Location: index.php?page=admin_categories&success=category_added');
    } else {
        header('Location: index.php?page=admin_categories&error=name_required');
    }
    exit();
}


function handleRemoveCategory()
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] != 3) {
        header('Location: index.php?page=login');
        exit();
    }

    $category_id = $_GET['id'] ?? null;

    if ($category_id) {
        deleteCategory($category_id);
    }

    header('Location: index.php?page=admin_categories&success=category_removed');
    exit();
}
