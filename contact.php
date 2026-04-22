<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:40px 20px 80px;">
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <span class="current">Contact Us</span>
    </nav>

    <div class="section-header" style="margin-bottom:50px;">
        <div class="section-tag">💌 Get in Touch</div>
        <h1 class="section-title">We'd Love to <em>Hear</em> From You</h1>
        <p class="section-desc">Questions about your order? Need sizing help? We're here for you, always! 🌸</p>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:start;">
        <!-- Contact Form -->
        <div style="background:white; border-radius:var(--radius-lg); padding:40px; border:1.5px solid var(--border);">
            <h3 style="font-family:var(--font-display); font-size:22px; color:var(--dark); margin-bottom:24px;">Send us a Message 💌</h3>
            <form onsubmit="sendMessage(event)">
                <div class="form-group">
                    <label class="form-label">Your Name *</label>
                    <input type="text" class="form-input" id="contact_name" placeholder="Sanduni, Nimasha..." required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" class="form-input" id="contact_email" placeholder="your@email.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <select class="form-input" id="contact_subject">
                        <option>Order Enquiry</option>
                        <option>Size Guide Help</option>
                        <option>Return / Exchange</option>
                        <option>Product Question</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea class="form-input" id="contact_message" rows="5" placeholder="Tell us how we can help you 🌸" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>

        <!-- Contact Info -->
        <div style="display:flex; flex-direction:column; gap:24px;">
            <?php
            $infoCards = [
                ['📍', 'Our Location', 'Colombo, Western Province<br>Sri Lanka 🇱🇰', 'var(--pink-light)'],
                ['📞', 'Phone / WhatsApp', '+94 77 123 4567<br>Mon–Sat: 9AM – 6PM', 'var(--lavender-light)'],
                ['📧', 'Email Us', 'hello@hanbosi.lk<br>We reply within 24 hours', 'var(--mint-light)'],
                ['📱', 'Social Media', '@hanbosi.lk on Instagram<br>HanBoSi on Facebook & TikTok', 'var(--peach-light)'],
            ];
            foreach ($infoCards as $card): ?>
            <div style="background:white; border-radius:var(--radius-lg); padding:24px; border:1.5px solid var(--border); display:flex; align-items:flex-start; gap:18px; transition:var(--transition-bounce);"
                 onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 32px var(--shadow)'"
                 onmouseout="this.style.transform=''; this.style.boxShadow=''">
                <div style="width:52px; height:52px; border-radius:50%; background:<?= $card[3] ?>; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0;">
                    <?= $card[0] ?>
                </div>
                <div>
                    <h4 style="font-size:15px; font-weight:700; color:var(--dark); margin-bottom:6px;"><?= $card[1] ?></h4>
                    <p style="font-size:14px; color:var(--text-light); line-height:1.7;"><?= $card[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- FAQ Teaser -->
            <div style="background:linear-gradient(135deg,var(--pink-light),var(--lavender-light)); border-radius:var(--radius-lg); padding:28px; text-align:center;">
                <div style="font-size:40px; margin-bottom:12px;">❓</div>
                <h4 style="font-size:16px; font-weight:700; color:var(--dark); margin-bottom:8px;">Check Our FAQ First!</h4>
                <p style="font-size:13px; color:var(--text-light); margin-bottom:16px;">Many answers about shipping, sizing, and returns are already there 🌸</p>
                <a href="<?= SITE_URL ?>/faq.php" class="btn btn-primary btn-sm">Visit FAQ ✨</a>
            </div>
        </div>
    </div>
</div>

<script>
function sendMessage(e) {
    e.preventDefault();
    showToast("Thank you! We'll get back to you soon 🌸", "success", 5000);
    e.target.reset();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
