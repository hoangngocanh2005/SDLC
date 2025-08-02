<?php
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        $_SESSION['user'] = ['id' => $u['id'], 'username' => $u['username'], 'role' => $u['role']];
        header("Location: index.php");
        exit;
    } else {
        $message = "Sai username hoặc password";
    }
}
?>

<!doctype html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-form {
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

  <div class="login-form">
    <h3 class="text-center mb-4">
      <i></i>Đăng nhập
    </h3>

    <?php if ($message): ?>
      <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle me-2"></i><?= $message ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">
          <i></i>Tên đăng nhập
        </label>
        <input class="form-control" name="username" placeholder="Nhập username" required>
      </div>
      <div class="mb-3">
        <label class="form-label">
          <i></i>Mật khẩu
        </label>
        <input type="password" class="form-control" name="password" placeholder="Nhập password" required>
      </div>
      <button class="btn btn-primary w-100">
        <i></i>Đăng nhập
      </button>
    </form>

    <div class="text-center mt-3">
      <p>
        <i></i>Chưa có tài khoản? 
        <a href="register.php">
          <i></i>Đăng ký ngay
        </a>
      </p>
    </div>
  </div>

</body>
</html>
