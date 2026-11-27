<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../includes/functions.php';

if (isAdmin()) {
    header('Location: ' . BASE_URL . '/admin/index.php');
    exit;
}

$db = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username)) $errors[] = 'Vui lòng nhập tên đăng nhập.';
    if (empty($password)) $errors[] = 'Vui lòng nhập mật khẩu.';

    if (empty($errors)) {
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: ' . BASE_URL . '/admin/index.php');
            exit;
        } else {
            $errors[] = 'Tên đăng nhập hoặc mật khẩu không đúng.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Đăng nhập | <?= SITE_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --coffee-dark:#140B06; --admin-accent:#C88A36; --admin-accent2:#E5B263; }
        body {
            background: radial-gradient(circle at 20% 20%, rgba(200,138,54,.16), transparent 45%),
                        linear-gradient(145deg, var(--coffee-dark) 0%, #23140C 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .login-card {
            background: #fff;
            border-radius: 24px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 28px 64px rgba(0,0,0,.42);
            border: 1px solid rgba(255,255,255,.1);
        }
        .login-logo {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, #23140C, #4A2B18);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--admin-accent2);
            margin: 0 auto 1.25rem;
            box-shadow: 0 10px 24px rgba(20,11,6,.22);
        }
        .form-control {
            border: 1px solid #DFD3C5;
            border-radius: 10px;
            padding: .68rem 1rem;
            font-size: .92rem;
            background: #FDFBF8;
        }
        .form-control:focus { border-color: var(--admin-accent); box-shadow: 0 0 0 3px rgba(200,138,54,.14); background: #fff; }
        .btn-login {
            background: linear-gradient(135deg, var(--admin-accent), var(--admin-accent2));
            color: #140B06;
            border: none;
            border-radius: 999px;
            padding: .75rem;
            font-weight: 700;
            width: 100%;
            font-size: .95rem;
            transition: all .25s ease;
            box-shadow: 0 8px 20px rgba(200,138,54,.3);
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(200,138,54,.4); }
        .hint { background: #FAF7F2; border: 1px solid rgba(35,20,12,.08); border-radius: 10px; padding: .7rem .95rem; font-size: .8rem; color: #6E5B50; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo"><i class="bi bi-cup-hot-fill"></i></div>
    <h4 class="text-center mb-1 fw-bold" style="font-family:'Playfair Display',serif;color:#1e0f00;">Quản Trị Viên</h4>
    <p class="text-center text-muted mb-4" style="font-size:.85rem;"><?= SITE_NAME ?> Admin Panel</p>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger" style="border-radius:8px;font-size:.85rem;">
        <i class="bi bi-exclamation-triangle me-2"></i><?= sanitize($errors[0]) ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.85rem;color:#3e1f00;">Tên đăng nhập</label>
            <div class="input-group">
                <span class="input-group-text" style="background:#fdf6ec;border-color:#e8d8c8;"><i class="bi bi-person" style="color:#6f3d1f;"></i></span>
                <input type="text" class="form-control" name="username"
                       value="<?= isset($_POST['username']) ? sanitize($_POST['username']) : '' ?>"
                       placeholder="admin" autocomplete="username">
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold" style="font-size:.85rem;color:#3e1f00;">Mật khẩu</label>
            <div class="input-group">
                <span class="input-group-text" style="background:#fdf6ec;border-color:#e8d8c8;"><i class="bi bi-lock" style="color:#6f3d1f;"></i></span>
                <input type="password" class="form-control" name="password" placeholder="••••••••" autocomplete="current-password">
            </div>
        </div>
        <button type="submit" class="btn-login mb-3">
            <i class="bi bi-shield-lock me-2"></i>Đăng nhập
        </button>
    </form>

    <div class="hint">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Tài khoản mặc định:</strong> admin / admin123
    </div>

    <div class="text-center mt-3" style="font-size:.8rem;">
        <a href="<?= BASE_URL ?>/index.php" style="color:#6f3d1f;">
            <i class="bi bi-arrow-left me-1"></i>Về trang web
        </a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
