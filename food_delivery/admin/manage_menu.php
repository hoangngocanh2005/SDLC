<?php
require '../config.php';
if (!isAdmin()) {
    header("Location: ../index.php");
    exit;
}

// Xử lý thêm món ăn
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO menu_items (restaurant_id, name, category, price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['restaurant_id'], $_POST['name'], $_POST['category'], $_POST['price']]);
    header("Location: manage_menu.php");
    exit;
}

// Xử lý xoá món ăn
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_menu.php");
    exit;
}

// Xử lý sửa món ăn
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE menu_items SET name=?, category=?, price=?, restaurant_id=? WHERE id=?");
    $stmt->execute([
        $_POST['name'], $_POST['category'], $_POST['price'], $_POST['restaurant_id'], $_POST['id']
    ]);
    header("Location: manage_menu.php");
    exit;
}

// Lấy danh sách nhà hàng và món ăn
$restaurants = $pdo->query("SELECT * FROM restaurants")->fetchAll();
$menu_items = $pdo->query("SELECT m.*, r.name as restaurant_name FROM menu_items m JOIN restaurants r ON m.restaurant_id = r.id ORDER BY m.id DESC")->fetchAll();

// Nếu admin chọn sửa
$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editItem = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Quản lý Menu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">
    <h2>Quản lý Menu</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Quay lại Dashboard</a>

    <!-- Form Thêm / Sửa -->
    <form method="post" class="card p-3 mb-4">
        <h4><?= $editItem ? 'Sửa món ăn' : 'Thêm món ăn' ?></h4>
        <input type="hidden" name="id" value="<?= $editItem['id'] ?? '' ?>">
        <div class="mb-2">
            <label class="form-label">Tên món</label>
            <input name="name" class="form-control" required value="<?= $editItem['name'] ?? '' ?>">
        </div>
        <div class="mb-2">
            <label class="form-label">Loại</label>
            <input name="category" class="form-control" value="<?= $editItem['category'] ?? '' ?>">
        </div>
        <div class="mb-2">
            <label class="form-label">Giá (VNĐ)</label>
            <input name="price" type="number" step="0.01" class="form-control" required value="<?= $editItem['price'] ?? '' ?>">
        </div>
        <div class="mb-2">
            <label class="form-label">Thuộc nhà hàng</label>
            <select name="restaurant_id" class="form-control" required>
                <?php foreach ($restaurants as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ($editItem && $editItem['restaurant_id'] == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlentities($r['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary" name="<?= $editItem ? 'update' : 'add' ?>">
            <?= $editItem ? 'Cập nhật' : 'Thêm mới' ?>
        </button>
        <?php if ($editItem): ?>
            <a href="manage_menu.php" class="btn btn-warning ms-2">Huỷ</a>
        <?php endif; ?>
    </form>

    <!-- Danh sách món ăn -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th><th>Món</th><th>Loại</th><th>Giá</th><th>Nhà hàng</th><th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($menu_items as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlentities($m['name']) ?></td>
                    <td><?= htmlentities($m['category']) ?></td>
                    <td><?= number_format($m['price'], 2) ?></td>
                    <td><?= htmlentities($m['restaurant_name']) ?></td>
                    <td>
                        <a href="?edit=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                        <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xoá?')">Xoá</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

