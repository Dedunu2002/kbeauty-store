<?php
require_once __DIR__ . '/config/db.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: ' . SITE_URL . '/shop.php'); exit; }

$db = getDB();
$stmt = $db->prepare("SELECT p.*, c.name as cat_name, c.slug as cat_slug FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) { header('Location: ' . SITE_URL . '/shop.php'); exit; }

// Reviews
$stmt = $db->prepare("SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC LIMIT 10");
$stmt->execute([$product['id']]);
$reviews = $stmt->fetchAll();

// Related products
$stmt = $db->prepare("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.id != ? LIMIT 4");
$stmt->execute([$product['category_id'], $product['id']]);
$related = $stmt->fetchAll();

$sizes = !empty($product['sizes']) ? explode(',', $product['sizes']) : [];
$colors = !empty($product['colors']) ? explode(',', $product['colors']) : [];
$isOnSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$displayPrice = $isOnSale ? $product['sale_price'] : $product['price'];
$discountPct = $isOnSale ? round((1 - $product['sale_price'] / $product['price']) * 100) : 0;
$fullStars = (int)$product['rating'];
$halfStar = ($product['rating'] - $fullStars) >= 0.5;

$colorMap = [
    'Pink' => '#FFB7C5', 'White' => '#F8F8F8', 'Cream' => '#FFF8E1',
    'Lavender' => '#C8B4FA', 'Mint' => '#B5EAD7', 'Peach' => '#FFDAC1',
    'Sky Blue' => '#AED9F8', 'Baby Pink' => '#FFD6E7', 'Sage' => '#B5C9A7',
    'Grey' => '#D0C8D0', 'Brown' => '#C49A6C', 'Sage Green' => '#B5C9A7',
    'Gold' => '#F7D97A', 'Silver' => '#D0D0D0', 'Rose Gold' => '#F4B8A3',
];

$pageTitle = $product['name'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <a href="<?= SITE_URL ?>/shop.php">Shop</a>
        <?php if (!empty($product['cat_name'])): ?>
        <span class="sep">›</span>
        <a href="<?= SITE_URL ?>/shop.php?cat=<?= clean($product['cat_slug']) ?>"><?= clean($product['cat_name']) ?></a>
        <?php endif; ?>
        <span class="sep">›</span>
        <span class="current"><?= clean($product['name']) ?></span>
    </nav>

    <!-- Product Detail -->
    <div class="product-detail-grid" style="padding: 24px 0 60px;">
        <!-- Gallery -->
        <div class="product-gallery">
            <div class="gallery-thumbs">
                <?php for ($i = 0; $i < 4; $i++): ?>
                <div class="gallery-thumb <?= $i == 0 ? 'active' : '' ?>"
                     onclick="switchGalleryImage(this.querySelector('img').src, this)">
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:28px;background:linear-gradient(135deg,var(--pink-light),var(--lavender-light));">
                        🌸
                    </div>
                </div>
                <?php endfor; ?>
            </div>
            <div class="gallery-main" id="galleryMainWrap">
                <div id="galleryMain" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:120px;background:linear-gradient(135deg,var(--pink-light),var(--lavender-light));">
                    🌸
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="product-detail-info">
            <div class="product-detail-cat"><?= clean($product['cat_name'] ?? '') ?></div>

            <h1 class="product-detail-name"><?= clean($product['name']) ?></h1>

            <!-- Rating -->
            <div class="product-detail-rating">
                <div class="stars" style="font-size:16px;">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <?php if ($i <= $fullStars): ?><i class="fas fa-star"></i>
                        <?php elseif ($i == $fullStars + 1 && $halfStar): ?><i class="fas fa-star-half-alt"></i>
                        <?php else: ?><i class="far fa-star"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <span style="font-size:14px; color:var(--text);"><?= $product['rating'] ?>/5</span>
                <span style="font-size:14px; color:var(--text-light);">(<?= number_format($product['review_count']) ?> reviews)</span>
            </div>

            <!-- Price -->
            <div class="product-detail-prices">
                <span class="price-big"><?= formatPrice($displayPrice) ?></span>
                <?php if ($isOnSale): ?>
                <span class="price-original-big"><?= formatPrice($product['price']) ?></span>
                <span class="badge badge-sale"><?= $discountPct ?>% Off</span>
                <?php endif; ?>
            </div>

            <!-- Description -->
            <p style="font-size:15px; color:var(--text); line-height:1.8; margin-bottom:28px; padding: 16px; background:var(--cream); border-radius:var(--radius-md);">
                <?= clean($product['description']) ?>
            </p>

            <!-- Size Selector -->
            <?php if (!empty($sizes)): ?>
            <div style="margin-bottom:20px;">
                <div class="option-label">Size <a href="#" style="font-size:12px; color:var(--pink-deep); font-weight:500; text-decoration:underline; margin-left:8px;">Size Guide</a></div>
                <div class="size-options">
                    <?php foreach ($sizes as $size): ?>
                    <button class="size-btn" data-size="<?= clean(trim($size)) ?>"><?= clean(trim($size)) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Color Selector -->
            <?php if (!empty($colors)): ?>
            <div style="margin-bottom:24px;">
                <div class="option-label">Color: <span id="selectedColor" style="color:var(--pink-deep); font-weight:600;"><?= clean(trim($colors[0])) ?></span></div>
                <div class="color-options">
                    <?php foreach ($colors as $color): ?>
                    <div class="color-swatch <?= $color === $colors[0] ? 'active' : '' ?>"
                         style="background: <?= $colorMap[trim($color)] ?? '#ddd' ?>;"
                         title="<?= clean(trim($color)) ?>"
                         data-color="<?= clean(trim($color)) ?>"
                         onclick="document.getElementById('selectedColor').textContent = '<?= clean(trim($color)) ?>'">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quantity -->
            <div class="qty-row">
                <div class="option-label" style="margin:0;">Quantity:</div>
                <div class="qty-control">
                    <button class="qty-btn" onclick="changeQty(this, -1)">−</button>
                    <input type="number" class="qty-input" value="1" min="1" max="<?= $product['stock'] ?>" id="productQty">
                    <button class="qty-btn" onclick="changeQty(this, 1)">+</button>
                </div>
                <span style="font-size:13px; color:var(--text-light);">
                    <?php if ($product['stock'] > 10): ?>
                        ✅ In stock
                    <?php elseif ($product['stock'] > 0): ?>
                        ⚠️ Only <?= $product['stock'] ?> left!
                    <?php else: ?>
                        ❌ Out of stock
                    <?php endif; ?>
                </span>
            </div>

            <!-- CTAs -->
            <div class="detail-ctas">
                <button class="btn btn-primary btn-lg"
                        onclick="addToCartDetail()"
                        <?= $product['stock'] == 0 ? 'disabled style="opacity:0.5"' : '' ?>>
                    <i class="fas fa-shopping-bag"></i> Add to Bag
                </button>
                <button class="btn btn-outline" onclick="toggleWishlist(<?= $product['id'] ?>, this)" title="Save to Wishlist" style="padding:16px 18px;">
                    <i class="far fa-heart"></i>
                </button>
            </div>

            <!-- Product Meta -->
            <div class="product-meta">
                <span><i class="fas fa-truck"></i> Free delivery on orders over Rs. 5,000</span>
                <span><i class="fas fa-undo"></i> 7-day easy returns & exchanges</span>
                <span><i class="fas fa-shield-alt"></i> Secure payment — Visa, Master & Cash on Delivery</span>
                <?php if (!empty($product['id'])): ?>
                <span><i class="fas fa-tag"></i> SKU: HBS-<?= str_pad($product['id'], 4, '0', STR_PAD_LEFT) ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ============================================
         🌸 REVIEWS SECTION
         ============================================ -->
    <section style="padding: 60px 0; border-top: 1.5px solid var(--border);">
        <div class="section-header" style="margin-bottom:36px;">
            <div class="section-tag">💬 Reviews</div>
            <h2 class="section-title">What Girls Are <em>Saying</em></h2>
        </div>

        <?php if (!empty($reviews)): ?>
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap:20px;">
            <?php foreach ($reviews as $review): ?>
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <?= str_repeat('⭐', (int)$review['rating']) ?>
                </div>
                <p class="testimonial-text">"<?= clean($review['comment']) ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar">🌸</div>
                    <div class="author-info">
                        <strong><?= clean($review['full_name']) ?></strong>
                        <span><?= date('M d, Y', strtotime($review['created_at'])) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state" style="padding:40px;">
            <span class="empty-icon">💬</span>
            <h3 class="empty-title">No reviews yet</h3>
            <p class="empty-desc">Be the first to review this product! 🌸</p>
        </div>
        <?php endif; ?>

        <!-- Write Review (if logged in) -->
        <?php if (isLoggedIn()): ?>
        <div style="margin-top:40px; background:var(--cream); padding:32px; border-radius:var(--radius-lg);">
            <h3 style="font-family:var(--font-display); font-size:20px; margin-bottom:20px;">Write a Review ✍️</h3>
            <form onsubmit="submitReview(event, <?= $product['id'] ?>)">
                <div style="margin-bottom:16px;">
                    <label class="form-label">Your Rating</label>
                    <div style="display:flex; gap:8px; font-size:24px; cursor:pointer;" id="starRating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span onclick="setRating(<?= $i ?>)" class="star-pick" data-val="<?= $i ?>" style="color:#e0d0e0; transition:color 0.2s;">⭐</span>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" id="ratingValue" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Your Review</label>
                    <textarea class="form-input" id="reviewComment" rows="4" placeholder="Share your thoughts about this product... 🌸" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Review 🎀</button>
            </form>
        </div>
        <?php endif; ?>
    </section>

    <!-- ============================================
         🌸 RELATED PRODUCTS
         ============================================ -->
    <?php if (!empty($related)): ?>
    <section style="padding:60px 0;">
        <div class="section-header">
            <div class="section-tag">✨ You Might Love</div>
            <h2 class="section-title">Related <em>Styles</em></h2>
        </div>
        <div class="products-grid">
            <?php foreach ($related as $product): ?>
            <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php $extraScripts = '<script>
function addToCartDetail() {
    const qty = parseInt(document.getElementById("productQty").value) || 1;
    const sizeBtn = document.querySelector(".size-btn.active");
    const colorSwatch = document.querySelector(".color-swatch.active");
    const size = sizeBtn ? sizeBtn.dataset.size : "";
    const color = colorSwatch ? colorSwatch.dataset.color : "";
    addToCart(' . $product['id'] . ', qty, size, color);
}

function setRating(val) {
    document.getElementById("ratingValue").value = val;
    document.querySelectorAll(".star-pick").forEach(s => {
        s.style.color = parseInt(s.dataset.val) <= val ? "#f9b44a" : "#e0d0e0";
    });
}

async function submitReview(e, productId) {
    e.preventDefault();
    const rating = parseInt(document.getElementById("ratingValue").value);
    const comment = document.getElementById("reviewComment").value;
    if (!rating) return showToast("Please select a rating ⭐", "info");
    try {
        const r = await fetch("' . SITE_URL . '/api/review.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({product_id: productId, rating, comment})
        });
        const d = await r.json();
        if (d.success) { showToast("Review submitted! Thank you 🌸", "success"); setTimeout(() => location.reload(), 1500); }
        else showToast(d.message || "Error submitting review", "error");
    } catch { showToast("Error submitting review", "error"); }
}
</script>'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
