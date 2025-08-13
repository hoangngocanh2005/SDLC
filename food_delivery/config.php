<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
try {
    $pdo = new PDO('mysql:host=localhost;dbname=food_delivery;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection error: ' . $e->getMessage());
}

// Kiểm tra quyền admin
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }
}

// Kiểm tra quyền user
if (!function_exists('isUser')) {
    function isUser() {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'user';
    }
}
?>
