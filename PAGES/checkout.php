<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    if ($payment_method) {
        // Here integrate real payment gateway (Stripe/PayPal)
        // For demo: simulate payment success, save orders from cart
        $cart = json_decode($_SESSION['cart'] ?? '[]', true);
        if (!empty($cart)) {
            $user_id = $_SESSION['user_id'];
            $stmt = $conn->prepare("INSERT INTO orders (user_id, product_name, quantity, total_price) VALUES (?, ?, 1, ?)");
            foreach ($cart as $item) {
                $product_name = $item['name'];
                $total_price = $item['price'];
                $stmt->execute([$user_id, $product_name, $total_price]);
            }
            // Clear cart
            unset($_SESSION['cart']);
            $success = 'Payment successful! Orders saved.';
        }
    } else {
        $error = 'Select a payment method.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="../CSS/home.css">
    <style>
        .checkout-container { max-width: 600px; margin: 2rem auto; padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar"><!-- abbreviated --></nav>

    <div class="checkout-container">
        <h2>Checkout</h2>
        <?php if ($error): ?><p style="color: red;"><?= $error ?></p><?php endif; ?>
        <?php if ($success): ?><p style="color: green;"><?= $success ?> <a href="../CONTOLLER/DashboardController.php">View Dashboard</a></p><?php endif; ?>

        <?php if (!$success): ?>
        <div id="cartSummary"><!-- JS populates --></div>
        <form method="POST">
            <label>Payment Method:</label>
            <select name="payment_method" required>
                <option value="">Select</option>
                <option value="card">Credit Card</option>
                <option value="paypal">PayPal</option>
            </select>
            <button type="submit" class="btn">Pay Now</button>
        </form>
        <?php endif; ?>
    </div>

    <script>
        // Load cart from localStorage/session, display total
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        if (cart.length === 0) {
        window.location.href = 'homepage.php';
        }
        const summary = document.getElementById('cartSummary');
        let total = cart.reduce((sum, item) => sum + item.price, 0);
        summary.innerHTML = cart.map(item => `<p>${item.name} - $${item.price}</p>`).join('') + `<strong>Total: $${total.toFixed(2)}</strong>`;
    </script>
</body>
</html>
