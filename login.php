<?php
$pageTitle = 'Đăng nhập';
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

if (isLoggedIn()) redirect(BASE_URL . '/profile.php');

$db = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email))    $errors[] = 'Vui lòng nhập email.';
    if (empty($password)) $errors[] = 'Vui lòng nhập mật khẩu.';

    if (empty($errors)) {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            setFlash('success', 'Chào mừng bạn quay trở lại, <strong>' . sanitize($user['full_name']) . '</strong>!');
            $redirect = $_GET['redirect'] ?? BASE_URL . '/index.php';
            redirect($redirect);
        } else {
            $errors[] = 'Email hoặc mật khẩu không chính xác.';
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="auth-wrapper">
<div class="container">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="bi bi-cup-hot-fill"></i>
        </div>
        <h3 class="text-center mb-1 font-serif" style="color:var(--coffee-primary);">Đăng Nhập</h3>
        <p class="text-center text-muted mb-4" style="font-size:.9rem;">Chào mừng bạn quay trở lại với <?= SITE_NAME ?>!</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= sanitize($errors[0]) ?>
        </div>
        <?php endif; ?>

        <form method="POST" id="loginForm" novalidate>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email"
                           placeholder="example@email.com"
                           value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>"
                           autocomplete="email" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password"
                           placeholder="Nhập mật khẩu" autocomplete="current-password" required id="passwordInput">
                    <button class="btn input-group-text" type="button" onclick="togglePass()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-coffee w-100 py-2 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
            </button>
        </form>

        <p class="text-center text-muted mb-0" style="font-size:.9rem;">
            Chưa có tài khoản?
            <a href="register.php" class="fw-semibold" style="color:var(--coffee-medium);">Đăng ký ngay</a>
        </p>
    </div>
</div>
</main>

<script>
function togglePass() {
    const inp = document.getElementById('passwordInput');
    const ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
}
</script>

<?php include 'includes/footer.php'; ?>
