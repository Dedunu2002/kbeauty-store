<?php
// api/cart.php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'redirect' => SITE_URL . '/auth/login.php']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$userId = $_SESSION['user_id'];
$db = getDB();

function getCartTotals($db, $userId) {
    $stmt = $db->prepare("
        SELECT SUM(c.quantity * COALESCE(p.sale_price, p.price)) as subtotal,
               SUM(c.quantity) as item_count
        FROM cart c JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$userId]);
    $totals = $stmt->fetch();
    $subtotal = (float)($totals['subtotal'] ?? 0);
    $discount = (float)($_SESSION['cart_discount'] ?? 0);
    $shipping = $subtotal >= 5000 ? 0 : 350;
    $total = max(0, $subtotal - $discount + $shipping);

    return [
        'subtotal' => $subtotal,
        'subtotal_fmt' => formatPrice($subtotal),
        'discount' => $discount,
        'discount_fmt' => formatPrice($discount),
        'shipping' => $shipping,
        'shipping_fmt' => $shipping == 0 ? 'FREE' : formatPrice($shipping),
        'total' => $total,
        'total_fmt' => formatPrice($total),
        'item_count' => (int)$totals['item_count'],
    ];
}

function getCartCount($db, $userId) {
    $stmt = $db->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}

switch ($action) {
    case 'add':
        $productId = (int)($input['product_id'] ?? 0);
        $quantity = max(1, (int)($input['quantity'] ?? 1));
        $size = trim($input['size'] ?? '');
        $color = trim($input['color'] ?? '');

        if (!$productId) { echo json_encode(['success' => false, 'message' => 'Invalid product']); exit; }

        // Check stock
        $stmt = $db->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $p = $stmt->fetch();
        if (!$p || $p['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Sorry, not enough stock 😢']);
            exit;
        }

        // Check if already in cart
        $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ? AND color = ?");
        $stmt->execute([$userId, $productId, $size, $color]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $db->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing['id']]);
        } else {
            $stmt = $db->prepare("INSERT INTO cart (user_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $productId, $quantity, $size, $color]);
        }

        echo json_encode(['success' => true, 'cart_count' => getCartCount($db, $userId)]);
        break;

    case 'update':
        $cartId = (int)($input['cart_id'] ?? 0);
        $quantity = max(1, (int)($input['quantity'] ?? 1));

        $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$quantity, $cartId, $userId]);

        echo json_encode([
            'success' => true,
            'cart_count' => getCartCount($db, $userId),
            'totals' => getCartTotals($db, $userId)
        ]);
        break;

    case 'remove':
        $cartId = (int)($input['cart_id'] ?? 0);

        $stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->execute([$cartId, $userId]);

        echo json_encode([
            'success' => true,
            'cart_count' => getCartCount($db, $userId),
            'totals' => getCartTotals($db, $userId)
        ]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
