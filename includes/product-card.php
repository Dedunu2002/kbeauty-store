<?php
// Product card partial — include this in loops
// Expects $product array with product data
if (!isset($product)) return;

$isOnSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$displayPrice = $isOnSale ? $product['sale_price'] : $product['price'];
$discountPct = $isOnSale ? round((1 - $product['sale_price'] / $product['price']) * 100) : 0;

$colors = !empty($product['colors']) ? explode(',', $product['colors']) : [];
$colorMap = [
    'Pink' => '#FFB7C5', 'White' => '#F8F8F8', 'Cream' => '#FFF8E1',
    'Lavender' => '#C8B4FA', 'Mint' => '#B5EAD7', 'Peach' => '#FFDAC1',
    'Sky Blue' => '#AED9F8', 'Baby Pink' => '#FFD6E7', 'Sage' => '#B5C9A7',
    'Grey' => '#D0C8D0', 'Brown' => '#C49A6C', 'Sage Green' => '#B5C9A7',
    'Gold' => '#F7D97A', 'Silver' => '#D0D0D0', 'Rose Gold' => '#F4B8A3',
    'Blue Floral' => '#AED9F8', 'Pink Floral' => '#FFB7C5',
];

// Star rating
$fullStars = (int)$product['rating'];
$halfStar = ($product['rating'] - $fullStars) >= 0.5;
?>

<div class="product-card reveal">
    <!-- Image -->
    <a href="<?= SITE_URL ?>/product.php?slug=<?= clean($product['slug']) ?>" class="product-img-wrap">
        <?php if (!empty($product['main_image']) && file_exists(__DIR__ . '/../assets/images/products/' . $product['main_image'])): ?>
        <img src="<?= SITE_URL ?>/assets/images/products/<?= clean($product['main_image']) ?>"
             alt="<?= clean($product['name']) ?>"
             class="product-img"
             loading="lazy">
        <?php else: ?>
        <div class="product-img" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:64px;background:linear-gradient(135deg,<?= ['#FFE4EC,#EDE4FF','#E0F7EF,#FFF1E6','#E3F4FD,#FFF0A0'][array_rand(['a','b','c'])] ?>);">
            <?= ['🌸','🎀','💗','✨','🌷','👗'][array_rand(['a','b','c','d','e','f'])] ?>
        </div>
        <?php endif; ?>

        <!-- Badges -->
        <div class="product-badges">
            <?php if ($product['is_new']): ?><span class="badge badge-new">New ✨</span><?php endif; ?>
            <?php if ($isOnSale): ?><span class="badge badge-sale"><?= $discountPct ?>% Off</span><?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="product-actions">
            <button class="product-action-btn" onclick="event.preventDefault(); toggleWishlist(<?= $product['id'] ?>, this)" title="Wishlist">
                <i class="far fa-heart"></i>
            </button>
            <button class="product-action-btn" onclick="event.preventDefault(); quickView(<?= $product['id'] ?>)" title="Quick View">
                <i class="fas fa-eye"></i>
            </button>
        </div>

        <!-- Quick View Overlay -->
        <div class="product-quick-view" onclick="quickView(<?= $product['id'] ?>)">
            Quick View 👁️
        </div>
    </a>

    <!-- Info -->
    <div class="product-info">
        <?php if (!empty($product['cat_name'])): ?>
        <span class="product-cat"><?= clean($product['cat_name']) ?></span>
        <?php endif; ?>

        <a href="<?= SITE_URL ?>/product.php?slug=<?= clean($product['slug']) ?>" class="product-name">
            <?= clean($product['name']) ?>
        </a>

        <!-- Rating -->
        <?php if ($product['rating'] > 0): ?>
        <div class="product-rating">
            <div class="stars">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <?php if ($i <= $fullStars): ?>
                        <i class="fas fa-star"></i>
                    <?php elseif ($i == $fullStars + 1 && $halfStar): ?>
                        <i class="fas fa-star-half-alt"></i>
                    <?php else: ?>
                        <i class="far fa-star"></i>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
            <span class="rating-count">(<?= number_format($product['review_count']) ?>)</span>
        </div>
        <?php endif; ?>

        <!-- Colors -->
        <?php if (!empty($colors)): ?>
        <div class="product-colors">
            <?php foreach (array_slice($colors, 0, 4) as $color): ?>
            <div class="color-dot"
                 style="background: <?= $colorMap[trim($color)] ?? '#ddd' ?>"
                 title="<?= clean(trim($color)) ?>">
            </div>
            <?php endforeach; ?>
            <?php if (count($colors) > 4): ?>
            <span style="font-size:11px; color:var(--text-light);">+<?= count($colors) - 4 ?></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Price -->
        <div class="product-prices">
            <span class="price-current"><?= formatPrice($displayPrice) ?></span>
            <?php if ($isOnSale): ?>
            <span class="price-original"><?= formatPrice($product['price']) ?></span>
            <?php if ($discountPct > 0): ?>
            <span class="price-discount">-<?= $discountPct ?>%</span>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Add to Cart -->
        <button class="add-to-cart-btn" onclick="addToCart(<?= $product['id'] ?>)">
            <i class="fas fa-shopping-bag"></i> Add to Bag
        </button>
    </div>
</div>
