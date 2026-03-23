<?php
$password = $_POST['password'];

// Fetch the stored hash from DB for this user
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Compare entered password against the stored hash
if (password_verify($password, $user['password'])) {
    echo "Login successful!";
} else {
    echo "Invalid credentials.";
}
?>