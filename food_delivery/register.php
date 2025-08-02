<?php
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $r = $_POST['role']; // lấy role

    $stmt = $pdo->prepare("INSERT INTO users(username, password, role) VALUES(?, ?, ?)");
    try {
        $stmt->execute([$u, $p, $r]);
        $message = "Đăng ký thành công! <a href='login.php'>Đăng nhập</a>";
    } catch (PDOException $e) {
        $message = "Username đã tồn tại";
    }
}
?>

<!doctype html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .register-form {
      width: 100%;
      max-width: 400px;
      padding: 30px;
      border-radius: 12px;
      background: white;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="register-form">
  <h3 class="text-center mb-4">Đăng ký tài khoản</h3>

  <?php if ($message): ?>
    <div class="alert alert-info">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Tên đăng nhập</label>
      <input class="form-control" name="username" placeholder="Nhập username" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Mật khẩu</label>
      <input type="password" class="form-control" name="password" placeholder="Nhập password" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Chọn vai trò</label>
      <select class="form-select" name="role" required>
        <option value="user" selected>Người dùng</option>
        <option value="admin">Quản trị viên</option>
      </select>
    </div>
    <button class="btn btn-success w-100">Đăng ký</button>
  </form>

  <div class="text-center mt-3">
    <p>Đã có tài khoản? 
      <a href="login.php">Đăng nhập</a>
    </p>
  </div>
</div>

</body>
</html>
