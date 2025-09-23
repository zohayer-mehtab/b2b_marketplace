<?php
require_once("db.php");

function getProducts($categoryId = null)
{
    $con = getConnection();
    $sql = "SELECT * FROM product";

    if ($categoryId !== null && $categoryId > 0) {
        $sql .= " WHERE Category_id = " . $categoryId;
    }

    $result = mysqli_query($con, $sql);
    $products = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    return $products;
}

function getCategories()
{
    $con = getConnection();
    $sql = "SELECT * FROM category";
    $result = mysqli_query($con, $sql);
    $categories = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }
    return $categories;
}

