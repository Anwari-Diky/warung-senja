<?php
/**
 * Halaman Profil Pelanggan
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$error = '';

// Ambil data user saat ini
$stmt = $pdo->prepare("SELECT name, email, whatsapp FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';

    if (empty($name) || empty($whatsapp)) {
        $error = "Nama dan No. WhatsApp tidak boleh kosong.";
    } else {
        try {
            // Update Data Dasar
            $stmtUpdate = $pdo->prepare("UPDATE users SET name = ?, whatsapp = ? WHERE id = ?");
            $stmtUpdate->execute([$name, $whatsapp, $user_id]);
            
            // Update Session Name
            $_SESSION['user_name'] = $name;

            // Jika ubah password
            if (!empty($current_password) && !empty($new_password)) {
                // Verifikasi password lama
                $st = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $st->execute([$user_id]);
                $dbPass = $st->fetchColumn();

                if (password_verify($current_password, $dbPass)) {
                    if (strlen($new_password) < 6) {
                        $error = "Password baru minimal 6 karakter.";
                    } else {
                        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
                        $stP = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $stP->execute([$hashed, $user_id]);
                        flash('profile_success', 'Profil dan Password berhasil diperbarui!', 'success');
                        redirect(BASE_URL . '/pages/profile.php');
                    }
                } else {
                    $error = "Password saat ini salah.";
                }
            } else {
                flash('profile_success', 'Profil berhasil diperbarui!', 'success');
                redirect(BASE_URL . '/pages/profile.php');
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan sistem saat menyimpan profil.";
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container" style="max-width: 800px;">
        
        <div class="d-flex justify-content-between align-items-center flex-col-sm" style="margin-bottom: var(--space-6);">
            <h1 class="text-3xl">Profil Saya</h1>
            <a href="<?= BASE_URL ?>/pages/order-history.php" class="btn btn-outline">
                <i data-lucide="clipboard-list"></i> Riwayat Pesanan
            </a>
        </div>

        <div class="product-card" style="padding: var(--space-8); display: block;">
            
            <div style="display: flex; align-items: center; gap: var(--space-4); margin-bottom: var(--space-8); border-bottom: 1px solid var(--color-border-light); padding-bottom: var(--space-6);">
                <div style="width: 80px; height: 80px; background: var(--color-primary-light); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i data-lucide="user" class="icon-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl"><?= sanitize($user['name']) ?></h2>
                    <p class="text-muted"><?= sanitize($user['email']) ?></p>
                </div>
            </div>

            <?php if ($error): ?>
                <div style="background: var(--color-danger-light); color: var(--color-danger); padding: var(--space-3); border-radius: var(--radius-md); margin-bottom: var(--space-6);">
                    <i data-lucide="alert-circle" class="icon-sm" style="vertical-align: middle; margin-right: 4px;"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <h3 class="text-lg" style="margin-bottom: var(--space-4);">Informasi Dasar</h3>
                
                <div class="grid grid-cols-2" style="gap: var(--space-4);">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-input" required value="<?= sanitize($_POST['name'] ?? $user['name']) ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="whatsapp">No. WhatsApp</label>
                        <input type="text" name="whatsapp" id="whatsapp" class="form-input" required value="<?= sanitize($_POST['whatsapp'] ?? $user['whatsapp']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email (Tidak dapat diubah)</label>
                    <input type="email" class="form-input btn-disabled" disabled value="<?= sanitize($user['email']) ?>" style="background: var(--color-bg-section);">
                </div>

                <h3 class="text-lg" style="margin-top: var(--space-8); margin-bottom: var(--space-4); padding-top: var(--space-4); border-top: 1px solid var(--color-border-light);">Ubah Password (Opsional)</h3>
                <p class="text-muted text-sm" style="margin-bottom: var(--space-4);">Kosongkan jika tidak ingin mengubah password.</p>
                
                <div class="grid grid-cols-2" style="gap: var(--space-4);">
                    <div class="form-group">
                        <label class="form-label" for="current_password">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-input" placeholder="Masukkan password lama">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="new_password">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" class="form-input" placeholder="Minimal 6 karakter">
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: var(--space-4);">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
