<?php
/**
 * Admin - Daftar Produk
 */
require_once __DIR__ . '/includes/admin-header.php';

// Handle Hapus Produk
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Cek apakah ada di order_items (hindari error constraint, atau ubah jadi soft delete)
    // Berdasarkan desain, RESTRICT on UPDATE CASCADE. Jika gagal, exception ditangkap
    try {
        // Ambil nama file gambar dulu
        $stImg = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stImg->execute([$id]);
        $img = $stImg->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        // Hapus file fisik jika ada
        if ($img) deleteImage($img, 'uploads/products');
        
        flash('success', 'Produk berhasil dihapus.', 'success');
    } catch (PDOException $e) {
        flash('error', 'Produk tidak dapat dihapus karena sudah ada di riwayat transaksi.', 'error');
    }
    redirect('products.php');
}

// Data Pendukung
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();

// Data Tabel Produk (Pagination)
$page = (int)($_GET['page'] ?? 1);
$perPage = 10;
$totalItems = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$pagination = paginate($totalItems, $perPage, $page);

$stmtProd = $pdo->prepare("SELECT p.*, c.category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC LIMIT ? OFFSET ?");
$stmtProd->bindValue(1, $pagination['per_page'], PDO::PARAM_INT);
$stmtProd->bindValue(2, $pagination['offset'], PDO::PARAM_INT);
$stmtProd->execute();
$products = $stmtProd->fetchAll();
?>

<div class="admin-header">
    <h1 class="admin-title">Manajemen Produk</h1>
    <div class="d-flex gap-2" style="flex-wrap: wrap;">
        <a href="stock-report.php" class="btn btn-outline">
            <i data-lucide="bar-chart-3"></i> Laporan Stok
        </a>
        <a href="product-form.php" class="btn btn-primary">
            <i data-lucide="plus"></i> Tambah Produk
        </a>
    </div>
</div>

<!-- Info Jumlah -->
<div style="margin-bottom: var(--space-4); color: var(--color-text-secondary); font-size: var(--text-sm);">
    Total: <strong><?= $totalItems ?></strong> produk
</div>

<!-- Tabel Data -->
<div class="product-card" style="display: block; padding: 0;">
    <div class="table-wrapper" style="box-shadow: none;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 60px;">Img</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $prod): ?>
                        <tr>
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
                            <td class="font-bold"><?= formatRupiah($prod['price']) ?></td>
                            <td>
                                <?php if ($prod['stock'] <= 0): ?>
                                    <span class="badge badge-danger">Habis</span>
                                <?php elseif ($prod['stock'] <= 5): ?>
                                    <span class="badge badge-warning">Sisa <?= $prod['stock'] ?></span>
                                <?php else: ?>
                                    <span class="badge badge-success"><?= $prod['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="product-form.php?edit=<?= $prod['id'] ?>" class="btn btn-outline btn-sm" title="Edit">
                                        <i data-lucide="pencil" class="icon-sm"></i>
                                    </a>
                                    <form action="?delete=<?= $prod['id'] ?>" method="POST" class="form-delete" style="display: inline;">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i data-lucide="trash-2" class="icon-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: var(--space-4);">Belum ada produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php renderPagination($pagination, 'products.php?'); ?>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

