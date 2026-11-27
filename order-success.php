<?php
$pageTitle = 'Đặt hàng thành công';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$orderId = $_SESSION['last_order_id'] ?? null;
if (!$orderId) {
    redirect(BASE_URL . '/index.php');
}

$db   = getDB();
$stmt = $db->prepare("SELECT o.*, GROUP_CONCAT(oi.product_name, ' (x', oi.quantity, ')' SEPARATOR ', ') as items_summary FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id WHERE o.id = ? GROUP BY o.id");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

// Lấy order items
$itemsStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

unset($_SESSION['last_order_id']);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="py-5">
<div class="container" style="max-width:640px;">
    <div class="bg-white rounded-4 p-5 shadow-sm text-center border" style="border-color:rgba(62,31,0,.06)!important">

        <!-- Success Icon -->
        <div class="success-icon mx-auto mb-3">
            <i class="bi bi-check-lg"></i>
        </div>

        <h2 class="mb-2" style="font-family:'Playfair Display',serif;color:var(--coffee-primary);">
            Đặt hàng thành công! 🎉
        </h2>
        <p class="text-muted mb-4">
            Cảm ơn bạn đã đặt hàng tại <strong><?= SITE_NAME ?></strong>.<br>
            Chúng tôi sẽ liên hệ xác nhận đơn hàng sớm nhất.
        </p>

        <!-- Order Info -->
        <?php if ($order): ?>
        <div class="border rounded-3 p-3 mb-4 text-start" style="background:var(--cream);border-color:var(--cream-dark)!important;">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.85rem;">Mã đơn hàng</span>
                <span class="fw-bold text-coffee">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.85rem;">Khách hàng</span>
                <span class="fw-semibold"><?= sanitize($order['customer_name']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.85rem;">Điện thoại</span>
                <span><?= sanitize($order['phone']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.85rem;">Địa chỉ</span>
                <span class="text-end" style="max-width:220px;font-size:.85rem;"><?= sanitize($order['address']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.85rem;">Thanh toán</span>
                <span><?= getPaymentLabel($order['payment_method']) ?></span>
            </div>
            <div class="border-top pt-2 mt-2 d-flex justify-content-between">
                <span class="fw-bold">Tổng tiền</span>
                <span class="fw-bold" style="color:var(--coffee-medium);font-size:1.1rem;"><?= formatPrice($order['total_amount']) ?></span>
            </div>
        </div>

        <!-- Items -->
        <div class="text-start mb-4">
            <h6 class="fw-bold text-coffee mb-2">Chi tiết đơn hàng:</h6>
            <?php foreach ($items as $item): ?>
            <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:.85rem;">
                <span><?= sanitize($item['product_name']) ?> (Size <?= $item['size'] ?>) × <?= $item['quantity'] ?></span>
                <span class="fw-semibold"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
            <a href="index.php" class="btn btn-coffee btn-lg">
                <i class="bi bi-house me-2"></i>Về trang chủ
            </a>
            <a href="menu.php" class="btn btn-outline-secondary btn-lg">
                <i class="bi bi-cup-hot me-2"></i>Tiếp tục mua sắm
            </a>
            <?php if (isLoggedIn()): ?>
            <a href="profile.php" class="btn btn-outline-secondary btn-lg">
                <i class="bi bi-list-ul me-2"></i>Đơn hàng của tôi
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<?php include 'includes/footer.php'; ?>
