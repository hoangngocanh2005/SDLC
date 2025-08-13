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
<html lang="en">
<head>
    <title>Admin - Menu Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container py-4">
    <h2 class="mb-4">
        <i class="fas fa-utensils me-2"></i>Menu Management
    </h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left me-1"></i>← Back to Dashboard
    </a>

    <!-- Form Thêm / Sửa -->
    <form method="post" class="card p-3 mb-4">
        <h4>
            <i class="fas fa-edit me-2"></i><?= $editItem ? 'Edit Menu Item' : 'Add Menu Item' ?>
        </h4>
        <input type="hidden" name="id" value="<?= $editItem['id'] ?? '' ?>">
        <div class="mb-2">
            <label class="form-label">
                <i class="fas fa-tag me-1"></i>Item Name
            </label>
            <input name="name" class="form-control" required value="<?= $editItem['name'] ?? '' ?>">
        </div>
        <div class="mb-2">
            <label class="form-label">
                <i class="fas fa-list me-1"></i>Category
            </label>
            <input name="category" class="form-control" value="<?= $editItem['category'] ?? '' ?>">
        </div>
        <div class="mb-2">
            <label class="form-label">
                <i class="fas fa-coins me-1"></i>Price (VND)
            </label>
            <input name="price" type="number" step="0.01" class="form-control" required value="<?= $editItem['price'] ?? '' ?>">
        </div>
        <div class="mb-2">
            <label class="form-label">
                <i class="fas fa-store me-1"></i>Belongs to Restaurant
            </label>
            <select name="restaurant_id" class="form-control" required>
                <?php foreach ($restaurants as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ($editItem && $editItem['restaurant_id'] == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlentities($r['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-primary" name="<?= $editItem ? 'update' : 'add' ?>">
            <i class="fas fa-save me-1"></i><?= $editItem ? 'Update' : 'Add New' ?>
        </button>
        <?php if ($editItem): ?>
            <a href="manage_menu.php" class="btn btn-warning ms-2">
                <i class="fas fa-times me-1"></i>Cancel
            </a>
        <?php endif; ?>
    </form>

    <!-- Danh sách món ăn -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th><i class="fas fa-hashtag me-1"></i>#</th>
                <th><i class="fas fa-utensils me-1"></i>Item</th>
                <th><i class="fas fa-list me-1"></i>Category</th>
                <th><i class="fas fa-coins me-1"></i>Price</th>
                <th><i class="fas fa-store me-1"></i>Restaurant</th>
                <th><i class="fas fa-cogs me-1"></i>Actions</th>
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
                        <a href="?edit=<?= $m['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>