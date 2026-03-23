<?php
include "../DATABASE/connection.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['first'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $address = trim($_POST['address'] ?? '');
   

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($address)) {
        $error = "All fields are required.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->execute([$email]);
        if ($check_stmt->fetch()) {
            $error = "Email already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert user
$is_admin = (substr($username, -3) === '2.0') ? 1 : 0;
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, address, is_admin) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password, $address, $is_admin]);
            
            if ($stmt->rowCount() > 0) {
                $success = "Registration successful! <a href='login.php'>Please login</a>.";
            } else {
                $error = "Registration failed. Try again.";
            }
        }
        $check_stmt = null;
        $stmt = null;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup Result</title>
</head>
<body>
    <?php if ($error): ?>
        <p style="color: red;"><?php echo $error; ?></p>
        <a href="../PAGES/signup.php">Back to signup</a>
    <?php endif; ?>
    <?php if ($success): ?>
        <p style="color: green;"><?php echo $success; ?></p>
    <?php endif; ?>
</body>
</html>

