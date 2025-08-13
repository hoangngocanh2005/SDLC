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
    $message = 'Dish has been added!';
  } else {
    $message = 'Please fill in all required fields correctly.';
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Add New Dish</title>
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
  <h3 class="mb-4 text-success">Add New Dish</h3>

  <?php if ($message): ?>
    <div class="alert <?= str_contains($message, 'added') ? 'alert-success' : 'alert-danger' ?>">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <div class="form-box">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Dish Name</label>
        <input class="form-control" name="name" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Category</label>
        <input class="form-control" name="category" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Price (VND)</label>
        <input type="number" class="form-control" name="price" required min="1000">
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="3"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Image URL</label>
        <input class="form-control" name="img_url">
      </div>

      <div class="mb-3">
        <label class="form-label">Restaurant</label>
        <select class="form-select" name="restaurant_id" required>
          <option value="">-- Select Restaurant --</option>
          <?php foreach ($restaurants as $r): ?>
            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Save Dish</button>
      <a href="index.php" class="btn btn-outline-secondary ms-2">Back to Home</a>
    </form>
  </div>
</body>

</html>
