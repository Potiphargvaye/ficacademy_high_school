<?php
// db_connection.php
session_start();

$host = 'localhost';
$dbname = 'ficacademy_school'; // Replace with your actual database name
$username = 'root';     // Default XAMPP/Laragon username
$password = 'smith';         // Default XAMPP/Laragon password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>