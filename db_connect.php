<?php
// db_connect.php
$host = "localhost";
$user = "root";     // Default XAMPP user
$pass = "";         // Default XAMPP password is empty
$dbname = "wake_tours_db";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // Set error mode to exception so we can catch mistakes early
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
