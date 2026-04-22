<?php
$pageTitle = 'My Account';
require_once __DIR__ . '/config/db.php';
if (!isLoggedIn()) { header('Location: ' . SITE_URL . '/auth/login.php'); exit; }

$db = getDB();
$user = getCurrentUser();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    header('Content-Type: application/json');
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if (!$name) { echo json_encode(['success' => false, 'message' => 'Name is required']); exit; }

    $stmt = $db->prepare("UPDATE users SET full_name=?, phone=?, address=?, city=? WHERE id=?");
    $stmt->execute([$name, $phone, $address, $city, $user['id']]);
    $_SESSION['user_name'] = $name;

    echo json_encode(['success' => true, 'message' => 'Profile updated! 🌸']);
    exit;
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    header('Content-Type: application/json');
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!password_verify($current, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect 😢']); exit;
    }
    if (strlen($new) < 6) { echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters']); exit; }
    if ($new !== $confirm) { echo json_encode(['success' => false, 'message' => 'Passwords do not match']); exit; }

    $stmt = $db->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
    echo json_encode(['success' => true, 'message' => 'Password updated successfully! 🌸']);
    exit;
}

// Get stats
$stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id=?"); $stmt->execute([$user['id']]); $orderCount = $stmt->fetchColumn();
$stmt = $db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id=?"); $stmt->execute([$user['id']]); $wishCount = $stmt->fetchColumn();
$stmt = $db->prepare("SELECT SUM(total) FROM orders WHERE user_id=? AND status='delivered'"); $stmt->execute([$user['id']]); $totalSpent = (float)$stmt->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding:30px 20px 80px;">
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <span class="current">My Account</span>
    </nav>

    <div style="display:grid; grid-template-columns:260px 1fr; gap:32px; align-items:start;">
        <!-- Sidebar -->
        <div style="background:white; border-radius:var(--radius-lg); padding:28px; border:1.5px solid var(--border);">
            <div style="text-align:center; margin-bottom:24px;">
                <div style="width:80px; height:80px; border-radius:50%; background:linear-gradient(135deg,var(--pink),var(--lavender)); display:flex; align-items:center; justify-content:center; font-size:36px; margin:0 auto 12px;">
                    🌸
                </div>
                <h3 style="font-family:var(--font-display); font-size:18px; color:var(--dark);"><?= clean($user['full_name']) ?></h3>
                <p style="font-size:13px; color:var(--text-light);"><?= clean($user['email']) ?></p>
            </div>

            <!-- Stats -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:24px; padding:16px; background:var(--cream); border-radius:var(--radius-md);">
                <div style="text-align:center;">
                    <span style="font-family:var(--font-display); font-size:22px; font-weight:700; color:var(--pink-deep); display:block;"><?= $orderCount ?></span>
                    <span style="font-size:11px; color:var(--text-light);">Orders</span>
                </div>
                <div style="text-align:center;">
                    <span style="font-family:var(--font-display); font-size:22px; font-weight:700; color:var(--lavender); display:block;"><?= $wishCount ?></span>
                    <span style="font-size:11px; color:var(--text-light);">Wishlisted</span>
                </div>
            </div>

            <nav>
                <?php $navItems = [
                    ['#profile', 'fas fa-user', 'My Profile'],
                    ['#password', 'fas fa-lock', 'Change Password'],
                    [SITE_URL . '/orders.php', 'fas fa-box', 'My Orders'],
                    [SITE_URL . '/wishlist.php', 'far fa-heart', 'Wishlist'],
                    [SITE_URL . '/auth/logout.php', 'fas fa-sign-out-alt', 'Logout'],
                ];
                foreach ($navItems as $ni): ?>
                <a href="<?= $ni[0] ?>" style="display:flex; align-items:center; gap:12px; padding:12px 14px; border-radius:var(--radius-md); font-size:14px; color:var(--text); transition:var(--transition); margin-bottom:4px; <?= $ni[2]==='Logout' ? 'color:#e86b8a;' : '' ?>"
                   onmouseover="this.style.background='var(--pink-light)'; this.style.color='var(--pink-deep)'"
                   onmouseout="this.style.background=''; this.style.color='<?= $ni[2]==='Logout' ? '#e86b8a' : 'var(--text)' ?>'">
                    <i class="<?= $ni[1] ?>" style="width:18px;"></i> <?= $ni[2] ?>
                </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <!-- Main Content -->
        <div style="display:flex; flex-direction:column; gap:24px;">
            <!-- Profile Section -->
            <div id="profile" style="background:white; border-radius:var(--radius-lg); padding:32px; border:1.5px solid var(--border);">
                <h3 style="font-family:var(--font-display); font-size:20px; color:var(--dark); margin-bottom:24px;">✏️ Edit Profile</h3>
                <form onsubmit="updateProfile(event)">
                    <input type="hidden" name="action" value="update_profile">
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                        <div class="form-group" style="grid-column:1/-1;">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-input" value="<?= clean($user['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" value="<?= clean($user['email']) ?>" disabled style="opacity:0.6;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-input" value="<?= clean($user['phone'] ?? '') ?>" placeholder="+94 77 ...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-input" value="<?= clean($user['city'] ?? '') ?>" placeholder="Colombo">
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-input" rows="3" placeholder="Your delivery address"><?= clean($user['address'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes 🌸</button>
                </form>
            </div>

            <!-- Password Section -->
            <div id="password" style="background:white; border-radius:var(--radius-lg); padding:32px; border:1.5px solid var(--border);">
                <h3 style="font-family:var(--font-display); font-size:20px; color:var(--dark); margin-bottom:24px;">🔒 Change Password</h3>
                <form onsubmit="changePassword(event)" style="max-width:420px;">
                    <input type="hidden" name="action" value="change_password">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="current_password" class="form-input" placeholder="Current password" required>
                            <i class="fas fa-eye input-toggle"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="new_password" class="form-input" placeholder="New password (min 6 chars)" required>
                            <i class="fas fa-eye input-toggle"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-wrap">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="confirm_password" class="form-input" placeholder="Confirm new password" required>
                            <i class="fas fa-eye input-toggle"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Password 🔑</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $extraScripts = '<script>
async function updateProfile(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector("[type=submit]");
    const orig = btn.innerHTML;
    btn.innerHTML = "🌸 Saving..."; btn.disabled = true;
    const fd = new FormData(form);
    try {
        const r = await fetch("' . SITE_URL . '/account.php", { method:"POST", body:fd });
        const d = await r.json();
        showToast(d.message || "Updated!", d.success ? "success" : "error");
    } catch { showToast("Error updating profile", "error"); }
    btn.innerHTML = orig; btn.disabled = false;
}
async function changePassword(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector("[type=submit]");
    const orig = btn.innerHTML;
    btn.innerHTML = "🌸 Updating..."; btn.disabled = true;
    const fd = new FormData(form);
    try {
        const r = await fetch("' . SITE_URL . '/account.php", { method:"POST", body:fd });
        const d = await r.json();
        showToast(d.message || "Done!", d.success ? "success" : "error");
        if (d.success) form.reset();
    } catch { showToast("Error changing password", "error"); }
    btn.innerHTML = orig; btn.disabled = false;
}
</script>'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
