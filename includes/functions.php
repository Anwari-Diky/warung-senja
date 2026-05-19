<?php
/**
 * Helper Functions - Warung Senja Sore
 * Kumpulan fungsi utilitas yang digunakan di seluruh aplikasi
 */

// ============================================
// NAVIGASI & REDIRECT
// ============================================

/**
 * Redirect ke URL tertentu
 */
function redirect(string $url) {
    header("Location: " . $url);
    exit();
}

// ============================================
// AUTENTIKASI & OTORISASI
// ============================================

/**
 * Cek apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Cek apakah user adalah admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Paksa login - redirect jika belum login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        flash('error', 'Silakan login terlebih dahulu.', 'error');
        redirect(BASE_URL . '/pages/auth/login.php');
    }
}

/**
 * Paksa admin - redirect jika bukan admin
 */
function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        flash('error', 'Akses ditolak. Halaman khusus admin.', 'error');
        redirect(BASE_URL . '/');
    }
}

// ============================================
// FLASH MESSAGE / TOAST NOTIFICATION
// ============================================

/**
 * Set flash message ke session
 * @param string $key   Identifier unik
 * @param string $message Pesan yang ditampilkan
 * @param string $type  Tipe: success, error, warning, info
 */
function flash($key, $message, $type = 'success') {
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type'    => $type,
    ];
}

/**
 * Render flash messages sebagai HTML toast
 * Otomatis hapus setelah ditampilkan
 */
function displayFlash() {
    if (!isset($_SESSION['flash'])) return;

    foreach ($_SESSION['flash'] as $key => $flash) {
        $type    = sanitize($flash['type']);
        $message = sanitize($flash['message']);
        echo '<div class="toast toast-' . $type . '" id="toast-' . $key . '">';
        echo '<span class="toast-message">' . $message . '</span>';
        echo '<button class="toast-close" onclick="this.parentElement.remove()">&times;</button>';
        echo '</div>';
    }

    unset($_SESSION['flash']);
}

// ============================================
// KEAMANAN & SANITASI
// ============================================

/**
 * Sanitasi output untuk mencegah XSS
 */
function sanitize(string $input) {
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

// ============================================
// FORMAT & DISPLAY
// ============================================

/**
 * Format angka ke format Rupiah
 * @param int $number Angka yang diformat
 * @return string Format: "Rp 45.000"
 */
function formatRupiah(float|int|string $number) {
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Potong teks panjang
 */
function truncate(string $text, int $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// ============================================
// SETTINGS (Konfigurasi Dinamis)
// ============================================

/**
 * Ambil semua settings sebagai associative array
 * @return array ['shop_name' => 'Warung Senja Sore', ...]
 */
function getSettings(PDO $pdo) {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

/**
 * Ambil satu setting berdasarkan key
 */
function getSetting(PDO $pdo, string $key) {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : null;
}

// ============================================
// UPLOAD GAMBAR
// ============================================

/**
 * Handle upload gambar dengan validasi
 * @param array  $file      Data dari $_FILES
 * @param string $targetDir Direktori tujuan (relatif dari root project)
 * @return array ['success' => bool, 'filename' => string, 'error' => string]
 */
function uploadImage($file, $targetDir) {
    $result = ['success' => false, 'filename' => '', 'error' => ''];

    // Cek apakah file ada
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'Gagal mengupload file.';
        return $result;
    }

    // Validasi ukuran (max 2MB)
    $maxSize = 2 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        $result['error'] = 'Ukuran file maksimal 2MB.';
        return $result;
    }

    // Validasi tipe file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        $result['error'] = 'Format file harus JPG, PNG, atau WebP.';
        return $result;
    }

    // Generate nama file unik
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename  = uniqid('img_', true) . '.' . strtolower($extension);

    // Buat direktori jika belum ada
    $fullDir = $_SERVER['DOCUMENT_ROOT'] . BASE_URL . '/' . $targetDir;
    if (!is_dir($fullDir)) {
        mkdir($fullDir, 0755, true);
    }

    // Pindahkan file
    $destination = $fullDir . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $result['success']  = true;
        $result['filename'] = $filename;
    } else {
        $result['error'] = 'Gagal menyimpan file ke server.';
    }

    return $result;
}

/**
 * Hapus file gambar dari server
 */
function deleteImage(string $filename, string $targetDir) {
    $filePath = $_SERVER['DOCUMENT_ROOT'] . BASE_URL . '/' . $targetDir . '/' . $filename;
    if (file_exists($filePath) && is_file($filePath)) {
        return unlink($filePath);
    }
    return false;
}

// ============================================
// KERANJANG BELANJA (Cart)
// ============================================

/**
 * Hitung total item di keranjang
 */
function getCartCount() {
    if (!isset($_SESSION['cart'])) return 0;
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

/**
 * Hitung total harga keranjang
 */
function getCartTotal() {
    if (!isset($_SESSION['cart'])) return 0;
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// ============================================
// PAGINATION
// ============================================

/**
 * Generate data pagination
 * @param int $totalItems Total seluruh item
 * @param int $perPage    Item per halaman
 * @param int $currentPage Halaman saat ini
 * @return array ['offset', 'total_pages', 'current_page', 'has_prev', 'has_next']
 */
function paginate($totalItems, $perPage = 12, $currentPage = 1) {
    $totalPages  = max(1, ceil($totalItems / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset      = ($currentPage - 1) * $perPage;

    return [
        'offset'       => $offset,
        'per_page'     => $perPage,
        'total_pages'  => $totalPages,
        'current_page' => $currentPage,
        'has_prev'     => $currentPage > 1,
        'has_next'     => $currentPage < $totalPages,
    ];
}

/**
 * Render HTML pagination
 */
function renderPagination(array $pagination, string $baseUrl) {
    if ($pagination['total_pages'] <= 1) return;

    echo '<div class="pagination">';

    // Prev
    if ($pagination['has_prev']) {
        echo '<a href="' . $baseUrl . '&page=' . ($pagination['current_page'] - 1) . '" class="page-link">&laquo;</a>';
    }

    // Nomor halaman
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = ($i === $pagination['current_page']) ? ' active' : '';
        echo '<a href="' . $baseUrl . '&page=' . $i . '" class="page-link' . $active . '">' . $i . '</a>';
    }

    // Next
    if ($pagination['has_next']) {
        echo '<a href="' . $baseUrl . '&page=' . ($pagination['current_page'] + 1) . '" class="page-link">&raquo;</a>';
    }

    echo '</div>';
}

// ============================================
// WISHLIST
// ============================================

/**
 * Cek apakah produk ada di wishlist user
 */
function isInWishlist(PDO $pdo, int|string|null $userId, int|string $productId) {
    if (!$userId) return false;
    $stmt = $pdo->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    return (bool) $stmt->fetchColumn();
}

/**
 * Hitung jumlah item di wishlist user
 */
function getWishlistCount(PDO $pdo, int|string|null $userId) {
    if (!$userId) return 0;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}
