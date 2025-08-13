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
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Your Orders</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="container mt-4">
  <h2 class="mb-4">
    <i></i>Your Orders
  </h2>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
      <i></i>Order placed successfully!
    </div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
      <i></i>Please select at least one order and a payment method.
    </div>
  <?php endif; ?>

  <form action="payment.php" method="post">
    <?php if (count($orders) === 0): ?>
      <div class="alert alert-warning">
        <i></i>You have no orders yet.
      </div>
    <?php else: ?>
      <?php foreach ($orders as $order): ?>
        <?php
        $isPaid = strtolower($order['status']) === 'paid';
        $statusClass = $isPaid ? 'border-success' : 'border-danger';
        $headerClass = $isPaid ? 'bg-success text-white' : 'bg-danger text-white';
        ?>
        <div class="card mb-4 shadow-sm <?= $statusClass ?>">
          <div class="card-header <?= $headerClass ?> d-flex justify-content-between align-items-center">
            <div>
              <strong>Order #<?= $order['id'] ?></strong> - Date: <?= $order['created_at'] ?>
            </div>
            <?php if (!$isPaid): ?>
              <div>
                <input type="checkbox" name="order_ids[]" value="<?= $order['id'] ?>">
                <span class="text-white">Select to place order</span>
              </div>
            <?php else: ?>
              <span class="badge bg-light text-dark">
                Paid
              </span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <p><strong>Total:</strong> <?= number_format($order['total'], 0, ',', '.') ?>₫</p>
            <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>

            <?php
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
                  <th>Item</th>
                  <th>Quantity</th>
                  <th>Unit Price</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $item): ?>
                  <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price'], 0, ',', '.') ?>₫</td>
                    <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>₫</td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endforeach; ?>

      <!-- Recipient Info -->
      <div class="mb-3">
        <label for="fullname" class="form-label"><strong>Full Name:</strong></label>
        <input type="text" name="fullname" id="fullname" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label"><strong>Phone Number:</strong></label>
        <input type="text" name="phone" id="phone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="address" class="form-label"><strong>Delivery Address:</strong></label>
        <textarea name="address" id="address" class="form-control" rows="3" required></textarea>
      </div>

      <!-- Payment Method -->
      <div class="mb-3">
        <label for="payment_method" class="form-label"><strong>Select Payment Method:</strong></label>
        <select name="payment_method" id="payment_method" class="form-select" required>
          <option value="">-- Choose --</option>
          <option value="E-wallet">E-wallets</option>
          <option value="Bank">Bank Transfer</option>
          <option value="None">No pay</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Place Order</button>
    <?php endif; ?>
  </form>

  <a href="index.php" class="btn btn-secondary mt-4">← Back to Menu</a>
</body>

</html>