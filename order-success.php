<?php
// order-success.php
$pageTitle = 'Order Placed!';
require_once __DIR__ . '/config/db.php';
if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/auth/login.php'); exit; }

$orderNumber = clean($_GET['order'] ?? '');
$db = getDB();
$order = null;

if ($orderNumber) {
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
    $stmt->execute([$orderNumber, $_SESSION['user_id']]);
    $order = $stmt->fetch();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:80px 20px; text-align:center;">
    <!-- Success Animation -->
    <div style="width:120px; height:120px; border-radius:50%; background:linear-gradient(135deg,var(--mint),var(--lavender-light)); display:flex; align-items:center; justify-content:center; font-size:60px; margin:0 auto 28px; animation:floatUp 3s ease-in-out infinite;">
        🎀
    </div>

    <h1 style="font-family:var(--font-display); font-size:38px; color:var(--dark); margin-bottom:12px;">
        Yay! Order Placed! 🌸
    </h1>
    <p style="font-size:16px; color:var(--text-light); max-width:500px; margin:0 auto 32px; line-height:1.8;">
        Thank you for shopping with HanBoSi! Your order has been received and we're preparing your cute Korean fashion pieces with love 💗
    </p>

    <?php if ($order): ?>
    <div style="background:white; border-radius:var(--radius-lg); padding:32px; max-width:460px; margin:0 auto 40px; border:1.5px solid var(--border); text-align:left;">
        <h3 style="font-family:var(--font-display); font-size:18px; margin-bottom:20px; color:var(--dark); text-align:center;">Order Details</h3>
        <div style="display:flex; flex-direction:column; gap:12px;">
            <div style="display:flex; justify-content:space-between; font-size:14px;">
                <span style="color:var(--text-light);">Order Number</span>
                <strong style="color:var(--pink-deep);"><?= clean($order['order_number']) ?></strong>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:14px;">
                <span style="color:var(--text-light);">Date</span>
                <span><?= date('d M Y', strtotime($order['created_at'])) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:14px;">
                <span style="color:var(--text-light);">Total</span>
                <strong style="color:var(--dark);"><?= formatPrice($order['total']) ?></strong>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:14px;">
                <span style="color:var(--text-light);">Payment</span>
                <span><?= ucfirst($order['payment_method']) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:14px;">
                <span style="color:var(--text-light);">Status</span>
                <span style="background:var(--mint); color:#1a7a5a; padding:3px 12px; border-radius:var(--radius-full); font-size:12px; font-weight:600;">✅ <?= ucfirst($order['status']) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:14px; align-items:flex-start;">
                <span style="color:var(--text-light);">Deliver to</span>
                <span style="text-align:right; max-width:60%;"><?= clean($order['shipping_name']) ?><br><?= clean($order['shipping_city']) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
        <a href="<?= SITE_URL ?>/orders.php" class="btn btn-primary btn-lg">
            <i class="fas fa-box"></i> Track My Order
        </a>
        <a href="<?= SITE_URL ?>/shop.php" class="btn btn-outline btn-lg">
            <i class="fas fa-shopping-bag"></i> Continue Shopping
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
