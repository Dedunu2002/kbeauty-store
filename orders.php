<?php
$pageTitle = 'My Orders';
require_once __DIR__ . '/config/db.php';
if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/auth/login.php'); exit; }

$db = getDB();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:30px 20px 80px;">
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <span class="current">My Orders 📦</span>
    </nav>

    <h1 style="font-family:var(--font-display); font-size:32px; color:var(--dark); margin-bottom:32px;">My Orders 📦</h1>

    <?php if (!empty($orders)): ?>
    <div style="display:flex; flex-direction:column; gap:16px;">
        <?php foreach ($orders as $order):
            $statusColors = [
                'pending' => ['bg' => '#fff0e0', 'color' => '#c07020', 'icon' => '⏳'],
                'processing' => ['bg' => '#e0f0ff', 'color' => '#2060c0', 'icon' => '⚙️'],
                'shipped' => ['bg' => '#e0e8ff', 'color' => '#4060c0', 'icon' => '🚚'],
                'delivered' => ['bg' => var_export('#e0fff0', true), 'color' => '#207050', 'icon' => '✅'],
                'cancelled' => ['bg' => '#ffe0e0', 'color' => '#c02020', 'icon' => '❌'],
            ];
            $sc = $statusColors[$order['status']] ?? $statusColors['pending'];

            // Get order items
            $stmt = $db->prepare("SELECT oi.*, p.slug FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ? LIMIT 3");
            $stmt->execute([$order['id']]);
            $items = $stmt->fetchAll();
        ?>
        <div style="background:white; border-radius:var(--radius-lg); border:1.5px solid var(--border); overflow:hidden;">
            <!-- Order Header -->
            <div style="padding:20px 24px; background:var(--cream); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; border-bottom:1px solid var(--border);">
                <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
                    <div>
                        <span style="font-size:12px; color:var(--text-light);">ORDER NUMBER</span>
                        <strong style="display:block; color:var(--pink-deep);"><?= clean($order['order_number']) ?></strong>
                    </div>
                    <div>
                        <span style="font-size:12px; color:var(--text-light);">DATE</span>
                        <strong style="display:block; color:var(--dark);"><?= date('d M Y', strtotime($order['created_at'])) ?></strong>
                    </div>
                    <div>
                        <span style="font-size:12px; color:var(--text-light);">TOTAL</span>
                        <strong style="display:block; color:var(--dark);"><?= formatPrice($order['total']) ?></strong>
                    </div>
                </div>
                <span style="background:<?= $sc['bg'] ?>; color:<?= $sc['color'] ?>; padding:6px 16px; border-radius:var(--radius-full); font-size:13px; font-weight:600;">
                    <?= $sc['icon'] ?> <?= ucfirst($order['status']) ?>
                </span>
            </div>

            <!-- Order Items Preview -->
            <div style="padding:20px 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <?php foreach ($items as $item): ?>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div style="width:50px; height:60px; border-radius:var(--radius-sm); background:linear-gradient(135deg,var(--pink-light),var(--lavender-light)); display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0;">🌸</div>
                        <div>
                            <div style="font-size:13px; font-weight:600; color:var(--dark);"><?= clean($item['product_name']) ?></div>
                            <div style="font-size:12px; color:var(--text-light);">
                                <?= $item['size'] ? 'Size: ' . clean($item['size']) . ' · ' : '' ?>Qty: <?= $item['quantity'] ?>
                            </div>
                            <div style="font-size:13px; color:var(--pink-deep); font-weight:600;"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex; gap:10px;">
                    <a href="<?= SITE_URL ?>/order-detail.php?id=<?= $order['id'] ?>" class="btn btn-outline btn-sm">View Details</a>
                    <?php if ($order['status'] === 'delivered'): ?>
                    <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary btn-sm">Buy Again 🌸</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php else: ?>
    <div class="empty-state">
        <span class="empty-icon">📦</span>
        <h3 class="empty-title">No orders yet</h3>
        <p class="empty-desc">You haven't placed any orders yet. Start shopping your first K-fashion look! 🌸</p>
        <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary btn-lg">Shop Now ✨</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
