<?php
session_start();
require 'config.php';

$search = $_GET['q'] ?? '';

// Nếu có từ khóa tìm kiếm, lọc dữ liệu
if (!empty($search)) {
    $like = "%" . $search . "%";
    $stmt = $pdo->prepare("
        SELECT m.*, r.name AS restaurant, r.address
        FROM menu_items m
        JOIN restaurants r ON r.id = m.restaurant_id
        WHERE m.name LIKE :search 
            OR r.name LIKE :search 
            OR m.category LIKE :search 
            OR m.description LIKE :search
    ");
    $stmt->execute([':search' => $like]);
} else {
    // Nếu không có tìm kiếm, hiển thị tất cả
    $stmt = $pdo->query("
        SELECT m.*, r.name AS restaurant, r.address
        FROM menu_items m
        JOIN restaurants r ON r.id = m.restaurant_id
    ");
}
$items = $stmt->fetchAll();

// Lấy role người dùng
$role = $_SESSION['user']['role'] ?? 'guest';
?>

<!doctype html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>NA Food</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="container">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top mb-4 px-4 py-2 rounded">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-danger fs-4" href="index.php">
                <i class="fas fa-utensils me-2"></i>NA Food
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Search -->
                <form class="d-flex mx-auto w-50" method="get">
                    <input class="form-control me-2 rounded-pill shadow-sm" name="q" placeholder="Tìm món hoặc cửa hàng"
                        value="<?= htmlentities($search) ?>">
                    <button class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- Right menu -->
                <ul class="navbar-nav ms-auto d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if ($role === 'admin'): ?>
                            <li class="nav-item">
                                <a class="btn btn-outline-dark" href="add_item.php">
                                    <i class="fas fa-plus me-1"></i>Thêm món
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-outline-dark" href="view_orders.php">
                                    <i class="fas fa-list me-1"></i>Theo dõi đơn hàng
                                </a>
                            </li>
                        <?php elseif ($role === 'user'): ?>
                            <li class="nav-item">
                                <a class="btn btn-outline-primary" href="orders.php">
                                    <i class="fas fa-shopping-basket me-1"></i>Đơn hàng của tôi
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i><?= htmlentities($_SESSION['user']['username']) ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-warning" href="register.php">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-success" href="login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Menu items -->
    <div class="container mt-4">
        <h2 class="text-center mb-4">Món ăn ngon</h2>
        <!-- Carousel bắt đầu -->
        <div id="foodCarousel" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner rounded shadow overflow-hidden" style="height: 400px;">
                <div class="carousel-item active h-100">
                    <img src="https://static.vinwonders.com/production/optimize_pho-ha-noi-2.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Phở Bò">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="text-light fw-semibold">Chào mừng đến với <span class="text-warning">NA Food</span></h5>
                        <p class="text-white-50 fst-italic">Thưởng thức những món ăn ngon nhất Việt Nam.</p>
                    </div>
                </div>
                <div class="carousel-item h-100">
                    <img src="https://huongdantapluyen.tdtt.gov.vn/Portals/0/images/nutrition/T6/8-043.jpg?ver=bD3nCR5A_hmh3PCiCrYnSA%3d%3d" class="d-block w-100 h-100 object-fit-cover" alt="Bún Chả">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="text-light fw-semibold">Ẩm thực truyền thống</h5>
                        <p class="text-white-50 fst-italic">Đậm đà bản sắc dân tộc, chuẩn vị quê hương.</p>
                    </div>
                </div>
                <div class="carousel-item h-100">
                    <img src="https://i-giadinh.vnecdn.net/2023/01/29/Thanh-pham-1-1-2429-1674959732.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Gỏi Cuốn">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="text-light fw-semibold"><span class="text-warning">NA Food</span> - Giao tận nơi</h5>
                        <p class="text-white-50 fst-italic">Ngon - Nhanh - Tiện lợi - Đáng tin cậy!</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#foodCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                <span class="visually-hidden">Trước</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#foodCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                <span class="visually-hidden">Tiếp</span>
            </button>
        </div>
        <!-- Carousel kết thúc -->

        <div class="row">
            <?php if (count($items) === 0): ?>
                <p class="text-muted text-center">Không tìm thấy món nào phù hợp.</p>
            <?php else: ?>
                <?php foreach ($items as $it): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow">
                            <?php if (!empty($it['img_url'])): ?>
                                <img src="<?= htmlentities($it['img_url']) ?>" class="card-img-top" alt="<?= htmlentities($it['name']) ?>" style="height: 200px; object-fit: cover;">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlentities($it['name']) ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted">
                                    Nhà hàng: <?= htmlentities($it['restaurant']) ?><br>
                                    <small><?= htmlentities($it['address']) ?></small>
                                </h6>
                                <p class="card-text">
                                    <strong>Loại:</strong> <?= htmlentities($it['category']) ?><br>
                                    <strong>Giá:</strong> <?= number_format($it['price'], 0) ?>₫<br>
                                    <strong>Mô tả:</strong> <?= htmlentities($it['description'] ?? 'Không có mô tả') ?>
                                </p>

                                <?php if ($role === 'admin'): ?>
                                    <a href="edit_item.php?id=<?= $it['id'] ?>" class="btn btn-warning w-100 mb-2">
                                        <i class="fas fa-edit me-1"></i> Sửa món
                                    </a>
                                    <a href="delete_item.php?id=<?= $it['id'] ?>" class="btn btn-danger w-100" onclick="return confirm('Bạn có chắc muốn xóa món này?')">
                                        <i class="fas fa-trash me-1"></i> Xóa món
                                    </a>
                                <?php elseif (isset($_SESSION['user'])): ?>
                                    <!-- Người dùng là user -->
                                    <form method="post" action="cart.php">
                                        <input type="hidden" name="item_id" value="<?= $it['id'] ?>">
                                        <label for="qty_<?= $it['id'] ?>">Số lượng:</label>
                                        <input type="number" id="qty_<?= $it['id'] ?>" name="qty" value="1" min="1" class="form-control mb-2">
                                        <button class="btn btn-primary w-100">Thêm vào giỏ hàng</button>
                                    </form>
                                <?php else: ?>
                                    <!-- Người dùng chưa đăng nhập -->
                                    <div class="alert alert-warning p-2 text-center mb-2">
                                        <small>Vui lòng <a href="login.php" class="text-decoration-underline">đăng nhập</a> hoặc <a href="register.php" class="text-decoration-underline">đăng ký</a> để thêm vào giỏ hàng.</small>
                                    </div>
                                    <button class="btn btn-secondary w-100" disabled>Thêm vào giỏ hàng</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <footer class="mt-5 bg-light border-top">
        <div class="container py-5">
            <div class="row">
                <!-- Logo và mô tả -->
                <div class="col-md-4 mb-4">
                    <h5 class="navbar-brand fw-bold text-danger fs-4">
                        <i class="fas fa-utensils me-2"></i> NA Food
                    </h5>
                    <p class="text-muted">
                        🍽 Giao đồ ăn nhanh, ngon và tiện lợi đến tận cửa nhà bạn. Kết nối bạn với hàng trăm nhà hàng uy tín mỗi ngày!
                    </p>
                </div>

                <!-- Liên kết nhanh -->
                <div class="col-md-4 mb-4">
                    <h6 class="text-dark fw-semibold mb-3">🔗 Liên kết nhanh</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-decoration-none text-muted"><i class="fas fa-home me-2"></i>Trang chủ</a></li>
                        <li><a href="orders.php" class="text-decoration-none text-muted"><i class="fas fa-receipt me-2"></i>Đơn hàng</a></li>
                        <li><a href="https://web.facebook.com/hoangngocanh333" target="_blank" class="text-decoration-none text-muted"><i class="fas fa-envelope me-2"></i>Liên hệ</a></li>
                    </ul>
                </div>

                <!-- Liên hệ -->
                <div class="col-md-4 mb-4">
                    <h6 class="text-dark fw-semibold mb-3">📞 Liên hệ</h6>
                    <p class="text-muted mb-1"><i class="fas fa-phone-alt me-2"></i><strong>Hotline:</strong> 1900 123 456</p>
                    <p class="text-muted mb-1"><i class="fas fa-envelope me-2"></i><strong>Email:</strong> nafood@gmail.com</p>
                    <p class="text-muted mb-0"><i class="fas fa-map-marker-alt me-2"></i><strong>Địa chỉ:</strong> Cao Đẳng Anh Quốc BTEC FPT</p>
                </div>
            </div>
            <hr>
            <div class="text-center text-muted small">
                © 2025 <span class="text-danger fw-bold">NA Food</span>. All rights reserved.
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>