<?php
/**
 * Admin - Manajemen Pesanan
 */
require_once __DIR__ . '/includes/admin-header.php';

// Handle Update Status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    
    $allowed_statuses = ['pending', 'paid', 'shipped', 'completed'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            flash('success', "Status pesanan #$order_id berhasil diperbarui.", 'success');
        } else {
            flash('error', 'Gagal memperbarui status.', 'error');
        }
    }
    redirect('orders.php');
}

// Filter Status
$filter_status = $_GET['status'] ?? '';
$whereClause = "";
$params = [];

if (!empty($filter_status)) {
    $whereClause = "WHERE o.status = ?";
    $params[] = $filter_status;
}

// Pagination
$page = (int)($_GET['page'] ?? 1);
$perPage = 15;

$countQuery = "SELECT COUNT(*) FROM orders o $whereClause";
$stmtCount = $pdo->prepare($countQuery);
$stmtCount->execute($params);
$totalItems = $stmtCount->fetchColumn();

$pagination = paginate($totalItems, $perPage, $page);

// Data Pesanan
$query = "SELECT o.*, u.name as customer_name, u.email 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          $whereClause 
          ORDER BY o.order_date DESC 
          LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";
$stmtOrders = $pdo->prepare($query);
$stmtOrders->execute($params);
$orders = $stmtOrders->fetchAll();

// Helper URL untuk filter pagination
$baseUrl = '?status=' . urlencode($filter_status);

function getStatusBadgeAdminFull(string $status) {
    switch ($status) {
        case 'pending': return '<span class="badge badge-warning"><i data-lucide="clock" class="icon-sm"></i> Pending</span>';
        case 'paid': return '<span class="badge badge-info"><i data-lucide="check-circle-2" class="icon-sm"></i> Dibayar</span>';
        case 'shipped': return '<span class="badge badge-accent"><i data-lucide="truck" class="icon-sm"></i> Dikirim</span>';
        case 'completed': return '<span class="badge badge-success"><i data-lucide="check-circle" class="icon-sm"></i> Selesai</span>';
        default: return '<span class="badge">Unknown</span>';
    }
}
?>

<div class="admin-header">
    <h1 class="admin-title">Manajemen Pesanan</h1>
</div>

<!-- Filter Buttons -->
<div style="display: flex; gap: var(--space-2); margin-bottom: var(--space-6); overflow-x: auto; padding-bottom: 4px; white-space: nowrap; -webkit-overflow-scrolling: touch;">
    <a href="orders.php" class="btn <?= empty($filter_status) ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="border-radius: 50px;">Semua Pesanan</a>
    <a href="orders.php?status=pending" class="btn <?= $filter_status === 'pending' ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="border-radius: 50px;">Pending</a>
    <a href="orders.php?status=paid" class="btn <?= $filter_status === 'paid' ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="border-radius: 50px;">Dibayar</a>
    <a href="orders.php?status=shipped" class="btn <?= $filter_status === 'shipped' ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="border-radius: 50px;">Dikirim</a>
    <a href="orders.php?status=completed" class="btn <?= $filter_status === 'completed' ? 'btn-primary' : 'btn-outline' ?> btn-sm" style="border-radius: 50px;">Selesai</a>
</div>

<!-- Data Pesanan -->
<div class="product-card" style="display: block; padding: 0;">
    <div class="table-wrapper" style="box-shadow: none;">
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td>
                                <div class="font-medium"><?= sanitize($order['customer_name']) ?></div>
                                <div class="text-xs text-muted"><?= sanitize($order['email']) ?></div>
                            </td>
                            <td><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td>
                            <td class="font-bold text-primary"><?= formatRupiah($order['total_price']) ?></td>
                            <td><?= getStatusBadgeAdminFull($order['status']) ?></td>
                            <td>
                                <button class="btn btn-outline btn-sm" onclick="toggleOrderDetails(<?= $order['id'] ?>)">
                                    <i data-lucide="eye" class="icon-sm"></i> Detail
                                </button>
                            </td>
                        </tr>
                        <!-- Baris Detail -->
                        <tr id="order-detail-<?= $order['id'] ?>" style="display: none; background: var(--color-bg-section);">
                            <td colspan="6" style="padding: var(--space-4);">
                                <div class="grid grid-cols-2" style="gap: var(--space-6); background: white; padding: var(--space-4); border-radius: var(--radius-md); border: 1px solid var(--color-border-light);">
                                    
                                    <!-- Info Pengiriman -->
                                    <div>
                                        <h4 class="font-bold mb-2 text-sm border-bottom pb-2">Informasi Pengiriman</h4>
                                        <p class="text-sm"><strong>WhatsApp:</strong> <a href="https://wa.me/<?= sanitize($order['whatsapp']) ?>" target="_blank" class="text-primary"><?= sanitize($order['whatsapp']) ?></a></p>
                                        <p class="text-sm mt-2"><strong>Jasa Kirim:</strong> <?= sanitize($order['shipping_courier'] ?? '-') ?></p>
                                        <p class="text-sm mt-2"><strong>Alamat:</strong><br>
                                            <?= nl2br(sanitize($order['shipping_address'])) ?>
                                        </p>

                                        <!-- Update Status Form -->
                                        <div class="mt-4 pt-4 border-top">
                                            <form action="" method="POST" class="d-flex align-items-center flex-col-sm gap-2">
                                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                <select name="status" class="form-input" style="padding: 8px; font-size: var(--text-sm); width: 100%;">
                                                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="paid" <?= $order['status'] === 'paid' ? 'selected' : '' ?>>Dibayar</option>
                                                    <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Dikirim</option>
                                                    <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                                </select>
                                                <button type="submit" class="btn btn-primary btn-sm">Update Status</button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Item Pesanan -->
                                    <div>
                                        <h4 class="font-bold mb-2 text-sm border-bottom pb-2">Item Pesanan</h4>
                                        <ul style="list-style: none; margin: 0; padding: 0; font-size: var(--text-sm);">
                                            <?php
                                            $stItems = $pdo->prepare("SELECT oi.*, p.product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                            $stItems->execute([$order['id']]);
                                            $items = $stItems->fetchAll();
                                            foreach ($items as $itm):
                                            ?>
                                                <li style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--color-border); padding: 4px 0;">
                                                    <span><?= sanitize($itm['product_name']) ?> <span class="text-muted">x<?= $itm['quantity'] ?></span></span>
                                                    <span class="font-medium"><?= formatRupiah($itm['price'] * $itm['quantity']) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <div style="display: flex; justify-content: space-between; margin-top: var(--space-2); padding-top: var(--space-2); border-top: 2px solid var(--color-border); font-weight: bold;">
                                            <span>Total</span>
                                            <span class="text-primary"><?= formatRupiah($order['total_price']) ?></span>
                                        </div>
                                    </div>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted" style="padding: var(--space-8);">Tidak ada pesanan yang sesuai dengan filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php renderPagination($pagination, $baseUrl); ?>

<style>
.mb-2 { margin-bottom: var(--space-2); }
.mt-2 { margin-top: var(--space-2); }
.mt-4 { margin-top: var(--space-4); }
.pt-4 { padding-top: var(--space-4); }
.pb-2 { padding-bottom: var(--space-2); }
.border-bottom { border-bottom: 1px solid var(--color-border-light); }
.border-top { border-top: 1px solid var(--color-border-light); }
</style>

<script>
function toggleOrderDetails(id) {
    const row = document.getElementById('order-detail-' + id);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
