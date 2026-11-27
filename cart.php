<?php
$pageTitle = 'Giỏ hàng';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$cart  = $_SESSION['cart'] ?? [];
$total = getCartTotal();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Banner -->
<div class="page-banner">
    <div class="container">
        <h1 class="mb-2"><i class="bi bi-bag me-2"></i>Giỏ Hàng</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active">Giỏ hàng</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
<div class="container">
<?php if (empty($cart)): ?>
    <div class="empty-state py-5">
        <i class="bi bi-bag-x fs-1 d-block mb-3 text-muted opacity-50"></i>
        <h4 class="text-muted">Giỏ hàng của bạn đang trống</h4>
        <p class="text-muted mb-4">Hãy thêm những thức uống yêu thích vào giỏ hàng nhé!</p>
        <a href="menu.php" class="btn btn-coffee btn-lg">
            <i class="bi bi-grid me-2"></i>Xem thực đơn
        </a>
    </div>
<?php else: ?>
<div class="row g-4">
    <!-- Cart Items -->
    <div class="col-lg-8">
        <div class="bg-white rounded-3 shadow-sm overflow-hidden border" style="border-color:rgba(62,31,0,.06)!important">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom" style="background:var(--cream);">
                <h5 class="mb-0 fw-bold text-coffee"><i class="bi bi-bag me-2"></i>Sản phẩm (<?= getCartCount() ?>)</h5>
                <a href="cart-action.php?action=clear" class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Xóa toàn bộ giỏ hàng?')">
                    <i class="bi bi-trash me-1"></i>Xóa tất cả
                </a>
            </div>
            <div class="table-responsive">
                <table class="table cart-table mb-0">
                    <thead>
                        <tr>
                            <th style="width:50%">Sản phẩm</th>
                            <th class="text-center">Size</th>
                            <th class="text-center">Số lượng</th>
                            <th class="text-end">Thành tiền</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $key => $item): ?>
                        <tr data-row="<?= htmlspecialchars($key) ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= getProductImage($item['image']) ?>"
                                         alt="<?= sanitize($item['name']) ?>"
                                         style="width:56px;height:56px;border-radius:10px;object-fit:cover;"
                                         onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=100&h=100&fit=crop'">
                                    <div>
                                        <div class="fw-semibold" style="color:var(--coffee-primary);font-size:.9rem;">
                                            <?= sanitize($item['name']) ?>
                                        </div>
                                        <div class="text-muted" style="font-size:.78rem;">
                                            <?= formatPrice($item['price']) ?>/ly
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                <span class="badge text-bg-secondary rounded-pill px-3"><?= $item['size'] ?></span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="qty-control justify-content-center">
                                    <button type="button" class="qty-btn qty-change"
                                            data-key="<?= htmlspecialchars($key) ?>"
                                            data-action="decrease"
                                            style="width:30px;height:30px;font-size:.9rem;">−</button>
                                    <input type="number"
                                           class="qty-input cart-qty-input"
                                           value="<?= $item['quantity'] ?>"
                                           min="1" max="99"
                                           data-key="<?= htmlspecialchars($key) ?>"
                                           style="width:48px;">
                                    <button type="button" class="qty-btn qty-change"
                                            data-key="<?= htmlspecialchars($key) ?>"
                                            data-action="increase"
                                            style="width:30px;height:30px;font-size:.9rem;">+</button>
                                </div>
                            </td>
                            <td class="text-end align-middle fw-bold" style="color:var(--coffee-medium);"
                                data-subtotal="<?= htmlspecialchars($key) ?>">
                                <?= formatPrice($item['price'] * $item['quantity']) ?>
                            </td>
                            <td class="text-center align-middle">
                                <button class="btn btn-sm btn-outline-danger rounded-circle btn-remove-item"
                                        style="width:32px;height:32px;padding:0;"
                                        data-key="<?= htmlspecialchars($key) ?>"
                                        title="Xóa">
                                    <i class="bi bi-x"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top d-flex justify-content-between">
                <a href="menu.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-lg-4">
        <div class="cart-summary-card">
            <h5 class="fw-bold text-coffee mb-4"><i class="bi bi-receipt me-2"></i>Tóm tắt đơn hàng</h5>

            <div class="d-flex justify-content-between mb-2 text-muted" style="font-size:.9rem;">
                <span>Tạm tính (<?= getCartCount() ?> sản phẩm)</span>
                <span><?= formatPrice($total) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-muted" style="font-size:.9rem;">
                <span>Phí giao hàng</span>
                <span class="text-success fw-semibold">Miễn phí</span>
            </div>

            <div class="cart-total-row d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size:1rem;">Tổng cộng</span>
                <span class="cart-total-amount" id="cartTotal"><?= formatPrice($total) ?></span>
            </div>

            <div class="mt-4 d-grid gap-2">
                <a href="checkout.php" class="btn btn-coffee btn-lg">
                    <i class="bi bi-credit-card me-2"></i>Tiến hành thanh toán
                </a>
                <a href="menu.php" class="btn btn-outline-secondary">
                    <i class="bi bi-bag me-2"></i>Tiếp tục mua sắm
                </a>
            </div>

            <!-- Payment Icons -->
            <div class="mt-3 pt-3 border-top text-center">
                <small class="text-muted d-block mb-2">Phương thức thanh toán</small>
                <div class="d-flex justify-content-center gap-3">
                    <span class="badge bg-light text-dark border"><i class="bi bi-cash me-1"></i>Tiền mặt</span>
                    <span class="badge bg-light text-dark border"><i class="bi bi-bank me-1"></i>Chuyển khoản</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
</div>
</main>

<script>
// Inline qty buttons for cart
document.querySelectorAll('.qty-change').forEach(btn => {
    btn.addEventListener('click', function () {
        const key = this.dataset.key;
        const input = document.querySelector(`.cart-qty-input[data-key="${key}"]`);
        let val = parseInt(input.value) || 1;
        if (this.dataset.action === 'increase') val = Math.min(val + 1, 99);
        if (this.dataset.action === 'decrease') val = Math.max(val - 1, 1);
        input.value = val;
        input.dispatchEvent(new Event('change'));
    });
});
</script>

<?php include 'includes/footer.php'; ?>
