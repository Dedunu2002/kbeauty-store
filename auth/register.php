<?php
// auth/register.php
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) { header('Location: ' . SITE_URL); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    header('Content-Type: application/json');
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields 🌸']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        exit;
    }

    if ($password !== $confirm) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match 😢']);
        exit;
    }

    $db = getDB();

    // Check if email exists
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'This email is already registered. Please log in. 🌸']);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $db->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $hashedPassword]);

    $userId = $db->lastInsertId();
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $name;

    echo json_encode(['success' => true, 'redirect' => SITE_URL . '/index.php']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | <?= SITE_NAME ?></title>
    <meta name="site-url" content="<?= SITE_URL ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&family=Nanum+Myeongjo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <a href="<?= SITE_URL ?>/index.php" class="logo" style="display:inline-flex;">
                <span class="logo-kr">한보시</span>
                <span class="logo-en">HanBoSi</span>
            </a>
        </div>

        <h2 class="auth-title">Join HanBoSi 🎀</h2>
        <p class="auth-sub">Create your account and start shopping K-fashion!</p>

        <form id="registerForm">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <div class="input-wrap">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" name="full_name" class="form-input" placeholder="Your full name" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <div class="input-wrap">
                    <i class="fas fa-phone input-icon"></i>
                    <input type="tel" name="phone" class="form-input" placeholder="+94 77 123 4567">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password *</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-input" placeholder="Min. 6 characters" required>
                    <i class="fas fa-eye input-toggle"></i>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password *</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="confirm_password" class="form-input" placeholder="Re-enter password" required>
                    <i class="fas fa-eye input-toggle"></i>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:flex; align-items:flex-start; gap:8px; font-size:13px; cursor:pointer;">
                    <input type="checkbox" required style="accent-color:var(--pink-deep); margin-top:3px; flex-shrink:0;">
                    I agree to the <a href="<?= SITE_URL ?>/terms.php" style="color:var(--pink-deep);">Terms of Service</a> and
                    <a href="<?= SITE_URL ?>/privacy.php" style="color:var(--pink-deep);">Privacy Policy</a>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px;">
                Create Account 🌸
            </button>
        </form>

        <div class="auth-divider">or</div>

        <div class="auth-switch">
            Already have an account? <a href="<?= SITE_URL ?>/auth/login.php">Sign in 🌸</a>
        </div>
    </div>
</div>
<div class="toast-container" id="toastContainer"></div>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
