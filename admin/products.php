<?php
require_once __DIR__ . '/includes/admin-bootstrap.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errors = [];

// Lấy danh mục cho select
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// ============ HANDLE ADD / EDIT ============
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $catId  = (int)($_POST['category_id'] ?? 0);
    $name   = trim($_POST['name'] ?? '');
    $price  = (int)($_POST['price'] ?? 0);
    $desc   = trim($_POST['description'] ?? '');
    $stock  = max(0, (int)($_POST['stock'] ?? 100));
    $featured = isset($_POST['is_featured']) ? 1 : 0;
    $editId = (int)($_POST['edit_id'] ?? 0);

    if (!$catId)     $errors[] = 'Vui lòng chọn danh mục.';
    if (!$name)      $errors[] = 'Tên sản phẩm không được để trống.';
    if ($price <= 0) $errors[] = 'Giá phải lớn hơn 0.';

    $imageFile = null;
    if (!empty($_FILES['image']['name'])) {
        $result = uploadImage($_FILES['image'], $editId > 0 ? ($_POST['old_image'] ?? '') : '');
        if (is_array($result) && isset($result['error'])) {
            $errors[] = $result['error'];
        } else {
            $imageFile = $result;
        }
    }

    if (empty($errors)) {
        if ($editId > 0) {
            if ($imageFile) {
                $stmt = $db->prepare("UPDATE products SET category_id=?, name=?, price=?, description=?, stock=?, is_featured=?, image=? WHERE id=?");
                $stmt->execute([$catId, $name, $price, $desc, $stock, $featured, $imageFile, $editId]);
            } else {
                $stmt = $db->prepare("UPDATE products SET category_id=?, name=?, price=?, description=?, stock=?, is_featured=? WHERE id=?");
                $stmt->execute([$catId, $name, $price, $desc, $stock, $featured, $editId]);
            }
            setFlash('success', 'Đã cập nhật sản phẩm.');
        } else {
            $imageName = $imageFile ?? 'default.jpg';
            $stmt = $db->prepare("INSERT INTO products (category_id, name, price, description, stock, is_featured, image) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$catId, $name, $price, $desc, $stock, $featured, $imageName]);
            setFlash('success', 'Đã thêm sản phẩm mới.');
        }
        redirect(BASE_URL . '/admin/products.php');
    }
}

// ============ HANDLE DELETE ============
if ($action === 'delete' && $id > 0) {
    $stmt = $db->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $prod = $stmt->fetch();
    if ($prod && $prod['image'] && $prod['image'] !== 'default.jpg') {
        @unlink(UPLOAD_DIR . $prod['image']);
    }
    $db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
    setFlash('success', 'Đã xóa sản phẩm.');
    redirect(BASE_URL . '/admin/products.php');
}

// Lấy product để edit
$editProd = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$id]);
    $editProd = $stmt->fetch();
}

// Lọc theo danh mục
$catFilter = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search    = trim($_GET['q'] ?? '');
$sql       = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params    = [];
if ($catFilter) { $sql .= " AND p.category_id=?"; $params[] = $catFilter; }
if ($search)    { $sql .= " AND p.name LIKE ?"; $params[] = "%$search%"; }
$sql .= " ORDER BY p.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$showForm = ($action === 'add' || $action === 'edit' || !empty($errors));

adminHeader('Quản lý Sản phẩm');
?>

<!-- Search bar -->
<div class="admin-card mb-3" style="padding:1rem 1.2rem;">
    <form method="GET" style="display:flex;gap:.8rem;align-items:center;flex-wrap:wrap;">
        <input type="text" name="q" class="admin-form-control" style="max-width:240px;" placeholder="Tìm theo tên..." value="<?= sanitize($search) ?>">
        <select name="cat" class="admin-form-control" style="max-width:200px;">
            <option value="">-- Tất cả danh mục --</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $catFilter === (int)$cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-admin-primary"><i class="bi bi-search"></i> Lọc</button>
        <?php if ($search || $catFilter): ?>
        <a href="products.php" class="btn-admin-sm btn-edit">Xóa bộ lọc</a>
        <?php endif; ?>
    </form>
</div>

