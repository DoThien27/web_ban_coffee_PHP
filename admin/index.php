<?php
require_once __DIR__ . '/includes/admin-bootstrap.php';
requireAdmin();

$db = getDB();

// Thống kê tổng quan
$stats = [
    'orders_today' => $db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
    'revenue_today'=> $db->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'")->fetchColumn(),
    'orders_total' => $db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'revenue_total'=> $db->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status != 'cancelled'")->fetchColumn(),
    'products'     => $db->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'users'        => $db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
];

// Đơn hàng mới nhất
$recentOrders = $db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8")->fetchAll();

// Doanh thu 7 ngày gần nhất
$revenue7d = $db->query("SELECT DATE(created_at) as d, SUM(total_amount) as total FROM orders WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND status != 'cancelled' GROUP BY DATE(created_at) ORDER BY d")->fetchAll();

adminHeader('Dashboard');
?>

<style>
.stat-icon.orange  { background: #fff8e1; color: #f59e0b; }
.stat-icon.blue    { background: #e0f2fe; color: #0284c7; }
.stat-icon.green   { background: #dcfce7; color: #16a34a; }
.stat-icon.purple  { background: #ede9fe; color: #7c3aed; }
.stat-icon.coffee  { background: rgba(212,168,83,.15); color: #d4a853; }
.stat-icon.red     { background: #fee2e2; color: #dc2626; }
</style>

<!-- Stats -->
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem;">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="bi bi-bag-check"></i></div>
        <div>
            <div class="stat-number"><?= number_format($stats['orders_today']) ?></div>
            <div class="stat-label">Đơn hàng hôm nay</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-currency-dollar"></i></div>
        <div>
            <div class="stat-number" style="font-size:1.1rem;"><?= formatPrice($stats['revenue_today']) ?></div>
            <div class="stat-label">Doanh thu hôm nay</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="bi bi-bag"></i></div>
        <div>
            <div class="stat-number"><?= number_format($stats['orders_total']) ?></div>
            <div class="stat-label">Tổng đơn hàng</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon coffee"><i class="bi bi-graph-up"></i></div>
        <div>
            <div class="stat-number" style="font-size:1.1rem;"><?= formatPrice($stats['revenue_total']) ?></div>
            <div class="stat-label">Tổng doanh thu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="bi bi-cup"></i></div>
        <div>
            <div class="stat-number"><?= $stats['products'] ?></div>
            <div class="stat-label">Sản phẩm</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="bi bi-people"></i></div>
        <div>
            <div class="stat-number"><?= $stats['users'] ?></div>
            <div class="stat-label">Khách hàng</div>
        </div>
    </div>
</div>

<div class="admin-dashboard-grid">

    <!-- Recent Orders -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-list-ul me-2"></i>Đơn hàng mới nhất</h5>
            <a href="orders.php" class="btn-admin-sm btn-view">Xem tất cả</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentOrders)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:2rem;color:#999;">Chưa có đơn hàng</td></tr>
                    <?php else: foreach ($recentOrders as $o):
                        $s = getOrderStatusLabel($o['status']);
                    ?>
                    <tr>
                        <td style="font-weight:600;">#<?= str_pad($o['id'], 6, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <div style="font-weight:500;"><?= sanitize($o['customer_name']) ?></div>
                            <div style="font-size:.75rem;color:#999;"><?= sanitize($o['phone']) ?></div>
                        </td>
                        <td style="font-weight:600;color:var(--admin-accent);"><?= formatPrice($o['total_amount']) ?></td>
                        <td><?= getPaymentLabel($o['payment_method']) ?></td>
                        <td><span class="badge-status badge-<?= $o['status'] ?>"><?= $s['label'] ?></span></td>
                        <td style="font-size:.75rem;color:#999;"><?= date('H:i d/m', strtotime($o['created_at'])) ?></td>
                        <td><a href="orders-detail.php?id=<?= $o['id'] ?>" class="btn-admin-sm btn-view"><i class="bi bi-eye"></i></a></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Links -->
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="admin-card">
            <div class="admin-card-header"><h5><i class="bi bi-lightning me-2"></i>Thao tác nhanh</h5></div>
            <div class="admin-card-body" style="display:flex;flex-direction:column;gap:.6rem;">
                <a href="products.php?action=add" class="btn-admin-primary w-100 justify-content-center">
                    <i class="bi bi-plus-circle"></i> Thêm sản phẩm
                </a>
                <a href="categories.php?action=add" class="btn-admin-primary w-100 justify-content-center" style="background:rgba(212,168,83,.15);color:var(--admin-accent);">
                    <i class="bi bi-tag"></i> Thêm danh mục
                </a>
                <a href="orders.php?status=pending" class="btn-admin-primary w-100 justify-content-center" style="background:#fff8e1;color:#f59e0b;">
                    <i class="bi bi-clock"></i> Đơn chờ xác nhận
                </a>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><h5><i class="bi bi-pie-chart me-2"></i>Trạng thái đơn hàng</h5></div>
            <div class="admin-card-body">
                <?php
                $orderStats = $db->query("SELECT status, COUNT(*) as cnt FROM orders GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
                $statusList = ['pending','confirmed','preparing','delivering','completed','cancelled'];
                foreach ($statusList as $s):
                    $count = $orderStats[$s] ?? 0;
                    $info  = getOrderStatusLabel($s);
                ?>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;">
                    <span class="badge-status badge-<?= $s ?>"><?= $info['label'] ?></span>
                    <strong><?= $count ?></strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>

<?php adminFooter(); ?>
