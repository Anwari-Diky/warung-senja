<?php
/**
 * Header Template - Admin Panel
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Proteksi halaman admin
requireAdmin();

$settings = getSettings($pdo);

// Ambil URL path saat ini untuk menandai menu yang aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= sanitize($settings['shop_name'] ?? 'Warung Senja Sore') ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <!-- Toast Notifications Container -->
    <div class="toast-container">
        <?php displayFlash(); ?>
    </div>

    <!-- Admin Topbar Mobile (Visible only on mobile) -->
    <div class="admin-mobile-topbar" style="display: none; background: var(--color-primary); padding: 15px; color: white; position: sticky; top: 0; z-index: 999; box-shadow: var(--shadow-md);">
        <button class="admin-mobile-toggle" style="background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center;">
            <i data-lucide="menu"></i>
        </button>
        <span style="font-family: var(--font-heading); font-size: 18px; font-weight: bold; margin-left: 10px;">
            Admin Panel
        </span>
    </div>

    <style>
        @media (max-width: 768px) {
            .admin-mobile-topbar { display: flex !important; align-items: center; }
            .admin-layout { flex-direction: column; }
        }
    </style>

    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <?php if (!empty($settings['shop_logo'])): ?>
                    <img src="<?= BASE_URL ?>/uploads/banners/<?= sanitize($settings['shop_logo']) ?>" alt="Logo" style="width: 32px; height: 32px; object-fit: contain; border-radius: 50%; background: white; padding: 2px; flex-shrink: 0;">
                <?php else: ?>
                    <i data-lucide="coffee" style="flex-shrink: 0;"></i>
                <?php endif; ?>
                <span style="font-size: 1.1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 170px;">
                    <?= sanitize($settings['shop_name'] ?? 'Warung Senja') ?>
                </span>
            </div>
            
            <ul class="admin-menu">
                <li>
                    <a href="<?= BASE_URL ?>/admin/index.php" class="admin-link <?= ($current_page == 'index.php') ? 'active' : '' ?>">
                        <i data-lucide="bar-chart-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/categories.php" class="admin-link <?= ($current_page == 'categories.php') ? 'active' : '' ?>">
                        <i data-lucide="folder"></i> Kategori
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/products.php" class="admin-link <?= ($current_page == 'products.php') ? 'active' : '' ?>">
                        <i data-lucide="package"></i> Produk
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/orders.php" class="admin-link <?= ($current_page == 'orders.php') ? 'active' : '' ?>">
                        <i data-lucide="clipboard-list"></i> Pesanan
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/settings.php" class="admin-link <?= ($current_page == 'settings.php') ? 'active' : '' ?>">
                        <i data-lucide="settings"></i> Pengaturan
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/profile.php" class="admin-link <?= ($current_page == 'profile.php') ? 'active' : '' ?>">
                        <i data-lucide="user"></i> Profil Saya
                    </a>
                </li>
                <li style="margin-top: 2rem;">
                    <a href="<?= BASE_URL ?>/" class="admin-link">
                        <i data-lucide="external-link"></i> Lihat Toko
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/pages/auth/logout.php" class="admin-link" style="color: var(--color-accent-light);">
                        <i data-lucide="log-out"></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-main">
