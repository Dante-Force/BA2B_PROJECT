<?php
$servername = "root";
$password = "";
$host = "localhost";
$db_name = "BA2B";

try {
$conn = new PDO("mysql:host=$host;dbname=$db_name", $servername, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>