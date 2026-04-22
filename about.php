<?php
$pageTitle = 'About HanBoSi';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<div style="background:linear-gradient(135deg, var(--pink-light) 0%, white 40%, var(--lavender-light) 100%); padding:80px 0; text-align:center;">
    <div class="container">
        <div style="font-size:72px; margin-bottom:20px;">🌸</div>
        <h1 style="font-family:var(--font-display); font-size:clamp(32px,5vw,54px); color:var(--dark); margin-bottom:16px;">
            About <em style="color:var(--pink-deep);">HanBoSi</em>
        </h1>
        <p style="font-size:18px; color:var(--text-light); max-width:560px; margin:0 auto; line-height:1.8;">
            한보시 — bringing the magic of Seoul fashion to every Sri Lankan girl who dreams of wearing the K-aesthetic 💗
        </p>
    </div>
</div>

<div class="container" style="padding:80px 20px;">
    <!-- Story Section -->
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center; margin-bottom:80px;">
        <div>
            <div class="section-tag">💗 Our Story</div>
            <h2 class="section-title" style="text-align:left; margin-top:12px;">Started with a Dream,<br>Built on <em>Style</em></h2>
            <p style="font-size:15px; color:var(--text); line-height:1.9; margin-bottom:16px;">
                HanBoSi was born out of a love for K-dramas, K-pop, and everything Korean. Our founder, a fashion-obsessed girl from Colombo, noticed that Sri Lankan girls were desperate for authentic Korean fashion — but had nowhere to shop.
            </p>
            <p style="font-size:15px; color:var(--text); line-height:1.9; margin-bottom:16px;">
                So she decided to fix that. In 2022, HanBoSi launched with just 20 hand-picked pieces. Today, we offer 500+ styles and serve thousands of K-fashion lovers across Sri Lanka.
            </p>
            <p style="font-size:15px; color:var(--text); line-height:1.9;">
                Every piece we carry is carefully selected for quality, authenticity, and that unmistakeable Korean aesthetic — cute, feminine, and effortlessly cool. 🌸
            </p>
        </div>
        <div style="background:linear-gradient(135deg,var(--pink-light),var(--lavender-light)); border-radius:var(--radius-xl); height:380px; display:flex; align-items:center; justify-content:center; font-size:120px;">
            🛍️
        </div>
    </div>

    <!-- Values -->
    <div class="section-header">
        <div class="section-tag">✨ Our Values</div>
        <h2 class="section-title">Why Girls <em>Love</em> HanBoSi</h2>
    </div>
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-bottom:80px;">
        <?php
        $values = [
            ['🇰🇷', 'Authentically Korean', 'Every piece is inspired by real Korean street style and sourced from trusted suppliers. No fakes, no copies.', 'var(--pink-light)'],
            ['💗', 'Made for Sri Lankan Girls', 'We understand local sizes, local weather, and local style — so we curate pieces that actually work for you.', 'var(--lavender-light)'],
            ['🌱', 'Quality First', 'We hand-pick each style for fabric quality, finish, and wearability. If we wouldn\'t wear it, we don\'t sell it.', 'var(--mint-light)'],
            ['✈️', 'Fast Island-Wide Shipping', 'We ship to all 9 provinces of Sri Lanka with fast, reliable delivery. Your order arrives neatly packed with love.', 'var(--peach-light)'],
            ['💬', 'Community & Love', 'Our HanBoSi Girls community on Instagram is 50,000+ strong. We celebrate every style, every size.', 'var(--sky-light)'],
            ['🏷️', 'Fair Prices', 'Korean fashion doesn\'t have to break the bank. We keep our prices fair so every girl can dress her best.', 'var(--yellow)'],
        ];
        foreach ($values as $v): ?>
        <div class="reveal" style="background:<?= $v[3] ?>; border-radius:var(--radius-lg); padding:28px; text-align:center; border:1.5px solid var(--border);">
            <div style="font-size:40px; margin-bottom:14px;"><?= $v[0] ?></div>
            <h4 style="font-size:16px; font-weight:700; color:var(--dark); margin-bottom:10px;"><?= $v[1] ?></h4>
            <p style="font-size:13px; color:var(--text); line-height:1.7;"><?= $v[2] ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- CTA -->
    <div style="text-align:center; background:linear-gradient(135deg,var(--pink-deep),var(--lavender)); border-radius:var(--radius-xl); padding:60px 40px; color:white;">
        <div style="font-size:60px; margin-bottom:16px;">💗</div>
        <h2 style="font-family:var(--font-display); font-size:32px; margin-bottom:12px;">Ready to Find Your K-Style?</h2>
        <p style="font-size:16px; opacity:0.9; margin-bottom:32px; max-width:420px; margin-left:auto; margin-right:auto; line-height:1.8;">
            Join thousands of Sri Lankan girls who have found their Korean fashion aesthetic with HanBoSi 🌸
        </p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="<?= SITE_URL ?>/shop.php" style="background:white; color:var(--pink-deep); padding:14px 28px; border-radius:var(--radius-full); font-weight:700; font-size:15px; display:inline-flex; align-items:center; gap:8px;">
                <i class="fas fa-shopping-bag"></i> Shop Now
            </a>
            <a href="<?= SITE_URL ?>/contact.php" style="border:2px solid white; color:white; padding:14px 28px; border-radius:var(--radius-full); font-weight:600; font-size:15px; display:inline-flex; align-items:center; gap:8px;">
                <i class="fas fa-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
