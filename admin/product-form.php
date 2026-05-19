<?php
/**
 * Admin - Form Tambah / Edit Produk
 */
require_once __DIR__ . '/includes/admin-header.php';

// Handle Form Submit (Tambah / Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['product_id'] ?? '';
    $name = trim($_POST['product_name']);
    $category_id = (int)$_POST['category_id'];
    $price = (int)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = trim($_POST['description']);
    $image_name = $_POST['old_image'] ?? null;

    if (empty($name) || empty($category_id) || $price <= 0 || $stock < 0) {
        flash('error', 'Mohon lengkapi form dengan data yang valid.', 'error');
    } else {
        // Upload Gambar jika ada
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = uploadImage($_FILES['image'], 'uploads/products');
            if ($upload['success']) {
                // Hapus gambar lama jika ada dan berhasil upload baru
                if (!empty($image_name)) {
                    deleteImage($image_name, 'uploads/products');
                }
                $image_name = $upload['filename'];
            } else {
                flash('error', $upload['error'], 'error');
                redirect('product-form.php' . (!empty($id) ? '?edit='.$id : ''));
            }
        }

        try {
            if (!empty($id)) {
                // Edit
                $stmt = $pdo->prepare("UPDATE products SET category_id=?, product_name=?, price=?, stock=?, description=?, image=? WHERE id=?");
                $stmt->execute([$category_id, $name, $price, $stock, $description, $image_name, $id]);
                flash('success', 'Produk berhasil diperbarui.', 'success');
            } else {
                // Tambah
                $stmt = $pdo->prepare("INSERT INTO products (category_id, product_name, price, stock, description, image) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$category_id, $name, $price, $stock, $description, $image_name]);
                flash('success', 'Produk baru berhasil ditambahkan.', 'success');
            }
            redirect('products.php');
        } catch (PDOException $e) {
            flash('error', 'Gagal menyimpan ke database.', 'error');
        }
    }
}

$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {
    $editMode = true;
    $stmtEdit = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmtEdit->execute([$_GET['edit']]);
    $editData = $stmtEdit->fetch();
    if (!$editData) {
        flash('error', 'Produk tidak ditemukan.', 'error');
        redirect('products.php');
    }
}

// Data Pendukung
$categories = $pdo->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();
?>

<div class="admin-header">
    <h1 class="admin-title"><?= $editMode ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
    <a href="products.php" class="btn btn-outline">
        <i data-lucide="arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<div class="product-card" style="padding: var(--space-6); display: block;">
    
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if ($editMode): ?>
            <input type="hidden" name="product_id" value="<?= $editData['id'] ?>">
            <input type="hidden" name="old_image" value="<?= $editData['image'] ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-2" style="gap: var(--space-6);">
            <!-- Kolom Kiri -->
            <div>
                <div class="form-group">
                    <label class="form-label" for="product_name">Nama Produk</label>
                    <input type="text" name="product_name" id="product_name" class="form-input" required 
                           value="<?= sanitize($editData['product_name'] ?? '') ?>" placeholder="Masukkan nama produk">
                </div>

                <div class="form-group">
                    <label class="form-label" for="category_id">Kategori</label>
                    <select name="category_id" id="category_id" class="form-input" required>
                        <option value="">Pilih Kategori...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= (($editData['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                <?= sanitize($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2" style="gap: var(--space-4);">
                    <div class="form-group">
                        <label class="form-label" for="price">Harga (Rp)</label>
                        <input type="number" name="price" id="price" class="form-input" required min="1"
                               value="<?= $editData['price'] ?? '' ?>" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="stock">Stok</label>
                        <input type="number" name="stock" id="stock" class="form-input" required min="0"
                               value="<?= $editData['stock'] ?? '' ?>" placeholder="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi</label>
                    <textarea name="description" id="description" class="form-input" rows="4" placeholder="Deskripsi singkat produk..."><?= sanitize($editData['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div>
                <div class="form-group">
                    <label class="form-label" for="image">Gambar Produk</label>
                    <input type="file" name="image" id="image" class="form-input" accept="image/jpeg, image/png, image/webp" onchange="previewImage(this, 'img-preview')">
                    <small class="text-muted text-sm">Format: JPG, PNG, WebP. Maks: 2MB.</small>
                    
                    <div style="margin-top: var(--space-4); width: 100%; max-width: 250px; aspect-ratio: 1/1; background: var(--color-bg-section); border-radius: var(--radius-md); overflow: hidden; display: flex; align-items: center; justify-content: center; border: 2px dashed var(--color-border); position: relative;">
                        <img id="img-preview" src="<?= (!empty($editData['image'])) ? BASE_URL . '/uploads/products/' . sanitize($editData['image']) : '' ?>" 
                             style="width: 100%; height: 100%; object-fit: cover; <?= empty($editData['image']) ? 'display: none;' : '' ?>" alt="Preview">
                        <?php if (empty($editData['image'])): ?>
                            <div style="text-align: center; color: var(--color-text-muted);">
                                <i data-lucide="image" class="icon-xl" style="margin-bottom: 8px;"></i>
                                <p class="text-sm">Preview gambar</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="display: flex; justify-content: flex-end; gap: var(--space-3); margin-top: var(--space-6); padding-top: var(--space-4); border-top: 1px solid var(--color-border-light);">
            <a href="products.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="<?= $editMode ? 'save' : 'plus' ?>"></i>
                <?= $editMode ? 'Simpan Perubahan' : 'Tambah Produk' ?>
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
