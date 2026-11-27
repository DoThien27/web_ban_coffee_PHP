<?php
$pageTitle = 'Thực đơn';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$db = getDB();

// Lấy danh mục
$categories = $db->query("SELECT id, name, description, COALESCE(icon,'bi-cup-hot') as icon FROM categories ORDER BY id")->fetchAll();

// Lọc theo danh mục
$catFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search    = isset($_GET['q']) ? sanitize($_GET['q']) : '';

// Query sản phẩm
$sql    = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];
if ($catFilter > 0) { $sql .= " AND p.category_id = ?"; $params[] = $catFilter; }
if ($search !== '')  { $sql .= " AND p.name LIKE ?"; $params[] = "%$search%"; }
$sql .= " ORDER BY p.is_featured DESC, p.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Banner -->
<div class="page-banner">
    <div class="container">
        <h1 class="mb-2"><i class="bi bi-grid me-2"></i>Thực Đơn</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item active">Thực đơn</li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-4">
<div class="container">

    <!-- Filter Bar -->
    <div class="filter-bar d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between">
        <!-- Category Filters -->
        <div class="d-flex flex-wrap gap-2">
            <button class="filter-btn <?= $catFilter === 0 ? 'active' : '' ?>" data-cat="all" onclick="filterCat(0)">
                <i class="bi bi-grid me-1"></i>Tất cả
            </button>
            <?php foreach ($categories as $cat): ?>
            <button class="filter-btn <?= $catFilter === (int)$cat['id'] ? 'active' : '' ?>" 
                    data-cat="<?= $cat['id'] ?>" onclick="filterCat(<?= $cat['id'] ?>)">
                <i class="bi <?= sanitize($cat['icon']) ?> me-1"></i><?= sanitize($cat['name']) ?>
            </button>
            <?php endforeach; ?>
        </div>
        <!-- Search -->
        <div class="position-relative" style="min-width:240px;">
            <input type="text" id="productSearch" class="form-control ps-4"
                   placeholder="Tìm kiếm thức uống..."
                   value="<?= $search ?>">
            <i class="bi bi-search position-absolute text-muted" style="left:12px;top:50%;transform:translateY(-50%);"></i>
        </div>
    </div>

    <!-- Results Count -->
    <div class="mb-3 text-muted" style="font-size:.88rem;">
        Hiển thị <strong id="productCount"><?= count($products) ?></strong> sản phẩm
    </div>

    <!-- Products Grid -->
    <div class="row g-4" id="productGrid">
        <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-search"></i>
                <h5>Không tìm thấy sản phẩm</h5>
                <p>Thử tìm kiếm với từ khóa khác</p>
                <a href="menu.php" class="btn btn-coffee mt-2">Xem tất cả sản phẩm</a>
            </div>
        </div>
        <?php else: ?>
        <?php foreach ($products as $p): ?>
        <div class="col-6 col-md-4 col-lg-3 product-item"
             data-cat="<?= $p['category_id'] ?>"
             data-name="<?= strtolower(sanitize($p['name'])) ?>">
            <div class="product-card h-100">
                <div class="img-wrap">
                    <img src="<?= getProductImage($p['image']) ?>"
                         alt="<?= sanitize($p['name']) ?>" loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'">
                    <?php if ($p['is_featured']): ?>
                    <span class="badge-featured"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="cat-label"><?= sanitize($p['cat_name']) ?></div>
                    <div class="product-name"><?= sanitize($p['name']) ?></div>
                    <div class="product-desc"><?= truncate(sanitize($p['description']), 65) ?></div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="product-price"><?= formatPrice($p['price']) ?></span>
                    </div>
                    <div class="card-actions">
                        <a href="product.php?id=<?= $p['id'] ?>" class="btn-view-sm" title="Xem chi tiết">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="cart-action.php?action=add&id=<?= $p['id'] ?>&size=M&qty=1" class="btn-add-cart">
                            <i class="bi bi-bag-plus"></i> Thêm vào giỏ
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php endif; ?>
    </div>

    <!-- No Results via JS filter -->
    <div id="noResults" class="empty-state" style="display:none;">
        <i class="bi bi-search"></i>
        <h5>Không tìm thấy sản phẩm</h5>
        <p>Thử tìm kiếm với từ khóa khác</p>
    </div>

</div>
</main>

<script>
function filterCat(catId) {
    window.location.href = 'menu.php' + (catId > 0 ? '?category=' + catId : '');
}
</script>

<?php include 'includes/footer.php'; ?>
