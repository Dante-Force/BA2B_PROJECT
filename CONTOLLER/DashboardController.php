<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../PAGES/homepage.php");
    exit();
}

// Handle logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'logout') {
    session_destroy();
    header("Location: ../PAGES/homepage.php");
    exit();
}

require_once '../PAGES/config/db.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

// Profile with is_admin (safe)
$user_profile = [];
$is_admin = 0;
try {
    $stmt = $conn->prepare("SELECT username, email, address, is_admin FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $user_profile = $user;
        $is_admin = $user['is_admin'] ?? 0;
    }
} catch (PDOException $e) {
    // Table/column missing - defaults
}

// Admin products/categories (safe)
$products = [];
$categories = [];
if ($is_admin) {
    try {
        $stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN category c ON p.category_id = c.id ORDER BY p.id DESC LIMIT 10");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt = $conn->prepare("SELECT * FROM category ORDER BY name");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Tables missing
    }
    
    // Add product handler
    if (isset($_POST['add_product'])) {
        $name = trim($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $image = trim($_POST['image'] ?? '');
        $category_id = intval($_POST['category_id'] ?? 0);
        
        if ($name && $price > 0) {
            try {
                $stmt = $conn->prepare("INSERT INTO products (name, price, image, category_id) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $price, $image, $category_id]);
            } catch (PDOException $e) {
                // Ignore
            }
        }
    }
}

// Cart stats (safe)
$user_orders = 0;
$total_spent = 0.00;
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as orders, COALESCE(SUM(total_price), 0) as spent FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_orders = $stats['orders'];
    $total_spent = $stats['spent'];
} catch (PDOException $e) {
    // Defaults
}

// Recent carts
$recent_orders = [];
try {
    $stmt = $conn->prepare("SELECT id, product_name, total_price, order_date FROM cart WHERE user_id = ? ORDER BY order_date DESC LIMIT 5");
    $stmt->execute([$user_id]);
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // No table
}

include '../PAGES/Dashboard.php';
?>

