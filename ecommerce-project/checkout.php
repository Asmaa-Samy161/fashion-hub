<?php
require_once 'config.php';
include 'includes/header.php';

if(empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$total = 0;
foreach($_SESSION['cart'] as $item) $total += $item['price'] * $item['quantity'];
?>

<div class="container">
    <h2 class="mb-4">Checkout</h2>
    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Billing Information</h5>
                    <form action="process-order.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>First Name</label><input type="text" name="first_name" class="form-control" required></div>
                            <div class="col-md-6 mb-3"><label>Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                        </div>
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                        <div class="mb-3"><label>Phone</label><input type="tel" name="phone" class="form-control" required></div>
                        <div class="mb-3"><label>Address</label><input type="text" name="address" class="form-control" required></div>
                        <div class="row">
                            <div class="col-md-4 mb-3"><label>City</label><input type="text" name="city" class="form-control" required></div>
                            <div class="col-md-4 mb-3"><label>State</label><input type="text" name="state" class="form-control" required></div>
                            <div class="col-md-4 mb-3"><label>Zip</label><input type="text" name="zip" class="form-control" required></div>
                        </div>
                        <button type="submit" class="btn btn-pink w-100">Place Order - $<?php echo number_format($total, 2); ?></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Order Summary</h5>
                    <?php foreach($_SESSION['cart'] as $item): ?>
                    <div class="d-flex justify-content-between"><span><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?></span><span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span></div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between"><strong>Total</strong><strong class="text-danger">$<?php echo number_format($total, 2); ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>