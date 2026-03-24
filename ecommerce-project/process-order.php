<?php
require_once 'config.php';
require_once 'includes/db.php';

$name = mysqli_real_escape_string($conn, $_POST['first_name'] . ' ' . $_POST['last_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address'] . ', ' . $_POST['city'] . ', ' . $_POST['state'] . ' ' . $_POST['zip']);

$total = 0;
foreach($_SESSION['cart'] as $item) $total += $item['price'] * $item['quantity'];

mysqli_begin_transaction($conn);

try {
    $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_price) VALUES ('$name', '$email', '$phone', '$address', '$total')";
    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn);
    
    foreach($_SESSION['cart'] as $item) {
        $sql_item = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES ('$order_id', '{$item['id']}', '{$item['name']}', '{$item['quantity']}', '{$item['price']}')";
        mysqli_query($conn, $sql_item);
        
        $update_stock = "UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['id']}";
        mysqli_query($conn, $update_stock);
    }
    
    mysqli_commit($conn);
    $_SESSION['cart'] = [];
    header("Location: order-success.php?order_id=$order_id");
    exit();
    
} catch(Exception $e) {
    mysqli_rollback($conn);
    echo "Error: " . $e->getMessage();
}
?>