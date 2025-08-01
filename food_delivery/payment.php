<?php 
require 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['order_ids']) && is_array($_POST['order_ids']) &&
        !empty($_POST['payment_method']) &&
        !empty($_POST['fullname']) &&
        !empty($_POST['phone']) &&
        !empty($_POST['address'])
    ) {
        $order_ids = $_POST['order_ids'];
        $payment_method = $_POST['payment_method'];
        $fullname = trim($_POST['fullname']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);

        // Tạo placeholders (?, ?, ...) tương ứng với số lượng order_ids
        $placeholders = implode(',', array_fill(0, count($order_ids), '?'));

        // Tạo truy vấn UPDATE để cập nhật thông tin người nhận và trạng thái
        $sql = "UPDATE orders SET 
                    status = 'Đã thanh toán',
                    payment_method = ?,
                    fullname = ?,
                    phone = ?,
                    address = ?
                WHERE id IN ($placeholders)";
        
        $stmt = $pdo->prepare($sql);
        $params = array_merge([$payment_method, $fullname, $phone, $address], $order_ids);
        $stmt->execute($params);

        header("Location: orders.php?success=1");
        exit;
    } else {
        header("Location: orders.php?error=1");
        exit;
    }
}
?>
