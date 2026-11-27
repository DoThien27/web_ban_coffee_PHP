<?php
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
    setFlash('info', 'Bạn đã đăng xuất khỏi tài khoản.');
}
redirect(BASE_URL . '/index.php');
