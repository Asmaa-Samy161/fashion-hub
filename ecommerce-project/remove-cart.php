<?php
session_start();

// Get product ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Remove from cart
if (isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

// Go back to cart page
header('Location: cart.php');
exit();
?>