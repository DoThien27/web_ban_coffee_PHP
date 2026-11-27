<?php
/**
 * Admin bootstrap file
 * Include this at the top of every admin page
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

function adminHeader($title = 'Admin') {
    $currentFile = basename($_SERVER['PHP_SELF']);
    ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($title) ?> | Admin - <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/css/admin.css">
</head>
<body>
<!-- Sidebar -->
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="bi bi-cup-hot-fill"></i></div>
        <div>
            <div class="sidebar-brand-name"><?= SITE_NAME ?></div>
            <div class="sidebar-brand-sub">QUẢN TRỊ HỆ THỐNG</div>
        </div>
    </div>
    <nav class="sidebar-menu">
        <div class="menu-label">Tổng quan</div>
        <a href="<?= BASE_URL ?>/admin/index.php" class="menu-item <?= $currentFile === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="menu-label">Quản lý</div>
        <a href="<?= BASE_URL ?>/admin/categories.php" class="menu-item <?= $currentFile === 'categories.php' ? 'active' : '' ?>">
            <i class="bi bi-grid"></i> Danh mục
        </a>
        <a href="<?= BASE_URL ?>/admin/products.php" class="menu-item <?= strpos($currentFile, 'product') !== false ? 'active' : '' ?>">
            <i class="bi bi-cup"></i> Sản phẩm
        </a>
        <a href="<?= BASE_URL ?>/admin/orders.php" class="menu-item <?= strpos($currentFile, 'order') !== false ? 'active' : '' ?>">
            <i class="bi bi-bag-check"></i> Đơn hàng
        </a>
        <a href="<?= BASE_URL ?>/admin/users.php" class="menu-item <?= $currentFile === 'users.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Khách hàng
        </a>

        <div class="menu-label">Hệ thống</div>
        <a href="<?= BASE_URL ?>/index.php" class="menu-item" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i> Xem website
        </a>
        <a href="<?= BASE_URL ?>/admin/logout.php" class="menu-item">
            <i class="bi bi-box-arrow-left"></i> Đăng xuất
        </a>
    </nav>
</aside>

<!-- Main Content -->
<div class="admin-main">
    <!-- Topbar -->
    <div class="admin-topbar">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.querySelector('.admin-sidebar').classList.toggle('open')" aria-label="Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="topbar-title"><?= sanitize($title) ?></div>
        </div>
        <div class="topbar-user">
            <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
            <span><?= sanitize($_SESSION['admin_username'] ?? 'Admin') ?></span>
        </div>
    </div>
    <div class="admin-content">
    <?php

    // Flash messages
    $flash = getFlash();
    if ($flash):
    ?>
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show mb-3" role="alert" style="border-radius:10px;">
        <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'x-circle' : 'info-circle') ?> me-2"></i>
        <?= $flash['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif;
}

function adminFooter() {
    ?>
    </div><!-- end admin-content -->
</div><!-- end admin-main -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <?php
}
