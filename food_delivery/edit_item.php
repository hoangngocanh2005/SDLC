<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
  echo "Invalid item ID!";
  exit;
}

// Lấy thông tin món ăn
$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
  echo "Menu item not found.";
  exit;
}

// Lấy danh sách nhà hàng
$restaurants = $pdo->query("SELECT id, name FROM restaurants")->fetchAll();

$message = '';
$error = '';

// Xử lý cập nhật món ăn
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $category = trim($_POST['category']);
  $price = floatval($_POST['price']);
  $description = trim($_POST['description']);
  $img_url = trim($_POST['img_url']);
  $restaurant_id = intval($_POST['restaurant_id']);

  $stmt = $pdo->prepare("UPDATE menu_items SET name=?, category=?, price=?, description=?, img_url=?, restaurant_id=? WHERE id=?");
  if ($stmt->execute([$name, $category, $price, $description, $img_url, $restaurant_id, $id])) {
    $message = 'Item updated successfully!';
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
  } else {
    $error = "Error updating item!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Menu Item</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container mt-5">
  <h3 class="mb-4 text-primary">
    <i></i>Edit Menu Item
  </h3>

  <?php if ($message): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle me-2"></i><?= $message ?>
    </div>
  <?php endif; ?>

  <form method="post" class="bg-white p-4 rounded shadow">
    <div class="mb-3">
      <label class="form-label">
        <i></i>Item Name
      </label>
      <input class="form-control" name="name" value="<?= htmlentities($item['name']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i></i>Category
      </label>
      <input class="form-control" name="category" value="<?= htmlentities($item['category']) ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i></i>Price (VND)
      </label>
      <input type="number" class="form-control" name="price" value="<?= $item['price'] ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i></i>Description
      </label>
      <textarea class="form-control" name="description"><?= htmlentities($item['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i></i>Image URL
      </label>
      <input class="form-control" name="img_url" value="<?= htmlentities($item['img_url']) ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">
        <i></i>Restaurant
      </label>
      <select class="form-select" name="restaurant_id" required>
        <option value="">-- Select restaurant --</option>
        <?php foreach ($restaurants as $res): ?>
          <option value="<?= $res['id'] ?>" <?= ($item['restaurant_id'] == $res['id']) ? 'selected' : '' ?>>
            <?= htmlentities($res['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <button class="btn btn-primary">
      <i></i>Save Changes
    </button>
    <a href="index.php" class="btn btn-outline-secondary ms-2">
      <i></i>Back to Home
    </a>
  </form>
</body>
</html>
