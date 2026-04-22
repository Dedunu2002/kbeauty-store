<?php
$pageTitle = 'My Wishlist';
require_once __DIR__ . '/config/db.php';

if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/auth/login.php'); exit; }

$db = getDB();
$stmt = $db->prepare("
    SELECT p.*, c.name as cat_name
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$wishlistItems = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <span class="current">Wishlist 💗</span>
    </nav>

    <div class="section-header" style="text-align:left; margin-bottom:32px;">
        <h1 style="font-family:var(--font-display); font-size:32px; color:var(--dark);">My Wishlist 💗</h1>
        <p style="color:var(--text-light);"><?= count($wishlistItems) ?> saved item<?= count($wishlistItems) != 1 ? 's' : '' ?></p>
    </div>

    <?php if (!empty($wishlistItems)): ?>
    <div class="products-grid">
        <?php foreach ($wishlistItems as $product): ?>
        <?php include __DIR__ . '/includes/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <span class="empty-icon">💗</span>
        <h3 class="empty-title">Your wishlist is empty</h3>
        <p class="empty-desc">Save your favorite styles here! Click the heart icon on any product. 🌸</p>
        <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary btn-lg">Browse Styles ✨</a>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
