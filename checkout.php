<?php
$pageTitle = 'Thanh toán';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    setFlash('error', 'Giỏ hàng trống. Vui lòng thêm sản phẩm trước khi thanh toán.');
    redirect(BASE_URL . '/menu.php');
}

$db    = getDB();
$total = getCartTotal();
$errors = [];

// Pre-fill từ tài khoản nếu đã đăng nhập
$prefill = ['name' => '', 'phone' => '', 'address' => ''];
if (isLoggedIn()) {
    $stmt = $db->prepare("SELECT full_name, phone, address FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if ($user) {
        $prefill['name']    = $user['full_name'];
        $prefill['phone']   = $user['phone'];
        $prefill['address'] = $user['address'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    $note    = trim($_POST['note']    ?? '');
    $method  = isset($_POST['payment_method']) && in_array($_POST['payment_method'], ['cash','transfer'])
               ? $_POST['payment_method'] : 'cash';

    if (empty($name))    $errors[] = 'Vui lòng nhập họ tên.';
    if (empty($phone))   $errors[] = 'Vui lòng nhập số điện thoại.';
    elseif (!preg_match('/^[0-9]{9,11}$/', $phone)) $errors[] = 'Số điện thoại không hợp lệ.';
    if (empty($address)) $errors[] = 'Vui lòng nhập địa chỉ giao hàng.';

    if (empty($errors)) {
        $db->beginTransaction();
        try {
            // Tạo đơn hàng
            $stmt = $db->prepare("INSERT INTO orders (user_id, customer_name, phone, address, note, total_amount, payment_method, status) VALUES (?,?,?,?,?,?,?,'pending')");
            $stmt->execute([
                isLoggedIn() ? $_SESSION['user_id'] : null,
                $name, $phone, $address, $note, $total, $method
            ]);
            $orderId = $db->lastInsertId();

            // Thêm order items
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, size, quantity, price) VALUES (?,?,?,?,?,?)");
            foreach ($cart as $item) {
                $stmt->execute([$orderId, $item['product_id'], $item['name'], $item['size'], $item['quantity'], $item['price']]);
            }

            $db->commit();

            // Xóa giỏ hàng
            $_SESSION['cart'] = [];
            $_SESSION['last_order_id'] = $orderId;

            redirect(BASE_URL . '/order-success.php');
        } catch (Exception $e) {
            $db->rollBack();
            $errors[] = 'Có lỗi xảy ra. Vui lòng thử lại.';
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Banner -->
<div class="page-banner">
    <div class="container">
        <h1 class="mb-2"><i class="bi bi-credit-card me-2"></i>Thanh Toán</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="cart.php">Giỏ hàng</a></li>
                <li class="breadcrumb-item active">Thanh toán</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
<div class="container">

<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show mb-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Vui lòng kiểm tra lại:</strong>
    <ul class="mb-0 mt-2">
        <?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" id="checkoutForm" novalidate>
<div class="row g-4">
    <!-- Shipping Info -->
    <div class="col-lg-7">
        <div class="bg-white rounded-3 p-4 shadow-sm border" style="border-color:rgba(62,31,0,.06)!important">
            <h5 class="fw-bold text-coffee mb-4"><i class="bi bi-person-lines-fill me-2"></i>Thông tin giao hàng</h5>

            <div class="mb-3">
                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="name"
                           placeholder="Nguyễn Văn A"
                           value="<?= isset($_POST['name']) ? sanitize($_POST['name']) : sanitize($prefill['name']) ?>"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="tel" class="form-control" name="phone"
                           placeholder="0901234567"
                           value="<?= isset($_POST['phone']) ? sanitize($_POST['phone']) : sanitize($prefill['phone']) ?>"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                    <input type="text" class="form-control" name="address"
                           placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"
                           value="<?= isset($_POST['address']) ? sanitize($_POST['address']) : sanitize($prefill['address']) ?>"
                           required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Ghi chú</label>
                <textarea class="form-control" name="note" rows="3"
                          placeholder="Ghi chú cho đơn hàng (tùy chọn)..."><?= isset($_POST['note']) ? sanitize($_POST['note']) : '' ?></textarea>
            </div>

            <h5 class="fw-bold text-coffee mb-3"><i class="bi bi-credit-card me-2"></i>Phương thức thanh toán</h5>
            <div class="row g-3">
                <div class="col-6">
                    <label class="d-block">
                        <input type="radio" name="payment_method" value="cash" class="d-none payment-radio"
                               <?= (!isset($_POST['payment_method']) || $_POST['payment_method'] === 'cash') ? 'checked' : '' ?>>
                        <div class="payment-option p-3 border rounded-3 text-center" style="cursor:pointer;transition:all .2s;">
                            <i class="bi bi-cash-coin fs-2 text-success d-block mb-1"></i>
                            <span class="fw-semibold" style="font-size:.9rem;">Tiền mặt</span>
                            <div class="text-muted" style="font-size:.75rem;">Thanh toán khi nhận hàng</div>
                        </div>
                    </label>
                </div>
                <div class="col-6">
                    <label class="d-block">
                        <input type="radio" name="payment_method" value="transfer" class="d-none payment-radio"
                               <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'transfer') ? 'checked' : '' ?>>
                        <div class="payment-option p-3 border rounded-3 text-center" style="cursor:pointer;transition:all .2s;">
                            <i class="bi bi-bank fs-2 text-primary d-block mb-1"></i>
                            <span class="fw-semibold" style="font-size:.9rem;">Chuyển khoản</span>
                            <div class="text-muted" style="font-size:.75rem;">Chuyển khoản ngân hàng</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-lg-5">
        <div class="cart-summary-card">
            <h5 class="fw-bold text-coffee mb-4"><i class="bi bi-bag-check me-2"></i>Đơn hàng của bạn</h5>

            <?php foreach ($cart as $item): ?>
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <img src="<?= getProductImage($item['image']) ?>"
                     alt="<?= sanitize($item['name']) ?>"
                     style="width:48px;height:48px;border-radius:10px;object-fit:cover;"
                     onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=96&h=96&fit=crop'">
                <div class="flex-grow-1 min-w-0">
                    <div class="fw-semibold text-truncate" style="font-size:.88rem;color:var(--coffee-primary);">
                        <?= sanitize($item['name']) ?>
                    </div>
                    <div class="text-muted" style="font-size:.75rem;">Size <?= $item['size'] ?> × <?= $item['quantity'] ?></div>
                </div>
                <div class="fw-bold flex-shrink-0" style="color:var(--coffee-medium);font-size:.9rem;">
                    <?= formatPrice($item['price'] * $item['quantity']) ?>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between mb-1 text-muted" style="font-size:.9rem;">
                <span>Tạm tính</span>
                <span><?= formatPrice($total) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-3 text-muted" style="font-size:.9rem;">
                <span>Phí giao hàng</span>
                <span class="text-success fw-semibold">Miễn phí</span>
            </div>
            <div class="cart-total-row d-flex justify-content-between align-items-center mb-4">
                <span class="fw-bold">Tổng cộng</span>
                <span class="cart-total-amount"><?= formatPrice($total) ?></span>
            </div>

            <button type="submit" class="btn btn-coffee btn-lg w-100">
                <i class="bi bi-bag-check me-2"></i>Đặt hàng ngay
            </button>
            <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">
                <i class="bi bi-arrow-left me-2"></i>Quay lại giỏ hàng
            </a>
        </div>
    </div>
</div>
</form>
</div>
</main>

<script>
// Payment option highlight
function updatePaymentHighlight() {
    document.querySelectorAll('.payment-radio').forEach(r => {
        r.nextElementSibling.style.borderColor = r.checked ? 'var(--coffee-primary)' : '';
        r.nextElementSibling.style.background  = r.checked ? 'var(--cream)' : '';
    });
}
document.querySelectorAll('.payment-radio').forEach(radio => {
    radio.addEventListener('change', updatePaymentHighlight);
});
updatePaymentHighlight();
</script>

<?php include 'includes/footer.php'; ?>
