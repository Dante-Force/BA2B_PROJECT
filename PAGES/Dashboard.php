<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Shop</title>
    <link rel="stylesheet" href="../CSS/home.css">
    <style>

        .dashboard-container { max-width: 1200px; margin: 0 auto; padding: 10px;margin-top: 100px; }
        .dashboard-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; text-align: center; max-height: 800px; min-height: 200px;}
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2.5rem; font-weight: bold; color: #667eea; }
        .profile-section { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem; }
        .recent-orders { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .orders-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .orders-table th, .orders-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .orders-table th { background: #f8f9fa; }
        .logout-section { text-align: center; margin-top: 2rem; }
        @media (max-width: 768px) { .stats-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <!-- Navbar (same as homepage) -->
    <nav class="navbar">
        <div class="nav-container">
<a href="../PAGES/homepage.php" class="logo"><img src="../ASSETS/logo.png" alt="E-Shop" style="height: 40px; width: auto;"></a>
            <ul class="nav-links">
                <li><a href="../PAGES/homepage.php">Home</a></li>
                <li><a href="../PAGES/homepage.php#products">Products</a></li>
                <li><a href="Dashboard.php">Dashboard</a></li>
            </ul>
            <div class="cart-icon" onclick="openCart()">
                🛒 <span class="cart-count" id="cartCount">0</span>
            </div>
        </div>
        <!-- Hidden logout form for JS trigger from homepage -->
        <form id="logout-form" method="POST" style="display: none;">
            <input type="hidden" name="action" value="logout">
        </form>
    </nav>


    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Welcome back, <?= htmlspecialchars($username) ?>!</h1>
            <p>Manage your account and orders</p>
        </div>

        <!-- Profile Section -->
        <div class="profile-section">
            <h2>Profile Information</h2>
            <?php if (isset($user_profile)): ?>
            <p><strong>Username:</strong> <?= htmlspecialchars($user_profile['username'] ?? $username) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user_profile['email'] ?? 'N/A') ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($user_profile['address'] ?? 'N/A') ?></p>
            <?php else: ?>
            <p>Profile data not available.</p>
            <?php endif; ?>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $user_orders ?></div>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">$<?= number_format($total_spent, 2) ?></div>
                <p>Total Spent</p>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div> <!-- Add more stats later, e.g., pending orders -->
                <p>Pending Orders</p>
            </div>
        </div>

<?php if ($is_admin): ?>
        <div class="admin-section" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
            <h2>Admin - Manage Products</h2>
            <form method="POST">
                <input type="hidden" name="add_product" value="1">
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <input type="text" name="name" placeholder="Product name" required style="padding: 8px;">
                    <input type="number" name="price" placeholder="Price" step="0.01" required style="padding: 8px;">
                    <input type="text" name="image" placeholder="../ASSETS/img.jpg" style="padding: 8px;">
                    <select name="category_id" style="padding: 8px;">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?=$cat['id']?>"><?=$cat['name']?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn">Add Product</button>
                </div>
            </form>
            <h3>Products (<?=count($products)?>)</h3>
            <table class="orders-table">
                <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr><td>#<?=$product['id']?></td><td><?=htmlspecialchars($product['name'])?></td><td>$<?=number_format($product['price'],2)?></td><td><?=$product['category_name']?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

<!-- Recent Orders -->
        <div class="recent-orders">
            <h2>Recent Orders</h2>
            <?php if (!empty($recent_orders)): ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['product_name']) ?></td>
                        <td>$<?= number_format($order['total_price'], 2) ?></td>
                        <td><?= date('Y-m-d', strtotime($order['order_date'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p>No recent orders. <a href="../PAGES/homepage.php#products">Continue Shopping</a></p>
            <?php endif; ?>
        </div>

        <!-- Logout -->
        <div class="logout-section">
            <form method="POST">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn" onclick="return confirm('Are you sure you want to logout?')">Logout</button>
            </form>
        </div>
    </div>

    <!-- Cart Modal (same as homepage for consistency) -->
    <div id="cartModal" class="cart-modal">
        <div class="cart-content">
            <span class="close" onclick="closeCart()">&times;</span>
            <h2>Your Cart</h2>
            <div id="cartItems"></div>
            <div class="total">Total: $<span id="cartTotal">0</span></div>
            <button class="btn" onclick="checkout()">Checkout</button>
        </div>
    </div>

    <script>
        // Cart JS same as homepage
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        function addToCart(id, name, price) { /* ... */ } // Inline from homepage script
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
            window.location.href = '../PAGES/checkout.php';
        }
        updateCartCount();
        window.onclick = (e) => { if (e.target.classList.contains('cart-modal')) closeCart(); }
    </script>

    <!-- Footer same as homepage -->
    <section class="footer">
        <!-- Footer content from homepage -->
        <div class="box-container">
            <!-- ... abbreviated, copy full from homepage if needed ... -->
        </div>
    </section>
    <footer class="footer2">
        <p>&copy; 2026 | <span>Daniel-D Software Engineers</span>. All rights reserved.</p>
    </footer>
</body>
</html>
