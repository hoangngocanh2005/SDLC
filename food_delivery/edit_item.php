<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
  echo "ID không hợp lệ!";
  exit;
}

// Lấy thông tin món ăn
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
  echo "Không tìm thấy món ăn.";
  exit;
}

// Lấy danh sách nhà hàng
$restaurants = $pdo->query("SELECT id, name FROM restaurants")->fetchAll();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $category = trim($_POST['category']);
  $price = floatval($_POST['price']);
  $description = trim($_POST['description']);
  $img_url = trim($_POST['img_url']);
  $restaurant_id = intval($_POST['restaurant_id']);

  $stmt = $pdo->prepare("UPDATE menu_items SET name=?, category=?, price=?, description=?, img_url=?, restaurant_id=? WHERE id=?");
  if ($stmt->execute([$name, $category, $price, $description, $img_url, $restaurant_id, $id])) {
    $message = 'Cập nhật thành công!';
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
  } else {
    $error = "Lỗi khi cập nhật dữ liệu!";
  }
}
?>


<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Sửa món ăn</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="container mt-5">
  <h3 class="mb-4 text-primary">
    <i class="fas fa-edit me-2"></i>✏️ Sửa món ăn
  </h3>
  <?php if ($message): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle me-2"></i><?= $message ?>
    </div>
  <?php endif; ?>
  <form method="post" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">
        <i class="fas fa-tag me-2"></i>Tên món ăn
      </label>
      <input class="form-control" name="name" value="<?= htmlentities($item['name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i class="fas fa-list me-2"></i>Danh mục
      </label>
      <input class="form-control" name="category" value="<?= htmlentities($item['category']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i class="fas fa-coins me-2"></i>Giá
      </label>
      <input type="number" class="form-control" name="price" value="<?= $item['price'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i class="fas fa-align-left me-2"></i>Mô tả
      </label>
      <textarea class="form-control" name="description"><?= htmlentities($item['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i class="fas fa-image me-2"></i>URL hình ảnh
      </label>
      <input class="form-control" name="img_url" value="<?= htmlentities($item['img_url']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i class="fas fa-store me-2"></i>Nhà hàng
      </label>
      <select class="form-select" name="restaurant_id" required>
        <option value="">-- Chọn nhà hàng --</option>
        <?php foreach ($restaurants as $res): ?>
          <option value="<?= $res['id'] ?>" <?= ($item['restaurant_id'] == $res['id']) ? 'selected' : '' ?>>
            <?= htmlentities($res['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <button class="btn btn-primary">
      <i class="fas fa-save me-2"></i>Lưu thay đổi
    </button>
    <a href="index.php" class="btn btn-outline-secondary ms-2">
      <i class="fas fa-arrow-left me-2"></i>Về trang chủ
    </a>
  </form>
</body>

</html>