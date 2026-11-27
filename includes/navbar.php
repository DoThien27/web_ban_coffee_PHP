<?php
$cartCount = getCartCount();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
            <span class="brand-logo-wrap"><i class="bi bi-cup-hot-fill"></i></span>
            <span class="brand-name"><?= SITE_NAME ?></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">
                        <i class="bi bi-house-door me-1"></i>Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'menu.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/menu.php">
                        <i class="bi bi-grid me-1"></i>Thực đơn
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <!-- Cart -->
                <a href="<?= BASE_URL ?>/cart.php" class="btn btn-cart position-relative" aria-label="Giỏ hàng">
                    <i class="bi bi-bag fs-5"></i>
                    <span class="badge-cart" style="<?= $cartCount > 0 ? '' : 'display:none;' ?>"><?= $cartCount ?></span>
                </a>
                <!-- User Menu -->
                <?php if (isLoggedIn()): ?>
                <div class="dropdown">
                    <button class="btn btn-user dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i><?= sanitize($_SESSION['user_name']) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile.php"><i class="bi bi-person me-2"></i>Tài khoản</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php" class="btn btn-user">
                    <i class="bi bi-person me-1"></i>Đăng nhập
                </a>
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-coffee btn-sm px-3">
                    <i class="bi bi-person-plus me-1"></i>Đăng ký
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
