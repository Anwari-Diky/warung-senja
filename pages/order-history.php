<?php
/**
 * Halaman Riwayat Pesanan Pelanggan
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
$user_id = $_SESSION['user_id'];

// Pagination
$page = (int)($_GET['page'] ?? 1);
$perPage = 10;

// Total Pesanan
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
$stmtCount->execute([$user_id]);
$totalItems = $stmtCount->fetchColumn();

$pagination = paginate($totalItems, $perPage, $page);

// Ambil Pesanan
$stmtOrders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC LIMIT ? OFFSET ?");
$stmtOrders->bindValue(1, $user_id, PDO::PARAM_INT);
$stmtOrders->bindValue(2, $pagination['per_page'], PDO::PARAM_INT);
$stmtOrders->bindValue(3, $pagination['offset'], PDO::PARAM_INT);
$stmtOrders->execute();
$orders = $stmtOrders->fetchAll();

// Helper status badge
function getStatusBadge(string $status): string {
    switch ($status) {
        case 'pending': return '<span class="badge badge-warning"><i data-lucide="clock" class="icon-sm"></i> Pending</span>';
        case 'paid': return '<span class="badge badge-info"><i data-lucide="check-circle-2" class="icon-sm"></i> Dibayar</span>';
        case 'shipped': return '<span class="badge badge-accent"><i data-lucide="truck" class="icon-sm"></i> Dikirim</span>';
        case 'completed': return '<span class="badge badge-success"><i data-lucide="check-circle" class="icon-sm"></i> Selesai</span>';
        default: return '<span class="badge">Unknown</span>';
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg" style="min-height: calc(100vh - 200px);">
    <div class="container" style="max-width: 1000px;">
        
        <div class="d-flex justify-content-between align-items-center flex-col-sm" style="margin-bottom: var(--space-6);">
            <h1 class="text-3xl">Riwayat Pesanan</h1>
            <a href="<?= BASE_URL ?>/pages/profile.php" class="btn btn-outline">
                <i data-lucide="arrow-left"></i> Kembali ke Profil
            </a>
        </div>

        <?php if (count($orders) > 0): ?>
            <div class="product-card" style="padding: 0; display: block;">
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Tanggal</th>
                                <th>Total Belanja</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#<?= $order['id'] ?></strong></td>
                                    <td><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td>
                                    <td class="font-bold" style="color: var(--color-primary);"><?= formatRupiah($order['total_price']) ?></td>
                                    <td><?= getStatusBadge($order['status']) ?></td>
                                    <td>
                                        <button class="btn btn-outline btn-sm" onclick="toggleDetails(<?= $order['id'] ?>)">
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                                <!-- Detail Row (Hidden by default) -->
                                <tr id="detail-<?= $order['id'] ?>" style="display: none; background: var(--color-bg-section);">
                                    <td colspan="5" style="padding: var(--space-4);">
                                        <div style="background: white; padding: var(--space-4); border-radius: var(--radius-md); border: 1px solid var(--color-border-light);">
                                            
                                            <h4 class="text-sm font-bold" style="margin-bottom: var(--space-2);">Informasi Pengiriman</h4>
                                            <p class="text-sm text-muted" style="margin-bottom: var(--space-4);">
                                                <strong>Jasa Kirim:</strong> <?= sanitize($order['shipping_courier'] ?? '-') ?><br>
                                                <?= nl2br(sanitize($order['shipping_address'])) ?><br>
                                                WA: <?= sanitize($order['whatsapp']) ?>
                                            </p>

                                            <h4 class="text-sm font-bold" style="margin-bottom: var(--space-2);">Item Pesanan</h4>
                                            <ul style="list-style: none; margin: 0; padding: 0; font-size: var(--text-sm);">
                                                <?php
                                                // Ambil item pesanan
                                                $stItems = $pdo->prepare("SELECT oi.*, p.product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                                $stItems->execute([$order['id']]);
                                                $items = $stItems->fetchAll();
                                                foreach ($items as $itm):
                                                ?>
                                                    <li style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--color-border); padding: 4px 0;">
                                                        <span><?= sanitize($itm['product_name']) ?> (x<?= $itm['quantity'] ?>)</span>
                                                        <span class="font-medium"><?= formatRupiah($itm['price'] * $itm['quantity']) ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php renderPagination($pagination, '?'); ?>

        <?php else: ?>
            <div class="text-center product-card" style="padding: var(--space-12) var(--space-6); border: none;">
                <div style="width: 80px; height: 80px; background: var(--color-bg-section); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto var(--space-4); color: var(--color-text-muted);">
                    <i data-lucide="package-open" class="icon-xl"></i>
                </div>
                <h3 class="text-xl" style="margin-bottom: var(--space-2);">Belum ada pesanan</h3>
                <p class="text-muted" style="margin-bottom: var(--space-6);">Anda belum pernah melakukan pemesanan.</p>
                <a href="<?= BASE_URL ?>/pages/products.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
function toggleDetails(orderId) {
    const row = document.getElementById('detail-' + orderId);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}
</script>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
