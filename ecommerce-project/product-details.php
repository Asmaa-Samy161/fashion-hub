<?php
require_once 'config.php';
require_once 'includes/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($result);

if(!$product) {
    header('Location: products.php');
    exit();
}
?>

<div class="container">
    <div class="row">
        <div class="col-md-6">
            <?php 
            $image_path = 'assets/images/' . $product['image'];
            if(file_exists($image_path) && !empty($product['image'])) {
                echo '<img src="' . $image_path . '" class="img-fluid rounded shadow" alt="' . $product['name'] . '">';
            } else {
                 echo '<img src="https://placehold.co/600x700/1a1a2e/white?text=' . urlencode($product['name']) . '" class="img-fluid rounded shadow" alt="' . $product['name'] . '">';
            }
            ?>
        </div>
        <div class="col-md-6">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="products.php">Shop</a></li>
                    <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
                </ol>
            </nav>
            <h2><?php echo $product['name']; ?></h2>
            <p class="h2 text-danger">$<?php echo number_format($product['price'], 2); ?></p>
            <p><?php echo $product['description']; ?></p>
            <p><strong>Stock:</strong> <?php echo $product['stock']; ?> units</p>
            <button onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>)" class="btn btn-pink btn-lg">Add to Cart</button>
            <a href="products.php" class="btn btn-outline-dark btn-lg ms-2">Back to Shop</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>