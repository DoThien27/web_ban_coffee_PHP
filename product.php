<?php
$pageTitle = 'Chi tiết sản phẩm';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$db = getDB();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { redirect(BASE_URL . '/menu.php'); }

$stmt = $db->prepare("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Sản phẩm không tồn tại.');
    redirect(BASE_URL . '/menu.php');
}

// Sản phẩm liên quan
$related = $db->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT 4");
$related->execute([$product['category_id'], $id]);
$relatedProducts = $related->fetchAll();

$pageTitle = sanitize($product['name']);
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Banner -->
<div class="page-banner">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="menu.php">Thực đơn</a></li>
                <li class="breadcrumb-item active"><?= sanitize($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<main class="py-5">
<div class="container">
    <div class="row g-5 align-items-start">
        <!-- Product Image -->
        <div class="col-md-5">
            <img src="<?= getProductImage($product['image']) ?>"
                 alt="<?= sanitize($product['name']) ?>"
                 class="product-detail-img"
                 onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&h=500&fit=crop'">
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <div class="text-muted mb-2" style="font-size:.8rem;text-transform:uppercase;letter-spacing:1px;">
                <i class="bi bi-tag me-1"></i><?= sanitize($product['cat_name']) ?>
            </div>
            <h1 class="mb-2 font-serif" style="color:var(--coffee-primary);">
                <?= sanitize($product['name']) ?>
            </h1>
            <?php if ($product['is_featured']): ?>
            <span class="badge rounded-pill mb-3" style="background:rgba(200,138,54,.14);color:var(--coffee-medium);padding:.4rem .85rem;"><i class="bi bi-star-fill text-warning me-1"></i>Sản phẩm nổi bật</span>
            <?php endif; ?>
            <div class="mb-3 tabular-nums" id="productPriceDisplay" data-base-price="<?= (float)$product['price'] ?>" style="font-family:'Fraunces',serif;font-size:2.1rem;color:var(--coffee-medium);font-weight:700;">
                <?= formatPrice($product['price']) ?>
            </div>
            <p class="text-muted mb-4"><?= nl2br(sanitize($product['description'])) ?></p>

            <!-- Add to Cart Form -->
            <form action="cart-action.php" method="GET" id="addToCartForm">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <input type="hidden" name="size" value="M" id="selectedSize">

                <!-- Size Selection -->
                <div class="mb-4">
                    <label class="form-label fw-semibold mb-2">Chọn size:</label>
                    <div class="size-group d-flex gap-2 flex-wrap">
                        <?php
                        $sizes = [
                            'S' => ['label' => 'Nhỏ', 'hint' => '-15%'],
                            'M' => ['label' => 'Vừa', 'hint' => 'Chuẩn'],
                            'L' => ['label' => 'Lớn', 'hint' => '+20%'],
                        ];
                        foreach ($sizes as $sKey => $sInfo):
                        ?>
                        <button type="button" class="size-btn <?= $sKey === 'M' ? 'active' : '' ?>" 
                                data-size="<?= $sKey ?>" title="<?= $sInfo['label'] ?>">
                            <span><?= $sKey ?></span>
                            <small style="font-size:.68rem;font-weight:500;opacity:.75;"><?= $sInfo['label'] ?> · <?= $sInfo['hint'] ?></small>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="mb-4">
                    <label class="form-label fw-semibold mb-2">Số lượng:</label>
                    <div class="qty-control">
                        <button type="button" class="qty-btn" data-action="decrease">−</button>
                        <input type="number" name="qty" class="qty-input" value="1" min="1" max="99" id="qtyInput">
                        <button type="button" class="qty-btn" data-action="increase">+</button>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex flex-wrap gap-3">
                    <button type="submit" class="btn btn-coffee btn-lg px-4">
                        <i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng
                    </button>
                    <a href="cart.php" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-bag me-2"></i>Xem giỏ hàng
                    </a>
                </div>
            </form>

            <!-- Extra Info -->
            <div class="row g-3 mt-4 pt-3 border-top">
                <div class="col-4 text-center">
                    <i class="bi bi-clock text-muted fs-4 mb-1"></i>
                    <div style="font-size:.8rem;color:var(--text-muted);">Thời gian pha<br><strong>10-15 phút</strong></div>
                </div>
                <div class="col-4 text-center">
                    <i class="bi bi-truck text-muted fs-4 mb-1"></i>
                    <div style="font-size:.8rem;color:var(--text-muted);">Giao hàng<br><strong>Toàn quốc</strong></div>
                </div>
                <div class="col-4 text-center">
                    <i class="bi bi-shield-check text-muted fs-4 mb-1"></i>
                    <div style="font-size:.8rem;color:var(--text-muted);">Nguyên liệu<br><strong>100% tươi</strong></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-6 pt-5">
        <h3 class="section-title text-center mb-2">Sản Phẩm Liên Quan</h3>
        <div class="section-divider"></div>
        <div class="row g-4 mt-2">
            <?php foreach ($relatedProducts as $rp): ?>
            <div class="col-6 col-md-3">
                <div class="product-card">
                    <div class="img-wrap">
                        <img src="<?= getProductImage($rp['image']) ?>" alt="<?= sanitize($rp['name']) ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'">
                    </div>
                    <div class="card-body">
                        <div class="product-name"><?= sanitize($rp['name']) ?></div>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <span class="product-price"><?= formatPrice($rp['price']) ?></span>
                        </div>
                        <a href="product.php?id=<?= $rp['id'] ?>" class="btn btn-add-cart mt-2">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
</main>

<script>
const sizeMultipliers = { S: 0.85, M: 1, L: 1.2 };
const priceEl = document.getElementById('productPriceDisplay');
const basePrice = parseFloat(priceEl.dataset.basePrice) || 0;

document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const mult = sizeMultipliers[this.dataset.size] || 1;
        const newPrice = Math.round(basePrice * mult);
        priceEl.textContent = newPrice.toLocaleString('vi-VN') + 'đ';
    });
});

document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    const size = document.getElementById('selectedSize').value;
    const qty  = document.getElementById('qtyInput').value;
    this.action = `cart-action.php?action=add&id=<?= $product['id'] ?>&size=${size}&qty=${qty}`;
});
</script>

<?php include 'includes/footer.php'; ?>
