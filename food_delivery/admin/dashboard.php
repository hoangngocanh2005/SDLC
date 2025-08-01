<?php
require '../config.php';
if(!isAdmin()){ header("Location: ../index.php"); exit;}
?>
<!doctype html><html><head><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></head><body class="container">
<h2>Admin Dashboard</h2>
<ul>
  <li><a href="manage_users.php">Quản lý Users</a></li>
  <li><a href="manage_menu.php">Quản lý Menu & Nhà hàng</a></li>
</ul>
<a href="../index.php">Về trang chính</a>
</body></html>
