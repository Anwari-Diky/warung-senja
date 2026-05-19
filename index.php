<?php
/**
 * Halaman Utama (Beranda)
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Cek status operasional toko
$is_shop_open = (getSetting($pdo, 'shop_status') === 'open');

// Ambil Produk Terbaru (8 produk)
$stmtNew = $pdo->query("SELECT p.*, c.category_name 
                        FROM products p 
                        JOIN categories c ON p.category_id = c.id 
                        ORDER BY p.created_at DESC LIMIT 8");
$newProducts = $stmtNew->fetchAll();

// Ambil Produk Terpopuler (berdasarkan jumlah qty terjual)
$stmtPopular = $pdo->query("SELECT p.*, c.category_name, COALESCE(SUM(oi.quantity), 0) as total_sold
                            FROM products p
                            JOIN categories c ON p.category_id = c.id
                            LEFT JOIN order_items oi ON p.id = oi.product_id
                            GROUP BY p.id
                            ORDER BY total_sold DESC LIMIT 8");
$popularProducts = $stmtPopular->fetchAll();

$settings = getSettings($pdo);

include_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section" style="position: relative; background-image: url('<?= BASE_URL ?>/uploads/banners/<?= sanitize($settings['banner_image'] ?? 'default.jpg') ?>'); background-size: cover; background-position: center; padding: var(--space-20) 0; text-align: center; color: white;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(74,55,40, 0.7);"></div>
    <div class="container fade-up" style="position: relative; z-index: 1;">
        <h1 class="text-5xl" style="color: white; margin-bottom: var(--space-4); text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
            <?= sanitize($settings['banner_title'] ?? 'Selamat Datang di Warung Senja Sore') ?>
        </h1>
        <p class="text-xl delay-100" style="margin-bottom: var(--space-8); max-width: 800px; margin-inline: auto;">
            <?= sanitize($settings['banner_subtitle'] ?? 'Temukan varian cokelat dan kopi terbaik untuk menemani sore Anda.') ?>
        </p>
        <a href="<?= BASE_URL ?>/pages/products.php" class="btn btn-accent btn-lg delay-200">
            <i data-lucide="shopping-bag"></i> Belanja Sekarang
        </a>
    </div>
</div>

<!-- Produk Terbaru -->
<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-col-sm fade-up" style="margin-bottom: var(--space-8);">
            <h2 class="text-3xl">
                <i data-lucide="sparkles" style="color: var(--color-accent); margin-right: 8px;"></i>
                Produk Terbaru
            </h2>
            <a href="<?= BASE_URL ?>/pages/products.php?sort=newest" style="font-weight: var(--font-medium); display: flex; align-items: center; gap: 4px;">
                Lihat Semua <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>

        <div class="grid grid-cols-4">
            <?php $delay = 100; foreach ($newProducts as $product): ?>
                <div class="fade-up" style="transition-delay: <?= $delay ?>ms;">
                    <?php include __DIR__ . '/pages/components/product-card.php'; ?>
                </div>
            <?php $delay += 100; endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Terpopuler -->
<section class="section section-bg">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-col-sm fade-up" style="margin-bottom: var(--space-8);">
            <h2 class="text-3xl">
                <i data-lucide="flame" style="color: var(--color-danger); margin-right: 8px;"></i>
                Produk Terpopuler
            </h2>
            <a href="<?= BASE_URL ?>/pages/products.php?sort=popular" style="font-weight: var(--font-medium); display: flex; align-items: center; gap: 4px;">
                Lihat Semua <i data-lucide="arrow-right" class="icon-sm"></i>
            </a>
        </div>

        <div class="grid grid-cols-4">
            <?php $delay = 100; foreach ($popularProducts as $product): ?>
                <div class="fade-up" style="transition-delay: <?= $delay ?>ms;">
                    <?php include __DIR__ . '/pages/components/product-card.php'; ?>
                </div>
            <?php $delay += 100; endforeach; ?>
        </div>
    </div>
</section>

<!-- Tentang Toko -->
<section class="section">
    <div class="container">
        <div class="grid grid-cols-2" style="gap: var(--space-12); align-items: center;">
            <div class="fade-up">
                <div style="width: 100%; height: 350px; border-radius: var(--radius-lg); overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
                    <?php $aboutImg = !empty($settings['banner_image']) ? BASE_URL . '/uploads/banners/' . sanitize($settings['banner_image']) : BASE_URL . '/assets/images/default.jpg'; ?>
                    <img src="<?= $aboutImg ?>" alt="Tentang <?= sanitize($settings['shop_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>
            <div class="fade-up delay-100">
                <h2 class="text-3xl" style="margin-bottom: var(--space-4);">Tentang <?= sanitize($settings['shop_name'] ?? 'Toko Kami') ?></h2>
                <p class="text-lg text-muted" style="margin-bottom: var(--space-6); line-height: 1.8;">
                    <?= sanitize($settings['shop_description'] ?? 'Toko oleh-oleh khas dengan varian cokelat estetik dan kopi pilihan terbaik.') ?>
                </p>
                <div class="d-flex" style="gap: var(--space-4);">
                    <a href="<?= BASE_URL ?>/pages/about.php" class="btn btn-outline">
                        Baca Cerita Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur Unggulan -->
<section class="section" style="border-top: 1px solid var(--color-border-light);">
    <div class="container">
        <div class="grid grid-cols-3 text-center" style="gap: var(--space-12);">
            <div class="zoom-in delay-100">
                <div style="width: 64px; height: 64px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-primary);">
                    <i data-lucide="coffee" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Kualitas Premium</h3>
                <p class="text-muted">Biji kopi pilihan dan biji kakao terbaik untuk cita rasa maksimal.</p>
            </div>
            <div class="zoom-in delay-200">
                <div style="width: 64px; height: 64px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-primary);">
                    <i data-lucide="truck" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Pengiriman Cepat</h3>
                <p class="text-muted">Dikemas dengan aman dan dikirim segera ke seluruh Indonesia.</p>
            </div>
            <div class="zoom-in delay-300">
                <div style="width: 64px; height: 64px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-primary);">
                    <i data-lucide="heart" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Dibuat dengan Cinta</h3>
                <p class="text-muted">Setiap produk dibuat secara handmade untuk menjaga kualitas rasa.</p>
            </div>
        </div>
    </div>
</section>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
