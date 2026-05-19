<?php
/**
 * Halaman Wishlist
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Cek Login
if (!isLoggedIn()) {
    flash('error', 'Silakan login terlebih dahulu untuk mengakses wishlist.');
    redirect('auth/login.php');
}

$userId = $_SESSION['user_id'];
$page = (int)($_GET['page'] ?? 1);
$perPage = 12;

// Total Items (untuk Pagination)
$countQuery = "SELECT COUNT(*) FROM wishlist WHERE user_id = ?";
$stmtCount = $pdo->prepare($countQuery);
$stmtCount->execute([$userId]);
$totalItems = $stmtCount->fetchColumn();

// Pagination Data
$pagination = paginate($totalItems, $perPage, $page);

// Query Utama: Ambil produk yang ada di wishlist
$query = "SELECT p.*, c.category_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id 
          JOIN wishlist w ON p.id = w.product_id
          WHERE w.user_id = ?
          ORDER BY w.created_at DESC 
          LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";

$stmt = $pdo->prepare($query);
$stmt->execute([$userId]);
$products = $stmt->fetchAll();

// URL Base untuk Pagination links
$queryParams = $_GET;
unset($queryParams['page']); // Hapus page agar bisa digenerate ulang
$baseUrl = '?' . http_build_query($queryParams);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container">
        
        <div style="margin-bottom: var(--space-8);">
            <h1 class="text-3xl font-bold" style="margin-bottom: var(--space-2);">Wishlist Saya</h1>
            <p class="text-muted">Produk-produk yang Anda simpan untuk dibeli nanti.</p>
        </div>

        <?php if (count($products) > 0): ?>
            <!-- Info Hasil -->
            <div style="margin-bottom: var(--space-6); color: var(--color-text-secondary);">
                Menampilkan <?= count($products) ?> dari <?= $totalItems ?> produk.
            </div>

            <!-- Grid Produk -->
            <div class="grid grid-cols-4">
                <?php foreach ($products as $product): ?>
                    <?php include __DIR__ . '/components/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php renderPagination($pagination, $baseUrl); ?>
            
        <?php else: ?>
            <!-- Kosong -->
            <div class="text-center" style="padding: var(--space-12) 0; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);">
                <div style="width: 80px; height: 80px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-danger);">
                    <i data-lucide="heart" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Wishlist Masih Kosong</h3>
                <p class="text-muted" style="margin-bottom: var(--space-6);">Anda belum menyimpan produk apapun ke wishlist.</p>
                <a href="products.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
