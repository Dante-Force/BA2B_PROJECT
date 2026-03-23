<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Ecommerce Store</title>
    <link rel="stylesheet" href="../CSS/home.css">
</head>
<body>
    <?php session_start(); ?>
    
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
<a href="homepage.php" class="logo"><img src="../ASSETS/logo.png" alt="E-Shop" style="height: 40px; width: auto;"></a>
            <ul class="nav-links">
                <li><a href="homepage.php">Home</a></li>
                <li><a href="#products">Products</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="../CONTOLLER/DashboardController.php">Dashboard</a></li>
                    <li><a href="../CONTOLLER/DashboardController.php" onclick="document.querySelector('#logout-form').submit(); return false;">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="../PAGES/signup.php">Signup</a></li>
                <?php endif; ?>
            </ul>
            <div class="cart-icon" onclick="window.location.href = 'cart.php'">
                🛒 <span class="cart-count" id="cartCount">0</span>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <h1>Welcome to Our Digital Ecommerce Store</h1><span>🧑‍💻</span>
        <p>Discover amazing products at great prices!</p>
        <a href="#products" class="btn">Shop Now</a>
    </section>

    <!-- Products -->
    <section id="products" class="products">
        <h2 class="section-title">Featured Products</h2>
        <?php
            $products = [];
            try {
                require_once 'config/db.php';
                $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 8");
                $stmt->execute();
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Fallback hardcoded if DB not ready
            }
            if (empty($products)) {
                // Hardcoded fallback
                $products = [
                    ['id' => 1, 'name' => 'Smartphone Pro', 'price' => 299, 'image' => '../ASSETS/desk.png'],
                    ['id' => 2, 'name' => 'Gaming Laptop', 'price' => 799, 'image' => '../ASSETS/im.jpg'],
                    // ... add others
                ];
            }
        ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="product" data-id="<?=$product['id']?>" data-name="<?=$product['name']?>" data-price="<?=$product['price']?>">
                <img src="<?=$product['image'] ?? '../ASSETS/desk.png'?>" alt="<?=$product['name']?>">
                <div class="product-info">
                    <h3><?=htmlspecialchars($product['name'])?></h3>
                    <p>$<?=number_format($product['price'], 2)?></p>
                    <button class="add-to-cart" onclick="addToCart(<?=$product['id']?>, '<?=$product['name']?>', <?=$product['price']?>)">Add to Cart</button>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
                <p>No products. Admin add some!</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Cart Modal -->
    <div id="cartModal" class="cart-modal">
        <div class="cart-content">
            <span class="close" onclick="closeCart()">&times;</span>
            <h2>Your Cart</h2>
            <div id="cartItems"></div>
            <div class="total">Total: $<span id="cartTotal">0</span></div>
            <button class="btn" onclick="checkout()">Checkout</button>
        </div>
    </div>

     <!-- footer section------------- -->

      <section class="footer">
          <div class="box-container">

             <div class="box">
                <h3>quick links</h3>
                <a href="home.php"><i class="fas fa-angle-right"></i>home</a>
                <a href="about.php"><i class="fas fa-angle-right"></i>about</a>
                <a href="package.php"><i class="fas fa-angle-right"></i>package</a>
                <a href="book.php"><i class="fas fa-angle-right"></i>book a trip</a>
             </div>

             <div class="box">
                <h3>extra links</h3>
                <a href="#"><i class="fas fa-angle-right"></i>ask questions</a>
                <a href="#"><i class="fas fa-angle-right"></i>about us</a>
                <a href="#"><i class="fas fa-angle-right"></i>privacy policy</a>
                <a href="#"><i class="fas fa-angle-right"></i>terms of use</a>
             </div>

             <div class="box">
                <h3>Contact info</h3>
                <a href="#"><i class="fas fa-phone"></i>+123-456-7890</a>
                <a href="#"><i class="fas fa-phone"></i>+111-222-3333</a>
                <a href="#"><i class="fas fa-envelope"></i>ddtech@gmail.com</a>
                <a href="#"><i class="fas fa-map"></i>mumbai, india - 400104</a>
             </div>

             <div class="box">
                <h3>Follow Us</h3>
                <a href="#"><i class="fas fa-facebook-f"></i>facebook</a>
                <a href="#"><i class="fas fa-twitter"></i>twitter</a>
                <a href="#"><i class="fas fa-instagram"></i>instagram</a>
                <a href="#"><i class="fas fa-linkedin"></i>linkedin</a>
             </div>
          </div>

          
      </section>

    <!-- Footer2 -->
    <footer class="footer2">
        <p>&copy; 2026 | <span>Daniel-D Software Engineers</span>. All rights reserved.</p>
    </footer>

    <script>
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCart(id, name, price) {
            <?php if (!isset($_SESSION['user_id'])): ?>
            window.location.href = 'login.php';
            return;
            <?php endif; ?>
            cart.push({id, name, price});
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            alert(`${name} added to cart!`);
        }

        function updateCartCount() {
            document.getElementById('cartCount').textContent = cart.length;
        }

        function openCart() {
            document.getElementById('cartModal').style.display = 'block';
            displayCart();
        }

        function closeCart() {
            document.getElementById('cartModal').style.display = 'none';
        }

        function displayCart() {
            const cartItems = document.getElementById('cartItems');
            let total = 0;
            cartItems.innerHTML = cart.map(item => {
                total += item.price;
                return `<div class="cart-item">
                    <span>${item.name}</span>
                    <span>$${item.price}</span>
                </div>`;
            }).join('');
            document.getElementById('cartTotal').textContent = total.toFixed(2);
        }

        function checkout() {
            window.location.href = 'cart.php';
        }

        updateCartCount();
        window.onclick = (e) => { if (e.target.classList.contains('cart-modal')) closeCart(); }
    </script>
</body>
</html>
