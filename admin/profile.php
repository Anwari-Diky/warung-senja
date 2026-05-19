<?php
/**
 * Admin - Profil Saya
 */
require_once __DIR__ . '/includes/admin-header.php';

$userId = $_SESSION['user_id'];

// Ambil data admin saat ini
$stmt = $pdo->prepare("SELECT name, email, whatsapp FROM users WHERE id = ?");
$stmt->execute([$userId]);
$admin = $stmt->fetch();

// Handle Update Profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    $errors = [];

    // Validasi
    if (empty($name) || empty($email)) {
        $errors[] = "Nama dan Email wajib diisi.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    // Cek apakah email sudah dipakai oleh user lain
    $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmtCheck->execute([$email, $userId]);
    if ($stmtCheck->fetchColumn()) {
        $errors[] = "Email tersebut sudah digunakan oleh pengguna lain.";
    }

    // Cek password jika diisi
    if (!empty($password)) {
        if (strlen($password) < 6) {
            $errors[] = "Password baru minimal 6 karakter.";
        } elseif ($password !== $password_confirm) {
            $errors[] = "Konfirmasi password tidak cocok.";
        }
    }

    // Jika tidak ada error, lakukan update
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            if (!empty($password)) {
                // Update dengan password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmtUpdate = $pdo->prepare("UPDATE users SET name = ?, email = ?, whatsapp = ?, password = ? WHERE id = ?");
                $stmtUpdate->execute([$name, $email, $whatsapp, $hashedPassword, $userId]);
            } else {
                // Update tanpa password
                $stmtUpdate = $pdo->prepare("UPDATE users SET name = ?, email = ?, whatsapp = ? WHERE id = ?");
                $stmtUpdate->execute([$name, $email, $whatsapp, $userId]);
            }

            $pdo->commit();
            
            // Perbarui session
            $_SESSION['user_name'] = $name;

            flash('success', 'Profil berhasil diperbarui.', 'success');
            redirect('profile.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            flash('error', 'Terjadi kesalahan sistem: ' . $e->getMessage(), 'error');
        }
    } else {
        foreach ($errors as $err) {
            flash('error_' . uniqid(), $err, 'error');
        }
    }
}
?>

<div class="admin-header">
    <h1 class="admin-title">Profil Saya</h1>
</div>

<div class="grid grid-cols-1-2" style="gap: var(--space-6); align-items: start;">
    
    <!-- Form Update Profil -->
    <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
        <h2 class="text-lg font-bold border-bottom pb-2 mb-4">Informasi Akun</h2>
        
        <form action="" method="POST">
            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-input" required 
                       value="<?= sanitize($_POST['name'] ?? $admin['name']) ?>" placeholder="Masukkan nama Anda">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <input type="email" name="email" id="email" class="form-input" required 
                       value="<?= sanitize($_POST['email'] ?? $admin['email']) ?>" placeholder="email@contoh.com">
            </div>

            <div class="form-group">
                <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
                <input type="text" name="whatsapp" id="whatsapp" class="form-input" 
                       value="<?= sanitize($_POST['whatsapp'] ?? $admin['whatsapp']) ?>" placeholder="Contoh: 081234567890">
                <small class="text-muted" style="display: block; margin-top: 4px; font-size: var(--text-xs);">Opsional, namun disarankan untuk komunikasi.</small>
            </div>

            <h2 class="text-lg font-bold border-bottom pb-2 mb-4 mt-8" style="margin-top: var(--space-8);">Ubah Password</h2>
            <p class="text-sm text-muted mb-4">Kosongkan kolom password di bawah ini jika Anda tidak ingin mengubah password saat ini.</p>

            <div class="form-group">
                <label class="form-label" for="password">Password Baru</label>
                <input type="password" name="password" id="password" class="form-input" placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirm">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirm" id="password_confirm" class="form-input" placeholder="Ketik ulang password baru">
            </div>

            <div class="d-flex" style="margin-top: var(--space-6);">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">
                    <i data-lucide="save" class="icon-sm"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="d-flex flex-column gap-6" style="gap: var(--space-6);">
        <div class="product-card admin-card-padded" style="padding: var(--space-6); display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--color-bg-section);">
            <div style="width: 80px; height: 80px; background: var(--color-primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: var(--space-4);">
                <i data-lucide="user" class="icon-xl"></i>
            </div>
            <h3 class="font-bold text-lg"><?= sanitize($admin['name']) ?></h3>
            <p class="text-muted text-sm" style="margin-bottom: var(--space-4);">Administrator</p>
            
            <div style="width: 100%; border-top: 1px solid var(--color-border-light); padding-top: var(--space-4);">
                <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2); font-size: var(--text-sm);">
                    <span class="text-muted">Email</span>
                    <span class="font-medium"><?= sanitize($admin['email']) ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: var(--text-sm);">
                    <span class="text-muted">WhatsApp</span>
                    <span class="font-medium"><?= sanitize($admin['whatsapp'] ?? '-') ?></span>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.mb-4 { margin-bottom: var(--space-4); }
.pb-2 { padding-bottom: var(--space-2); }
.border-bottom { border-bottom: 1px solid var(--color-border-light); }
.mt-8 { margin-top: var(--space-8); }
</style>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
