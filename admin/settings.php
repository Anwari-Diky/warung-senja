<?php
/**
 * Admin - Pengaturan Toko
 */
require_once __DIR__ . '/includes/admin-header.php';

// Handle Simpan Pengaturan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        $stmtUpdate = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        
        // Loop melalui data POST (kecuali file upload)
        foreach ($_POST as $key => $value) {
            $stmtUpdate->execute([$value, $key]);
        }

        // Handle Upload Banner Image
        if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadImage($_FILES['banner_image'], 'uploads/banners');
            if ($upload['success']) {
                $oldBanner = getSetting($pdo, 'banner_image');
                if (!empty($oldBanner) && $oldBanner !== 'default.jpg') {
                    deleteImage($oldBanner, 'uploads/banners');
                }
                $stmtUpdate->execute([$upload['filename'], 'banner_image']);
            } else {
                flash('error_upload', 'Gagal upload banner: ' . $upload['error'], 'error');
            }
        }

        // Handle Upload Shop Logo
        if (isset($_FILES['shop_logo']) && $_FILES['shop_logo']['error'] === UPLOAD_ERR_OK) {
            $uploadLogo = uploadImage($_FILES['shop_logo'], 'uploads/banners');
            if ($uploadLogo['success']) {
                $oldLogo = getSetting($pdo, 'shop_logo');
                if (!empty($oldLogo)) {
                    deleteImage($oldLogo, 'uploads/banners');
                }
                $stmtUpdate->execute([$uploadLogo['filename'], 'shop_logo']);
            } else {
                flash('error_upload_logo', 'Gagal upload logo: ' . $uploadLogo['error'], 'error');
            }
        }

        $pdo->commit();
        flash('success', 'Pengaturan toko berhasil diperbarui.', 'success');
        redirect('settings.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error', 'Terjadi kesalahan saat menyimpan pengaturan.', 'error');
    }
}

// Ambil data settings terbaru
$settingsData = getSettings($pdo);
?>

<div class="admin-header">
    <h1 class="admin-title">Pengaturan Toko</h1>
</div>

