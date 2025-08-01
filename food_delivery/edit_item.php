<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "❌ ID không hợp lệ!";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    echo "❌ Không tìm thấy món ăn.";
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = floatval($_POST['price']);
    $description = $_POST['description'];
    $img_url = $_POST['img_url'];
    $restaurant_id = intval($_POST['restaurant_id']);

    $stmt = $pdo->prepare("UPDATE menu_items SET name=?, category=?, price=?, description=?, img_url=?, restaurant_id=? WHERE id=?");
    $stmt->execute([$name, $category, $price, $description, $img_url, $restaurant_id, $id]);
    $message = '✅ Cập nhật thành công!';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa món ăn</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
  <h3 class="mb-4 text-primary">✏️ Sửa món ăn</h3>
  <?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
  <?php endif; ?>
  <form method="post" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">Tên món ăn</label>
      <input class="form-control" name="name" value="<?= htmlentities($item['name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Danh mục</label>
      <input class="form-control" name="category" value="<?= htmlentities($item['category']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Giá</label>
      <input type="number" class="form-control" name="price" value="<?= $item['price'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Mô tả</label>
      <textarea class="form-control" name="description"><?= htmlentities($item['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">URL hình ảnh</label>
      <input class="form-control" name="img_url" value="<?= htmlentities($item['img_url']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">ID Nhà hàng</label>
      <input class="form-control" name="restaurant_id" value="<?= $item['restaurant_id'] ?>" required>
    </div>

    <button class="btn btn-primary">💾 Lưu thay đổi</button>
    <a href="index.php" class="btn btn-outline-secondary ms-2">⬅️ Về trang chủ</a>
  </form>
</body>
</html>
