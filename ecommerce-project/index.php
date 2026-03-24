<?php
require_once 'config.php';
require_once 'includes/db.php';
include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Elevate Your Style</h1>
        <p class="lead">Discover the latest trends in fashion. Quality clothing for every occasion.</p>
        <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
    </div>
</section>

<div class="container">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="category-card">
                <i class="fas fa-male"></i>
                <h5>Men's Fashion</h5>
                <small>125+ Items</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="category-card">
                <i class="fas fa-female"></i>
                <h5>Women's Fashion</h5>
                <small>98+ Items</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="category-card">
                <i class="fas fa-shoe-prints"></i>
                <h5>Footwear</h5>
                <small>45+ Items</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="category-card">
                <i class="fas fa-gem"></i>
                <h5>Accessories</h5>
                <small>60+ Items</small>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2>Our Collection</h2>
        <p>Explore our latest fashion arrivals</p>
        <div style="width: 60px; height: 3px; background: #f5576c; margin: 10px auto;"></div>
    </div>
    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products WHERE featured = 1 LIMIT 4");
        while($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-3">
            <div class="product-card card">
                <img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top" style="height: 280px; object-fit: cover;">
                <div class="card-body text-center">
                    <h6><?php echo $row['name']; ?></h6>
                    <p class="fw-bold text-danger">$<?php echo number_format($row['price'], 2); ?></p>
                    <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['price']; ?>)" class="btn btn-pink btn-sm w-100">Add to Cart</button>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <div class="text-center mt-4">
        <a href="products.php" class="btn btn-outline-dark">View All Products</a>
    </div>
</div>

<div class="container mt-5 py-4">
    <div class="row text-center">
        <div class="col-md-3">
            <div class="feature-icon"><i class="fas fa-truck"></i></div>
            <h6>Free Shipping</h6>
            <small>On orders over $100</small>
        </div>
        <div class="col-md-3">
            <div class="feature-icon"><i class="fas fa-undo-alt"></i></div>
            <h6>30-Day Returns</h6>
            <small>Hassle-free returns</small>
        </div>
        <div class="col-md-3">
            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
            <h6>Secure Payments</h6>
            <small>100% secure checkout</small>
        </div>
        <div class="col-md-3">
            <div class="feature-icon"><i class="fas fa-headset"></i></div>
            <h6>24/7 Support</h6>
            <small>Dedicated service</small>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>