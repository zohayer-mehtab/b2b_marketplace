<?php
require_once 'Model/Product.php';
require_once 'Model/User.php';
function showProductList()
{
    $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
    $products = getProducts($categoryId);
    $categories = getCategories();


    include 'View/Shared/header.php';
    include 'View/Public/product_list.php';
    include 'View/Shared/footer.php';
}

function showProductDetails()
{
    $productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($productId <= 0) {
        exit('Invalid product ID.');
    }

    $product = getProductById($productId);

    if (!$product) {

        exit('Product not found.');
    }

    $supplier = getSupplierByProductId($productId);
    $product['SupplierName'] = $supplier['Name'];


    include 'View/Shared/header.php';
    include 'View/Public/product_details.php';
    include 'View/Shared/footer.php';
}


function showLogin()
{
    include 'View/Public/login.php';
}


function showSignup()
{
    include 'View/Public/signUp.php';
}

?>