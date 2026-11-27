<?php
/**
 * Cart Action Handler
 * Xử lý thêm/cập nhật/xóa sản phẩm trong giỏ hàng
 */
require_once 'config/config.php';
require_once 'config/session.php';
require_once 'includes/functions.php';

$isAjax  = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) || !empty($_POST['action']);
$action  = $_GET['action']  ?? $_POST['action']  ?? '';
$isPost  = $_SERVER['REQUEST_METHOD'] === 'POST';

header('Content-Type: application/json');

function jsonResponse($data) {
    echo json_encode($data);
    exit;
}

function cartSummary() {
    $count = getCartCount();
    $total = getCartTotal();
    $items = [];
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            $items[$key] = [
                'subtotal_formatted' => formatPrice($item['price'] * $item['quantity'])
            ];
        }
    }
    return [
        'success'         => true,
        'count'           => $count,
        'total'           => $total,
        'total_formatted' => formatPrice($total),
        'items'           => $items,
    ];
}

switch ($action) {
    // ------------------------------------------------
    // ADD to cart
    // ------------------------------------------------
    case 'add':
        $productId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
        $size      = isset($_GET['size']) ? strtoupper(trim($_GET['size'])) : (isset($_POST['size']) ? strtoupper(trim($_POST['size'])) : 'M');
        $qty       = isset($_GET['qty'])  ? (int)$_GET['qty']  : (isset($_POST['qty'])  ? (int)$_POST['qty']  : 1);
        $qty       = max(1, min($qty, 99));

        if (!in_array($size, ['S','M','L'])) $size = 'M';

        if (!$productId) {
            if ($isAjax) jsonResponse(['success' => false, 'message' => 'ID sản phẩm không hợp lệ']);
            setFlash('error', 'Sản phẩm không hợp lệ.');
            header('Location: ' . BASE_URL . '/menu.php');
            exit;
        }

        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product) {
            if ($isAjax) jsonResponse(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
            setFlash('error', 'Sản phẩm không tồn tại.');
            header('Location: ' . BASE_URL . '/menu.php');
            exit;
        }

        // Điều chỉnh giá theo size
        $price = (float)$product['price'];
        if ($size === 'L') $price *= 1.2;
        if ($size === 'S') $price *= 0.85;
        $price = round($price);

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        $key = cartKey($productId, $size);
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = min($_SESSION['cart'][$key]['quantity'] + $qty, 99);
        } else {
            $_SESSION['cart'][$key] = [
                'product_id'   => $productId,
                'name'         => $product['name'],
                'image'        => $product['image'],
                'price'        => $price,
                'size'         => $size,
                'quantity'     => $qty,
            ];
        }

        if ($isAjax) {
            jsonResponse(array_merge(cartSummary(), ['message' => 'Đã thêm vào giỏ hàng']));
        }
        setFlash('success', "Đã thêm <strong>{$product['name']}</strong> vào giỏ hàng!");
        $ref = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/menu.php';
        header('Location: ' . $ref);
        exit;

    // ------------------------------------------------
    // UPDATE quantity
    // ------------------------------------------------
    case 'update':
        $key = $_POST['key'] ?? '';
        $qty = max(1, min((int)($_POST['qty'] ?? 1), 99));

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = $qty;
            jsonResponse(cartSummary());
        }
        jsonResponse(['success' => false, 'message' => 'Không tìm thấy sản phẩm']);

    // ------------------------------------------------
    // REMOVE item
    // ------------------------------------------------
    case 'remove':
        $key = $_POST['key'] ?? $_GET['key'] ?? '';
        if (isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
        }
        if ($isPost) {
            jsonResponse(cartSummary());
        }
        setFlash('info', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        header('Location: ' . BASE_URL . '/cart.php');
        exit;

    // ------------------------------------------------
    // CLEAR cart
    // ------------------------------------------------
    case 'clear':
        $_SESSION['cart'] = [];
        setFlash('info', 'Đã xóa toàn bộ giỏ hàng.');
        header('Location: ' . BASE_URL . '/cart.php');
        exit;

    default:
        if ($isAjax) jsonResponse(['success' => false, 'message' => 'Action không hợp lệ']);
        header('Location: ' . BASE_URL . '/cart.php');
        exit;
}
