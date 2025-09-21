<?php
require_once 'Model/Product.php';


function showProductList()
{

    $products = getProducts();


    include 'View/Shared/header.php';
    include 'View/Public/product_list.php';
    include 'View/Shared/footer.php';
}

function showLogin()
{
    include 'View/Public/login.php';
}

?>