<?php
$pageTitle = 'Đăng ký';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

if (isLoggedIn()) redirect(BASE_URL . '/profile.php');

$db = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $password  = $_POST['password']        ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $address   = trim($_POST['address']   ?? '');

    if (empty($full_name))                        $errors[] = 'Vui lòng nhập họ tên.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
    if (!empty($phone) && !preg_match('/^[0-9]{9,11}$/', $phone)) $errors[] = 'Số điện thoại không hợp lệ.';
    if (strlen($password) < 6)                    $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    if ($password !== $confirm)                   $errors[] = 'Xác nhận mật khẩu không khớp.';

    if (empty($errors)) {
        // Kiểm tra email tồn tại
        $check = $db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'Email này đã được đăng ký. Vui lòng dùng email khác.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $db->prepare("INSERT INTO users (full_name, email, phone, password, address) VALUES (?,?,?,?,?)");
            $stmt->execute([$full_name, $email, $phone, $hashed, $address]);

            // Auto login
            $userId = $db->lastInsertId();
            $_SESSION['user_id']    = $userId;
            $_SESSION['user_name']  = $full_name;
            $_SESSION['user_email'] = $email;

            setFlash('success', 'Đăng ký thành công! Chào mừng bạn, <strong>' . sanitize($full_name) . '</strong>!');
            redirect(BASE_URL . '/index.php');
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="auth-wrapper">
<div class="container">
    <div class="auth-card" style="max-width:540px;">
        <div class="auth-logo">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <h3 class="text-center mb-1 font-serif" style="color:var(--coffee-primary);">Tạo Tài Khoản</h3>
        <p class="text-center text-muted mb-4" style="font-size:.9rem;">Đăng ký để theo dõi đơn hàng và nhận ưu đãi 20%</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" name="full_name"
                               placeholder="Nguyễn Văn A"
                               value="<?= isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '' ?>"
                               required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" name="email"
                               placeholder="email@example.com"
                               value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>"
                               required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Số điện thoại</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="tel" class="form-control" name="phone"
                               placeholder="0901234567"
                               value="<?= isset($_POST['phone']) ? sanitize($_POST['phone']) : '' ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" name="password" placeholder="Ít nhất 6 ký tự" id="pw1" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" name="confirm_password" placeholder="Nhập lại mật khẩu" id="pw2" required>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Địa chỉ</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" class="form-control" name="address"
                               placeholder="Địa chỉ giao hàng (tùy chọn)"
                               value="<?= isset($_POST['address']) ? sanitize($_POST['address']) : '' ?>">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-coffee w-100 py-2 mt-4 mb-3">
                <i class="bi bi-person-check me-2"></i>Đăng ký
            </button>
        </form>

        <p class="text-center text-muted mb-0" style="font-size:.9rem;">
            Đã có tài khoản?
            <a href="login.php" class="fw-semibold" style="color:var(--coffee-medium);">Đăng nhập ngay</a>
        </p>
    </div>
</div>
</main>

<?php include 'includes/footer.php'; ?>
