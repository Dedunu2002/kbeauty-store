<?php
// includes/footer.php
if (!defined('SITE_URL')) {
    require_once __DIR__ . '/../config/db.php';
}
?>

<style>
/* Newsletter Section */
.newsletter-section {
    background: linear-gradient(135deg, #FF85A1 0%, #d060a0 40%, #C8B4FA 100%);
    padding: 60px 0;
}
.newsletter-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
}
.newsletter-text h3 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 28px;
    color: white;
    margin-bottom: 8px;
}
.newsletter-text p {
    font-size: 15px;
    color: rgba(255,255,255,0.85);
    line-height: 1.7;
    max-width: 420px;
}
.newsletter-form {
    display: flex;
    gap: 0;
    flex-shrink: 0;
    border-radius: 999px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
}
.newsletter-form input[type="email"] {
    padding: 15px 22px;
    border: none;
    outline: none;
    font-size: 14px;
    width: 280px;
    background: white;
    color: #3D2B3D;
    font-family: 'DM Sans', sans-serif;
}
.newsletter-form input[type="email"]::placeholder { color: #8C7A8C; }
.newsletter-form button {
    padding: 15px 28px;
    background: #3D2B3D;
    color: white;
    font-size: 14px;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    letter-spacing: 0.3px;
    transition: all 0.3s ease;
    white-space: nowrap;
    border: none;
    cursor: pointer;
}
.newsletter-form button:hover { background: #2a1a2a; letter-spacing: 1px; }

/* Footer Main */
.footer-main { background: #2a1a2e; padding: 70px 0 40px; }
.footer-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr 1.3fr;
    gap: 48px;
}

/* Brand Column */
.footer-brand .footer-logo {
    display: inline-flex;
    flex-direction: column;
    margin-bottom: 18px;
    text-decoration: none;
}
.footer-brand .footer-logo .logo-kr {
    font-family: 'Nanum Myeongjo', serif;
    font-size: 26px;
    color: #FFB7C5;
    font-weight: 700;
    line-height: 1;
}
.footer-brand .footer-logo .logo-en {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 14px;
    color: rgba(255,255,255,0.7);
    font-style: italic;
}
.footer-brand > p {
    font-size: 14px;
    color: rgba(255,255,255,0.55);
    line-height: 1.85;
    margin-bottom: 24px;
    max-width: 300px;
}

/* Social Buttons */
.social-links { display: flex; gap: 10px; }
.social-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
    border: 1.5px solid rgba(255,255,255,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.7);
    font-size: 15px;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.34,1.56,0.64,1);
}
.social-btn:hover {
    background: #FF85A1;
    border-color: #FF85A1;
    color: white;
    transform: translateY(-4px) scale(1.1);
}

/* Footer Columns */
.footer-col h4 {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: rgba(255,255,255,0.4);
    margin-bottom: 20px;
}
.footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 11px;
}
.footer-col ul li a {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
}
.footer-col ul li a:hover { color: #FFB7C5; padding-left: 4px; }

/* Contact Info */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin-bottom: 24px;
}
.contact-info p {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    display: flex;
    align-items: flex-start;
    gap: 10px;
    line-height: 1.5;
    margin: 0;
}
.contact-info p i {
    color: #FFB7C5;
    width: 16px;
    flex-shrink: 0;
    margin-top: 3px;
}

