<?php
session_start();
require 'config.php';

$search = $_GET['q'] ?? '';

// Filter data if there is a search keyword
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
    // If no search, show all
    $stmt = $pdo->query("
        SELECT m.*, r.name AS restaurant, r.address
        FROM menu_items m
        JOIN restaurants r ON r.id = m.restaurant_id
    ");
}
$items = $stmt->fetchAll();

// Get user role
$role = $_SESSION['user']['role'] ?? 'guest';
?>

<!doctype html>
<html lang="en">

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
                    <input class="form-control me-2 rounded-pill shadow-sm" name="q" placeholder="Search dishes or restaurants"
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
                                    <i class="fas fa-plus me-1"></i>Add Item
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-outline-dark" href="view_orders.php">
                                    <i class="fas fa-list me-1"></i>View Orders
                                </a>
                            </li>
                        <?php elseif ($role === 'user'): ?>
                            <li class="nav-item">
                                <a class="btn btn-outline-primary" href="orders.php">
                                    <i></i>My Orders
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
                                <i></i>Register
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-success" href="login.php">
                                <i></i>Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Menu items -->
    <div class="container mt-4">
        <h2 class="text-center mb-4">Delicious Dishes</h2>

        <!-- Carousel start -->
        <div id="foodCarousel" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner rounded shadow overflow-hidden" style="height: 400px;">
                <div class="carousel-item active h-100">
                    <img src="https://static.vinwonders.com/production/optimize_pho-ha-noi-2.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Pho Bo">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="text-light fw-semibold">Welcome to <span class="text-warning">NA Food</span></h5>
                        <p class="text-white-50 fst-italic">Enjoy the finest Vietnamese cuisine.</p>
                    </div>
                </div>
                <div class="carousel-item h-100">
                    <img src="https://huongdantapluyen.tdtt.gov.vn/Portals/0/images/nutrition/T6/8-043.jpg?ver=bD3nCR5A_hmh3PCiCrYnSA%3d%3d" class="d-block w-100 h-100 object-fit-cover" alt="Bun Cha">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="text-light fw-semibold">Traditional Cuisine</h5>
                        <p class="text-white-50 fst-italic">Authentic local flavors from Vietnam.</p>
                    </div>
                </div>
                <div class="carousel-item h-100">
                    <img src="https://i-giadinh.vnecdn.net/2023/01/29/Thanh-pham-1-1-2429-1674959732.jpg" class="d-block w-100 h-100 object-fit-cover" alt="Spring Rolls">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
                        <h5 class="text-light fw-semibold"><span class="text-warning">NA Food</span> - Delivery to your door</h5>
                        <p class="text-white-50 fst-italic">Delicious - Fast - Convenient - Reliable!</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#foodCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#foodCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!-- Carousel end -->

        <div class="row">
            <?php if (count($items) === 0): ?>
                <p class="text-muted text-center">No matching items found.</p>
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
                                    Restaurant: <?= htmlentities($it['restaurant']) ?><br>
                                    <small><?= htmlentities($it['address']) ?></small>
                                </h6>
                                <p class="card-text">
                                    <strong>Category:</strong> <?= htmlentities($it['category']) ?><br>
                                    <strong>Price:</strong> <?= number_format($it['price'], 0) ?>₫<br>
                                    <strong>Description:</strong> <?= htmlentities($it['description'] ?? 'No description') ?>
                                </p>

                                <?php if ($role === 'admin'): ?>
                                    <a href="edit_item.php?id=<?= $it['id'] ?>" class="btn btn-warning w-100 mb-2">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <a href="delete_item.php?id=<?= $it['id'] ?>" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this item?')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </a>
                                <?php elseif (isset($_SESSION['user'])): ?>
                                    <!-- User is logged in -->
                                    <form method="post" action="cart.php">
                                        <input type="hidden" name="item_id" value="<?= $it['id'] ?>">
                                        <label for="qty_<?= $it['id'] ?>">Quantity:</label>
                                        <input type="number" id="qty_<?= $it['id'] ?>" name="qty" value="1" min="1" class="form-control mb-2">
                                        <button class="btn btn-primary w-100">Add to Cart</button>
                                    </form>
                                <?php else: ?>
                                    <!-- Not logged in -->
                                    <div class="alert alert-warning p-2 text-center mb-2">
                                        <small>Please <a href="login.php" class="text-decoration-underline">login</a> or <a href="register.php" class="text-decoration-underline">register</a> to add items to your cart.</small>
                                    </div>
                                    <button class="btn btn-secondary w-100" disabled>Add to Cart</button>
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
                <!-- Logo and description -->
                <div class="col-md-4 mb-4">
                    <h5 class="navbar-brand fw-bold text-danger fs-4">
                        <i class="fas fa-utensils me-2"></i> NA Food
                    </h5>
                    <p class="text-muted">
                        Fast, delicious, and convenient food delivery to your doorstep. Connecting you with top local restaurants every day!
                    </p>
                </div>

                <!-- Quick links -->
                <div class="col-md-4 mb-4">
                    <h6 class="text-dark fw-semibold mb-3">🔗 Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-decoration-none text-muted"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li><a href="orders.php" class="text-decoration-none text-muted"><i class="fas fa-receipt me-2"></i>My Orders</a></li>
                        <li><a href="https://web.facebook.com/hoangngocanh333" target="_blank" class="text-decoration-none text-muted"><i class="fas fa-envelope me-2"></i>Contact</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-md-4 mb-4">
                    <h6 class="text-dark fw-semibold mb-3">📞 Contact</h6>
                    <p class="text-muted mb-1"><i class="fas fa-phone-alt me-2"></i><strong>Hotline:</strong> 0865429508</p>
                    <p class="text-muted mb-1"><i class="fas fa-envelope me-2"></i><strong>Email:</strong> nafood@gmail.com</p>
                    <p class="text-muted mb-0"><i class="fas fa-map-marker-alt me-2"></i><strong>Address:</strong> BTEC FPT College</p>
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
