<?php
$pageTitle = 'Trang chủ';
$pageDesc  = 'Café Aroma - Hương vị đích thực, không gian ấm cúng.';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$db = getDB();

// Lấy sản phẩm nổi bật
$featured = $db->query("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 ORDER BY p.id DESC LIMIT 8")->fetchAll();

// Lấy danh mục
$categories = $db->query("SELECT c.id, c.name, COALESCE(c.icon,'bi-cup-hot') as icon, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.id")->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- ================================================
     HERO SECTION
================================================ -->
<section class="hero">
    <!-- Floating particles -->
    <div class="particles-wrap"></div>

    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-stars"></i> Specialty Coffee &amp; Artisanal Bakery
                </div>
                <h1 class="hero-title">
                    Thưởng thức<br>
                    <span class="highlight">Hương Vị</span><br>
                    <span id="heroTyping" style="min-height:1.15em;display:inline-block;">Đích Thực</span>
                </h1>
                <p class="hero-subtitle mt-3">
                    Mỗi tách cà phê là một tác phẩm thủ công. Chúng tôi rang xay tươi mới mỗi ngày từ những hạt Arabica &amp; Robusta tuyển chọn.
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="menu.php" class="btn btn-coffee btn-lg">
                        <i class="bi bi-grid me-1"></i><span>Khám phá thực đơn</span>
                    </a>
                    <a href="menu.php?category=1" class="btn btn-outline-coffee btn-lg">
                        <i class="bi bi-cup-hot me-1"></i>Cà phê đặc sản
                    </a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-number tabular-nums count-up" data-target="50" data-suffix="+">0+</div>
                        <div class="hero-stat-label">Thức uống</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.12);"></div>
                    <div>
                        <div class="hero-stat-number tabular-nums">4.9★</div>
                        <div class="hero-stat-label">Đánh giá</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.12);"></div>
                    <div>
                        <div class="hero-stat-number tabular-nums count-up" data-target="10000" data-suffix="+">0+</div>
                        <div class="hero-stat-label">Khách hàng</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-visual-card">
                    <img src="<?= BASE_URL ?>/assets/images/hero-coffee.png"
                         alt="Cà phê Aroma"
                         class="hero-visual-img"
                         onerror="this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&h=660&fit=crop'">
                    <div class="hero-floating-pill">
                        <div class="pill-icon"><i class="bi bi-award-fill"></i></div>
                        <div>
                            <div class="fw-bold" style="font-size:.9rem;line-height:1.2;">100% Hạt Rang Mộc</div>
                            <div class="text-muted" style="font-size:.75rem;">Pha chế tươi mỗi ngày</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================================================
     FEATURED PRODUCTS
================================================ -->
<section class="section-featured">
    <div class="container">
        <div class="text-center mb-5 reveal from-bottom">
            <span class="section-eyebrow">Signature Selection</span>
            <h2 class="section-title">Sản Phẩm Nổi Bật</h2>
            <p class="section-subtitle">Những thức uống được khách hàng yêu thích nhất tại Café Aroma</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $i => $p): ?>
            <div class="col-6 col-md-4 col-lg-3 reveal reveal-d<?= min($i % 4 + 1, 5) ?>">
                <div class="product-card h-100">
                    <div class="img-wrap">
                        <img src="<?= getProductImage($p['image']) ?>" alt="<?= sanitize($p['name']) ?>"
                             loading="lazy"
                             onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=300&fit=crop'">
                        <span class="badge-featured"><i class="bi bi-star-fill me-1"></i>Nổi bật</span>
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
                                <i class="bi bi-bag-plus"></i> Thêm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5 reveal">
            <a href="menu.php" class="btn btn-coffee btn-lg">
                <i class="bi bi-grid me-2"></i><span>Xem toàn bộ thực đơn</span>
            </a>
        </div>
    </div>
</section>

<!-- ================================================
     CATEGORIES
