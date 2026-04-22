<?php
require_once __DIR__ . '/../config/db.php';
$cartCount = getCartCount();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? clean($pageTitle) . ' | ' : '' ?><?= SITE_NAME ?></title>
    <meta name="description" content="<?= isset($pageDesc) ? clean($pageDesc) : 'Korean fashion for Sri Lankan girls. Cute, aesthetic, and vibrant styles.' ?>">

    <!-- Google Fonts --> 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&family=Nanum+Myeongjo:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">

    <?= isset($extraHead) ? $extraHead : '' ?>
</head>
<body>

<!-- 🌸 Top Banner -->
<div class="top-banner">
    <div class="banner-content">
        <span class="banner-item active">✨ Free shipping on orders over Rs. 5000</span>
        <span class="banner-item">🌸 New arrivals every Friday</span>
        <span class="banner-item">💝 Use code <strong>WELCOME10</strong> for 10% off your first order</span>
    </div>
    <button class="banner-close" onclick="this.closest('.top-banner').remove()"><i class="fas fa-times"></i></button>
</div>

<!-- 🌸 Navigation -->
<header class="header" id="header">
    <div class="container">
        <div class="header-inner">

            <!-- Mobile Menu Toggle -->
            <button class="menu-toggle" id="menuToggle" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>

            <!-- Logo -->
            <a href="<?= SITE_URL ?>/index.php" class="logo">
                <span class="logo-kr">한보시</span>
                <span class="logo-en">HanBoSi</span>
                <span class="logo-tagline">Korean Fashion</span>
            </a>

            <!-- Navigation -->
            <nav class="nav" id="mainNav">
                <ul class="nav-list">
                    <li><a href="<?= SITE_URL ?>/index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a></li>
                    <li class="has-dropdown">
                        <a href="<?= SITE_URL ?>/shop.php" class="nav-link">Shop <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-mega">
                            <div class="dropdown-grid">
                                <div class="dropdown-col">
                                    <h4>Categories</h4>
                                    <a href="<?= SITE_URL ?>/shop.php?cat=dresses">Dresses</a>
                                    <a href="<?= SITE_URL ?>/shop.php?cat=tops-blouses">Tops & Blouses</a>
                                    <a href="<?= SITE_URL ?>/shop.php?cat=skirts">Skirts</a>
                                    <a href="<?= SITE_URL ?>/shop.php?cat=outerwear">Outerwear</a>
                                    <a href="<?= SITE_URL ?>/shop.php?cat=sets-coords">Sets & Co-ords</a>
                                    <a href="<?= SITE_URL ?>/shop.php?cat=accessories">Accessories</a>
                                </div>
                                <div class="dropdown-col">
                                    <h4>Shop By</h4>
                                    <a href="<?= SITE_URL ?>/shop.php?filter=new">New Arrivals ✨</a>
                                    <a href="<?= SITE_URL ?>/shop.php?filter=featured">Best Sellers 🌟</a>
                                    <a href="<?= SITE_URL ?>/shop.php?filter=sale">On Sale 🏷️</a>
                                </div>
                                <div class="dropdown-featured">
                                    <div class="dropdown-img-card">
                                        <img src="<?= SITE_URL ?>/assets/images/nav-featured.jpg" alt="New Collection" onerror="this.style.background='linear-gradient(135deg,#ffd6e7,#c8b4fa)'">
                                        <div class="img-card-text">
                                            <span>New Collection</span>
                                            <strong>Spring 2025 🌸</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="<?= SITE_URL ?>/shop.php?filter=new" class="nav-link">New In ✨</a></li>
                    <li><a href="<?= SITE_URL ?>/shop.php?filter=sale" class="nav-link sale-link">Sale 🏷️</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php" class="nav-link">About</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php" class="nav-link">Contact</a></li>
                </ul>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <!-- Search -->
                <button class="action-btn" id="searchToggle" aria-label="Search">
                    <i class="fas fa-search"></i>
                </button>

                <!-- Wishlist -->
                <a href="<?= SITE_URL ?>/wishlist.php" class="action-btn" aria-label="Wishlist">
                    <i class="far fa-heart"></i>
                </a>

                <!-- Account -->
                <?php if ($user): ?>
                <div class="account-dropdown">
                    <button class="action-btn account-btn">
                        <i class="fas fa-user-circle"></i>
                    </button>
                    <div class="account-menu">
                        <div class="account-menu-header">
                            <span>Hello, <?= clean(explode(' ', $user['full_name'])[0]) ?> 🌸</span>
                        </div>
                        <a href="<?= SITE_URL ?>/account.php"><i class="fas fa-user"></i> My Profile</a>
                        <a href="<?= SITE_URL ?>/orders.php"><i class="fas fa-box"></i> My Orders</a>
                        <a href="<?= SITE_URL ?>/wishlist.php"><i class="far fa-heart"></i> Wishlist</a>
                        <hr>
                        <a href="<?= SITE_URL ?>/auth/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?= SITE_URL ?>/auth/login.php" class="action-btn" aria-label="Login">
                    <i class="fas fa-user"></i>
                </a>
                <?php endif; ?>

                <!-- Cart -->
                <a href="<?= SITE_URL ?>/cart.php" class="action-btn cart-btn" aria-label="Cart">
                    <i class="fas fa-shopping-bag"></i>
                    <?php if ($cartCount > 0): ?>
                    <span class="cart-count"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="search-overlay" id="searchOverlay">
        <div class="search-inner">
            <form action="<?= SITE_URL ?>/shop.php" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Search for cute styles... 🌸" class="search-input" autofocus>
                <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
            </form>
            <button class="search-close" id="searchClose"><i class="fas fa-times"></i></button>
        </div>
    </div>
</header>

<!-- Mobile Nav Overlay -->
<div class="nav-overlay" id="navOverlay"></div>
