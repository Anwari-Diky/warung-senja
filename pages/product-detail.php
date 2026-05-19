<?php
/**
 * Halaman Detail Produk
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    redirect(BASE_URL . '/pages/products.php');
}

// Ambil data produk
$stmt = $pdo->prepare("SELECT p.*, c.category_name 
                       FROM products p 
                       JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    flash('error', 'Produk tidak ditemukan.', 'error');
    redirect(BASE_URL . '/pages/products.php');
}

$image_url = !empty($product['image']) ? BASE_URL . '/uploads/products/' . sanitize($product['image']) : '';
$is_out_of_stock = $product['stock'] <= 0;

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container">
        
        <!-- Breadcrumbs -->
        <nav style="margin-bottom: var(--space-6); font-size: var(--text-sm); display: flex; gap: 8px; color: var(--color-text-muted);">
            <a href="<?= BASE_URL ?>/" style="color: var(--color-primary);">Beranda</a> 
            <i data-lucide="chevron-right" class="icon-sm"></i>
            <a href="<?= BASE_URL ?>/pages/products.php" style="color: var(--color-primary);">Katalog</a>
            <i data-lucide="chevron-right" class="icon-sm"></i>
            <span style="color: var(--color-text-primary); font-weight: var(--font-medium);"><?= sanitize($product['product_name']) ?></span>
        </nav>

        <div class="product-card" style="display: block; padding: var(--space-8);">
            <div class="grid grid-cols-2" style="gap: var(--space-12); align-items: start;">
                
                <!-- Gambar Produk -->
                <div style="background: var(--color-bg-section); border-radius: var(--radius-md); overflow: hidden; display: flex; align-items: center; justify-content: center; aspect-ratio: 1/1;">
                    <?php if ($image_url): ?>
                        <img src="<?= $image_url ?>" alt="<?= sanitize($product['product_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <i data-lucide="image" style="width: 80px; height: 80px; color: var(--color-border);"></i>
                    <?php endif; ?>
                </div>

                <!-- Detail Info -->
                <div>
                    <span class="badge" style="background: var(--color-primary-light); color: white; margin-bottom: var(--space-4);">
                        <?= sanitize($product['category_name']) ?>
                    </span>
                    
                    <h1 class="text-4xl" style="margin-bottom: var(--space-4);"><?= sanitize($product['product_name']) ?></h1>
                    
                    <div class="text-3xl font-bold" style="color: var(--color-primary); margin-bottom: var(--space-6);">
                        <?= formatRupiah($product['price']) ?>
                    </div>

                    <div style="display: flex; align-items: center; gap: var(--space-4); margin-bottom: var(--space-6); padding: var(--space-3); background: var(--color-bg-main); border-radius: var(--radius-md);">
                        <span style="font-weight: var(--font-medium);">Status Stok:</span>
                        <?php if ($is_out_of_stock): ?>
                            <span class="badge badge-danger"><i data-lucide="x-circle" class="icon-sm"></i> Habis</span>
                        <?php else: ?>
                            <span class="badge badge-success"><i data-lucide="check-circle" class="icon-sm"></i> Tersedia (<?= $product['stock'] ?>)</span>
                        <?php endif; ?>
                    </div>

                    <div style="margin-bottom: var(--space-8);">
                        <h3 class="text-lg" style="margin-bottom: var(--space-2);">Deskripsi Produk</h3>
                        <div style="color: var(--color-text-secondary); line-height: 1.8;">
                            <?= nl2br(sanitize($product['description'] ?? 'Belum ada deskripsi untuk produk ini.')) ?>
                        </div>
                    </div>

                    <!-- Aksi -->
                    <div style="display: flex; gap: var(--space-4);">
                        <!-- Input Qty Sementara (akan diintegrasikan dengan JS untuk cart tambah item sekaligus > 1) -->
                        <div style="display: flex; align-items: center; border: 2px solid var(--color-border); border-radius: var(--radius-md); overflow: hidden;">
                            <button type="button" style="padding: 12px 16px; background: white; border: none; cursor: pointer; color: var(--color-text-primary);" onclick="let q=document.getElementById('qty'); q.value=Math.max(1, parseInt(q.value)-1);">-</button>
                            <input type="number" id="qty" value="1" min="1" max="<?= $product['stock'] ?>" style="width: 50px; text-align: center; border: none; font-weight: bold; background: white; padding: 12px 0;" readonly>
                            <button type="button" style="padding: 12px 16px; background: white; border: none; cursor: pointer; color: var(--color-text-primary);" onclick="let q=document.getElementById('qty'); q.value=Math.min(<?= $product['stock'] ?>, parseInt(q.value)+1);">+</button>
                        </div>

                        <button class="btn <?= $is_out_of_stock ? 'btn-disabled' : 'btn-primary' ?>" 
                                style="flex: 1;"
                                <?= $is_out_of_stock ? 'disabled' : "onclick=\"updateCart({$product['id']}, 'add', document.getElementById('qty').value)\"" ?>>
                            <i data-lucide="shopping-cart"></i>
                            <?= $is_out_of_stock ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
