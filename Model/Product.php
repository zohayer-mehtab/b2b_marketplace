<?php
require_once("db.php");

function getProducts()
{
    $con = getConnection();
    $sql_products = "SELECT * FROM product";
    $result_products = mysqli_query($con, $sql_products);
    $products_with_details = [];
    if ($result_products) {
        while ($product = mysqli_fetch_assoc($result_products)) {
            $supplier_id = (int) $product['Supplier_id'];
            $sql_supplier = "SELECT Name FROM users WHERE ID = {$supplier_id}";
            $result_supplier = mysqli_query($con, $sql_supplier);
            $supplier_name = 'Unknown Supplier';
            if ($result_supplier && mysqli_num_rows($result_supplier) > 0) {
                $supplier_row = mysqli_fetch_assoc($result_supplier);
                $supplier_name = $supplier_row['Name'];
            }
            $product['SupplierName'] = $supplier_name;
            $products_with_details[] = $product;
        }
    }
    return $products_with_details;
}

function getProductById($product_id)
{
    $con = getConnection();
    $sql = "SELECT * FROM product WHERE ID = " . (int) $product_id;
    $result = mysqli_query($con, $sql);
    if ($result) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function getSupplierByProductId($product_id)
{
    $con = getConnection();
    $product_sql = "SELECT Supplier_id FROM product WHERE ID = " . (int) $product_id;
    $product_result = mysqli_query($con, $product_sql);
    if ($product_result && mysqli_num_rows($product_result) > 0) {
        $product_row = mysqli_fetch_assoc($product_result);
        $supplier_id = $product_row['Supplier_id'];
        $supplier_sql = "SELECT Name FROM users WHERE ID = " . (int) $supplier_id;
        $supplier_result = mysqli_query($con, $supplier_sql);
        if ($supplier_result) {
            return mysqli_fetch_assoc($supplier_result);
        }
    }
    return null;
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

    $supplier_id = (int) $supplier_id;
    $category_id = (int) $category_id;
    $price = (float) $price;
    $quantity = (int) $quantity;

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

