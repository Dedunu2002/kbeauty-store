<?php
$pageTitle = 'Korean Fashion for Sri Lankan Girls';
$pageDesc = 'Shop the cutest Korean fashion styles in Sri Lanka. Dresses, tops, skirts and more!';
require_once __DIR__ . '/includes/header.php';


$db = getDB();

// Get featured products
$stmt = $db->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 ORDER BY p.created_at DESC LIMIT 8");
$featuredProducts = $stmt->fetchAll();

// Get new arrivals
$stmt = $db->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_new = 1 ORDER BY p.created_at DESC LIMIT 4");
$newArrivals = $stmt->fetchAll();

// Get categories
$stmt = $db->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $stmt->fetchAll();

$catEmojis = ['🌸', '👗', '🎀', '🧥', '💫', '✨'];
?>

<!-- ============================================
     🌸 HERO SECTION
     ============================================ -->
<section class="hero">
    <div class="hero-left">
        <div class="hero-badge">🇰🇷 Seoul Style in Sri Lanka</div>
        <h1 class="hero-title">
            Wear the<br>
            <em>Seoul</em> Aesthetic<br>
            You Deserve 🌸
        </h1>
        <p class="hero-sub">
            Curated Korean fashion pieces crafted for Sri Lankan girls.
            From dreamy dresses to cute co-ords — express your inner K-girl. ✨
        </p>
        <div class="hero-ctas">
            <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Shop Now
            </a>
            <a href="<?= SITE_URL ?>/shop.php?filter=new" class="btn btn-outline btn-lg">
                New Arrivals ✨
            </a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-num">500+</span>
                <span class="stat-label">Styles</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">5K+</span>
                <span class="stat-label">Happy Girls</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">100%</span>
                <span class="stat-label">Authentic</span>
            </div>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img-wrap">
            <div class="hero-img-main" style="background: linear-gradient(135deg, #ffd6e7 0%, #e0c5fa 50%, #c5e8fa 100%); display:flex; align-items:center; justify-content:center; font-size:120px;">
                🌸
            </div>
            <div class="hero-floating-card hero-card-1">
                <div class="floating-card-icon card-1-icon">🎀</div>
                <div class="floating-card-text">
                    <strong>New Drop!</strong>
                    <span>Spring 2025 Collection</span>
                </div>
            </div>
            <div class="hero-floating-card hero-card-2">
                <div class="floating-card-icon card-2-icon">⭐</div>
                <div class="floating-card-text">
                    <strong>4.9 Rating</strong>
                    <span>5000+ Reviews</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 MARQUEE
     ============================================ -->
<div class="marquee-section">
    <div class="marquee-track">
        <?php $marqueeItems = ['Free Shipping Over Rs.5000', 'New Arrivals Every Friday', 'Authentic Korean Styles', 'Cute & Aesthetic Fashion', 'Made for Sri Lankan Girls', 'K-Pop Inspired Looks', 'Pastel & Vibrant Colors'];
        $doubled = array_merge($marqueeItems, $marqueeItems);
        foreach ($doubled as $item): ?>
        <span class="marquee-item"><?= clean($item) ?></span>
        <?php endforeach; ?>
    </div>
</div>

<!-- ============================================
     🌸 CATEGORIES
     ============================================ -->