/* Payment Icons */
.payment-icons > span {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: rgba(255,255,255,0.35);
    margin-bottom: 10px;
}
.payment-badges { display: flex; gap: 8px; flex-wrap: wrap; }
.pay-badge {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    color: rgba(255,255,255,0.6);
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

/* Footer Bottom */
.footer-bottom {
    background: #1e1025;
    padding: 20px 0;
    border-top: 1px solid rgba(255,255,255,0.06);
}
.footer-bottom .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
.footer-bottom p { font-size: 13px; color: rgba(255,255,255,0.35); margin: 0; }
.footer-bottom-links { display: flex; gap: 20px; }
.footer-bottom-links a {
    font-size: 13px;
    color: rgba(255,255,255,0.35);
    text-decoration: none;
    transition: all 0.3s ease;
}
.footer-bottom-links a:hover { color: #FFB7C5; }

/* Toast Notifications */
.toast-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    z-index: 9999;
}
.toast {
    background: white;
    border-radius: 16px;
    padding: 14px 18px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.14);
    border: 1.5px solid #F0E0F0;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    max-width: 320px;
    animation: toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1) forwards;
}
.toast.hiding { animation: toastOut 0.3s ease forwards; }
@keyframes toastIn {
    from { opacity: 0; transform: translateX(80px) scale(0.9); }
    to   { opacity: 1; transform: translateX(0) scale(1); }
}
@keyframes toastOut {
    from { opacity: 1; transform: translateX(0); }
    to   { opacity: 0; transform: translateX(80px); }
}
.toast-success { border-left: 4px solid #B5EAD7; }
.toast-error   { border-left: 4px solid #ff6b6b; }
.toast-info    { border-left: 4px solid #C8B4FA; }
.toast-icon    { font-size: 20px; flex-shrink: 0; }

/* Responsive */
@media (max-width: 1024px) {
    .footer-grid { grid-template-columns: 1fr 1fr; gap: 36px; }
    .footer-brand { grid-column: 1 / -1; }
    .footer-brand > p { max-width: 100%; }
}
@media (max-width: 640px) {
    .newsletter-inner { flex-direction: column; text-align: center; }
    .newsletter-text p { max-width: 100%; }
    .newsletter-form {
        width: 100%;
        flex-direction: column;
        border-radius: 24px;
        overflow: visible;
        gap: 10px;
        box-shadow: none;
    }
    .newsletter-form input[type="email"] { width: 100%; border-radius: 999px; }
    .newsletter-form button { border-radius: 999px; padding: 14px; }
    .footer-grid { grid-template-columns: 1fr; gap: 28px; }
    .footer-brand { grid-column: auto; }
    .social-links { justify-content: flex-start; }
    .footer-bottom .container { flex-direction: column; text-align: center; }
}
</style>

<!-- 🌸 Footer -->
<footer class="footer">

    <!-- Newsletter -->
    <div class="newsletter-section">
        <div class="container">
            <div class="newsletter-inner">
                <div class="newsletter-text">
                    <h3>Join the HanBoSi Girls 🌸</h3>
                    <p>Get exclusive deals, new arrivals and Korean fashion inspo straight to your inbox!</p>
                </div>
                <form class="newsletter-form" onsubmit="subscribeNewsletter(event)">
                    <input type="email" placeholder="your@email.com" required>
                    <button type="submit">Subscribe ✨</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer Main -->
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">

                <!-- Brand -->
                <div class="footer-col footer-brand">
                    <a href="<?= SITE_URL ?>/index.php" class="footer-logo">
                        <span class="logo-kr">한보시</span>
                        <span class="logo-en">HanBoSi</span>
                    </a>
                    <p>Your ultimate destination for Korean fashion in Sri Lanka. We bring the cutest styles from Seoul straight to your wardrobe 🇰🇷💝</p>
                    <div class="social-links">
                        <a href="#" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-btn" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>

                <!-- Shop Links -->
                <div class="footer-col">
                    <h4>Shop</h4>
                    <ul>
                        <li><a href="<?= SITE_URL ?>/shop.php?cat=dresses">Dresses</a></li>
                        <li><a href="<?= SITE_URL ?>/shop.php?cat=tops-blouses">Tops &amp; Blouses</a></li>
                        <li><a href="<?= SITE_URL ?>/shop.php?cat=skirts">Skirts</a></li>
                        <li><a href="<?= SITE_URL ?>/shop.php?cat=outerwear">Outerwear</a></li>
                        <li><a href="<?= SITE_URL ?>/shop.php?cat=accessories">Accessories</a></li>
                        <li><a href="<?= SITE_URL ?>/shop.php?filter=sale">Sale 🏷️</a></li>
                    </ul>
                </div>

                <!-- Help Links -->
                <div class="footer-col">
                    <h4>Help</h4>
                    <ul>
                        <li><a href="<?= SITE_URL ?>/faq.php">FAQ</a></li>
                        <li><a href="<?= SITE_URL ?>/shipping.php">Shipping Info</a></li>
                        <li><a href="<?= SITE_URL ?>/returns.php">Returns &amp; Exchanges</a></li>
                        <li><a href="<?= SITE_URL ?>/size-guide.php">Size Guide</a></li>
                        <li><a href="<?= SITE_URL ?>/contact.php">Contact Us</a></li>
                        <li><a href="<?= SITE_URL ?>/track-order.php">Track Order</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-col">
                    <h4>Get in Touch</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> Colombo, Sri Lanka 🇱🇰</p>
                        <p><i class="fas fa-phone"></i> +94 77 123 4567</p>
                        <p><i class="fas fa-envelope"></i> hello@hanbosi.lk</p>
                        <p><i class="fas fa-clock"></i> Mon–Sat: 9AM – 6PM</p>
                    </div>
                    <div class="payment-icons">
                        <span>We Accept:</span>
                        <div class="payment-badges">
                            <span class="pay-badge">Visa</span>
                            <span class="pay-badge">Master</span>
                            <span class="pay-badge">Cash on Delivery</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <p>© <?= date('Y') ?> HanBoSi Korean Fashion. Made with 💗 for Sri Lankan girls.</p>
            <div class="footer-bottom-links">
                <a href="<?= SITE_URL ?>/privacy.php">Privacy Policy</a>
                <a href="<?= SITE_URL ?>/terms.php">Terms of Service</a>
            </div>
        </div>
    </div>

</footer>

<!-- Toast Notification -->
<div class="toast-container" id="toastContainer"></div>

<!-- Main JS -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?= isset($extraScripts) ? $extraScripts : '' ?>
</body>
</html>