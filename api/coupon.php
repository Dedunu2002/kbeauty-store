<?php
// api/coupon.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'redirect' => SITE_URL . '/auth/login.php']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$code = strtoupper(trim($input['code'] ?? ''));
$userId = $_SESSION['user_id'];
$db = getDB();

if (!$code) {
    echo json_encode(['success' => false, 'message' => 'Please enter a coupon code']);
    exit;
}

$stmt = $db->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) AND (uses_left IS NULL OR uses_left > 0)");
$stmt->execute([$code]);
$coupon = $stmt->fetch();

if (!$coupon) {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired coupon code 😢']);
    exit;
}

// Get cart subtotal
$stmt = $db->prepare("SELECT SUM(c.quantity * COALESCE(p.sale_price, p.price)) as subtotal FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$userId]);
$cartData = $stmt->fetch();
$subtotal = (float)($cartData['subtotal'] ?? 0);

if ($subtotal < $coupon['min_order']) {
    echo json_encode(['success' => false, 'message' => 'Minimum order of ' . formatPrice($coupon['min_order']) . ' required for this coupon']);
    exit;
}

$discount = $coupon['discount_type'] === 'percentage'
    ? round($subtotal * $coupon['discount_value'] / 100, 2)
    : min((float)$coupon['discount_value'], $subtotal);

$_SESSION['cart_discount'] = $discount;
$_SESSION['cart_coupon'] = $code;

$shipping = $subtotal >= 5000 ? 0 : 350;
$total = max(0, $subtotal - $discount + $shipping);

echo json_encode([
    'success' => true,
    'discount_fmt' => formatPrice($discount),
    'totals' => [
        'subtotal_fmt' => formatPrice($subtotal),
        'discount_fmt' => '− ' . formatPrice($discount),
        'total_fmt' => formatPrice($total),
    ]
]);