<div style="display:grid;grid-template-columns:<?= $showForm ? '1fr 400px' : '1fr' ?>;gap:1.2rem;align-items:start;">

    <!-- Product List -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-cup me-2"></i>Sản phẩm (<?= count($products) ?>)</h5>
            <a href="?action=add" class="btn-admin-primary"><i class="bi bi-plus"></i> Thêm SP</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr><th>Ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Kho</th><th>Nổi bật</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:2rem;color:#999;">Không có sản phẩm nào</td></tr>
                    <?php else: foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <img src="<?= getProductImage($p['image']) ?>" alt=""
                                 style="width:44px;height:44px;border-radius:8px;object-fit:cover;"
                                 onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=88&h=88&fit=crop'">
                        </td>
                        <td style="font-weight:600;max-width:180px;">
                            <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= sanitize($p['name']) ?></div>
                        </td>
                        <td>
                            <span style="background:#f0e8d8;color:#6f3d1f;padding:.2rem .6rem;border-radius:6px;font-size:.75rem;font-weight:500;">
                                <?= sanitize($p['cat_name']) ?>
                            </span>
                        </td>
                        <td style="font-weight:600;color:var(--admin-accent);"><?= formatPrice($p['price']) ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td>
                            <?php if ($p['is_featured']): ?>
                            <span style="color:#f59e0b;"><i class="bi bi-star-fill"></i></span>
                            <?php else: ?>
                            <span style="color:#ccc;"><i class="bi bi-star"></i></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?action=edit&id=<?= $p['id'] ?>" class="btn-admin-sm btn-edit" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <a href="?action=delete&id=<?= $p['id'] ?>" class="btn-admin-sm btn-delete ms-1"
                               onclick="return confirm('Xóa sản phẩm này?')" title="Xóa"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Form -->
    <?php if ($showForm): ?>
    <div class="admin-card" style="position:sticky;top:80px;">
        <div class="admin-card-header">
            <h5><i class="bi bi-<?= $editProd ? 'pencil' : 'plus-circle' ?> me-2"></i><?= $editProd ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h5>
        </div>
        <div class="admin-card-body" style="max-height:calc(100vh - 180px);overflow-y:auto;">
            <?php if (!empty($errors)): ?>
            <div class="alert alert-danger mb-3" style="font-size:.82rem;border-radius:8px;">
                <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <?php if ($editProd): ?>
                <input type="hidden" name="edit_id" value="<?= $editProd['id'] ?>">
                <input type="hidden" name="old_image" value="<?= sanitize($editProd['image']) ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="admin-label">Danh mục *</label>
                    <select name="category_id" class="admin-form-control">
                        <option value="">-- Chọn danh mục --</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= (isset($_POST['category_id']) ? (int)$_POST['category_id'] : ($editProd['category_id'] ?? 0)) == $cat['id'] ? 'selected' : '' ?>>
                            <?= sanitize($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="admin-label">Tên sản phẩm *</label>
                    <input type="text" class="admin-form-control" name="name"
                           value="<?= $editProd ? sanitize($editProd['name']) : (isset($_POST['name']) ? sanitize($_POST['name']) : '') ?>"
                           placeholder="Cappuccino" required>
                </div>
                <div class="form-group">
                    <label class="admin-label">Giá (VNĐ) *</label>
                    <input type="number" class="admin-form-control" name="price" min="0" step="1000"
                           value="<?= $editProd ? $editProd['price'] : (isset($_POST['price']) ? (int)$_POST['price'] : '') ?>"
                           placeholder="55000" required>
                </div>
                <div class="form-group">
                    <label class="admin-label">Số lượng trong kho</label>
                    <input type="number" class="admin-form-control" name="stock" min="0"
                           value="<?= $editProd ? $editProd['stock'] : (isset($_POST['stock']) ? (int)$_POST['stock'] : 100) ?>">
                </div>
                <div class="form-group">
                    <label class="admin-label">Mô tả</label>
                    <textarea class="admin-form-control" name="description" rows="3"
                              placeholder="Mô tả sản phẩm..."><?= $editProd ? sanitize($editProd['description']) : (isset($_POST['description']) ? sanitize($_POST['description']) : '') ?></textarea>
                </div>
                <div class="form-group">
                    <label class="admin-label">Ảnh sản phẩm</label>
                    <?php if ($editProd && $editProd['image']): ?>
                    <div class="mb-2">
                        <img src="<?= getProductImage($editProd['image']) ?>" style="height:70px;border-radius:8px;"
                             onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=140&h=140&fit=crop'">
                    </div>
                    <?php endif; ?>
                    <div class="upload-area" onclick="document.getElementById('imgInput').click()">
                        <i class="bi bi-cloud-upload" style="font-size:1.5rem;color:var(--admin-accent);"></i>
                        <div style="font-size:.82rem;color:#999;margin-top:.4rem;">Click để upload ảnh</div>
                        <div style="font-size:.75rem;color:#bbb;">JPG, PNG, WebP - Tối đa 5MB</div>
                    </div>
                    <input type="file" id="imgInput" name="image" accept="image/*" style="display:none;"
                           onchange="previewImg(this)">
                    <img id="imgPreview" style="display:none;height:70px;border-radius:8px;margin-top:.5rem;">
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
                        <input type="checkbox" name="is_featured" <?= ($editProd && $editProd['is_featured']) ? 'checked' : '' ?>>
                        <span class="admin-label" style="margin:0;">Sản phẩm nổi bật</span>
                    </label>
                </div>
                <div style="display:flex;gap:.6rem;">
                    <button type="submit" class="btn-admin-primary flex-grow-1">
                        <i class="bi bi-check-lg"></i> <?= $editProd ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?>
                    </button>
                    <a href="products.php" class="btn-admin-sm btn-edit px-3">Hủy</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function previewImg(input) {
    const preview = document.getElementById('imgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php adminFooter(); ?>
