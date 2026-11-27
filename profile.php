<?php
$pageTitle = 'Tài khoản của tôi';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    setFlash('error', 'Vui lòng đăng nhập để xem trang này.');
    redirect(BASE_URL . '/login.php');
}

$db     = getDB();
$userId = $_SESSION['user_id'];

// Lấy thông tin user
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Lấy lịch sử đơn hàng
$orders = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$userId]);
$orderList = $orders->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Banner -->
<div class="page-banner">
    <div class="container">
        <h1 class="mb-2"><i class="bi bi-person-circle me-2"></i>Tài Khoản Của Tôi</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active">Tài khoản</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
<div class="container">
<div class="row g-4">

    <!-- User Info -->
    <div class="col-lg-4">
        <div class="bg-white rounded-3 p-4 shadow-sm border text-center mb-4" style="border-color:rgba(62,31,0,.06)!important">
            <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:80px;height:80px;background:linear-gradient(135deg,var(--coffee-primary),var(--coffee-medium));">
                <i class="bi bi-person-fill text-white fs-2"></i>
            </div>
            <h5 class="fw-bold text-coffee mb-1"><?= sanitize($user['full_name']) ?></h5>
            <div class="text-muted small mb-3"><?= sanitize($user['email']) ?></div>
            <div class="d-flex justify-content-around text-center">
                <div>
                    <div class="fw-bold fs-4 text-coffee"><?= count($orderList) ?></div>
                    <div class="text-muted small">Đơn hàng</div>
                </div>
                <div>
                    <div class="fw-bold fs-4 text-coffee">
                        <?= count(array_filter($orderList, fn($o) => $o['status'] === 'completed')) ?>
                    </div>
                    <div class="text-muted small">Hoàn thành</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3 p-4 shadow-sm border" style="border-color:rgba(62,31,0,.06)!important">
            <h6 class="fw-bold text-coffee mb-3">Thông tin cá nhân</h6>
            <div class="mb-2 d-flex gap-2">
                <i class="bi bi-person text-muted" style="width:18px;"></i>
                <span><?= sanitize($user['full_name']) ?></span>
            </div>
            <div class="mb-2 d-flex gap-2">
                <i class="bi bi-envelope text-muted" style="width:18px;"></i>
                <span style="font-size:.9rem;"><?= sanitize($user['email']) ?></span>
            </div>
            <?php if ($user['phone']): ?>
            <div class="mb-2 d-flex gap-2">
                <i class="bi bi-telephone text-muted" style="width:18px;"></i>
                <span><?= sanitize($user['phone']) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($user['address']): ?>
            <div class="mb-2 d-flex gap-2">
                <i class="bi bi-geo-alt text-muted" style="width:18px;"></i>
                <span style="font-size:.88rem;"><?= sanitize($user['address']) ?></span>
            </div>
            <?php endif; ?>
            <div class="mb-2 d-flex gap-2">
                <i class="bi bi-calendar text-muted" style="width:18px;"></i>
                <span style="font-size:.85rem;">Thành viên từ <?= date('d/m/Y', strtotime($user['created_at'])) ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 mt-3">
                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
            </a>
        </div>
    </div>

    <!-- Order History -->
    <div class="col-lg-8">
        <div class="bg-white rounded-3 shadow-sm border" style="border-color:rgba(62,31,0,.06)!important">
            <div class="p-3 border-bottom" style="background:var(--cream);">
                <h5 class="fw-bold text-coffee mb-0"><i class="bi bi-list-ul me-2"></i>Lịch sử đơn hàng</h5>
            </div>

            <?php if (empty($orderList)): ?>
            <div class="empty-state p-5">
                <i class="bi bi-bag-x"></i>
                <h5>Chưa có đơn hàng nào</h5>
                <p class="text-muted">Hãy đặt hàng để theo dõi tại đây</p>
                <a href="menu.php" class="btn btn-coffee">Đặt hàng ngay</a>
            </div>
            <?php else: ?>
            <div class="p-3">
                <?php foreach ($orderList as $order):
                    $statusInfo = getOrderStatusLabel($order['status']);
                ?>
                <div class="border rounded-3 p-3 mb-3" style="background:var(--cream);" id="order-<?= $order['id'] ?>">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="fw-bold text-coffee">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span>
                            <span class="text-muted ms-2" style="font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                        </div>
                        <span class="badge bg-<?= $statusInfo['class'] ?> text-white">
                            <?= $statusInfo['label'] ?>
                        </span>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="text-muted small">
                            <i class="bi bi-<?= $order['payment_method'] === 'transfer' ? 'bank' : 'cash' ?> me-1"></i>
                            <?= getPaymentLabel($order['payment_method']) ?>
                        </div>
                        <div class="fw-bold" style="color:var(--coffee-medium);">
                            <?= formatPrice($order['total_amount']) ?>
                        </div>
                    </div>
                    <!-- Order Items Toggle -->
                    <div class="mt-2">
                        <button class="btn btn-sm btn-outline-secondary" style="font-size:.78rem;"
                                onclick="toggleOrderItems(<?= $order['id'] ?>)">
                            <i class="bi bi-chevron-down me-1" id="chevron-<?= $order['id'] ?>"></i>Xem chi tiết
                        </button>
                    </div>
                    <div id="items-<?= $order['id'] ?>" style="display:none;margin-top:.75rem;">
                        <?php
                        $iStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
                        $iStmt->execute([$order['id']]);
                        $its = $iStmt->fetchAll();
                        foreach ($its as $it):
                        ?>
                        <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:.82rem;">
                            <span><?= sanitize($it['product_name']) ?> (<?= $it['size'] ?>) × <?= $it['quantity'] ?></span>
                            <span class="fw-semibold"><?= formatPrice($it['price'] * $it['quantity']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
</div>
</main>

<script>
function toggleOrderItems(orderId) {
    const el  = document.getElementById('items-' + orderId);
    const ico = document.getElementById('chevron-' + orderId);
    if (el.style.display === 'none') {
        el.style.display = 'block';
        ico.className = 'bi bi-chevron-up me-1';
    } else {
        el.style.display = 'none';
        ico.className = 'bi bi-chevron-down me-1';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
