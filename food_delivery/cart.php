<?php
require 'config.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Thêm món vào giỏ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['item_id'], $_POST['qty'])) {
        $id = $_POST['item_id'];
        $qty = max(1, intval($_POST['qty']));
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
        header("Location: cart.php");
        exit;
    }

    // Xoá 1 món
    if (isset($_POST['remove_id'])) {
        unset($_SESSION['cart'][$_POST['remove_id']]);
        header("Location: cart.php");
        exit;
    }

    // Huỷ giỏ hàng
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        header("Location: cart.php");
        exit;
    }
}

$items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM menu_items WHERE id IN ($ids)");
    $rows = $stmt->fetchAll();

    foreach ($rows as $r) {
        $qty = $_SESSION['cart'][$r['id']];
        $r['qty'] = $qty;
        $r['subtotal'] = $qty * $r['price'];
        $total += $r['subtotal'];
        $items[] = $r;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container py-5">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart me-2"></i>Your Shopping Cart
    </h2>

    <?php if ($items): ?>
    <form method="post">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                <tr>
                    <td><strong><?= htmlentities($i['name']) ?></strong></td>
                    <td><?= $i['qty'] ?></td>
                    <td><?= number_format($i['price'], 0) ?>₫</td>
                    <td><?= number_format($i['subtotal'], 0) ?>₫</td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="remove_id" value="<?= $i['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i> Remove
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr class="table-light">
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><strong><?= number_format($total, 0) ?>₫</strong></td>
                </tr>
            </tbody>
        </table>
        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Continue Shopping
            </a>
            <div>
                <form method="post" class="d-inline">
                    <button type="submit" name="clear_cart" class="btn btn-outline-danger">
                        <i class="fas fa-times-circle me-1"></i>Clear Cart
                    </button>
                </form>
                <a href="checkout.php" class="btn btn-success">
                    <i class="fas fa-credit-card me-1"></i>Checkout
                </a>
            </div>
        </div>
    </form>
    <?php else: ?>
        <div class="alert alert-warning text-center">
            <i class="fas fa-exclamation-circle me-1"></i>Your cart is currently empty.
        </div>
        <a href="index.php" class="btn btn-primary">
            <i class="fas fa-store me-1"></i>Back to Shop
        </a>
    <?php endif; ?>
</body>
</html>
