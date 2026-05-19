<?php
/**
 * Halaman Registrasi
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Jika sudah login, redirect
if (isLoggedIn()) {
    redirect(BASE_URL . (isAdmin() ? '/admin/' : '/'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validasi
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        // Cek email unik
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
        } else {
            // Hash password dan insert
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, whatsapp, password, role) VALUES (?, ?, ?, ?, 'customer')");
            
            try {
                $stmt->execute([$name, $email, $whatsapp, $hashed]);
                flash('success', 'Registrasi berhasil! Silakan login.', 'success');
                redirect(BASE_URL . '/pages/auth/login.php');
            } catch (PDOException $e) {
                $error = "Terjadi kesalahan sistem. Silakan coba lagi.";
            }
        }
    }
}

// Gunakan header standar
include_once __DIR__ . '/../../includes/header.php';
?>

<div class="section section-bg" style="min-height: calc(100vh - 300px); display: flex; align-items: center; justify-content: center;">
    <div class="container" style="max-width: 500px; width: 100%;">
        <div class="product-card" style="padding: var(--space-8);">
            
            <div class="text-center" style="margin-bottom: var(--space-6);">
                <i data-lucide="user-plus" class="icon-xl" style="color: var(--color-primary); margin-bottom: var(--space-3);"></i>
                <h2 style="font-size: var(--text-3xl);">Daftar Akun</h2>
                <p class="text-muted text-sm">Bergabung dengan Warung Senja Sore</p>
            </div>

            <?php if ($error): ?>
                <div style="background: var(--color-danger-light); color: var(--color-danger); padding: var(--space-3); border-radius: var(--radius-md); margin-bottom: var(--space-4); font-size: var(--text-sm); border: 1px solid rgba(192,57,43,0.2);">
                    <i data-lucide="alert-circle" class="icon-sm" style="vertical-align: middle; margin-right: 4px;"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-input" required value="<?= sanitize($_POST['name'] ?? '') ?>" placeholder="John Doe">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-input" required value="<?= sanitize($_POST['email'] ?? '') ?>" placeholder="john@example.com">
                </div>

                <div class="form-group">
                    <label class="form-label" for="whatsapp">No. WhatsApp</label>
                    <input type="text" name="whatsapp" id="whatsapp" class="form-input" value="<?= sanitize($_POST['whatsapp'] ?? '') ?>" placeholder="081234567890">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-input" required placeholder="Minimal 6 karakter">
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Konfirmasi Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-input" required placeholder="Ulangi password">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--space-2);">
                    Daftar Sekarang
                </button>
            </form>

            <div class="text-center" style="margin-top: var(--space-6); font-size: var(--text-sm);">
                Sudah punya akun? <a href="login.php" style="font-weight: var(--font-semibold);">Masuk di sini</a>
            </div>

        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
