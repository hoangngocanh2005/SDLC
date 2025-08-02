<?php
require 'config.php';
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$uid = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();
?>
<!doctype html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Đơn hàng của bạn</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="container mt-4">
  <h2 class="mb-4">
    <i></i>Đơn hàng của bạn
  </h2>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
      <i></i>Đặt hàng thành công!
    </div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
      <i></i>Vui lòng chọn đơn hàng và phương thức thanh toán.
    </div>
  <?php endif; ?>

  <form action="payment.php" method="post">
    <?php if (count($orders) === 0): ?>
      <div class="alert alert-warning">
        <i></i>Bạn chưa có đơn hàng nào.
      </div>
    <?php else: ?>
      <?php foreach ($orders as $order): ?>
        <?php
        $isPaid = strpos($order['status'], 'Đã thanh toán') !== false;
        $statusClass = $isPaid ? 'border-success' : 'border-danger';
        $headerClass = $isPaid ? 'bg-success text-white' : 'bg-danger text-white';
        ?>
        <div class="card mb-4 shadow-sm <?= $statusClass ?>">
          <div class="card-header <?= $headerClass ?> d-flex justify-content-between align-items-center">
            <div>
              <i></i><strong>Đơn hàng <?= $order['id'] ?></strong> - Ngày: <?= $order['created_at'] ?>
            </div>
            <?php if (!$isPaid): ?>
              <div>
                <input type="checkbox" name="order_ids[]" value="<?= $order['id'] ?>">
                <span class="text-white"> <i></i>Chọn để đặt hàng</span>
              </div>
            <?php else: ?>
              <span class="badge bg-light text-dark">
                <i></i>Đã đặt hàng
              </span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <?php
            // Chuẩn hóa phương thức thanh toán và gán trạng thái phù hợp
            $method = strtolower(trim($order['payment_method']));
            switch ($method) {
              case 'no pay':
                $displayStatus = 'Đang chờ';
                break;
              case 'bank transfer':
              case 'e-wallets':
                $displayStatus = 'Đã thanh toán';
                break;
              default:
                $displayStatus = 'Không rõ';
            }
            ?>

            <p><strong>Trạng thái:</strong> <?= $displayStatus ?></p>
            <p><strong>Tổng tiền:</strong> <?= number_format($order['total'], 0, ',', '.') ?>đ</p>
            <p><strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>

            <?php
            // Truy vấn các món ăn trong đơn hàng
            $stmt_items = $pdo->prepare("
            SELECT oi.quantity, oi.price, mi.name 
            FROM order_items oi 
            JOIN menu_items mi ON oi.menu_item_id = mi.id 
            WHERE oi.order_id = ?
            ");
            $stmt_items->execute([$order['id']]);
            $items = $stmt_items->fetchAll();
            ?>

            <table class="table table-bordered mt-3">
              <thead class="table-light">
                <tr>
                  <th><i></i>Món ăn</th>
                  <th><i></i>Số lượng</th>
                  <th><i></i>Đơn giá</th>
                  <th><i></i>Thành tiền</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $item): ?>
                  <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                    <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- 👤 Thông tin người nhận -->
      <div class="mb-3">
        <label for="fullname" class="form-label">
          <i></i><strong>Họ và tên người nhận:</strong>
        </label>
        <input type="text" name="fullname" id="fullname" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">
          <i></i><strong>Số điện thoại:</strong>
        </label>
        <input type="text" name="phone" id="phone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="address" class="form-label">
          <i></i><strong>Địa chỉ giao hàng:</strong>
        </label>
        <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
      </div>

      <!-- 💳 Phương thức thanh toán -->
      <div class="mb-3">
        <label for="payment_method" class="form-label">
          <i></i><strong>Chọn phương thức thanh toán:</strong>
        </label>
        <select name="payment_method" id="payment_method" class="form-select" required>
          <option value="">-- Chọn --</option>
          <option value="E-wallet">E-wallets</option>
          <option value="Bank">Bank Transfer</option>
          <option value="None">No pay</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">
        <i></i>Đặt hàng
      </button>
    <?php endif; ?>
  </form>

  <a href="index.php" class="btn btn-secondary mt-4">
    <i></i>Quay lại menu
  </a>
</body>

</html>