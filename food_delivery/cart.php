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
<html>
<head>
    <title>Giỏ hàng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">
    <h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

    <?php if ($items): ?>
    <form method="post">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>Món</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Tạm tính</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                <tr>
                    <td><strong><?= htmlentities($i['name']) ?></strong></td>
                    <td><?= $i['qty'] ?></td>
                    <td><?= number_format($i['price'], 0) ?>đ</td>
                    <td><?= number_format($i['subtotal'], 0) ?>đ</td>
                    <td>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="remove_id" value="<?= $i['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Xoá</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr class="table-light">
                    <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                    <td colspan="2"><strong><?= number_format($total, 0) ?>đ</strong></td>
                </tr>
            </tbody>
        </table>
        <div class="d-flex justify-content-between mt-4">
            <a href="index.php" class="btn btn-secondary">⬅ Tiếp tục mua</a>
            <div>
                <form method="post" class="d-inline">
                    <button type="submit" name="clear_cart" class="btn btn-outline-danger">🗑 Huỷ giỏ hàng</button>
                </form>
                <a href="checkout.php" class="btn btn-success">✅ Thanh toán</a>
            </div>
        </div>
    </form>
    <?php else: ?>
        <div class="alert alert-warning text-center">🛒 Giỏ hàng của bạn đang trống.</div>
        <a href="index.php" class="btn btn-primary">⬅ Quay lại cửa hàng</a>
    <?php endif; ?>
</body>
</html>
