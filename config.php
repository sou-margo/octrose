<?php
$host = "localhost";
$dbname = "pinkmonth";  // <-- Replace this exactly with your real DB name
$username = "root";  // XAMPP default
$password = "";      // XAMPP default (leave empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
