<?php
/**
 * API Keranjang Belanja (AJAX)
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$action = $_POST['action'] ?? '';
$product_id = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

// Initialize cart in session if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

try {
    switch ($action) {
        case 'add':
        case 'update':
            // Cek produk ada dan ambil stok
            $stmt = $pdo->prepare("SELECT product_name, price, stock, image FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();

            if (!$product) {
                echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan.']);
                exit;
            }

            // Hitung Qty baru
            $new_quantity = $quantity;
            if ($action === 'add') {
                if (isset($_SESSION['cart'][$product_id])) {
                    $new_quantity = $_SESSION['cart'][$product_id]['quantity'] + $quantity;
                }
            }

            // Validasi Stok
            if ($new_quantity > $product['stock']) {
                echo json_encode(['success' => false, 'message' => "Stok tidak mencukupi. Tersisa {$product['stock']} item."]);
                exit;
            }

            // Hapus jika qty 0 atau kurang
            if ($new_quantity <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                // Update Session Cart
                $_SESSION['cart'][$product_id] = [
                    'id' => $product_id,
                    'name' => $product['product_name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $new_quantity,
                    'max_stock' => $product['stock']
                ];
            }

            $message = ($action === 'add') ? 'Berhasil ditambahkan ke keranjang.' : 'Keranjang diperbarui.';
            flash('cart_success', $message, 'success'); // optional flash for page reloads

            echo json_encode([
                'success' => true, 
                'message' => $message,
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ]);
            break;

        case 'remove':
            if (isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
            }
            echo json_encode([
                'success' => true, 
                'message' => 'Item dihapus dari keranjang.',
                'cart_count' => getCartCount(),
                'cart_total' => getCartTotal()
            ]);
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            echo json_encode([
                'success' => true, 
                'message' => 'Keranjang dikosongkan.',
                'cart_count' => 0,
                'cart_total' => 0
            ]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem.']);
}
