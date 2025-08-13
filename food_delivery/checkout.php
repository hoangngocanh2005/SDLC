<?php
require 'config.php';
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
if(empty($_SESSION['cart'])) { header("Location: index.php"); exit; }

$pdo->beginTransaction();
try {
    $total = 0;
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM menu_items WHERE id IN ($ids)");
    $items = $stmt->fetchAll();
    foreach($items as $i) $total += $i['price'] * $_SESSION['cart'][$i['id']];
    $status = 'Paid';
    $stmt = $pdo->prepare("INSERT INTO orders(user_id,total) VALUES(?,?)");
    $stmt->execute([$_SESSION['user']['id'],$total]);
    $order_id = $pdo->lastInsertId();
    $stmt_item = $pdo->prepare("INSERT INTO order_items(order_id,menu_item_id,quantity,price) VALUES(?,?,?,?)");
    foreach($items as $i){
        $qty = $_SESSION['cart'][$i['id']];
        $stmt_item->execute([$order_id,$i['id'],$qty,$i['price']]);
    }
    $pdo->commit();
    unset($_SESSION['cart']);
    header("Location: orders.php"); exit;
} catch (Exception $e){
    $pdo->rollBack();
    echo "Order error: ".$e->getMessage();
}
