</main>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-tshirt me-2"></i>Fashion Hub</h5>
                <p>Your ultimate destination for trendy and high-quality fashion.</p>
                <div>
                    <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h6>SHOP</h6>
                <ul class="list-unstyled">
                    <li><a href="products.php">New Arrivals</a></li>
                    <li><a href="products.php">Best Sellers</a></li>
                    <li><a href="products.php">Sale</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4">
                <h6>SUPPORT</h6>
                <ul class="list-unstyled">
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Shipping</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6>NEWSLETTER</h6>
                <p>Get 10% off your first order!</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Your email">
                    <button class="btn btn-pink">Subscribe</button>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-center">
            <p>&copy; <?php echo date('Y'); ?> Fashion Hub - All Rights Reserved</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function addToCart(id, name, price) {
    var cleanName = name.replace(/'/g, "\\'").replace(/"/g, '&quot;');
    
    fetch('add-to-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&name=' + encodeURIComponent(cleanName) + '&price=' + price
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if(data.success) {
            var badges = document.querySelectorAll('.cart-badge');
            for(var i = 0; i < badges.length; i++) {
                badges[i].textContent = data.cart_count;
            }
            alert('✓ Product added to cart!');
        }
    })
    .catch(function(error) {
        alert('Error adding product');
    });
}

function updateQuantity(id, qty) {
    if(qty < 1) qty = 1;
    fetch('update-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&quantity=' + qty
    })
    .then(function() {
        location.reload();
    });
}

function removeItem(id) {
    if(confirm('Are you sure you want to remove this item?')) {
        fetch('remove-from-cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + id
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if(data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(function(error) {
            alert('Error removing item');
        });
    }
}
</script>
</body>
</html>