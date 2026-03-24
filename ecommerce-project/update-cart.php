<?php
session_start();

// Get data
$id = isset($_POST['id']) ? $_POST['id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Validate quantity
if($quantity < 1) {
    $quantity = 1;
}

// Update cart
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] = $quantity;
    
    // If quantity becomes 0, remove item
    if($quantity <= 0) {
        unset($_SESSION['cart'][$id]);
    }
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Product not found in cart']);
}
?>