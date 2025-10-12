<?php
require_once("db.php");
require_once("User.php"); 

function getCategoryById($id)
{
    $con = getConnection();
    $id = (int)$id;
    $sql = "SELECT * FROM category WHERE ID = {$id}";
    $result = mysqli_query($con, $sql);
    if ($result) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function getProducts($categoryId = null)
{
    $con = getConnection();
    $sql_products = "SELECT * FROM product WHERE ApprovalStatus = 'Approved'";
    if ($categoryId !== null && $categoryId > 0) {
        $sql_products .= " AND Category_id = " . (int) $categoryId;
    }
    $result_products = mysqli_query($con, $sql_products);
    $products_with_details = [];
    if ($result_products) {
        while ($product = mysqli_fetch_assoc($result_products)) {
            $supplier = getUserById($product['Supplier_id']);
            $product['SupplierName'] = $supplier['Name'] ?? 'Unknown Supplier';
            $products_with_details[] = $product;
        }
    }
    return $products_with_details;
}

function getAllProducts()
{
    $con = getConnection();
    $sql = "SELECT * FROM product ORDER BY ID DESC";
    $result = mysqli_query($con, $sql);
    $products = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $supplier = getUserById($row['Supplier_id']);
            $row['SupplierName'] = $supplier['Name'] ?? 'Unknown Supplier';

            if ($row['Category_id']) {
                $category = getCategoryById($row['Category_id']);
                $row['CategoryName'] = $category['Name'] ?? 'N/A';
            } else {
                $row['CategoryName'] = 'N/A';
            }
            
            $products[] = $row;
        }
    }
    return $products;
}

function getProductsBySupplierId($supplier_id)
{
    $con = getConnection();
    $supplier_id = (int) $supplier_id;
    $sql = "SELECT * FROM product WHERE Supplier_id = {$supplier_id} ORDER BY ID DESC";
    $result = mysqli_query($con, $sql);
    $products = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['Category_id']) {
                $category = getCategoryById($row['Category_id']);
                $row['CategoryName'] = $category['Name'] ?? 'N/A';
            } else {
                $row['CategoryName'] = 'N/A';
            }
            $products[] = $row;
        }
    }
    return $products;
}


function getProductById($product_id)
{
    $con = getConnection();
    $product_id = (int)$product_id;
    $sql = "SELECT * FROM product WHERE ID = {$product_id}";
    $result = mysqli_query($con, $sql);

    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $supplier = getUserById($product['Supplier_id']);
        $product['SupplierName'] = $supplier['Name'] ?? 'Unknown Supplier';
        return $product;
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
        return getUserById($supplier_id);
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

function deleteProduct($product_id, $supplier_id)
{
    $con = getConnection();
    $product_id = (int) $product_id;
    $supplier_id = (int) $supplier_id;

    $sql_check = "SELECT COUNT(*) as count FROM order_items WHERE Product_id = {$product_id}";
    $check_result = mysqli_query($con, $sql_check);
    $row = mysqli_fetch_assoc($check_result);
    if ($row['count'] > 0) {
        return false;
    }

    $sql_select = "SELECT Image_path FROM product WHERE ID = {$product_id} AND Supplier_id = {$supplier_id}";
    $result = mysqli_query($con, $sql_select);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
        if (!empty($product['Image_path']) && file_exists($product['Image_path'])) {
            unlink($product['Image_path']);
        }

        $sql_delete = "DELETE FROM product WHERE ID = {$product_id} AND Supplier_id = {$supplier_id}";
        return mysqli_query($con, $sql_delete);
    }

    return false;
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

function updateProductQuantity($product_id, $quantity_to_subtract)
{
    $con = getConnection();
    $product_id = (int) $product_id;
    $quantity_to_subtract = (int) $quantity_to_subtract;
    $sql = "UPDATE product SET Quantity = Quantity - {$quantity_to_subtract} WHERE ID = {$product_id} AND Quantity >= {$quantity_to_subtract}";
    return mysqli_query($con, $sql);
}

function restockProductQuantity($product_id, $new_quantity, $supplier_id)
{
    $con = getConnection();
    $product_id = (int) $product_id;
    $new_quantity = (int) $new_quantity;
    $supplier_id = (int) $supplier_id;

    $status = ($new_quantity > 0) ? 'Available' : 'Stockout';

    $sql = "UPDATE product SET Quantity = {$new_quantity}, Status = '{$status}' WHERE ID = {$product_id} AND Supplier_id = {$supplier_id}";
    return mysqli_query($con, $sql);
}


function updateProductStatus($product_id, $status)
{
    $con = getConnection();
    $product_id = (int) $product_id;
    $status = mysqli_real_escape_string($con, $status);
    $sql = "UPDATE product SET Status = '{$status}' WHERE ID = {$product_id}";
    return mysqli_query($con, $sql);
}

function updateProductApprovalStatus($product_id, $status)
{
    $con = getConnection();
    $product_id = (int) $product_id;
    $status = mysqli_real_escape_string($con, $status);
    if (!in_array($status, ['In review', 'Approved', 'Declined'])) {
        return false;
    }
    $sql = "UPDATE product SET ApprovalStatus = '{$status}' WHERE ID = {$product_id}";
    return mysqli_query($con, $sql);
}

