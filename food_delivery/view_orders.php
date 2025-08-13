<?php
require 'config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: index.php");
  exit;
}

// Truy vấn danh sách đơn hàng
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Orders</title>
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
      <i></i>Order List
    </h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light text-center">
          <tr>
            <th><i></i>ID</th>
            <th><i></i>Customer</th>
            <th><i></i>Full Name</th>
            <th><i></i>Phone</th>
            <th><i></i>Address</th>
            <th><i></i>Total</th>
            <th><i></i>Payment Method</th>
            <th><i></i>Status</th>
            <th><i></i>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td class="text-center"><?= $order['id'] ?></td>
              <td><?= htmlentities($order['username']) ?></td>
              <td><?= htmlentities($order['fullname'] ?? 'Not Provided') ?></td>
              <td><?= htmlentities($order['phone'] ?? 'Not Provided') ?></td>
              <td><?= nl2br(htmlentities($order['address'] ?? 'Not Provided')) ?></td>
              <td class="text-end text-success"><?= number_format($order['total'], 0) ?>₫</td>
              <td class="text-center"><?= htmlentities($order['payment_method'] ?? 'Unknown') ?></td>
              <td class="text-center">
                <?php
                // DEBUG: Show raw payment_method value
                echo "<!-- method = '" . $order['payment_method'] . "' -->";

                $method = strtolower(trim($order['payment_method']));
                if ($method === 'no pay') {
                  echo "<span class='text-warning fw-bold'>Pending</span>";
                } elseif ($method === 'bank transfer' || $method === 'e-wallets') {
                  echo "<span class='text-success fw-bold'>Paid</span>";
                } else {
                  echo 'Unknown';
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
      <i></i>Back to Home
    </a>
  </div>
</body>
</html>