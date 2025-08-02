<?php
require_once 'config.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT m.*, r.name AS restaurant
        FROM menu_items m
        JOIN restaurants r ON m.restaurant_id = r.id
        WHERE m.name LIKE :search OR m.category LIKE :search OR r.name LIKE :search
    ");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("
        SELECT m.*, r.name AS restaurant
        FROM menu_items m
        JOIN restaurants r ON m.restaurant_id = r.id
    ");
}

$foods = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($foods) === 0) {
    echo "<p class='text-center'><i class='fas fa-search me-2'></i>Không tìm thấy món nào.</p>";
}

foreach ($foods as $row) {
    echo "<div class='card mb-3'>";
    echo "<div class='row g-0'>";
    echo "<div class='col-md-4'><img src='{$row['image_url']}' class='img-fluid rounded-start' alt='{$row['name']}'></div>";
    echo "<div class='col-md-8'>";
    echo "<div class='card-body'>";
    echo "<h5 class='card-title'><i class='fas fa-utensils me-2'></i>{$row['name']}</h5>";
    echo "<p class='card-text'><i class='fas fa-store me-2'></i>Nhà hàng: {$row['restaurant']}</p>";
    echo "<p class='card-text'><i class='fas fa-coins me-2'></i>Giá: " . number_format($row['price']) . "đ</p>";
    echo "</div></div></div></div>";
}
?>
