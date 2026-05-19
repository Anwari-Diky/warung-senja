<?php
/**
 * Halaman Tentang Kami
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$settings = getSettings($pdo);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container" style="max-width: 900px;">
        
        <div class="text-center" style="margin-bottom: var(--space-12);">
            <h1 class="text-4xl" style="margin-bottom: var(--space-4);">Tentang <?= sanitize($settings['shop_name']) ?></h1>
            <p class="text-lg text-muted">Membawa kehangatan senja melalui secangkir kopi dan sepotong cokelat estetik.</p>
        </div>

        <div class="product-card" style="display: flex; flex-direction: column; overflow: hidden; margin-bottom: var(--space-12);">
            <div style="width: 100%; height: 300px; background-image: url('<?= BASE_URL ?>/uploads/banners/<?= sanitize($settings['banner_image']) ?>'); background-size: cover; background-position: center;"></div>
            
            <div style="padding: var(--space-8); background: white;">
                <h2 class="text-2xl" style="margin-bottom: var(--space-4);">Cerita Kami</h2>
                <div style="color: var(--color-text-secondary); line-height: 1.8;">
                    <?= nl2br(sanitize($settings['about_text'] ?? '')) ?>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-3" style="gap: var(--space-6); text-align: center;">
            <div class="product-card" style="padding: var(--space-6); display: block;">
                <div style="width: 60px; height: 60px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-primary);">
                    <i data-lucide="award" class="icon-xl"></i>
                </div>
                <h3 class="text-lg" style="margin-bottom: var(--space-2);">Kualitas Terbaik</h3>
                <p class="text-sm text-muted">Hanya menggunakan bahan baku premium dan alami tanpa pengawet.</p>
            </div>
            
            <div class="product-card" style="padding: var(--space-6); display: block;">
                <div style="width: 60px; height: 60px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-primary);">
                    <i data-lucide="palette" class="icon-xl"></i>
                </div>
                <h3 class="text-lg" style="margin-bottom: var(--space-2);">Desain Estetik</h3>
                <p class="text-sm text-muted">Dikemas dengan visual yang menenangkan, cocok untuk hadiah.</p>
            </div>

            <div class="product-card" style="padding: var(--space-6); display: block;">
                <div style="width: 60px; height: 60px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-primary);">
                    <i data-lucide="leaf" class="icon-xl"></i>
                </div>
                <h3 class="text-lg" style="margin-bottom: var(--space-2);">Ramah Lingkungan</h3>
                <p class="text-sm text-muted">Kemasan kami didesain untuk mudah didaur ulang.</p>
            </div>
        </div>

    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
