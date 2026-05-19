<?php
/**
 * Komponen Card Produk
 * Diperlukan variabel: $product (array data produk dari database)
 * @var array $product
 */
$product_url = BASE_URL . '/pages/product-detail.php?id=' . $product['id'];
$image_url = !empty($product['image']) ? BASE_URL . '/uploads/products/' . sanitize($product['image']) : '';
$is_out_of_stock = $product['stock'] <= 0;
?>

<div class="product-card">
    <a href="<?= $product_url ?>" class="card-image-wrap">
        <?php if ($image_url): ?>
            <img src="<?= $image_url ?>" alt="<?= sanitize($product['product_name']) ?>" class="card-image" loading="lazy">
        <?php else: ?>
            <i data-lucide="image" class="placeholder-icon"></i>
        <?php endif; ?>
        <!-- Wishlist Button -->
        <?php 
            // Inisialisasi status wishlist
            $in_wishlist = false;
            if (isset($_SESSION['user_id'])) {
                $in_wishlist = isInWishlist($pdo, $_SESSION['user_id'], $product['id']);
            }
        ?>
        <button type="button" class="btn-wishlist" onclick="event.preventDefault(); event.stopPropagation(); toggleWishlist(<?= $product['id'] ?>, this);" style="position: absolute; top: var(--space-2); left: var(--space-2); background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.1); z-index: 10;">
            <i data-lucide="heart" class="icon-sm" style="color: <?= $in_wishlist ? 'var(--color-danger)' : 'var(--color-text-primary)' ?>; fill: <?= $in_wishlist ? 'var(--color-danger)' : 'none' ?>; transition: all 0.3s ease;"></i>
        </button>

        <!-- Badge Status -->
        <div style="position: absolute; top: var(--space-2); right: var(--space-2); display: flex; flex-direction: column; gap: 4px; align-items: flex-end; z-index: 10;">
            <?php if ($is_out_of_stock): ?>
                <span class="badge badge-danger"><i data-lucide="x-circle" class="icon-sm"></i> Habis</span>
            <?php elseif ($product['stock'] <= 5): ?>
                <span class="badge badge-warning">Sisa <?= $product['stock'] ?></span>
            <?php endif; ?>
        </div>
    </a>
    
    <div class="card-body">
        <span class="card-category"><?= sanitize($product['category_name']) ?></span>
        <a href="<?= $product_url ?>" style="text-decoration: none;">
            <h3 class="card-title"><?= sanitize($product['product_name']) ?></h3>
        </a>
        <div class="card-price"><?= formatRupiah($product['price']) ?></div>
        
        <button class="btn <?= $is_out_of_stock ? 'btn-disabled' : 'btn-primary' ?>" 
                style="width: 100%; justify-content: center;"
                <?= $is_out_of_stock ? 'disabled' : "onclick=\"updateCart({$product['id']}, 'increase', 0)\"" ?>>
            <i data-lucide="shopping-cart"></i>
            <?= $is_out_of_stock ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
        </button>
    </div>
</div>
