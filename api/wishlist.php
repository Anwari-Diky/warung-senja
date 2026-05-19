<?php
/**
 * AJAX Endpoint - Wishlist Toggle
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

// Pastikan request via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit();
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'unauthorized']);
    exit();
}

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
    exit();
}

try {
    // Cek apakah sudah ada di wishlist
    $stmtCheck = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmtCheck->execute([$userId, $productId]);
    $exists = $stmtCheck->fetchColumn();

    if ($exists) {
        // Hapus dari wishlist
        $stmtDel = $pdo->prepare("DELETE FROM wishlist WHERE id = ?");
        $stmtDel->execute([$exists]);
        echo json_encode(['success' => true, 'action' => 'removed']);
    } else {
        // Tambahkan ke wishlist
        $stmtAdd = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmtAdd->execute([$userId, $productId]);
        echo json_encode(['success' => true, 'action' => 'added']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
