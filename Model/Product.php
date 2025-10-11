<?php
require_once("db.php");

function getProducts()
{
    $con = getConnection();
<<<<<<< Updated upstream
    $sql = "SELECT * FROM product";

    if ($categoryId !== null && $categoryId > 0) {
        $sql .= " WHERE Category_id = " . $categoryId;
    }

    $result = mysqli_query($con, $sql);
    $products = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
=======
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
>>>>>>> Stashed changes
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

<<<<<<< Updated upstream
=======
function createProduct($supplier_id, $category_id, $title, $description, $price, $quantity, $status, $image)
{
    $con = getConnection();
    $supplier_id = (int) $supplier_id;
    $category_id = (int) $category_id;
    $price = (float) $price;
    $quantity = (int) $quantity;
    $title = mysqli_real_escape_string($con, $title);
    $description = mysqli_real_escape_string($con, $description);
    $status = mysqli_real_escape_string($con, $status);
    $sql = "INSERT INTO product (Supplier_id, Category_id, Title, Description, Price, Quantity, Status) 
            VALUES ({$supplier_id}, {$category_id}, '{$title}', '{$description}', {$price}, {$quantity}, '{$status}')";
    $result = mysqli_query($con, $sql);
    if (!$result) {
        return false;
    }
    $product_id = mysqli_insert_id($con);
    $image_path = null;
    if (isset($image) && $image['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($image["name"], PATHINFO_EXTENSION);
        $file_name = "product_" . uniqid($product_id . '_', true) . "." . $file_extension;
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($image["tmp_name"], $target_file)) {
            $image_path = mysqli_real_escape_string($con, $target_file);
            $sql_update = "UPDATE product SET Image_path = '{$image_path}' WHERE ID = {$product_id}";
            mysqli_query($con, $sql_update);
        } else {
            mysqli_query($con, "DELETE FROM product WHERE ID = {$product_id}");
            return false;
        }
    }
    return true;
}

function createCategory($name)
{
    $con = getConnection();
    $name = mysqli_real_escape_string($con, $name);
    $sql = "INSERT INTO category (Name) VALUES ('{$name}')";
    return mysqli_query($con, $sql);
}

function deleteCategory($id)
{
    $con = getConnection();
    $id = (int) $id;
    $sql = "DELETE FROM category WHERE ID = {$id}";
    return mysqli_query($con, $sql);
}

>>>>>>> Stashed changes
