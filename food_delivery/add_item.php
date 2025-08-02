<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

$message = '';

// ✅ Lấy danh sách nhà hàng để hiển thị trong dropdown
$restaurants = $pdo->query("SELECT id, name FROM restaurants")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $category = trim($_POST['category']);
  $price = floatval($_POST['price']);
  $description = trim($_POST['description']);
  $img_url = trim($_POST['img_url']);
  $restaurant_id = intval($_POST['restaurant_id']);

  if ($name && $category && $price > 0 && $restaurant_id > 0) {
    $stmt = $pdo->prepare("INSERT INTO menu_items (name, category, price, description, img_url, restaurant_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $description, $img_url, $restaurant_id]);
    $message = 'Món ăn đã được thêm!';
  } else {
    $message = 'Vui lòng điền đầy đủ và đúng thông tin.';
  }
}
?>


<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Thêm món ăn</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .form-box {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
  </style>
</head>

<body class="container mt-5">
  <h3 class="mb-4 text-success">Thêm món ăn mới</h3>

  <?php if ($message): ?>
    <div class="alert <?= str_contains($message, 'đã được thêm') ? 'alert-success' : 'alert-danger' ?>">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <div class="form-box">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Tên món ăn</label>
        <input class="form-control" name="name" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <input class="form-control" name="category" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Giá (VNĐ)</label>
        <input type="number" class="form-control" name="price" required min="1000">
      </div>

      <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea class="form-control" name="description" rows="3"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">URL hình ảnh</label>
        <input class="form-control" name="img_url">
      </div>

      <div class="mb-3">
        <label class="form-label">Nhà hàng</label>
        <select class="form-select" name="restaurant_id" required>
          <option value="">-- Chọn nhà hàng --</option>
          <?php foreach ($restaurants as $r): ?>
            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Lưu món ăn</button>
      <a href="index.php" class="btn btn-outline-secondary ms-2">Về trang chủ</a>
    </form>
  </div>
</body>

</html>
