<?php
/**
 * Admin Dashboard
 */
require_once __DIR__ . '/includes/admin-header.php';

// Ambil Statistik
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$newOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$totalOmzet = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status IN ('paid', 'shipped', 'completed')")->fetchColumn();

// 5 Pesanan Terbaru
$stmtOrders = $pdo->query("SELECT o.*, u.name as customer_name 
                           FROM orders o 
                           JOIN users u ON o.user_id = u.id 
                           ORDER BY o.order_date DESC LIMIT 5");
$recentOrders = $stmtOrders->fetchAll();

// Helper status badge
function getStatusBadgeAdmin(string $status) {
    switch ($status) {
        case 'pending': return '<span class="badge badge-warning">Pending</span>';
        case 'paid': return '<span class="badge badge-info">Dibayar</span>';
        case 'shipped': return '<span class="badge badge-accent">Dikirim</span>';
        case 'completed': return '<span class="badge badge-success">Selesai</span>';
        default: return '<span class="badge">Unknown</span>';
    }
}
?>

<div class="admin-header">
    <h1 class="admin-title">Dashboard Overview</h1>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-3" style="margin-bottom: var(--space-8);">
    
    <div class="product-card admin-stat-card" style="padding: var(--space-6); display: flex; flex-direction: row; align-items: center; gap: var(--space-4);">
        <div style="width: 60px; height: 60px; background: var(--color-bg-section); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--color-primary); flex-shrink: 0;">
            <i data-lucide="package" class="icon-xl"></i>
        </div>
        <div>
            <div class="text-sm text-muted font-medium">Total Produk Aktif</div>
            <div class="text-3xl font-bold"><?= $totalProducts ?></div>
        </div>
    </div>

    <div class="product-card admin-stat-card" style="padding: var(--space-6); display: flex; flex-direction: row; align-items: center; gap: var(--space-4);">
        <div style="width: 60px; height: 60px; background: var(--color-warning-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--color-warning); flex-shrink: 0;">
            <i data-lucide="clipboard-list" class="icon-xl"></i>
        </div>
        <div>
            <div class="text-sm text-muted font-medium">Pesanan Baru (Pending)</div>
            <div class="text-3xl font-bold"><?= $newOrders ?></div>
        </div>
    </div>

    <div class="product-card admin-stat-card" style="padding: var(--space-6); display: flex; flex-direction: row; align-items: center; gap: var(--space-4);">
        <div style="width: 60px; height: 60px; background: var(--color-success-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: var(--color-success); flex-shrink: 0;">
            <i data-lucide="wallet" class="icon-xl"></i>
        </div>
        <div>
            <div class="text-sm text-muted font-medium">Total Omzet Pendapatan</div>
            <div class="text-xl font-bold" style="color: var(--color-primary);"><?= formatRupiah($totalOmzet ?: 0) ?></div>
        </div>
    </div>

</div>

<!-- Pesanan Terbaru -->
<div class="product-card" style="display: block;">
    <div class="d-flex justify-content-between align-items-center flex-col-sm" style="padding: var(--space-4) var(--space-6); border-bottom: 1px solid var(--color-border-light);">
        <h2 class="text-lg font-bold">5 Pesanan Terbaru</h2>
        <a href="orders.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    
    <div class="table-wrapper" style="box-shadow: none; border-radius: 0;">
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($recentOrders) > 0): ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= sanitize($order['customer_name']) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td>
                            <td class="font-bold"><?= formatRupiah($order['total_price']) ?></td>
                            <td><?= getStatusBadgeAdmin($order['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted" style="padding: var(--space-4);">Belum ada pesanan masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
