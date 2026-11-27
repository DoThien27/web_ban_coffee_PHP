<?php
require_once __DIR__ . '/includes/admin-bootstrap.php';
requireAdmin();

$db = getDB();

// Xử lý thay đổi trạng thái
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = $_POST['status'] ?? '';
    $allowed = ['pending','confirmed','preparing','delivering','completed','cancelled'];
    if ($orderId > 0 && in_array($status, $allowed)) {
        $stmt = $db->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->execute([$status, $orderId]);
        setFlash('success', 'Đã cập nhật trạng thái đơn hàng.');
    }
    redirect(BASE_URL . '/admin/orders.php');
}

// Lọc theo trạng thái
$statusFilter = $_GET['status'] ?? '';
$sql  = "SELECT * FROM orders WHERE 1=1";
$params = [];
if ($statusFilter) { $sql .= " AND status=?"; $params[] = $statusFilter; }
$sql .= " ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

adminHeader('Quản lý Đơn hàng');
?>

<!-- Status Filter Tabs -->
<div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1rem;">
    <?php
    $tabs = [''=>'Tất cả','pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','preparing'=>'Đang pha chế','delivering'=>'Đang giao','completed'=>'Hoàn thành','cancelled'=>'Đã hủy'];
    foreach ($tabs as $k => $v):
    ?>
    <a href="?status=<?= $k ?>" class="btn-admin-sm <?= ($statusFilter === $k) ? 'btn-admin-primary' : 'btn-edit' ?>">
        <?= $v ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-bag-check me-2"></i>Đơn hàng (<?= count($orders) ?>)</h5>
    </div>
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th><th>Khách hàng</th><th>SĐT</th><th>Địa chỉ</th>
                    <th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th>Thời gian</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="9" style="text-align:center;padding:2rem;color:#999;">Không có đơn hàng</td></tr>
                <?php else: foreach ($orders as $o):
                    $s = getOrderStatusLabel($o['status']);
                ?>
                <tr>
                    <td style="font-weight:700;">#<?= str_pad($o['id'], 6, '0', STR_PAD_LEFT) ?></td>
                    <td style="font-weight:500;"><?= sanitize($o['customer_name']) ?></td>
                    <td><?= sanitize($o['phone']) ?></td>
                    <td style="font-size:.78rem;max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= sanitize($o['address']) ?>
                    </td>
                    <td style="font-weight:700;color:var(--admin-accent);"><?= formatPrice($o['total_amount']) ?></td>
                    <td>
                        <span style="font-size:.78rem;">
                            <i class="bi bi-<?= $o['payment_method'] === 'transfer' ? 'bank' : 'cash' ?> me-1"></i>
                            <?= getPaymentLabel($o['payment_method']) ?>
                        </span>
                    </td>
                    <td>
                        <!-- Inline Status Update -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="update_status" value="1">
                            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                            <select name="status" class="admin-form-control" style="font-size:.75rem;padding:.25rem .5rem;min-width:130px;"
                                    onchange="this.form.submit()">
                                <?php
                                $statuses = ['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','preparing'=>'Đang pha chế','delivering'=>'Đang giao','completed'=>'Hoàn thành','cancelled'=>'Đã hủy'];
                                foreach ($statuses as $sv => $sl):
                                ?>
                                <option value="<?= $sv ?>" <?= $o['status'] === $sv ? 'selected' : '' ?>><?= $sl ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td style="font-size:.75rem;color:#999;white-space:nowrap;"><?= date('H:i d/m/Y', strtotime($o['created_at'])) ?></td>
                    <td>
                        <a href="orders-detail.php?id=<?= $o['id'] ?>" class="btn-admin-sm btn-view" title="Chi tiết">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php adminFooter(); ?>
