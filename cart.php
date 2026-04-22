<?php
// cart.php
$pageTitle = 'Shopping Bag';
require_once __DIR__ . '/config/db.php';

if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/auth/login.php'); exit; }

$db = getDB();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT c.id as cart_id, c.quantity, c.size, c.color,
           p.id, p.name, p.slug, p.main_image, p.stock,
           COALESCE(p.sale_price, p.price) as unit_price,
           p.price as original_price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.added_at DESC
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['unit_price'] * $item['quantity'];
}

$discount = (float)($_SESSION['cart_discount'] ?? 0);
$shipping = $subtotal >= 5000 ? 0 : 350;
$total = max(0, $subtotal - $discount + $shipping);

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <span class="current">Shopping Bag 🛍️</span>
    </nav>

    <div style="margin-bottom:32px;">
        <h1 style="font-family:var(--font-display); font-size:32px; color:var(--dark);">
            My Bag 🛍️
        </h1>
        <p style="color:var(--text-light);"><?= count($cartItems) ?> item<?= count($cartItems) != 1 ? 's' : '' ?> in your bag</p>
    </div>

    <?php if (!empty($cartItems)): ?>
    <div class="cart-layout">
        <!-- Cart Items -->
        <div>
            <div class="cart-table">
                <div class="cart-table-header">
                    <span>Product</span>
                    <span>Price</span>
                    <span>Quantity</span>
                    <span>Total</span>
                    <span></span>
                </div>

                <?php foreach ($cartItems as $item): ?>
                <div class="cart-item" data-cart-id="<?= $item['cart_id'] ?>">
                    <!-- Product Info -->
                    <div class="cart-item-product">
                        <div style="width:70px;height:90px;border-radius:var(--radius-sm);background:linear-gradient(135deg,var(--pink-light),var(--lavender-light));display:flex;align-items:center;justify-content:center;font-size:32px;flex-shrink:0;">
                            🌸
                        </div>
                        <div>
                            <a href="<?= SITE_URL ?>/product.php?slug=<?= clean($item['slug']) ?>" class="cart-item-name">
                                <?= clean($item['name']) ?>
                            </a>
                            <div class="cart-item-variant">
                                <?php if ($item['size']): ?><span>Size: <?= clean($item['size']) ?></span><?php endif; ?>
                                <?php if ($item['color']): ?><span><?= $item['size'] ? ' · ' : '' ?>Color: <?= clean($item['color']) ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="cart-price"><?= formatPrice($item['unit_price']) ?></div>

                    <!-- Quantity -->
                    <div class="qty-control" style="width:fit-content;">
                        <button class="qty-btn" onclick="changeQty(this, -1)">−</button>
                        <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" style="width:46px;">
                        <button class="qty-btn" onclick="changeQty(this, 1)">+</button>
                    </div>

                    <!-- Total -->
                    <div class="cart-total"><?= formatPrice($item['unit_price'] * $item['quantity']) ?></div>

                    <!-- Remove -->
                    <button class="cart-remove" onclick="removeCartItem(<?= $item['cart_id'] ?>)" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; flex-wrap:wrap; gap:12px;">
                <a href="<?= SITE_URL ?>/shop.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="cart-summary">
            <h3>Order Summary 🧾</h3>

            <!-- Coupon -->
            <div class="coupon-form">
                <input type="text" id="couponInput" class="coupon-input" placeholder="Coupon code 🏷️" value="<?= clean($_SESSION['cart_coupon'] ?? '') ?>">
                <button onclick="applyCoupon()" class="btn btn-primary btn-sm">Apply</button>
            </div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span id="cart-subtotal"><?= formatPrice($subtotal) ?></span>
            </div>
            <?php if ($discount > 0): ?>
            <div class="summary-row" style="color:green;">
                <span>Discount (<?= clean($_SESSION['cart_coupon'] ?? '') ?>)</span>
                <span id="cart-discount">− <?= formatPrice($discount) ?></span>
            </div>
            <?php else: ?>
            <div class="summary-row" style="display:none">
                <span>Discount</span>
                <span id="cart-discount">− <?= formatPrice(0) ?></span>
            </div>
            <?php endif; ?>
            <div class="summary-row">
                <span>Shipping</span>
                <span><?= $shipping == 0 ? '<span style="color:green; font-weight:600;">FREE 🎉</span>' : formatPrice($shipping) ?></span>
            </div>
            <?php if ($shipping > 0): ?>
            <div style="font-size:12px; color:var(--pink-deep); margin: -8px 0 12px; padding: 8px 12px; background:var(--pink-light); border-radius:var(--radius-sm);">
                🚚 Add <?= formatPrice(5000 - $subtotal) ?> more for free shipping!
            </div>
            <?php endif; ?>

            <div class="summary-total">
                <span>Total</span>
                <span id="cart-total"><?= formatPrice($total) ?></span>
            </div>

            <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px; margin-bottom:12px;">
                <i class="fas fa-lock"></i> Proceed to Checkout
            </a>

            <div style="text-align:center; font-size:12px; color:var(--text-light);">
                <i class="fas fa-shield-alt" style="color:var(--mint);"></i>
                Secure checkout — Your data is protected
            </div>

            <div style="margin-top:16px; display:flex; justify-content:center; gap:8px; flex-wrap:wrap;">
                <span class="pay-badge" style="background:var(--cream); border:1px solid var(--border); padding:4px 10px; border-radius:var(--radius-sm); font-size:11px;">Visa</span>
                <span class="pay-badge" style="background:var(--cream); border:1px solid var(--border); padding:4px 10px; border-radius:var(--radius-sm); font-size:11px;">MasterCard</span>
                <span class="pay-badge" style="background:var(--cream); border:1px solid var(--border); padding:4px 10px; border-radius:var(--radius-sm); font-size:11px;">Cash on Delivery</span>
            </div>
        </div>
    </div>

    <?php else: ?>
    <div class="empty-state">
        <span class="empty-icon">🛍️</span>
        <h3 class="empty-title">Your bag is empty</h3>
        <p class="empty-desc">Looks like you haven't added anything yet. Let's fix that! 🌸</p>
        <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary btn-lg">Start Shopping ✨</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
