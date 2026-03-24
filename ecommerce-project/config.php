<?php
session_start();

define('SITE_NAME', 'Fashion Hub');
define('SITE_URL', 'http://localhost/fashionhub/');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>