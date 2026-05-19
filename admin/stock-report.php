<?php
/**
 * Admin - Laporan Stok Produk
 */
require_once __DIR__ . '/includes/admin-header.php';

// === STATISTIK STOK (Otomatis dari Database) ===
$totalItems = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalStock = $pdo->query("SELECT COALESCE(SUM(stock), 0) FROM products")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock > 0 AND stock <= 5")->fetchColumn();
$outOfStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 0")->fetchColumn();
$totalStockValue = $pdo->query("SELECT COALESCE(SUM(stock * price), 0) FROM products")->fetchColumn();

// Filter
$filter = $_GET['filter'] ?? 'all';
$whereClause = '';
if ($filter === 'low') {
    $whereClause = 'WHERE p.stock > 0 AND p.stock <= 5';
} elseif ($filter === 'out') {
    $whereClause = 'WHERE p.stock <= 0';
} elseif ($filter === 'available') {
    $whereClause = 'WHERE p.stock > 5';
}

// Data Produk (semua, tanpa pagination agar bisa lihat semua stok)
$stmtProd = $pdo->query("SELECT p.*, c.category_name 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          $whereClause 
                          ORDER BY p.stock ASC, p.product_name ASC");
$products = $stmtProd->fetchAll();
?>

<div class="admin-header">
    <h1 class="admin-title">Laporan Stok</h1>
    <a href="products.php" class="btn btn-outline">
        <i data-lucide="arrow-left"></i> Kembali ke Produk
    </a>
</div>

<!-- Ringkasan Kartu Stok -->
<div class="stock-cards">
    <div class="stock-card">
        <div class="stock-card-icon" style="background: var(--color-info-light); color: var(--color-info);">
            <i data-lucide="package" class="icon-lg"></i>
        </div>
        <div class="stock-card-info">
            <span class="stock-card-label">Total Produk</span>
            <span class="stock-card-value"><?= $totalItems ?></span>
        </div>
    </div>

    <div class="stock-card">
        <div class="stock-card-icon" style="background: var(--color-success-light); color: var(--color-success);">
            <i data-lucide="layers" class="icon-lg"></i>
        </div>
        <div class="stock-card-info">
            <span class="stock-card-label">Total Unit Stok</span>
            <span class="stock-card-value"><?= number_format($totalStock) ?></span>
        </div>
    </div>

    <div class="stock-card">
        <div class="stock-card-icon" style="background: var(--color-warning-light); color: var(--color-warning);">
            <i data-lucide="alert-triangle" class="icon-lg"></i>
        </div>
        <div class="stock-card-info">
            <span class="stock-card-label">Stok Menipis (≤5)</span>
            <span class="stock-card-value"><?= $lowStock ?> <small>produk</small></span>
        </div>
    </div>

    <div class="stock-card">
        <div class="stock-card-icon" style="background: var(--color-danger-light); color: var(--color-danger);">
            <i data-lucide="package-x" class="icon-lg"></i>
        </div>
        <div class="stock-card-info">
            <span class="stock-card-label">Stok Habis</span>
            <span class="stock-card-value"><?= $outOfStock ?> <small>produk</small></span>
        </div>
    </div>
</div>

<!-- Estimasi Nilai Inventaris -->
<div class="stock-inventory-bar">
    <div class="d-flex align-items-center gap-2" style="flex-wrap: wrap;">
        <i data-lucide="wallet" style="color: var(--color-primary);"></i>
        <span class="font-medium">Estimasi Nilai Inventaris:</span>
        <span class="text-xl font-bold" style="color: var(--color-primary);"><?= formatRupiah($totalStockValue) ?></span>
    </div>
    <span class="text-xs text-muted">Dihitung otomatis: stok × harga tiap produk</span>
</div>

<!-- Filter -->
<div class="stock-filter-bar">
    <span class="font-medium">Filter:</span>
    <div class="stock-filter-buttons">
        <a href="?filter=all" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline' ?>">Semua</a>
        <a href="?filter=available" class="btn btn-sm <?= $filter === 'available' ? 'btn-primary' : 'btn-outline' ?>">
            <i data-lucide="check-circle" class="icon-sm"></i> Tersedia
        </a>
        <a href="?filter=low" class="btn btn-sm <?= $filter === 'low' ? 'btn-primary' : 'btn-outline' ?>">
            <i data-lucide="alert-triangle" class="icon-sm"></i> Menipis
        </a>
        <a href="?filter=out" class="btn btn-sm <?= $filter === 'out' ? 'btn-primary' : 'btn-outline' ?>">
            <i data-lucide="x-circle" class="icon-sm"></i> Habis
        </a>
    </div>
</div>

<!-- Tabel Stok -->
<div class="product-card" style="display: block; padding: 0;">
    <div class="table-wrapper" style="box-shadow: none;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 60px;">Img</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Satuan</th>
                    <th>Stok</th>
                    <th>Nilai Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($products) > 0): ?>
                    <?php $no = 1; foreach ($products as $prod): ?>
                        <?php $stockValue = $prod['stock'] * $prod['price']; ?>
                        <tr>
                            <td class="text-muted"><?= $no++ ?></td>
                            <td>
                                <div style="width: 40px; height: 40px; background: var(--color-bg-section); border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    <?php if (!empty($prod['image'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/products/<?= sanitize($prod['image']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <i data-lucide="image" class="icon-sm text-muted"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="font-medium"><?= sanitize($prod['product_name']) ?></td>
                            <td><span class="badge badge-info"><?= sanitize($prod['category_name']) ?></span></td>
                            <td><?= formatRupiah($prod['price']) ?></td>
                            <td class="font-bold"><?= $prod['stock'] ?></td>
                            <td class="font-medium"><?= formatRupiah($stockValue) ?></td>
                            <td>
                                <?php if ($prod['stock'] <= 0): ?>
                                    <span class="badge badge-danger">Habis</span>
                                <?php elseif ($prod['stock'] <= 5): ?>
                                    <span class="badge badge-warning">Menipis</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Tersedia</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted" style="padding: var(--space-6);">
                            Tidak ada produk yang sesuai filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <?php if (count($products) > 0): ?>
            <tfoot>
                <tr style="background: var(--color-bg-section); font-weight: bold;">
                    <td colspan="5" style="text-align: right;">Total</td>
                    <td><?= array_sum(array_column($products, 'stock')) ?></td>
                    <td><?= formatRupiah(array_sum(array_map(fn($p) => $p['stock'] * $p['price'], $products))) ?></td>
                    <td></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<style>
