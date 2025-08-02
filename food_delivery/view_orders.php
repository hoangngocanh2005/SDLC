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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    <h3 class="mb-4 text-danger">
      <i></i>Danh sách đơn hàng
    </h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light text-center">
          <tr>
            <th><i></i>ID</th>
            <th><i></i>Khách hàng</th>
            <th><i></i>Họ tên</th>
            <th><i></i>Số điện thoại</th>
            <th><i></i>Địa chỉ</th>
            <th><i></i>Tổng tiền</th>
            <th><i></i>Phương thức</th>
            <th><i></i>Trạng thái</th>
            <th><i></i>Ngày đặt</th>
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
              <td class="text-center"><?= htmlentities($order['payment_method'] ?? 'Không rõ') ?></td>
              <td class="text-center">
                <?php
                // DEBUG: Xem giá trị đang nhận thực tế là gì
                echo "<!-- method = '" . $order['payment_method'] . "' -->";

                $method = strtolower(trim($order['payment_method']));
                if ($method === 'no pay') {
                  echo "<span class='text-warning fw-bold'>Đang chờ</span>";
                } elseif ($method === 'bank transfer' || $method === 'e-wallets') {
                  echo "<span class='text-success fw-bold'>Đã thanh toán</span>";
                } else {
                  echo 'Không rõ';
                }
                ?>
              </td>
              <td class="text-center"><?= $order['created_at'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <a href="index.php" class="btn btn-outline-primary btn-back">
      <i></i>Về trang chủ
    </a>
  </div>
</body>
</html>