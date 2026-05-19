<?php
/**
 * Halaman Keranjang Belanja
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Pastikan session cart exist
$cart = $_SESSION['cart'] ?? [];
$is_cart_empty = empty($cart);
$cart_total = getCartTotal();
$is_shop_open = (getSetting($pdo, 'shop_status') === 'open');

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg" style="min-height: calc(100vh - 200px);">
    <div class="container">
        <h1 class="text-3xl" style="margin-bottom: var(--space-6);">
            <i data-lucide="shopping-cart" style="vertical-align: middle; color: var(--color-primary); margin-right: 8px;"></i>
            Keranjang Belanja
        </h1>

        <?php if ($is_cart_empty): ?>
            <div class="text-center product-card" style="padding: var(--space-12) var(--space-6); border: none;">
                <div style="width: 80px; height: 80px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-text-muted);">
                    <i data-lucide="shopping-bag" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Keranjang masih kosong</h3>
                <p class="text-muted" style="margin-bottom: var(--space-6);">Ayo temukan cokelat dan kopi favoritmu sekarang.</p>
                <a href="<?= BASE_URL ?>/pages/products.php" class="btn btn-primary">Belanja Sekarang</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-2-1" style="align-items: start;">
                
                <!-- Daftar Item -->
                <div class="product-card" style="padding: var(--space-6); display: block;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border-light); padding-bottom: var(--space-4); margin-bottom: var(--space-4);">
                        <h2 class="text-lg font-semibold">Item (<?= getCartCount() ?>)</h2>
                        <button onclick="if(confirm('Kosongkan keranjang?')) { clearCart(); }" style="background:none; border:none; color: var(--color-danger); cursor:pointer; display:flex; align-items:center; gap:4px; font-size:var(--text-sm);">
                            <i data-lucide="trash-2" class="icon-sm"></i> Kosongkan
                        </button>
                    </div>

                    <?php foreach ($cart as $id => $item): ?>
                        <?php 
                            $img_src = !empty($item['image']) ? BASE_URL . '/uploads/products/' . sanitize($item['image']) : '';
                            $subtotal = $item['price'] * $item['quantity'];
                        ?>
                        <div style="display: flex; gap: var(--space-4); padding: var(--space-4) 0; border-bottom: 1px solid var(--color-border-light);">
                            <!-- Image -->
                            <div style="width: 80px; height: 80px; background: var(--color-bg-section); border-radius: var(--radius-sm); overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <?php if ($img_src): ?>
                                    <img src="<?= $img_src ?>" alt="<?= sanitize($item['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i data-lucide="image" style="color: var(--color-border);"></i>
                                <?php endif; ?>
                            </div>

                            <!-- Info -->
                            <div style="flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <h3 class="text-base font-semibold" style="margin-bottom: 4px;"><?= sanitize($item['name']) ?></h3>
                                    <div class="text-sm color-primary font-medium"><?= formatRupiah($item['price']) ?></div>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 8px;">
                                    
                                    <!-- Qty Control -->
                                    <div style="display: flex; align-items: center; border: 1px solid var(--color-border); border-radius: var(--radius-sm); overflow: hidden;">
                                        <button onclick="updateCart(<?= $id ?>, 'decrease', <?= $item['quantity'] ?>)" style="padding: 4px 8px; background: white; border: none; cursor: pointer; color: var(--color-text-primary); border-right: 1px solid var(--color-border);">-</button>
                                        <span style="padding: 4px 12px; font-size: var(--text-sm); min-width: 40px; text-align: center; font-weight: var(--font-medium);"><?= $item['quantity'] ?></span>
                                        <button onclick="updateCart(<?= $id ?>, 'increase', <?= $item['quantity'] ?>)" style="padding: 4px 8px; background: white; border: none; cursor: pointer; color: var(--color-text-primary); border-left: 1px solid var(--color-border);">+</button>
                                    </div>
                                    
                                    <button onclick="removeFromCart(<?= $id ?>)" style="background:none; border:none; color: var(--color-text-muted); cursor:pointer;" title="Hapus">
                                        <i data-lucide="trash-2" class="icon-sm"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Subtotal -->
                            <div style="font-weight: var(--font-bold); color: var(--color-text-primary);">
                                <?= formatRupiah($subtotal) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Ringkasan -->
                <div class="product-card" style="padding: var(--space-6); display: block; position: sticky; top: 100px;">
                    <h2 class="text-lg font-semibold" style="margin-bottom: var(--space-4); border-bottom: 1px solid var(--color-border-light); padding-bottom: var(--space-4);">Ringkasan Belanja</h2>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-3); color: var(--color-text-secondary);">
                        <span>Total Harga (<?= getCartCount() ?> barang)</span>
                        <span><?= formatRupiah($cart_total) ?></span>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-6); font-weight: var(--font-bold); font-size: var(--text-xl); border-top: 1px solid var(--color-border-light); padding-top: var(--space-4);">
                        <span>Total Keseluruhan</span>
                        <span style="color: var(--color-primary);"><?= formatRupiah($cart_total) ?></span>
                    </div>

                    <?php if (!$is_shop_open): ?>
                        <div style="background: var(--color-danger-light); color: var(--color-danger); padding: var(--space-3); border-radius: var(--radius-md); text-align: center; font-size: var(--text-sm); font-weight: var(--font-medium); margin-bottom: var(--space-4);">
                            <i data-lucide="info" class="icon-sm" style="vertical-align: middle; margin-right: 4px;"></i>
                            Maaf, toko sedang tutup.
                        </div>
                    <?php endif; ?>

                    <a href="<?= BASE_URL ?>/pages/checkout.php" class="btn <?= !$is_shop_open ? 'btn-disabled' : 'btn-primary' ?>" style="width: 100%; justify-content: center;" <?= !$is_shop_open ? 'disabled onclick="return false;"' : '' ?>>
                        Lanjut ke Checkout
                    </a>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- JS Tambahan untuk Hapus & Kosongkan Keranjang -->
<script>
function removeFromCart(productId) {
    fetch(window.location.origin + '/warung-senja/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=remove&product_id=${productId}`
    }).then(r => r.json()).then(d => { if(d.success) window.location.reload(); });
}
function clearCart() {
    fetch(window.location.origin + '/warung-senja/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=clear`
    }).then(r => r.json()).then(d => { if(d.success) window.location.reload(); });
}
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
