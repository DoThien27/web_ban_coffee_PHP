<?php
require_once __DIR__ . '/includes/admin-bootstrap.php';
requireAdmin();

$db = getDB();

// Toggle block/delete
$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id > 0) {
    $db->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
    setFlash('success', 'Đã xóa người dùng.');
    redirect(BASE_URL . '/admin/users.php');
}

// Search
$search = trim($_GET['q'] ?? '');
$sql    = "SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) as order_count, (SELECT COALESCE(SUM(total_amount),0) FROM orders o WHERE o.user_id = u.id AND o.status != 'cancelled') as total_spent FROM users u WHERE 1=1";
$params = [];
if ($search) { $sql .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)"; $params = array_fill(0, 3, "%$search%"); }
$sql .= " ORDER BY u.created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

adminHeader('Quản lý Khách hàng');
?>

<!-- Search -->
<div class="admin-card mb-3" style="padding:1rem 1.2rem;">
    <form method="GET" style="display:flex;gap:.8rem;align-items:center;">
        <input type="text" name="q" class="admin-form-control" style="max-width:300px;"
               placeholder="Tìm theo tên, email, SĐT..." value="<?= sanitize($search) ?>">
        <button type="submit" class="btn-admin-primary"><i class="bi bi-search"></i> Tìm</button>
        <?php if ($search): ?>
        <a href="users.php" class="btn-admin-sm btn-edit">Xóa</a>
        <?php endif; ?>
    </form>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h5><i class="bi bi-people me-2"></i>Khách hàng (<?= count($users) ?>)</h5>
    </div>
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Địa chỉ</th><th>Đơn hàng</th><th>Tổng chi tiêu</th><th>Ngày đăng ký</th><th>Thao tác</th></tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                <tr><td colspan="9" style="text-align:center;padding:2rem;color:#999;">Không có khách hàng</td></tr>
                <?php else: foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td style="font-weight:600;"><?= sanitize($u['full_name']) ?></td>
                    <td style="font-size:.82rem;"><?= sanitize($u['email']) ?></td>
                    <td><?= sanitize($u['phone'] ?? '—') ?></td>
                    <td style="font-size:.78rem;max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?= $u['address'] ? sanitize($u['address']) : '—' ?>
                    </td>
                    <td style="text-align:center;">
                        <span style="font-weight:700;color:var(--admin-accent);"><?= $u['order_count'] ?></span>
                    </td>
                    <td style="font-weight:600;color:#16a34a;font-size:.85rem;"><?= formatPrice($u['total_spent']) ?></td>
                    <td style="font-size:.78rem;color:#999;"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <a href="orders.php?search=<?= urlencode($u['email']) ?>" class="btn-admin-sm btn-view" title="Xem đơn hàng">
                            <i class="bi bi-bag"></i>
                        </a>
                        <a href="?action=delete&id=<?= $u['id'] ?>" class="btn-admin-sm btn-delete ms-1"
                           onclick="return confirm('Xóa người dùng này?')" title="Xóa">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php adminFooter(); ?>
