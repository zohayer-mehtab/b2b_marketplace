<?php
require_once("db.php");
require_once("User.php");

function getOrdersByBuyerId($buyer_id)
{
    $con = getConnection();
    $buyer_id = (int) $buyer_id;

    $sql_orders = "SELECT * FROM orders WHERE Buyer_id = {$buyer_id} ORDER BY OrderDate DESC";
    $result_orders = mysqli_query($con, $sql_orders);

    $orders_details = [];
    if ($result_orders) {
        while ($order = mysqli_fetch_assoc($result_orders)) {
            $supplier = getUserById($order['Supplier_id']);
            $order['SupplierName'] = $supplier['Name'] ?? 'Unknown';

            $order_id = (int) $order['ID'];
            $sql_total = "SELECT SUM(Quantity * Price) as TotalAmount FROM order_items WHERE Order_id = {$order_id}";
            $result_total = mysqli_query($con, $sql_total);
            
            $total_amount = 0;
            if ($result_total) {
                $total_row = mysqli_fetch_assoc($result_total);
                $total_amount = $total_row['TotalAmount'] ?? 0;
            }
            $order['TotalAmount'] = $total_amount;

            $orders_details[] = $order;
        }
    }
    return $orders_details;
}

function getOrdersBySupplierId($supplier_id)
{
    $con = getConnection();
    $supplier_id = (int) $supplier_id;
    $sql = "SELECT * FROM orders WHERE Supplier_id = {$supplier_id} ORDER BY OrderDate DESC";
    $result = mysqli_query($con, $sql);
    $orders = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $buyer = getUserById($row['Buyer_id']);
            $row['BuyerName'] = $buyer['Name'] ?? 'Unknown Buyer';

            $order_id = (int)$row['ID'];
            $order_items = getOrderItems($order_id);
            
            $totalAmount = 0;
            foreach ($order_items as $item) {
                $totalAmount += $item['Quantity'] * $item['Price'];
            }
            $row['TotalAmount'] = $totalAmount;
            
            $orders[] = $row;
        }
    }
    return $orders;
}

function getOrderItems($order_id)
{
    $con = getConnection();
    $order_id = (int) $order_id;
    $sql = "SELECT * FROM order_items WHERE Order_id = {$order_id}";
    $result = mysqli_query($con, $sql);
    $items = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $items[] = $row;
        }
    }
    return $items;
}


function createOrder($buyer_id, $supplier_id, $status = 'Pending')
{
    $con = getConnection();
    $buyer_id = (int) $buyer_id;
    $supplier_id = (int) $supplier_id;
    $status = mysqli_real_escape_string($con, $status);

    $sql = "INSERT INTO orders (Buyer_id, Supplier_id, Status) VALUES ({$buyer_id}, {$supplier_id}, '{$status}')";

    if (mysqli_query($con, $sql)) {
        return mysqli_insert_id($con);
    }
    return false;
}

function createOrderItem($order_id, $product_id, $quantity, $price)
{
    $con = getConnection();
    $order_id = (int) $order_id;
    $product_id = (int) $product_id;
    $quantity = (int) $quantity;
    $price = (float) $price;

    $sql = "INSERT INTO order_items (Order_id, Product_id, Quantity, Price) VALUES ({$order_id}, {$product_id}, {$quantity}, {$price})";

    return mysqli_query($con, $sql);
}

function createMessage($order_id, $sender_id, $receiver_id, $message_text)
{
    $con = getConnection();
    $order_id = (int) $order_id;
    $sender_id = (int) $sender_id;
    $receiver_id = (int) $receiver_id;
    $message_text = mysqli_real_escape_string($con, $message_text);

    $sql = "INSERT INTO messages (Order_id, Sender_id, Receiver_id, Message_text) VALUES ({$order_id}, {$sender_id}, {$receiver_id}, '{$message_text}')";

    return mysqli_query($con, $sql);
}

function updateOrderStatus($order_id, $status)
{
    $con = getConnection();
    $order_id = (int) $order_id;
    $status = mysqli_real_escape_string($con, $status);
    $sql = "UPDATE orders SET Status = '{$status}' WHERE ID = {$order_id}";
    return mysqli_query($con, $sql);
}

