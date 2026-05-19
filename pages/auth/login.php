<?php
/**
 * Halaman Login
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

// Jika sudah login, redirect
if (isLoggedIn()) {
    redirect(BASE_URL . (isAdmin() ? '/admin/' : '/'));
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Mencegah Session Fixation
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            flash('login_success', 'Selamat datang kembali, ' . $user['name'] . '!', 'success');
            
            // Redirect sesuai role
            if ($user['role'] === 'admin') {
                redirect(BASE_URL . '/admin/');
            } else {
                redirect(BASE_URL . '/');
            }
        } else {
            $error = "Email atau password salah.";
        }
    }
}

// Gunakan header standar
include_once __DIR__ . '/../../includes/header.php';
?>

<div class="section section-bg" style="min-height: calc(100vh - 300px); display: flex; align-items: center; justify-content: center;">
    <div class="container" style="max-width: 450px; width: 100%;">
        <div class="product-card" style="padding: var(--space-8);">
            
            <div class="text-center" style="margin-bottom: var(--space-6);">
                <i data-lucide="log-in" class="icon-xl" style="color: var(--color-primary); margin-bottom: var(--space-3);"></i>
                <h2 style="font-size: var(--text-3xl);">Selamat Datang</h2>
                <p class="text-muted text-sm">Silakan login untuk melanjutkan</p>
            </div>

            <?php if ($error): ?>
                <div style="background: var(--color-danger-light); color: var(--color-danger); padding: var(--space-3); border-radius: var(--radius-md); margin-bottom: var(--space-4); font-size: var(--text-sm); border: 1px solid rgba(192,57,43,0.2);">
                    <i data-lucide="alert-circle" class="icon-sm" style="vertical-align: middle; margin-right: 4px;"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-input" required value="<?= sanitize($_POST['email'] ?? '') ?>" placeholder="Alamat email Anda">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-input" required placeholder="Masukkan password">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--space-2);">
                    Masuk
                </button>
            </form>

            <div class="text-center" style="margin-top: var(--space-6); font-size: var(--text-sm);">
                Belum punya akun? <a href="register.php" style="font-weight: var(--font-semibold);">Daftar sekarang</a>
            </div>

        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
