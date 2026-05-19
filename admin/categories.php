<?php
/**
 * Admin - Manajemen Kategori
 */
require_once __DIR__ . '/includes/admin-header.php';

// Handle Hapus
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Cek apakah ada produk yang pakai kategori ini
    $check = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
    $check->execute([$id]);
    
    if ($check->fetchColumn() > 0) {
        flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh beberapa produk.', 'error');
    } else {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        flash('success', 'Kategori berhasil dihapus.', 'success');
    }
    redirect('categories.php');
}

// Handle Tambah / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['category_name']);
    $id = $_POST['category_id'] ?? '';

    if (empty($name)) {
        flash('error', 'Nama kategori wajib diisi.', 'error');
    } else {
        if (!empty($id)) {
            // Edit
            $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            flash('success', 'Kategori berhasil diperbarui.', 'success');
        } else {
            // Tambah
            $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->execute([$name]);
            flash('success', 'Kategori baru berhasil ditambahkan.', 'success');
        }
        redirect('categories.php');
    }
}

// Ambil semua kategori + jumlah produknya
$stmt = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as product_count 
                     FROM categories c ORDER BY c.category_name");
$categories = $stmt->fetchAll();

$editMode = false;
$editData = null;

if (isset($_GET['edit'])) {
    $editMode = true;
    $stmtEdit = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmtEdit->execute([$_GET['edit']]);
    $editData = $stmtEdit->fetch();
}
?>

<div class="admin-header">
    <h1 class="admin-title">Manajemen Kategori</h1>
</div>

<div class="grid grid-cols-1-2" style="gap: var(--space-6); align-items: start;">
    
    <!-- Form Tambah/Edit -->
    <div class="product-card admin-card-padded" style="padding: var(--space-6); display: block;">
        <h2 class="text-lg font-bold" style="margin-bottom: var(--space-4);">
            <?= $editMode ? 'Edit Kategori' : 'Tambah Kategori Baru' ?>
        </h2>
        
        <form action="" method="POST">
            <?php if ($editMode): ?>
                <input type="hidden" name="category_id" value="<?= $editData['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label class="form-label" for="category_name">Nama Kategori</label>
                <input type="text" name="category_name" id="category_name" class="form-input" required 
                       value="<?= $editMode ? sanitize($editData['category_name']) : '' ?>">
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <?= $editMode ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
                </button>
                <?php if ($editMode): ?>
                    <a href="categories.php" class="btn btn-outline">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="product-card" style="display: block; padding: 0;">
        <div class="table-wrapper" style="box-shadow: none;">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Produk</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($categories) > 0): ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><?= $cat['id'] ?></td>
                                <td class="font-medium"><?= sanitize($cat['category_name']) ?></td>
                                <td><span class="badge badge-info"><?= $cat['product_count'] ?> Produk</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="?edit=<?= $cat['id'] ?>" class="btn btn-outline btn-sm" title="Edit">
                                            <i data-lucide="pencil" class="icon-sm"></i>
                                        </a>
                                        <form action="?delete=<?= $cat['id'] ?>" method="POST" class="form-delete" style="display: inline;">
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
                            <td colspan="4" class="text-center text-muted" style="padding: var(--space-4);">Belum ada kategori.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