<form action="" method="POST" enctype="multipart/form-data">
    
    <div class="grid grid-cols-2" style="gap: var(--space-8); align-items: start;">
        
        <!-- Kolom Kiri -->
        <div class="d-flex flex-column gap-6" style="gap: var(--space-6);">
            
            <!-- Info Dasar -->
            <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
                <h2 class="text-lg font-bold border-bottom pb-2 mb-4">Informasi Dasar</h2>
                
                <div class="form-group">
                    <label class="form-label" for="shop_name">Nama Toko</label>
                    <input type="text" name="shop_name" id="shop_name" class="form-input" required 
                           value="<?= sanitize($settingsData['shop_name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="whatsapp_num">Nomor WhatsApp Admin</label>
                    <input type="text" name="whatsapp_num" id="whatsapp_num" class="form-input" required 
                           value="<?= sanitize($settingsData['whatsapp_num'] ?? '') ?>" placeholder="Misal: 628123456789">
                    <small class="text-muted text-xs">Gunakan format awalan 62</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="shop_description">Deskripsi Singkat (Footer)</label>
                    <textarea name="shop_description" id="shop_description" class="form-input" rows="3"><?= sanitize($settingsData['shop_description'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="shop_address">Alamat Fisik Toko</label>
                    <textarea name="shop_address" id="shop_address" class="form-input" rows="2"><?= sanitize($settingsData['shop_address'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="operational_hours">Jam Operasional</label>
                    <textarea name="operational_hours" id="operational_hours" class="form-input" rows="3" placeholder="Senin - Jumat: 10:00 - 20:00"><?= sanitize($settingsData['operational_hours'] ?? '') ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="about_text">Teks Halaman Tentang Kami</label>
                    <textarea name="about_text" id="about_text" class="form-input" rows="6"><?= sanitize($settingsData['about_text'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Status Operasional -->
            <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
                <h2 class="text-lg font-bold border-bottom pb-2 mb-4">Status Operasional</h2>
                
                <div class="form-group">
                    <label class="form-label" for="shop_status">Status Toko</label>
                    <select name="shop_status" id="shop_status" class="form-input">
                        <option value="open" <?= ($settingsData['shop_status'] ?? '') === 'open' ? 'selected' : '' ?>>Buka (Menerima Pesanan)</option>
                        <option value="closed" <?= ($settingsData['shop_status'] ?? '') === 'closed' ? 'selected' : '' ?>>Tutup (Tidak Menerima Pesanan)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="announcement">Pesan Pengumuman (Running Text)</label>
                    <input type="text" name="announcement" id="announcement" class="form-input" 
                           value="<?= sanitize($settingsData['announcement'] ?? '') ?>" placeholder="Kosongkan jika tidak ingin ditampilkan">
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
                <h2 class="text-lg font-bold border-bottom pb-2 mb-4">Metode Pembayaran</h2>
                <p class="text-sm text-muted mb-4">Isi detail pembayaran (misal: "BCA 123456 a.n Warung Senja"). Kosongkan jika tidak ingin ditampilkan saat checkout.</p>
                
                <div class="form-group">
                    <label class="form-label" for="payment_bank">Transfer Bank (BCA/Mandiri/dsb)</label>
                    <input type="text" name="payment_bank" id="payment_bank" class="form-input" 
                           value="<?= sanitize($settingsData['payment_bank'] ?? '') ?>" placeholder="Misal: BCA 1234567890 a.n. John Doe">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="payment_dana">DANA</label>
                    <input type="text" name="payment_dana" id="payment_dana" class="form-input" 
                           value="<?= sanitize($settingsData['payment_dana'] ?? '') ?>" placeholder="Misal: 081234567890 a.n. John Doe">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="payment_gopay">GoPay</label>
                    <input type="text" name="payment_gopay" id="payment_gopay" class="form-input" 
                           value="<?= sanitize($settingsData['payment_gopay'] ?? '') ?>" placeholder="Misal: 081234567890 a.n. John Doe">
                </div>
            </div>
            
        </div>

        <!-- Kolom Kanan -->
        <div class="d-flex flex-column gap-6" style="gap: var(--space-6);">
            
            <!-- Logo Toko -->
            <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
                <h2 class="text-lg font-bold border-bottom pb-2 mb-4">Pengaturan Logo Toko</h2>
                
                <div class="form-group">
                    <label class="form-label" for="shop_logo">Logo Header</label>
                    <input type="file" name="shop_logo" id="shop_logo" class="form-input" accept="image/*" onchange="previewImage(this, 'logo-preview')">
                    
                    <div style="margin-top: 10px; width: 100px; height: 100px; background: var(--color-bg-section); border-radius: var(--radius-sm); overflow: hidden; display: flex; align-items: center; justify-content: center; position: relative; margin-inline: auto;">
                        <?php $currLogo = !empty($settingsData['shop_logo']) ? BASE_URL . '/uploads/banners/' . sanitize($settingsData['shop_logo']) : ''; ?>
                        
                        <img id="logo-preview" src="<?= $currLogo ?>" 
                             style="width: 100%; height: 100%; object-fit: contain; <?= empty($currLogo) ? 'display: none;' : '' ?>" alt="Logo Preview">
                             
                        <?php if (empty($currLogo)): ?>
                            <i data-lucide="image" class="icon-xl text-muted" style="position: absolute; z-index: 0;"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Hero Banner -->
            <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
                <h2 class="text-lg font-bold border-bottom pb-2 mb-4">Pengaturan Hero Banner (Beranda)</h2>
                
                <div class="form-group">
                    <label class="form-label" for="banner_title">Judul Banner</label>
                    <input type="text" name="banner_title" id="banner_title" class="form-input" 
                           value="<?= sanitize($settingsData['banner_title'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="banner_subtitle">Sub-judul Banner</label>
                    <input type="text" name="banner_subtitle" id="banner_subtitle" class="form-input" 
                           value="<?= sanitize($settingsData['banner_subtitle'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label" for="banner_image">Gambar Background Banner</label>
                    <input type="file" name="banner_image" id="banner_image" class="form-input" accept="image/*" onchange="previewImage(this, 'banner-preview')">
                    
                    <div style="margin-top: 10px; width: 100%; height: 150px; background: var(--color-bg-section); border-radius: var(--radius-sm); overflow: hidden; display: flex; align-items: center; justify-content: center; position: relative;">
                        <?php $currBanner = !empty($settingsData['banner_image']) ? BASE_URL . '/uploads/banners/' . sanitize($settingsData['banner_image']) : ''; ?>
                        
                        <img id="banner-preview" src="<?= $currBanner ?>" 
                             style="width: 100%; height: 100%; object-fit: cover; <?= empty($currBanner) ? 'display: none;' : '' ?>" alt="Banner Preview">
                             
                        <?php if (empty($currBanner)): ?>
                            <i data-lucide="image" class="icon-xl text-muted" style="position: absolute; z-index: 0;"></i>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Action Button -->
            <div class="product-card admin-card-padded" style="padding: var(--space-6); display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--color-bg-section);">
                <i data-lucide="save" class="icon-xl text-primary mb-4"></i>
                <p class="text-center text-muted mb-4 text-sm">Pastikan semua data sudah benar sebelum menyimpan pengaturan.</p>
                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                    Simpan Semua Pengaturan
                </button>
            </div>

        </div>

    </div>
</form>

<style>
.mb-4 { margin-bottom: var(--space-4); }
.pb-2 { padding-bottom: var(--space-2); }
.border-bottom { border-bottom: 1px solid var(--color-border-light); }
</style>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
