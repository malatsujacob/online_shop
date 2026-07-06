<?php
// db_config.php - Created by Dev1
$host = 'localhost';
$db   = 'online_shop_db'; // The name of your local MySQL database
$user = 'root';           // Default XAMPP username
$pass = '';               // Default XAMPP password is empty
$charset = 'utf8mb4';     // Allows special text characters and emojis

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     // Create the uniform PDO database connection link
     $pdo = new PDO($dsn, $user, $pass, [
         PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
     ]);
} catch (\PDOException $e) {
     // If the connection fails, stop the app and show the error
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>