/* === STOCK REPORT RESPONSIVE STYLES === */
.stock-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: var(--space-4);
    margin-bottom: var(--space-6);
}
.stock-card {
    background: var(--color-bg-card);
    border-radius: var(--radius-lg);
    padding: var(--space-5);
    display: flex;
    align-items: center;
    gap: var(--space-3);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--color-border-light);
}
.stock-card-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.stock-card-info {
    display: flex;
    flex-direction: column;
}
.stock-card-label {
    font-size: var(--text-xs);
    color: var(--color-text-muted);
    font-weight: var(--font-medium);
}
.stock-card-value {
    font-size: var(--text-xl);
    font-weight: var(--font-bold);
    color: var(--color-text-primary);
    line-height: 1.2;
}
.stock-card-value small {
    font-size: var(--text-xs);
    color: var(--color-text-muted);
    font-weight: var(--font-regular);
}

.stock-inventory-bar {
    background: var(--color-bg-card);
    border-radius: var(--radius-lg);
    padding: var(--space-4) var(--space-6);
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: var(--space-6);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--color-border-light);
    flex-wrap: wrap;
    gap: var(--space-3);
}

.stock-filter-bar {
    background: var(--color-bg-card);
    border-radius: var(--radius-lg);
    padding: var(--space-4) var(--space-6);
    display: flex;
    align-items: center;
    gap: var(--space-4);
    margin-bottom: var(--space-6);
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--color-border-light);
    flex-wrap: wrap;
}
.stock-filter-buttons {
    display: flex;
    gap: var(--space-2);
    flex-wrap: wrap;
}

/* Responsive */
@media (max-width: 1024px) {
    .stock-cards { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 576px) {
    .stock-cards { grid-template-columns: 1fr; }
    .stock-card { padding: var(--space-4); }
    .stock-inventory-bar { flex-direction: column; align-items: flex-start; }
    .stock-filter-bar { flex-direction: column; align-items: flex-start; }
}
</style>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
