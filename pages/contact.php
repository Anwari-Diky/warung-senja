<?php
/**
 * Halaman Kontak
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$settings = getSettings($pdo);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container" style="max-width: 900px;">
        
        <div class="text-center" style="margin-bottom: var(--space-12);">
            <h1 class="text-4xl" style="margin-bottom: var(--space-4);">Hubungi Kami</h1>
            <p class="text-lg text-muted">Kami selalu senang mendengar dari Anda. Jangan ragu untuk menyapa!</p>
        </div>

        <div class="grid grid-cols-1-2" style="gap: var(--space-8); align-items: start;">
            
            <!-- Info Kontak -->
            <div class="d-flex flex-column gap-4" style="gap: var(--space-4);">
                
                <div class="product-card" style="padding: var(--space-6); display: flex; gap: var(--space-4); align-items: flex-start;">
                    <div style="color: var(--color-primary); margin-top: 4px;">
                        <i data-lucide="map-pin"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-2">Lokasi Toko</h3>
                        <p class="text-muted text-sm"><?= nl2br(sanitize($settings['shop_address'])) ?></p>
                    </div>
                </div>

                <div class="product-card" style="padding: var(--space-6); display: flex; gap: var(--space-4); align-items: flex-start;">
                    <div style="color: var(--color-primary); margin-top: 4px;">
                        <i data-lucide="phone"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-2">WhatsApp Admin</h3>
                        <p class="text-muted text-sm">
                            <a href="https://wa.me/<?= sanitize($settings['whatsapp_num']) ?>" target="_blank" class="text-primary font-medium">
                                +<?= sanitize($settings['whatsapp_num']) ?>
                            </a>
                        </p>
                    </div>
                </div>

                <div class="product-card" style="padding: var(--space-6); display: flex; gap: var(--space-4); align-items: flex-start;">
                    <div style="color: var(--color-primary); margin-top: 4px;">
                        <i data-lucide="clock"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-2">Jam Operasional</h3>
                        <p class="text-muted text-sm">
                            <?= nl2br(sanitize($settings['operational_hours'] ?? '')) ?>
                        </p>
                        <div style="margin-top: 8px;">
                            <?php if ($settings['shop_status'] === 'open'): ?>
                                <span class="badge badge-success">Saat ini Buka</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Saat ini Tutup</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Form Pesan Dummy -->
            <div class="product-card" style="padding: var(--space-8); display: block;">
                <h2 class="text-2xl mb-6" style="margin-bottom: var(--space-6);">Kirim Pesan Bantuan</h2>
                
                <form action="" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda telah terkirim (Ini adalah contoh form).'); this.reset();">
                    
                    <div class="grid grid-cols-2" style="gap: var(--space-4);">
                        <div class="form-group">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <input type="text" id="name" class="form-input" required placeholder="Nama Anda">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" class="form-input" required placeholder="alamat@email.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="subject">Subjek</label>
                        <input type="text" id="subject" class="form-input" required placeholder="Topik pertanyaan">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Pesan Anda</label>
                        <textarea id="message" class="form-input" rows="5" required placeholder="Tuliskan pesan Anda secara detail..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        <i data-lucide="send"></i> Kirim Pesan
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>

<style>
.mb-2 { margin-bottom: var(--space-2); }
.mb-6 { margin-bottom: var(--space-6); }
</style>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
