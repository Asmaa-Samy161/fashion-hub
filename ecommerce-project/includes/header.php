<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Hub | Style Your Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; padding-top: 70px; }
        .navbar { background: #1a1a2e; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
        .navbar-brand { font-size: 1.6rem; font-weight: bold; color: #fff !important; }
        .navbar-brand i { color: #f5576c; }
        .nav-link { color: #fff !important; transition: 0.3s; margin: 0 5px; }
        .nav-link:hover { color: #f5576c !important; }
        .cart-badge { background: #f5576c; font-size: 11px; padding: 3px 7px; }
        .hero { background: linear-gradient(135deg, #f5576c, #f093fb); padding: 80px 0; text-align: center; color: #fff; margin-bottom: 50px; }
        .hero h1 { font-size: 3rem; font-weight: bold; margin-bottom: 15px; }
        .hero .btn { border-radius: 50px; padding: 12px 35px; font-weight: bold; }
        .category-card { background: #fff; border-radius: 15px; padding: 25px; text-align: center; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05); cursor: pointer; }
        .category-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .category-card i { font-size: 2.5rem; color: #f5576c; margin-bottom: 12px; }
        .product-card { border: none; border-radius: 12px; overflow: hidden; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05); background: #fff; margin-bottom: 25px; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .product-card img { height: 260px; object-fit: cover; width: 100%; }
        .btn-pink { background: #f5576c; color: #fff; border: none; border-radius: 25px; padding: 8px 20px; transition: 0.3s; }
        .btn-pink:hover { background: #e8455a; transform: scale(1.02); color: #fff; }
        .btn-outline-pink { border: 1px solid #f5576c; color: #f5576c; border-radius: 25px; background: transparent; padding: 8px 20px; }
        .btn-outline-pink:hover { background: #f5576c; color: #fff; }
        .footer { background: #1a1a2e; color: #a0a0a0; margin-top: 60px; padding: 50px 0 20px; }
        .footer h5, .footer h6 { color: #fff; }
        .footer a { color: #a0a0a0; text-decoration: none; transition: 0.3s; }
        .footer a:hover { color: #f5576c; }
        .feature-icon { width: 70px; height: 70px; background: rgba(245,87,108,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; }
        .feature-icon i { font-size: 1.8rem; color: #f5576c; }
        .breadcrumb-item a { color: #f5576c; text-decoration: none; }
        .form-control:focus { border-color: #f5576c; box-shadow: 0 0 0 0.2rem rgba(245,87,108,0.25); }
        @media (max-width: 768px) { .hero h1 { font-size: 2rem; } .hero { padding: 50px 0; } body { padding-top: 60px; } }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-tshirt me-2"></i>Fashion Hub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            </ul>
            <a href="cart.php" class="btn btn-outline-light position-relative ms-3">
                <i class="fas fa-shopping-cart"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-badge">
                    <?php 
                    $count = 0;
                    if(isset($_SESSION['cart'])) {
                        foreach($_SESSION['cart'] as $item) $count += $item['quantity'];
                    }
                    echo $count;
                    ?>
                </span>
            </a>
        </div>
    </div>
</nav>

<main>