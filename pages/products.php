<?php
/**
 * Halaman Katalog Produk
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Ambil Kategori untuk filter
$stmtCat = $pdo->query("SELECT * FROM categories ORDER BY category_name");
$categories = $stmtCat->fetchAll();

// Parameter Filtering & Sorting
$search = $_GET['search'] ?? '';
$category_id = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$page = (int)($_GET['page'] ?? 1);
$perPage = 12;

// Bangun Query Dinamis
$where = [];
$params = [];

if (!empty($search)) {
    $where[] = "p.product_name LIKE ?";
    $params[] = "%$search%";
}

if (!empty($category_id) && is_numeric($category_id)) {
    $where[] = "p.category_id = ?";
    $params[] = $category_id;
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Sorting
$orderBy = "p.created_at DESC"; // default newest
if ($sort === 'price_asc') $orderBy = "p.price ASC";
if ($sort === 'price_desc') $orderBy = "p.price DESC";
if ($sort === 'popular') {
    $orderBy = "total_sold DESC";
}

// Total Items (untuk Pagination)
$countQuery = "SELECT COUNT(*) FROM products p $whereClause";
$stmtCount = $pdo->prepare($countQuery);
$stmtCount->execute($params);
$totalItems = $stmtCount->fetchColumn();

// Pagination Data
$pagination = paginate($totalItems, $perPage, $page);

// Query Utama
if ($sort === 'popular') {
    $query = "SELECT p.*, c.category_name, COALESCE(SUM(oi.quantity), 0) as total_sold
              FROM products p
              JOIN categories c ON p.category_id = c.id
              LEFT JOIN order_items oi ON p.id = oi.product_id
              $whereClause
              GROUP BY p.id
              ORDER BY $orderBy
              LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";
} else {
    $query = "SELECT p.*, c.category_name 
              FROM products p 
              JOIN categories c ON p.category_id = c.id 
              $whereClause 
              ORDER BY $orderBy 
              LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// URL Base untuk Pagination links
$queryParams = $_GET;
unset($queryParams['page']); // Hapus page agar bisa digenerate ulang
$baseUrl = '?' . http_build_query($queryParams);

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container">
        
        <!-- Header & Filter -->
        <div style="background: white; padding: var(--space-6); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); margin-bottom: var(--space-8);">
            <form action="" method="GET" class="d-flex align-items-center flex-column" style="gap: var(--space-4);">
                <!-- Agar responsif, flex-column lalu media query merubah ke baris (bisa disesuaikan via CSS) -->
                <div style="display: flex; gap: var(--space-4); width: 100%; flex-wrap: wrap;">
                    
                    <!-- Search -->
                    <div style="flex: 1; min-width: 250px;">
                        <label for="search" class="form-label">Cari Produk</label>
                        <div style="position: relative;">
                            <i data-lucide="search" style="position: absolute; left: 12px; top: 12px; color: var(--color-text-muted);"></i>
                            <input type="text" name="search" id="search" class="form-input" placeholder="Nama produk..." value="<?= sanitize($search) ?>" style="padding-left: 40px;">
                        </div>
                    </div>

                    <!-- Category -->
                    <div style="flex: 1; min-width: 200px;">
                        <label for="category" class="form-label">Kategori</label>
                        <select name="category" id="category" class="form-input" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($category_id == $cat['id']) ? 'selected' : '' ?>>
                                    <?= sanitize($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div style="flex: 1; min-width: 200px;">
                        <label for="sort" class="form-label">Urutkan</label>
                        <select name="sort" id="sort" class="form-input" onchange="this.form.submit()">
                            <option value="newest" <?= ($sort == 'newest') ? 'selected' : '' ?>>Terbaru</option>
                            <option value="popular" <?= ($sort == 'popular') ? 'selected' : '' ?>>Terpopuler</option>
                            <option value="price_asc" <?= ($sort == 'price_asc') ? 'selected' : '' ?>>Harga: Rendah ke Tinggi</option>
                            <option value="price_desc" <?= ($sort == 'price_desc') ? 'selected' : '' ?>>Harga: Tinggi ke Rendah</option>
                        </select>
                    </div>

                    <!-- Button (Mobile submit) -->
                    <div style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn btn-primary" style="height: 48px;">
                            Terapkan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Info Hasil -->
        <div style="margin-bottom: var(--space-6); color: var(--color-text-secondary);">
            Menampilkan <?= count($products) ?> dari <?= $totalItems ?> produk.
        </div>

        <!-- Grid Produk -->
        <?php if (count($products) > 0): ?>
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
                <div style="width: 80px; height: 80px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-text-muted);">
                    <i data-lucide="package-x" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Produk tidak ditemukan</h3>
                <p class="text-muted" style="margin-bottom: var(--space-6);">Coba ubah kata kunci pencarian atau filter kategori.</p>
                <a href="products.php" class="btn btn-outline">Reset Pencarian</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
