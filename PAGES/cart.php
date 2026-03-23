<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart</title>
    <link rel="stylesheet" href="../CSS/home.css">
    <style>
        .cart-page { max-width: 800px; margin: 2rem auto; padding: 2rem; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-bottom: 1px solid #eee; }
        .cart-total { font-size: 1.5rem; font-weight: bold; text-align: right; margin-top: 1rem; }
    </style>
</head>
<body>
    <!-- Navbar from homepage -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="homepage.php" class="logo"><img src="../ASSETS/logo.png" alt="E-Shop" style="height: 40px;"></a>
            <ul class="nav-links"><!-- abbreviated --></ul>
            <div class="cart-icon" onclick="history.back()">🛒</div>
        </div>
    </nav>

    <div class="cart-page">
        <h1>Your Cart</h1>
        <div id="cartItemsList"></div>
        <div class="cart-total" id="cartTotalDisplay">Total: $0.00</div>
        <button class="btn" onclick="checkout()" style="margin-top: 1rem;">Proceed to Checkout</button>
        <button onclick="clearCart()" style="margin-left: 1rem;">Clear Cart</button>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const itemsList = document.getElementById('cartItemsList');
        const totalDisplay = document.getElementById('cartTotalDisplay');
        let total = cart.reduce((sum, item) => sum + item.price, 0);
        itemsList.innerHTML = cart.map((item, index) => `
            <div class="cart-item">
                <span>${item.name}</span>
                <span>$${item.price}</span>
                <button onclick="removeItem(${index})" style="background: #e74c3c; color: white; border: none; padding: 0.5rem;">Remove</button>
            </div>
        `).join('');
        totalDisplay.textContent = `Total: $${total.toFixed(2)}`;
        if (cart.length === 0) itemsList.innerHTML = '<p>Cart is empty. <a href="homepage.php">Continue shopping</a></p>';

        function removeItem(index) {
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            location.reload();
        }
        function clearCart() {
            cart = [];
            localStorage.setItem('cart', JSON.stringify(cart));
            location.reload();
        }
        function checkout() {
            window.location.href = 'checkout.php';
        }
    </script>
</body>
</html>
