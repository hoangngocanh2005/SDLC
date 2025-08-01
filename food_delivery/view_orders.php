<?php  
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đơn hàng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f5f7fa;
    }
    .order-container {
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
    }
    .table th {
      background-color: #e9ecef;
    }
    h3 {
      font-weight: bold;
    }
    .btn-back {
      margin-top: 20px;
    }
  </style>
</head>
<body class="container mt-5">
  <div class="order-container">
    <h3 class="mb-4 text-danger">📦 Danh sách đơn hàng</h3>
    
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light text-center">
          <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Họ tên</th>
            <th>Số điện thoại</th>
            <th>Địa chỉ</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ngày đặt</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td class="text-center"><?= $order['id'] ?></td>
              <td><?= htmlentities($order['username']) ?></td>
              <td><?= htmlentities($order['fullname'] ?? 'Chưa có') ?></td>
              <td><?= htmlentities($order['phone'] ?? 'Chưa có') ?></td>
              <td><?= nl2br(htmlentities($order['address'] ?? 'Chưa có')) ?></td>
              <td class="text-end text-success"><?= number_format($order['total'], 0) ?>₫</td>
              <td class="text-center"><?= htmlentities($order['status']) ?></td>
              <td class="text-center"><?= $order['created_at'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <a href="index.php" class="btn btn-outline-primary btn-back">⬅️ Về trang chủ</a>
  </div>
</body>
</html>