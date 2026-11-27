<footer class="footer mt-auto py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 reveal from-left">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-logo-wrap"><i class="bi bi-cup-hot-fill"></i></span>
                    <h5 class="text-white mb-0 fw-bold font-serif"><?= SITE_NAME ?></h5>
                </div>
                <p style="color:#9E8B80;font-size:.9rem;line-height:1.7;">Hương vị đích thực, không gian ấm cúng. Chúng tôi mang đến trải nghiệm cà phê thủ công tuyệt vời nhất mỗi ngày.</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 reveal reveal-d1">
                <h6 class="text-white fw-semibold mb-3">Liên kết</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= BASE_URL ?>/index.php">Trang chủ</a></li>
                    <li><a href="<?= BASE_URL ?>/menu.php">Thực đơn</a></li>
                    <li><a href="<?= BASE_URL ?>/cart.php">Giỏ hàng</a></li>
                    <li><a href="<?= BASE_URL ?>/login.php">Đăng nhập</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4 reveal reveal-d2">
                <h6 class="text-white fw-semibold mb-3">Thực đơn</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= BASE_URL ?>/menu.php?category=1">Cà Phê Truyền Thống</a></li>
                    <li><a href="<?= BASE_URL ?>/menu.php?category=2">Cà Phê Máy</a></li>
                    <li><a href="<?= BASE_URL ?>/menu.php?category=3">Trà</a></li>
                    <li><a href="<?= BASE_URL ?>/menu.php?category=4">Đá Xay</a></li>
                    <li><a href="<?= BASE_URL ?>/menu.php?category=5">Bánh Ngọt</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4 reveal reveal-d3">
                <h6 class="text-white fw-semibold mb-3">Liên hệ</h6>
                <ul class="list-unstyled footer-contacts">
                    <li><i class="bi bi-geo-alt-fill text-warning"></i> 123 Đường Cà Phê, Q.1, TP.HCM</li>
                    <li><i class="bi bi-telephone-fill text-warning"></i> <a href="tel:0901234567">0901 234 567</a></li>
                    <li><i class="bi bi-envelope-fill text-warning"></i> <a href="mailto:hello@cafearoma.vn">hello@cafearoma.vn</a></li>
                    <li><i class="bi bi-clock-fill text-warning"></i> 7:00 - 22:00 mỗi ngày</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4" style="opacity:.2;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="small mb-2 mb-md-0" style="color:#8a7065;">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Tất cả quyền được bảo lưu.</p>
            <p class="small mb-0" style="color:#8a7065;">Thiết kế với <i class="bi bi-heart-fill text-danger mx-1"></i> tại Việt Nam</p>
        </div>
    </div>
</footer>

<!-- Scroll to Top -->
<button id="scrollTopBtn" title="Lên đầu trang" aria-label="Scroll to top">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script>const BASE_URL = '<?= BASE_URL ?>';</script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
