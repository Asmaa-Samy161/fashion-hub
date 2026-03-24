<?php
require_once 'config.php';
require_once 'includes/db.php';
include 'includes/header.php';
?>

<div class="container">
    <div class="text-center mb-4">
        <h2>Our Collection</h2>
        <p>Explore our latest fashion arrivals</p>
        <div style="width: 60px; height: 3px; background: #f5576c; margin: 10px auto;"></div>
    </div>
    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        while($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-3">
            <div class="product-card card">
                <?php 
                $image_path = 'assets/images/' . $row['image'];
                if(file_exists($image_path) && !empty($row['image'])) {
                     echo '<img src="' . $image_path . '" class="card-img-top" style="height: 280px; object-fit: cover;" alt="' . $row['name'] . '">';
                } else {
                    echo '<img src="https://placehold.co/400x500/1a1a2e/white?text=' . urlencode($row['name']) . '" class="card-img-top" style="height: 280px; object-fit: cover;" alt="' . $row['name'] . '">';
                }
                ?>
                <div class="card-body text-center">
                    <h6><?php echo $row['name']; ?></h6>
                    <p class="fw-bold text-danger">$<?php echo number_format($row['price'], 2); ?></p>
                    <a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-pink btn-sm">Details</a>
                    <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['price']; ?>)" class="btn btn-pink btn-sm">Add</button>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>