<?php
require_once("db.php");

function getProducts($categoryId = null)
{
    $con = getConnection();
    $sql = "SELECT * FROM product";

    if ($categoryId !== null && $categoryId > 0) {
        $sql .= " WHERE Category_id = " . (int)$categoryId;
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

function createProduct($supplier_id, $category_id, $title, $description, $price, $quantity, $status, $image)
{
    $con = getConnection();
    
    $supplier_id = (int)$supplier_id;
    $category_id = (int)$category_id;
    $price = (float)$price;
    $quantity = (int)$quantity;

    $sql = "INSERT INTO product (Supplier_id, Category_id, Title, Description, Price, Quantity, Status) 
            VALUES ({$supplier_id}, {$category_id}, '{$title}', '{$description}', {$price}, {$quantity}, '{$status}')";

    $result = mysqli_query($con, $sql);

    if (!$result) {
        return false;
    }

    $product_id = mysqli_insert_id($con);
    $image_path = null;

    if (isset($image) && $image['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        $max_size = 2 * 1024 * 1024; 

        if (in_array($image['type'], $allowed_types) && $image['size'] <= $max_size) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir);
            }

            $file_extension = pathinfo($image["name"], PATHINFO_EXTENSION);
            $file_name = "product_" . uniqid() . "." . $file_extension;
            $target_file = $target_dir . $file_name;

            if (move_uploaded_file($image["tmp_name"], $target_file)) {
                $image_path = $target_file;
            }
        }
    }

    if ($image_path) {
        $sql_update = "UPDATE product SET Image_path = '{$image_path}' WHERE ID = {$product_id}";
        if (!mysqli_query($con, $sql_update)) {
            mysqli_query($con, "DELETE FROM product WHERE ID = {$product_id}");
            return false;
        }
    } else {
        mysqli_query($con, "DELETE FROM product WHERE ID = {$product_id}");
        return false;
    }

    return true;
}

