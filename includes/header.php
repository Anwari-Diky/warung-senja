<?php
/**
 * Header Template - Customer
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

// Ambil settings untuk komponen global
$settings = getSettings($pdo);
$cartCount = getCartCount();
$wishlistCount = getWishlistCount($pdo, $_SESSION['user_id'] ?? null);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($settings['shop_name'] ?? 'Warung Senja Sore') ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <!-- Toast Notifications Container -->
    <div class="toast-container">
        <?php displayFlash(); ?>
    </div>

    <!-- Announcement Bar -->
    <?php if (!empty($settings['announcement'])): ?>
    <div class="announcement-bar">
        <div class="container text-center">
            <span class="marquee"><?= sanitize($settings['announcement']) ?></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="<?= BASE_URL ?>/" class="navbar-brand">
                <?php if (!empty($settings['shop_logo'])): ?>
                    <img src="<?= BASE_URL ?>/uploads/banners/<?= sanitize($settings['shop_logo']) ?>" alt="Logo" style="height: 38px; width: auto; max-width: 150px; object-fit: contain; border-radius: 10px; background: rgba(255,255,255,0.9); padding: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <?php else: ?>
                    <i data-lucide="coffee"></i>
                <?php endif; ?>
                <span><?= sanitize($settings['shop_name'] ?? 'Warung Senja Sore') ?></span>
            </a>

            <!-- Navigation Links -->
            <nav class="navbar-menu">
                <a href="<?= BASE_URL ?>/" class="nav-link">Beranda</a>
                <a href="<?= BASE_URL ?>/pages/products.php" class="nav-link">Katalog</a>
                <a href="<?= BASE_URL ?>/pages/about.php" class="nav-link">Tentang</a>
                <a href="<?= BASE_URL ?>/pages/contact.php" class="nav-link">Kontak</a>
            </nav>

            <!-- Navigation Actions -->
            <div class="nav-actions">
                <a href="<?= BASE_URL ?>/pages/products.php" class="nav-icon" title="Cari Produk">
                    <i data-lucide="search"></i>
                </a>

                <?php if (isLoggedIn() && !isAdmin()): ?>
                <a href="<?= BASE_URL ?>/pages/wishlist.php" class="nav-icon" title="Wishlist">
                    <i data-lucide="heart"></i>
                    <?php if ($wishlistCount > 0): ?>
                        <span class="cart-badge" style="background: var(--color-danger);"><?= $wishlistCount ?></span>
                    <?php endif; ?>
                </a>
                <?php endif; ?>
                
                <a href="<?= BASE_URL ?>/pages/cart.php" class="nav-icon" title="Keranjang">
                    <i data-lucide="shopping-cart"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>

                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/admin/" class="nav-icon" title="Admin Dashboard">
                            <i data-lucide="bar-chart-2"></i>
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/pages/order-history.php" class="nav-icon" title="Riwayat Pesanan">
                            <i data-lucide="package"></i>
                        </a>
                        <a href="<?= BASE_URL ?>/pages/profile.php" class="nav-icon" title="Profil Saya">
                            <i data-lucide="user"></i>
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/pages/auth/logout.php" class="nav-icon" title="Logout">
                        <i data-lucide="log-out"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/pages/auth/login.php" class="nav-icon" title="Login">
                        <i data-lucide="user"></i>
                    </a>
                <?php endif; ?>

                <!-- Mobile Toggle -->
                <button class="mobile-toggle">
                    <i data-lucide="menu"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Start Main Content -->
    <main>