<section class="section categories-section">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">Browse By</div>
            <h2 class="section-title">Shop Your <em>Style</em> 🌸</h2>
            <p class="section-desc">From breezy dresses to cozy cardigans — discover every K-fashion vibe</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $i => $cat): ?>
            <a href="<?= SITE_URL ?>/shop.php?cat=<?= clean($cat['slug']) ?>" class="cat-card reveal">
                <div class="cat-icon"><?= $catEmojis[$i % count($catEmojis)] ?></div>
                <span class="cat-name"><?= clean($cat['name']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 FEATURED PRODUCTS
     ============================================ -->
<section class="section" style="background: white;">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">✨ Curated for You</div>
            <h2 class="section-title">Best <em>Sellers</em></h2>
            <p class="section-desc">Our most loved pieces that every K-fashion girl needs in her wardrobe</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top:48px;">
            <a href="<?= SITE_URL ?>/shop.php" class="btn btn-outline btn-lg">View All Products 🌸</a>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 PROMO BANNERS
     ============================================ -->
<section class="section promo-section">
    <div class="container">
        <div class="promo-grid">
            <a href="<?= SITE_URL ?>/shop.php?filter=new" class="promo-card promo-card-1">
                <div class="promo-bg"></div>
                <div class="promo-content">
                    <p class="promo-tag">✨ Just Arrived</p>
                    <h3 class="promo-title">Spring 2025<br>Collection</h3>
                    <span class="btn btn-sm" style="background:white; color:var(--dark); border-radius:99px; display:inline-flex; align-items:center; gap:6px;">
                        Shop Now <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>
            <a href="<?= SITE_URL ?>/shop.php?filter=sale" class="promo-card promo-card-2">
                <div class="promo-bg"></div>
                <div class="promo-content">
                    <p class="promo-tag">🏷️ Limited Time</p>
                    <h3 class="promo-title">Up to 40%<br>Off Sale</h3>
                    <span class="btn btn-sm" style="background:white; color:var(--dark); border-radius:99px; display:inline-flex; align-items:center; gap:6px;">
                        Grab Deals <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 NEW ARRIVALS
     ============================================ -->
<section class="section" style="background: var(--lavender-light);">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">🆕 Fresh Drops</div>
            <h2 class="section-title">New <em>Arrivals</em></h2>
            <p class="section-desc">Just landed — the freshest Korean styles for your wardrobe refresh</p>
        </div>
        <div class="products-grid">
            <?php foreach ($newArrivals as $product): ?>
            <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 FEATURES / USP
     ============================================ -->
<section class="section" style="background:white;">
    <div class="container">
        <div style="display:grid; grid-template-columns: repeat(4,1fr); gap:24px;" class="reveal">
            <?php
            $features = [
                ['🚚', 'Free Delivery', 'Free shipping on all orders over Rs. 5,000 island-wide'],
                ['🔄', 'Easy Returns', '7-day hassle-free returns & exchanges'],
                ['✅', '100% Authentic', 'Genuine Korean fashion sourced directly'],
                ['💬', '24/7 Support', 'Always here to help via WhatsApp & chat'],
            ];
            foreach ($features as $f): ?>
            <div style="text-align:center; padding:28px 20px; background:var(--cream); border-radius:var(--radius-lg); border:1.5px solid var(--border);">
                <div style="font-size:36px; margin-bottom:14px;"><?= $f[0] ?></div>
                <h4 style="font-size:15px; color:var(--dark); margin-bottom:8px; font-weight:700;"><?= $f[1] ?></h4>
                <p style="font-size:13px; color:var(--text-light); line-height:1.6;"><?= $f[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 TESTIMONIALS
     ============================================ -->
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag">💗 Reviews</div>
            <h2 class="section-title">Our Girls <em>Love Us</em></h2>
            <p class="section-desc">Don't just take our word for it — hear from our happy HanBoSi girls!</p>
        </div>
        <div class="testimonials-grid">
            <?php
            $testimonials = [
                ['Nimasha P.', 'Colombo', '⭐⭐⭐⭐⭐', "I ordered the Cherry Blossom Dress and it's absolutely gorgeous! The quality is amazing and it fits perfectly. Exactly like the pictures 🥰", '🌸'],
                ['Sanduni K.', 'Kandy', '⭐⭐⭐⭐⭐', "HanBoSi has the best Korean fashion in Sri Lanka! I've ordered 3 times already and always get compliments. Delivery was super fast too!", '💜'],
                ['Hiruni W.', 'Galle', '⭐⭐⭐⭐⭐', "Obsessed with my Pleated Midi Skirt from here! The pastel color is so pretty and the fabric is really soft. Will definitely be ordering again!", '🎀'],
            ];
            foreach ($testimonials as $t): ?>
            <div class="testimonial-card reveal">
                <div class="testimonial-stars"><?= $t[2] ?></div>
                <p class="testimonial-text">"<?= $t[3] ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><?= $t[4] ?></div>
                    <div class="author-info">
                        <strong><?= $t[0] ?></strong>
                        <span><?= $t[1] ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================
     🌸 INSTAGRAM SECTION
     ============================================ -->
<section class="section instagram-section">
    <div class="container">
        <div class="section-header reveal">
            <div class="section-tag"><i class="fab fa-instagram"></i> @hanbosi.lk</div>
            <h2 class="section-title">Follow Our <em>Vibe</em> 🌸</h2>
            <p class="section-desc">Tag us in your fits for a chance to be featured!</p>
        </div>
        <?php
        $instaBgs = [
            'linear-gradient(135deg, #ffd6e7, #ffb3cc)',
            'linear-gradient(135deg, #c8b4fa, #a89af5)',
            'linear-gradient(135deg, #b5ead7, #89d9be)',
            'linear-gradient(135deg, #ffdac1, #ffb899)',
            'linear-gradient(135deg, #aed9f8, #87c5f5)',
            'linear-gradient(135deg, #fff0a0, #ffe066)',
        ];
        $instaEmojis = ['🌸', '💜', '🌿', '🍑', '💙', '⭐'];
        ?>
        <div class="instagram-grid reveal">
            <?php for ($i = 0; $i < 6; $i++): ?>
            <div class="insta-item" style="background: <?= $instaBgs[$i] ?>; display:flex; align-items:center; justify-content:center; font-size:48px;">
                <?= $instaEmojis[$i] ?>
                <div class="insta-overlay">
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        <div style="text-align:center; margin-top:24px;">
            <a href="https://instagram.com/hanbosi.lk" target="_blank" class="btn btn-outline">
                <i class="fab fa-instagram"></i> Follow @hanbosi.lk
            </a>
        </div>
    </div>
</section>

<!-- Quick View Modal -->
<div class="modal-overlay" id="quickViewModal">
    <div class="modal">
        <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
        <div id="quickViewBody"></div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
