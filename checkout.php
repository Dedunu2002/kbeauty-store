<?php
$pageTitle = 'Checkout';
require_once __DIR__ . '/config/db.php';

if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/auth/login.php'); exit; }

$db = getDB();
$userId = $_SESSION['user_id'];
$user = getCurrentUser();

$stmt = $db->prepare("
    SELECT c.id as cart_id, c.quantity, c.size, c.color,
           p.id as product_id, p.name, p.slug, p.stock,
           COALESCE(p.sale_price, p.price) as unit_price
    FROM cart c JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) { header('Location: ' . SITE_URL . '/cart.php'); exit; }

$subtotal = array_sum(array_map(fn($i) => $i['unit_price'] * $i['quantity'], $cartItems));
$discount = (float)($_SESSION['cart_discount'] ?? 0);
$shipping = $subtotal >= 5000 ? 0 : 350;
$total = max(0, $subtotal - $discount + $shipping);

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $name    = trim($input['shipping_name'] ?? '');
    $address = trim($input['shipping_address'] ?? '');
    $city    = trim($input['shipping_city'] ?? '');
    $phone   = trim($input['shipping_phone'] ?? '');
    $payment = trim($input['payment_method'] ?? 'cod');
    $notes   = trim($input['notes'] ?? '');

    if (!$name || !$address || !$city || !$phone) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all shipping details 🌸']);
        exit;
    }

    try {
        $db->beginTransaction();

        $orderNumber = 'HBS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, subtotal, shipping_cost, discount, total, shipping_name, shipping_address, shipping_city, shipping_phone, payment_method, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $orderNumber, $subtotal, $shipping, $discount, $total, $name, $address, $city, $phone, $payment, $notes]);
        $orderId = $db->lastInsertId();

        foreach ($cartItems as $item) {
            $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, size, color, price) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$orderId, $item['product_id'], $item['name'], $item['quantity'], $item['size'], $item['color'], $item['unit_price']]);
            // Reduce stock
            $stmt = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['product_id']]);
        }

        // Clear cart
        $stmt = $db->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);

        unset($_SESSION['cart_discount'], $_SESSION['cart_coupon']);

        $db->commit();
        echo json_encode(['success' => true, 'order_number' => $orderNumber, 'redirect' => SITE_URL . '/order-success.php?order=' . $orderNumber]);
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Order failed. Please try again. 😢']);
    }
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top:20px; padding-bottom:80px;">
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <a href="<?= SITE_URL ?>/cart.php">Cart</a>
        <span class="sep">›</span>
        <span class="current">Checkout</span>
    </nav>

    <h1 style="font-family:var(--font-display); font-size:32px; color:var(--dark); margin-bottom:32px;">Checkout 🌸</h1>

    <div style="display:grid; grid-template-columns: 1fr 380px; gap:32px; align-items:start;">
        <!-- Left: Form -->
        <div>
            <!-- Shipping Details -->
            <div style="background:white; border-radius:var(--radius-lg); padding:32px; border:1.5px solid var(--border); margin-bottom:24px;">
                <h3 style="font-family:var(--font-display); font-size:20px; margin-bottom:24px; color:var(--dark);">🚚 Shipping Details</h3>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Full Name *</label>
                        <input type="text" id="shipping_name" class="form-input" value="<?= clean($user['full_name']) ?>" placeholder="Your full name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" id="shipping_phone" class="form-input" value="<?= clean($user['phone'] ?? '') ?>" placeholder="+94 77 123 4567" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">City *</label>
                        <input type="text" id="shipping_city" class="form-input" placeholder="Colombo, Kandy, Galle..." required>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Delivery Address *</label>
                        <textarea id="shipping_address" class="form-input" rows="3" placeholder="House no, street, area..." required></textarea>
                    </div>
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Order Notes (Optional)</label>
                        <textarea id="order_notes" class="form-input" rows="2" placeholder="Any special instructions for your order..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div style="background:white; border-radius:var(--radius-lg); padding:32px; border:1.5px solid var(--border);">
                <h3 style="font-family:var(--font-display); font-size:20px; margin-bottom:24px; color:var(--dark);">💳 Payment Method</h3>
                <div style="display:flex; flex-direction:column; gap:12px;">
                    <?php
                    $paymentMethods = [
                        ['cod', '💵', 'Cash on Delivery', 'Pay when your order arrives'],
                        ['card', '💳', 'Credit / Debit Card', 'Visa & MasterCard accepted'],
                        ['bank', '🏦', 'Bank Transfer', 'Direct bank transfer'],
                    ];
                    foreach ($paymentMethods as $i => $pm): ?>
                    <label style="display:flex; align-items:center; gap:16px; padding:16px 20px; border:2px solid var(--border); border-radius:var(--radius-md); cursor:pointer; transition:var(--transition);"
                           onmouseover="this.style.borderColor='var(--pink)'" onmouseout="this.style.borderColor = document.getElementById('pay_<?= $pm[0] ?>').checked ? 'var(--pink-deep)' : 'var(--border)'"
                           id="lbl_<?= $pm[0] ?>">
                        <input type="radio" name="payment_method" id="pay_<?= $pm[0] ?>" value="<?= $pm[0] ?>"
                               <?= $i === 0 ? 'checked' : '' ?>
                               onchange="document.querySelectorAll('[id^=lbl_]').forEach(l=>l.style.borderColor='var(--border)'); this.closest('label').style.borderColor='var(--pink-deep)'"
                               style="accent-color:var(--pink-deep); width:18px; height:18px;">
                        <span style="font-size:24px;"><?= $pm[1] ?></span>
                        <div>
                            <strong style="display:block; font-size:15px; color:var(--dark);"><?= $pm[2] ?></strong>
                            <span style="font-size:13px; color:var(--text-light);"><?= $pm[3] ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div style="position:sticky; top:90px;">
            <div style="background:white; border-radius:var(--radius-lg); padding:28px; border:1.5px solid var(--border);">
                <h3 style="font-family:var(--font-display); font-size:20px; margin-bottom:20px; color:var(--dark);">Order Summary 🧾</h3>

                <!-- Items -->
                <div style="max-height:260px; overflow-y:auto; margin-bottom:20px; display:flex; flex-direction:column; gap:12px;">
                    <?php foreach ($cartItems as $item): ?>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:50px; height:60px; border-radius:var(--radius-sm); background:linear-gradient(135deg,var(--pink-light),var(--lavender-light)); display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0;">🌸</div>
                        <div style="flex:1; min-width:0;">
                            <div style="font-size:13px; font-weight:600; color:var(--dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= clean($item['name']) ?></div>
                            <div style="font-size:12px; color:var(--text-light);">
                                <?= $item['size'] ? 'Size: ' . clean($item['size']) . ' · ' : '' ?>Qty: <?= $item['quantity'] ?>
                            </div>
                        </div>
                        <div style="font-size:14px; font-weight:700; color:var(--pink-deep); flex-shrink:0;"><?= formatPrice($item['unit_price'] * $item['quantity']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <hr style="border:none; border-top:1px solid var(--border); margin-bottom:16px;">

                <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:16px;">
                    <div style="display:flex; justify-content:space-between; font-size:14px;">
                        <span style="color:var(--text-light);">Subtotal</span>
                        <span><?= formatPrice($subtotal) ?></span>
                    </div>
                    <?php if ($discount > 0): ?>
                    <div style="display:flex; justify-content:space-between; font-size:14px; color:green;">
                        <span>Discount</span>
                        <span>− <?= formatPrice($discount) ?></span>
                    </div>
                    <?php endif; ?>
                    <div style="display:flex; justify-content:space-between; font-size:14px;">
                        <span style="color:var(--text-light);">Shipping</span>
                        <span><?= $shipping == 0 ? '<span style="color:green;font-weight:600;">FREE 🎉</span>' : formatPrice($shipping) ?></span>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:700; color:var(--dark); padding-top:16px; border-top:2px solid var(--border); margin-bottom:24px;">
                    <span>Total</span>
                    <span style="color:var(--pink-deep);"><?= formatPrice($total) ?></span>
                </div>

                <button onclick="placeOrder()" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px; font-size:16px;">
                    <i class="fas fa-check-circle"></i> Place Order
                </button>

                <div style="text-align:center; margin-top:12px; font-size:12px; color:var(--text-light);">
                    <i class="fas fa-shield-alt" style="color:var(--mint);"></i>
                    SSL encrypted · Your info is safe with us
                </div>
            </div>
        </div>
    </div>
</div>

<?php $extraScripts = '<script>
// Highlight first payment label
document.getElementById("lbl_cod").style.borderColor = "var(--pink-deep)";

async function placeOrder() {
    const btn = document.querySelector("[onclick=\"placeOrder()\"]");
    const originalText = btn.innerHTML;
    btn.innerHTML = "🌸 Placing order...";
    btn.disabled = true;

    const payment = document.querySelector("[name=payment_method]:checked")?.value || "cod";

    const data = {
        shipping_name: document.getElementById("shipping_name").value,
        shipping_phone: document.getElementById("shipping_phone").value,
        shipping_city: document.getElementById("shipping_city").value,
        shipping_address: document.getElementById("shipping_address").value,
        notes: document.getElementById("order_notes").value,
        payment_method: payment
    };

    try {
        const r = await fetch("' . SITE_URL . '/checkout.php", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });
        const res = await r.json();
        if (res.success) {
            showToast("Order placed! Redirecting... 🎀", "success");
            setTimeout(() => window.location.href = res.redirect, 1000);
        } else {
            showToast(res.message || "Order failed. Please try again.", "error");
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    } catch {
        showToast("Something went wrong. Please try again.", "error");
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}
</script>'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
