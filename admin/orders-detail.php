<?php
require_once __DIR__ . '/includes/admin-bootstrap.php';
requireAdmin();

$db = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) redirect(BASE_URL . '/admin/orders.php');

$stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Đơn hàng không tồn tại.');
    redirect(BASE_URL . '/admin/orders.php');
}

// Lấy order items
$items = $db->prepare("SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id=?");
$items->execute([$id]);
$orderItems = $items->fetchAll();

// Cập nhật trạng thái
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    $allowed = ['pending','confirmed','preparing','delivering','completed','cancelled'];
    $newStatus = $_POST['status'];
    if (in_array($newStatus, $allowed)) {
        $db->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$newStatus, $id]);
        setFlash('success', 'Đã cập nhật trạng thái.');
        redirect(BASE_URL . '/admin/orders-detail.php?id=' . $id);
    }
}

$statusInfo = getOrderStatusLabel($order['status']);
adminHeader('Chi tiết đơn hàng #' . str_pad($id, 6, '0', STR_PAD_LEFT));
?>

<div style="display:grid;grid-template-columns:1fr 300px;gap:1.2rem;align-items:start;">

    <!-- Order Info -->
    <div>
        <!-- Items -->
        <div class="admin-card mb-3">
            <div class="admin-card-header">
                <h5><i class="bi bi-bag me-2"></i>Sản phẩm trong đơn hàng</h5>
            </div>
            <table class="admin-table">
                <thead>
                    <tr><th>Ảnh</th><th>Sản phẩm</th><th>Size</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td>
                            <img src="<?= getProductImage($item['image'] ?? '') ?>" alt=""
                                 style="width:40px;height:40px;border-radius:8px;object-fit:cover;"
                                 onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=80&h=80&fit=crop'">
                        </td>
                        <td style="font-weight:500;"><?= sanitize($item['product_name']) ?></td>
                        <td><span style="background:#f0e8d8;color:#5a2d0c;padding:.2rem .5rem;border-radius:6px;font-size:.75rem;"><?= $item['size'] ?></span></td>
                        <td style="font-weight:600;"><?= $item['quantity'] ?></td>
                        <td><?= formatPrice($item['price']) ?></td>
                        <td style="font-weight:700;color:var(--admin-accent);"><?= formatPrice($item['price'] * $item['quantity']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="background:rgba(247,240,232,.5);">
                        <td colspan="5" style="text-align:right;font-weight:700;padding:.8rem 1rem;">Tổng cộng:</td>
                        <td style="font-weight:700;font-size:1.1rem;color:var(--admin-accent);"><?= formatPrice($order['total_amount']) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Back Button -->
        <a href="orders.php" class="btn-admin-sm btn-edit">
            <i class="bi bi-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <!-- Right Sidebar -->
    <div>
        <!-- Order Status -->
        <div class="admin-card mb-3">
            <div class="admin-card-header"><h5><i class="bi bi-info-circle me-2"></i>Trạng thái đơn hàng</h5></div>
            <div class="admin-card-body">
                <div class="mb-3 text-center">
                    <span class="badge-status badge-<?= $order['status'] ?>" style="font-size:.85rem;padding:.4rem 1rem;">
                        <?= $statusInfo['label'] ?>
                    </span>
                </div>
                <form method="POST">
                    <label class="admin-label">Cập nhật trạng thái</label>
                    <select name="status" class="admin-form-control mb-3">
                        <?php
                        $statuses = ['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','preparing'=>'Đang pha chế','delivering'=>'Đang giao','completed'=>'Hoàn thành','cancelled'=>'Đã hủy'];
                        foreach ($statuses as $sv => $sl):
                        ?>
                        <option value="<?= $sv ?>" <?= $order['status'] === $sv ? 'selected' : '' ?>><?= $sl ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn-admin-primary w-100">
                        <i class="bi bi-check-lg"></i> Lưu trạng thái
                    </button>
                </form>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="admin-card">
            <div class="admin-card-header"><h5><i class="bi bi-person me-2"></i>Thông tin khách hàng</h5></div>
            <div class="admin-card-body" style="font-size:.85rem;">
                <div style="display:flex;gap:.5rem;margin-bottom:.6rem;">
                    <i class="bi bi-hash text-muted"></i>
                    <span style="font-weight:700;">#<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></span>
                </div>
                <div style="display:flex;gap:.5rem;margin-bottom:.6rem;">
                    <i class="bi bi-person text-muted"></i>
                    <span><?= sanitize($order['customer_name']) ?></span>
                </div>
                <div style="display:flex;gap:.5rem;margin-bottom:.6rem;">
                    <i class="bi bi-telephone text-muted"></i>
                    <span><?= sanitize($order['phone']) ?></span>
                </div>
                <div style="display:flex;gap:.5rem;margin-bottom:.6rem;">
                    <i class="bi bi-geo-alt text-muted"></i>
                    <span><?= sanitize($order['address']) ?></span>
                </div>
                <?php if ($order['note']): ?>
                <div style="display:flex;gap:.5rem;margin-bottom:.6rem;">
                    <i class="bi bi-chat-text text-muted"></i>
                    <span style="font-style:italic;"><?= sanitize($order['note']) ?></span>
                </div>
                <?php endif; ?>
                <div style="display:flex;gap:.5rem;margin-bottom:.6rem;">
                    <i class="bi bi-<?= $order['payment_method'] === 'transfer' ? 'bank' : 'cash' ?> text-muted"></i>
                    <span><?= getPaymentLabel($order['payment_method']) ?></span>
                </div>
                <div style="display:flex;gap:.5rem;">
                    <i class="bi bi-calendar text-muted"></i>
                    <span><?= date('H:i d/m/Y', strtotime($order['created_at'])) ?></span>
                </div>
            </div>
        </div>
    </div>

</div>

<?php adminFooter(); ?>
