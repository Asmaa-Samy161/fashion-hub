<?php
require_once 'config.php';
include 'includes/header.php';
?>

<div class="container">
    <h2 class="mb-4">Shopping Cart</h2>
    
    <?php if(empty($_SESSION['cart'])): ?>
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-shopping-bag fa-4x mb-3" style="color: #f5576c;"></i>
            <h4>Your cart is empty</h4>
            <a href="products.php" class="btn btn-pink mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total = 0;
                                    foreach($_SESSION['cart'] as $item): 
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $total += $subtotal;
                                    ?>
                                    <tr>
                                        <td><h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6></td>
                                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                                        <td><input type="number" value="<?php echo $item['quantity']; ?>" min="1" onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)" class="form-control" style="width: 70px;"></td>
                                        <td class="fw-bold">$<?php echo number_format($subtotal, 2); ?></td>
                                        <td>
                                            <a href="remove-cart.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this item?')"><i class="fas fa-trash-alt"></i> Remove</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-3"><a href="products.php" class="btn btn-outline-dark">Continue Shopping</a></div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Order Summary</h5>
                        <div class="d-flex justify-content-between"><span>Subtotal</span><span>$<?php echo number_format($total, 2); ?></span></div>
                        <div class="d-flex justify-content-between"><span>Shipping</span><span class="text-success">Free</span></div>
                        <hr>
                        <div class="d-flex justify-content-between"><h5>Total</h5><h5 class="text-danger">$<?php echo number_format($total, 2); ?></h5></div>
                        <a href="checkout.php" class="btn btn-pink w-100 mt-3">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>