<?php
require '../config.php';
if (!isAdmin()) {
  header("Location: ../index.php");
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container mt-5">
  <div class="row">
    <div class="col-md-8 mx-auto">
      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          <h2 class="mb-0">
            <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
          </h2>
        </div>
        <div class="card-body">
          <div class="list-group">
            <!-- Liên kết đến trang quản lý người dùng -->
            <a href="manage_users.php" class="list-group-item list-group-item-action">
              <i class="fas fa-users me-2"></i>User Management
            </a>

            <!-- Liên kết đến trang quản lý menu và nhà hàng -->
            <a href="manage_menu.php" class="list-group-item list-group-item-action">
              <i class="fas fa-utensils me-2"></i>Menu & Restaurant Management
            </a>
          </div>

          <!-- Nút quay về trang chính -->
          <div class="mt-3">
            <a href="../index.php" class="btn btn-outline-primary">
              <i class="fas fa-home me-2"></i>Back to Home
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>