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

function showLogin()
{
    include 'View/Public/login.php';
}


function showSignup()
{
    include 'View/Public/signUp.php';
}

?>