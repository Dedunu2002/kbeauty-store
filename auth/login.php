<?php
// auth/login.php
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) { header('Location: ' . SITE_URL); exit; }

// Handle AJAX login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    header('Content-Type: application/json');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields 🌸']);
        exit;
    }

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        echo json_encode(['success' => true, 'redirect' => SITE_URL . '/index.php']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Incorrect email or password 😢']);
    }
    exit;
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?= SITE_NAME ?></title>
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

        <h2 class="auth-title">Welcome Back 🌸</h2>
        <p class="auth-sub">Sign in to your HanBoSi account</p>

        <form id="loginForm">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-input" placeholder="your@email.com" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">
                    Password
                    <a href="<?= SITE_URL ?>/auth/forgot.php" style="float:right; font-size:12px; color:var(--pink-deep);">Forgot password?</a>
                </label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-input" placeholder="Your password" required>
                    <i class="fas fa-eye input-toggle"></i>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                    <input type="checkbox" name="remember" style="accent-color:var(--pink-deep);">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:16px;">
                Sign In 🌸
            </button>
        </form>

        <div class="auth-divider">or</div>

        <div class="auth-switch">
            New to HanBoSi? <a href="<?= SITE_URL ?>/auth/register.php">Create an account 🎀</a>
        </div>
    </div>
</div>
<div class="toast-container" id="toastContainer"></div>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
