<?php
require_once __DIR__ . '/includes/admin-bootstrap.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];

// ============ HANDLE ADD / EDIT ============
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? 'bi-cup-hot');

    if (empty($name)) $errors[] = 'Tên danh mục không được để trống.';

    if (empty($errors)) {
        if (isset($_POST['edit_id']) && (int)$_POST['edit_id'] > 0) {
            $stmt = $db->prepare("UPDATE categories SET name=?, description=?, icon=? WHERE id=?");
            $stmt->execute([$name, $desc, $icon, (int)$_POST['edit_id']]);
            setFlash('success', 'Đã cập nhật danh mục thành công.');
        } else {
            $stmt = $db->prepare("INSERT INTO categories (name, description, icon) VALUES (?,?,?)");
            $stmt->execute([$name, $desc, $icon]);
            setFlash('success', 'Đã thêm danh mục mới thành công.');
        }
        redirect(BASE_URL . '/admin/categories.php');
    }
}

// ============ HANDLE DELETE ============
if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
    setFlash('success', 'Đã xóa danh mục.');
    redirect(BASE_URL . '/admin/categories.php');
}

// Lấy category để edit
$editCat = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$id]);
    $editCat = $stmt->fetch();
}

// Lấy tất cả danh mục
$categories = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.id")->fetchAll();

adminHeader('Quản lý Danh mục');
$showForm = ($action === 'add' || $action === 'edit' || !empty($errors));
?>

<div style="display:grid;grid-template-columns:<?= $showForm ? '1fr 360px' : '1fr' ?>;gap:1.2rem;">

    <!-- Category List -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-grid me-2"></i>Danh mục (<?= count($categories) ?>)</h5>
            <a href="?action=add" class="btn-admin-primary"><i class="bi bi-plus"></i> Thêm danh mục</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Icon</th><th>Tên danh mục</th><th>Mô tả</th><th>Số SP</th><th>Ngày tạo</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:2rem;color:#999;">Chưa có danh mục nào</td></tr>
                    <?php else: foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><i class="bi <?= sanitize($cat['icon']) ?>" style="font-size:1.2rem;color:var(--admin-accent);"></i></td>
                        <td style="font-weight:600;"><?= sanitize($cat['name']) ?></td>
                        <td style="color:#777;font-size:.8rem;"><?= truncate(sanitize($cat['description']), 50) ?></td>
                        <td><span style="font-weight:600;"><?= $cat['product_count'] ?></span></td>
                        <td style="font-size:.8rem;color:#999;"><?= date('d/m/Y', strtotime($cat['created_at'])) ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $cat['id'] ?>" class="btn-admin-sm btn-edit" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $cat['id'] ?>" class="btn-admin-sm btn-delete ms-1"
                               onclick="return confirm('Xóa danh mục này? Toàn bộ sản phẩm trong danh mục cũng sẽ bị xóa!')"
                               title="Xóa"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Form -->
    <?php if ($showForm): ?>
    <div class="admin-card" style="height:fit-content;position:sticky;top:80px;">
        <div class="admin-card-header">
            <h5><i class="bi bi-<?= $editCat ? 'pencil' : 'plus-circle' ?> me-2"></i><?= $editCat ? 'Sửa danh mục' : 'Thêm danh mục' ?></h5>
        </div>
        <div class="admin-card-body">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger mb-3" style="font-size:.82rem;border-radius:8px;">
                <?= implode('<br>', array_map('sanitize', $errors)) ?>
            </div>
            <?php endif; ?>
            <form method="POST">
                <?php if ($editCat): ?>
                <input type="hidden" name="edit_id" value="<?= $editCat['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label class="admin-label">Tên danh mục *</label>
                    <input type="text" class="admin-form-control" name="name"
                           value="<?= $editCat ? sanitize($editCat['name']) : (isset($_POST['name']) ? sanitize($_POST['name']) : '') ?>"
                           placeholder="Cà Phê Truyền Thống" required>
                </div>
                <div class="form-group">
                    <label class="admin-label">Bootstrap Icon</label>
                    <input type="text" class="admin-form-control" name="icon"
                           value="<?= $editCat ? sanitize($editCat['icon']) : (isset($_POST['icon']) ? sanitize($_POST['icon']) : 'bi-cup-hot') ?>"
                           placeholder="bi-cup-hot">
                    <small style="color:#999;font-size:.75rem;">Tham khảo: <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a></small>
                </div>
                <div class="form-group">
                    <label class="admin-label">Mô tả</label>
                    <textarea class="admin-form-control" name="description" rows="3"
                              placeholder="Mô tả ngắn về danh mục..."><?= $editCat ? sanitize($editCat['description']) : (isset($_POST['description']) ? sanitize($_POST['description']) : '') ?></textarea>
                </div>
                <div style="display:flex;gap:.6rem;">
                    <button type="submit" class="btn-admin-primary flex-grow-1">
                        <i class="bi bi-check-lg"></i> <?= $editCat ? 'Lưu thay đổi' : 'Thêm danh mục' ?>
                    </button>
                    <a href="categories.php" class="btn-admin-sm btn-edit px-3">Hủy</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php adminFooter(); ?>