================================================ -->
<section class="section-categories">
    <div class="container">
        <div class="text-center mb-5 reveal from-bottom">
            <span class="section-eyebrow">Browse Menu</span>
            <h2 class="section-title">Danh Mục Thức Uống</h2>
            <p class="section-subtitle">Khám phá đa dạng thức uống từ cà phê truyền thống đến hiện đại</p>
        </div>
        <div class="row g-3 justify-content-center">
            <?php foreach ($categories as $i => $cat): ?>
            <div class="col-6 col-md-4 col-lg-2 reveal scale-in reveal-d<?= min($i + 1, 5) ?>">
                <a href="menu.php?category=<?= $cat['id'] ?>" class="cat-card">
                    <div class="cat-icon-box">
                        <i class="bi <?= sanitize($cat['icon']) ?> cat-icon"></i>
                    </div>
                    <div class="cat-name"><?= sanitize($cat['name']) ?></div>
                    <div class="cat-count"><?= $cat['product_count'] ?> món</div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================================================
     WHY CHOOSE US
================================================ -->
<section class="section-why">
    <div class="container">
        <div class="text-center mb-5 reveal from-bottom">
            <span class="section-eyebrow">Our Craft</span>
            <h2 class="section-title">Tại Sao Chọn Chúng Tôi?</h2>
        </div>
        <div class="row g-4 text-center">
            <?php
            $whys = [
                ['bi-award', '#C88A36', 'Nguyên liệu Premium', 'Hạt cà phê được tuyển chọn từ các vùng nổi tiếng ở Tây Nguyên và châu Á.'],
                ['bi-lightning-fill', '#0284C7', 'Phục vụ nhanh chóng', 'Đơn hàng được chuẩn bị trong 15 phút, giao tận nơi trong 30 phút.'],
                ['bi-heart-fill', '#E11D48', 'Được yêu thích', 'Hơn 10,000 khách hàng thân thiết tin tưởng và yêu mến Café Aroma.'],
                ['bi-truck', '#059669', 'Giao hàng miễn phí', 'Miễn phí giao hàng cho đơn từ 100,000đ trong bán kính 5km.'],
            ];
            foreach ($whys as $i => $w): ?>
            <div class="col-md-6 col-lg-3 reveal reveal-d<?= $i+1 ?>">
                <div class="why-card">
                    <div class="why-icon" style="background:<?= $w[1] ?>18;color:<?= $w[1] ?>;">
                        <i class="bi <?= $w[0] ?>"></i>
                    </div>
                    <h5 class="font-serif" style="color:var(--coffee-primary);font-size:1.1rem;margin-bottom:.6rem;"><?= $w[2] ?></h5>
                    <p style="color:var(--text-muted);font-size:.86rem;line-height:1.65;margin:0;"><?= $w[3] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================================================
     PROMO SECTION
================================================ -->
<section class="section-promo">
    <div class="container">
        <div class="promo-section p-4 p-md-5 reveal from-bottom">
            <div class="row align-items-center g-4 position-relative" style="z-index:1;">
                <div class="col-lg-7">
                    <div class="promo-badge"><i class="bi bi-gift-fill"></i> Ưu đãi thành viên mới</div>
                    <h2 class="text-white fw-bold mb-3 font-serif" style="font-size:clamp(1.75rem,3vw,2.4rem);">
                        Giảm <span style="color:var(--gold-light);">20%</span> cho đơn hàng đầu tiên
                    </h2>
                    <p class="mb-4" style="color:rgba(255,255,255,.75);font-size:.96rem;line-height:1.7;max-width:520px;">
                        Đăng ký tài khoản và đặt đơn hàng đầu tiên để nhận ngay ưu đãi 20% toàn bộ thực đơn. Áp dụng cả đặt mang về và giao tận nơi.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="register.php" class="btn btn-coffee btn-lg">
                            <i class="bi bi-person-plus me-1"></i><span>Đăng ký ngay</span>
                        </a>
                        <a href="menu.php" class="btn btn-outline-coffee btn-lg">
                            <i class="bi bi-cup-hot me-1"></i>Xem thực đơn
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="promo-metric-card">
                                <div class="font-serif fw-bold" style="font-size:1.6rem;color:var(--gold-light);">Free</div>
                                <div style="font-size:.78rem;color:rgba(255,255,255,.7);">Giao hàng</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="promo-metric-card">
                                <div class="font-serif fw-bold" style="font-size:1.6rem;color:var(--gold-light);">15'</div>
                                <div style="font-size:.78rem;color:rgba(255,255,255,.7);">Pha chế</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="promo-metric-card">
                                <div class="font-serif fw-bold" style="font-size:1.6rem;color:var(--gold-light);">100%</div>
                                <div style="font-size:.78rem;color:rgba(255,255,255,.7);">Tươi mới</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
