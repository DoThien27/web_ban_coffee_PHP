<?php
// ====================================================
// Helper Functions
// ====================================================

/**
 * Làm sạch dữ liệu đầu vào (null-safe cho PHP 8.1+)
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim((string)($data ?? ''))));
}

/**
 * Chuyển hướng trang
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Format giá tiền VNĐ
 */
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . 'đ';
}

/**
 * Kiểm tra đăng nhập người dùng
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Kiểm tra đăng nhập admin
 */
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

/**
 * Lấy tổng số sản phẩm trong giỏ hàng
 */
function getCartCount() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return 0;
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

/**
 * Tính tổng giá trị giỏ hàng
 */
function getCartTotal() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return 0;
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

/**
 * Lấy URL ảnh sản phẩm
 */
function getProductImage($image) {
    $path = __DIR__ . '/../uploads/' . $image;
    if (!empty($image) && file_exists($path)) {
        return BASE_URL . '/uploads/' . $image;
    }
    return BASE_URL . '/assets/images/default-product.jpg';
}

/**
 * Hiển thị flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Truncate text (UTF-8 safe, null-safe)
 */
function truncate($text, $length = 80) {
    $text = (string)($text ?? '');
    if (mb_strlen($text, 'UTF-8') <= $length) return $text;
    return mb_substr($text, 0, $length, 'UTF-8') . '...';
}

/**
 * Upload ảnh sản phẩm
 */
function uploadImage($file, $oldImage = '') {
    if ($file['error'] !== UPLOAD_ERR_OK) return $oldImage;

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return ['error' => 'Chỉ chấp nhận file ảnh (jpg, jpeg, png, gif, webp)'];
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['error' => 'Kích thước ảnh không được vượt quá 5MB'];
    }

    $newName = uniqid('product_') . '.' . $ext;
    $dest = rtrim(UPLOAD_DIR, '/') . '/' . $newName;

    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        // Xóa ảnh cũ nếu có
        if (!empty($oldImage) && $oldImage !== 'default.jpg') {
            $oldPath = rtrim(UPLOAD_DIR, '/') . '/' . $oldImage;
            if (file_exists($oldPath)) unlink($oldPath);
        }
        return $newName;
    }
    return ['error' => 'Không thể upload ảnh'];
}

/**
 * Lấy nhãn trạng thái đơn hàng
 */
function getOrderStatusLabel($status) {
    $labels = [
        'pending'    => ['label' => 'Chờ xác nhận', 'class' => 'warning'],
        'confirmed'  => ['label' => 'Đã xác nhận',  'class' => 'info'],
        'preparing'  => ['label' => 'Đang pha chế', 'class' => 'primary'],
        'delivering' => ['label' => 'Đang giao',    'class' => 'secondary'],
        'completed'  => ['label' => 'Hoàn thành',   'class' => 'success'],
        'cancelled'  => ['label' => 'Đã hủy',       'class' => 'danger'],
    ];
    return $labels[$status] ?? ['label' => $status, 'class' => 'secondary'];
}

/**
 * Lấy nhãn phương thức thanh toán
 */
function getPaymentLabel($method) {
    return $method === 'transfer' ? 'Chuyển khoản' : 'Tiền mặt';
}

/**
 * Tạo key giỏ hàng từ product_id + size
 */
function cartKey($productId, $size) {
    return $productId . '_' . $size;
}
