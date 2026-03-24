<?php
require_once 'config.php';
require_once 'includes/db.php';
include 'includes/header.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id"));
?>

<div class="container text-center py-5">
    <i class="fas fa-check-circle text-success fa-5x mb-4"></i>
    <h1>Order Successful!</h1>
    <p class="lead">Thank you for your purchase!</p>
    <p>Order #<?php echo $order_id; ?> confirmed. Total: $<?php echo number_format($order['total_price'], 2); ?></p>
    <a href="products.php" class="btn btn-pink mt-3">Continue Shopping</a>
</div>

<?php include 'includes/footer.php'; ?>