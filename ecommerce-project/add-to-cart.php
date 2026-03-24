<?php
session_start();

// Get data from JavaScript
$id = isset($_POST['id']) ? $_POST['id'] : 0;
$name = isset($_POST['name']) ? $_POST['name'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : 0;
$quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 1;

// Validate data
if($id == 0 || empty($name) || $price == 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product data']);
    exit();
}

// Add to cart session
if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'quantity' => $quantity
    ];
} else {
    $_SESSION['cart'][$id]['quantity'] += $quantity;
}

// Calculate total items in cart
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}

// Return response
echo json_encode([
    'success' => true, 
    'cart_count' => $cart_count,
    'message' => 'Product added successfully'
]);
?>