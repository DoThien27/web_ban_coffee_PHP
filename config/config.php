<?php
// ====================================================
// Database Configuration
// ====================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cafe-shop');

// ====================================================
// App Configuration
// ====================================================
define('BASE_URL', 'http://localhost:8080/cafe-shop');
define('SITE_NAME', 'Café Aroma');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');
define('DEFAULT_IMAGE', BASE_URL . '/assets/images/default.jpg');

// ====================================================
// Database Connection (PDO)
// ====================================================
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:30px;background:#fff3cd;border:1px solid #ffc107;border-radius:8px;max-width:600px;margin:50px auto;">
                <h3 style="color:#856404;">⚠️ Lỗi kết nối Database</h3>
                <p>Không thể kết nối đến MySQL. Vui lòng kiểm tra:</p>
                <ul>
                    <li>Laragon đang chạy (Apache + MySQL)</li>
                    <li>Database <strong>coffee_shop</strong> đã được import</li>
                    <li>Thông tin kết nối trong <code>config/config.php</code></li>
                </ul>
                <p><small>Chi tiết lỗi: ' . htmlspecialchars($e->getMessage()) . '</small></p>
            </div>');
        }
    }
    return $pdo;
}
