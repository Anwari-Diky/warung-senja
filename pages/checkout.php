<?php
/**
 * Halaman Checkout & Konfirmasi WhatsApp
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Proteksi: Wajib login & Toko harus buka
requireLogin();

if (getSetting($pdo, 'shop_status') !== 'open') {
    flash('error', 'Maaf, toko sedang tutup. Anda tidak dapat melakukan pemesanan saat ini.', 'error');
    redirect(BASE_URL . '/pages/cart.php');
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    redirect(BASE_URL . '/pages/cart.php');
}

$user_id = $_SESSION['user_id'];

// Ambil data WhatsApp user jika ada
$stmtUser = $pdo->prepare("SELECT whatsapp FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$userData = $stmtUser->fetch();
$userWA = $userData['whatsapp'] ?? '';

$total_price = getCartTotal();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $provinsi = trim($_POST['provinsi_name'] ?? '');
    $kota = trim($_POST['kota_name'] ?? '');
    $kecamatan = trim($_POST['kecamatan_name'] ?? '');
    $desa = trim($_POST['desa_name'] ?? '');
    $detail_address = trim($_POST['address'] ?? '');
    $courier = trim($_POST['courier'] ?? '');
    $shipping_cost = (int)($_POST['shipping_cost'] ?? 0);
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');

    if (empty($detail_address) || empty($provinsi) || empty($kota) || empty($kecamatan) || empty($desa) || empty($whatsapp) || empty($courier) || empty($payment_method)) {
        $error = "Semua field alamat, Jasa Kirim, Metode Pembayaran, dan Nomor WhatsApp wajib diisi.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Validasi Stok Ulang
            foreach ($cart as $id => $item) {
                $st = $pdo->prepare("SELECT stock, product_name FROM products WHERE id = ? FOR UPDATE");
                $st->execute([$id]);
                $dbProduct = $st->fetch();

                if ($dbProduct['stock'] < $item['quantity']) {
                    throw new Exception("Stok produk {$dbProduct['product_name']} tidak mencukupi (sisa {$dbProduct['stock']}).");
                }
            }

            // Gabungkan alamat lengkap
            $shipping_address = "$detail_address, Desa/Kel: $desa, Kec: $kecamatan, $kota, Prov: $provinsi";

            // 2. Insert Orders
            $stmtOrder = $pdo->prepare("INSERT INTO orders (user_id, total_price, shipping_cost, shipping_courier, shipping_address, whatsapp, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmtOrder->execute([$user_id, $total_price, $shipping_cost, $courier, $shipping_address, $whatsapp]);
            $order_id = $pdo->lastInsertId();

            // 3. Insert Order Items & Kurangi Stok
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            $wa_items_raw = "";
            foreach ($cart as $id => $item) {
                $stmtItem->execute([$order_id, $id, $item['quantity'], $item['price']]);
                $stmtUpdateStock->execute([$item['quantity'], $id]);
                
                // Format teks untuk WhatsApp
                $sub = formatRupiah($item['price'] * $item['quantity']);
                $wa_items_raw .= "- {$item['name']} x{$item['quantity']} = {$sub}\n";
            }

            $pdo->commit();

            // 4. Kosongkan Keranjang
            $_SESSION['cart'] = [];

            // 5. Generate Link WhatsApp
            $adminWA = getSetting($pdo, 'whatsapp_num');
            // Pastikan format nomor WA benar (awalan 62)
            if (substr($adminWA, 0, 1) === '0') $adminWA = '62' . substr($adminWA, 1);
            if (substr($adminWA, 0, 1) === '+') $adminWA = substr($adminWA, 1);

            $userName = sanitize($_SESSION['user_name']);
            $shippingFmt = formatRupiah($shipping_cost);
            $grandTotalFmt = formatRupiah($total_price + $shipping_cost);
            
            $wa_message_raw = "Halo *Admin Warung Senja*,\n\n";
            $wa_message_raw .= "Saya *$userName* ingin melakukan pemesanan.\n";
            $wa_message_raw .= "=============================\n";
            $wa_message_raw .= "📦 *DETAIL PESANAN (Order ID: #$order_id)*\n";
            $wa_message_raw .= "=============================\n";
            $wa_message_raw .= $wa_items_raw;
            $wa_message_raw .= "-----------------------------\n";
            $wa_message_raw .= "Subtotal Produk: " . formatRupiah($total_price) . "\n";
            $wa_message_raw .= "Ongkos Kirim ($courier): $shippingFmt\n";
            $wa_message_raw .= "*Total Tagihan: $grandTotalFmt*\n\n";
            $wa_message_raw .= "=============================\n";
            $wa_message_raw .= "📍 *INFORMASI PENGIRIMAN*\n";
            $wa_message_raw .= "=============================\n";
            $wa_message_raw .= "*Nama:* $userName\n";
            $wa_message_raw .= "*No. WA:* $whatsapp\n";
            $wa_message_raw .= "*Jasa Kirim:* $courier\n";
            $wa_message_raw .= "*Alamat Lengkap:*\n$shipping_address\n\n";
            $wa_message_raw .= "=============================\n";
            $wa_message_raw .= "💳 *METODE PEMBAYARAN*\n";
            $wa_message_raw .= "=============================\n";
            $wa_message_raw .= "Saya akan membayar melalui:\n*$payment_method*\n\n";
            $wa_message_raw .= "Mohon diproses, terima kasih! 🙏";

            $wa_url = "https://wa.me/$adminWA?text=" . urlencode($wa_message_raw);

            // Flash success & Redirect to WhatsApp
            flash('order_success', 'Pesanan berhasil dibuat! Anda akan dialihkan ke WhatsApp.', 'success');
            
            // Redirect via meta refresh to allow flash to persist briefly or show a final page
            // We'll use a direct header location, but open WA in same tab
            header("Location: " . $wa_url);
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

include_once __DIR__ . '/../includes/header.php';
?>

<div class="section section-bg">
    <div class="container" style="max-width: 800px;">
        <h1 class="text-3xl" style="margin-bottom: var(--space-6);">Checkout</h1>

        <?php if ($error): ?>
            <div style="background: var(--color-danger-light); color: var(--color-danger); padding: var(--space-3); border-radius: var(--radius-md); margin-bottom: var(--space-4);">
                <i data-lucide="alert-circle" class="icon-sm" style="vertical-align: middle; margin-right: 4px;"></i>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="product-card" style="padding: var(--space-6); display: block; margin-bottom: var(--space-6);">
            <h2 class="text-xl border-bottom" style="margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-border-light);">Detail Pengiriman</h2>
            
            <form action="" method="POST" id="checkoutForm">
                <div class="form-group">
                    <label class="form-label" for="whatsapp">No. WhatsApp (Aktif)</label>
                    <input type="text" name="whatsapp" id="whatsapp" class="form-input" required value="<?= sanitize($_POST['whatsapp'] ?? $userWA) ?>" placeholder="Contoh: 081234567890">
                    <small class="text-muted" style="font-size: var(--text-xs); display: block; margin-top: 4px;">Nomor ini digunakan jika kurir/admin perlu menghubungi Anda.</small>
                </div>

                <div class="grid grid-cols-2" style="gap: var(--space-4);">
                    <div class="form-group">
                        <label class="form-label" for="provinsi">Provinsi</label>
                        <select id="provinsi" class="form-input" required>
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="provinsi_name" id="provinsi_name">
                        <input type="hidden" name="shipping_cost" id="shipping_cost" value="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="kota">Kota/Kabupaten</label>
                        <select id="kota" class="form-input" required disabled>
                            <option value="">Pilih Kota/Kabupaten</option>
                        </select>
                        <input type="hidden" name="kota_name" id="kota_name">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="kecamatan">Kecamatan</label>
                        <select id="kecamatan" class="form-input" required disabled>
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        <input type="hidden" name="kecamatan_name" id="kecamatan_name">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="desa">Desa/Kelurahan</label>
                        <select id="desa" class="form-input" required disabled>
                            <option value="">Pilih Desa/Kelurahan</option>
                        </select>
                        <input type="hidden" name="desa_name" id="desa_name">
                    </div>
                </div>

                <div class="form-group mt-4">
                    <label class="form-label" for="address">Detail Alamat (Jalan, RT/RW, Kampung, Patokan)</label>
                    <textarea name="address" id="address" class="form-input" required placeholder="Contoh: Jl. Mawar No 12, RT 01/RW 02, Kampung Suka Maju (Dekat masjid al-amin)" rows="3"><?= sanitize($_POST['address'] ?? '') ?></textarea>
                </div>

                <div class="form-group mt-4">
                    <label class="form-label" for="courier">Jasa Kirim</label>
                    <select name="courier" id="courier" class="form-input" required>
                        <option value="">Pilih Jasa Kirim</option>
                        <option value="JNE" <?= (isset($_POST['courier']) && $_POST['courier'] === 'JNE') ? 'selected' : '' ?>>JNE (Reguler/YES)</option>
                        <option value="J&T Express" <?= (isset($_POST['courier']) && $_POST['courier'] === 'J&T Express') ? 'selected' : '' ?>>J&T Express</option>
                        <option value="Sicepat" <?= (isset($_POST['courier']) && $_POST['courier'] === 'Sicepat') ? 'selected' : '' ?>>Sicepat</option>
                        <option value="Pos Indonesia" <?= (isset($_POST['courier']) && $_POST['courier'] === 'Pos Indonesia') ? 'selected' : '' ?>>Pos Indonesia</option>
                        <option value="GoSend / GrabExpress" <?= (isset($_POST['courier']) && $_POST['courier'] === 'GoSend / GrabExpress') ? 'selected' : '' ?>>GoSend / GrabExpress (Khusus Kota Sama)</option>
                    </select>
                </div>

                <div class="form-group mt-4">
                    <label class="form-label" for="payment_method">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="form-input" required>
                        <option value="">Pilih Metode Pembayaran</option>
                        <?php if (!empty(getSetting($pdo, 'payment_bank'))): ?>
                            <option value="Transfer Bank (<?= sanitize(getSetting($pdo, 'payment_bank')) ?>)" <?= (isset($_POST['payment_method']) && strpos($_POST['payment_method'], 'Transfer Bank') !== false) ? 'selected' : '' ?>>Transfer Bank</option>
                        <?php endif; ?>
                        <?php if (!empty(getSetting($pdo, 'payment_dana'))): ?>
                            <option value="DANA (<?= sanitize(getSetting($pdo, 'payment_dana')) ?>)" <?= (isset($_POST['payment_method']) && strpos($_POST['payment_method'], 'DANA') !== false) ? 'selected' : '' ?>>DANA</option>
                        <?php endif; ?>
                        <?php if (!empty(getSetting($pdo, 'payment_gopay'))): ?>
                            <option value="GoPay (<?= sanitize(getSetting($pdo, 'payment_gopay')) ?>)" <?= (isset($_POST['payment_method']) && strpos($_POST['payment_method'], 'GoPay') !== false) ? 'selected' : '' ?>>GoPay</option>
                        <?php endif; ?>
                        <option value="Lainnya (Hubungi Admin)" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] === 'Lainnya (Hubungi Admin)') ? 'selected' : '' ?>>Lainnya / COD (Bila Tersedia)</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="product-card" style="padding: var(--space-6); display: block;">
            <h2 class="text-xl" style="margin-bottom: var(--space-4); padding-bottom: var(--space-2); border-bottom: 1px solid var(--color-border-light);">Ringkasan Pesanan</h2>
            
            <div style="margin-bottom: var(--space-6);">
                <?php foreach ($cart as $item): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-2); font-size: var(--text-sm);">
                        <span><?= sanitize($item['name']) ?> (x<?= $item['quantity'] ?>)</span>
                        <span style="font-weight: var(--font-medium);"><?= formatRupiah($item['price'] * $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--color-border-light); padding-top: var(--space-4); margin-bottom: var(--space-2);">
                <span class="text-lg">Ongkos Kirim</span>
                <span class="text-lg font-medium" id="display_shipping_cost">Rp 0</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--space-6);">
                <span class="text-lg font-bold">Total Pembayaran</span>
                <span class="text-2xl font-bold" style="color: var(--color-primary);" id="display_grand_total"><?= formatRupiah($total_price) ?></span>
            </div>

            <button type="submit" form="checkoutForm" class="btn btn-accent btn-lg" style="width: 100%; justify-content: center;">
                <i data-lucide="message-circle"></i> Pesan via WhatsApp
            </button>
            <p class="text-center text-muted" style="margin-top: var(--space-4); font-size: var(--text-xs);">
                Dengan mengklik tombol di atas, pesanan Anda akan dicatat dan Anda akan diarahkan ke WhatsApp Admin untuk proses pembayaran.
            </p>
        </div>

    </div>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>

<script>
const base_url_api = "https://ibnux.github.io/data-indonesia";
const base_cart_total = <?= $total_price ?>;

// Elements
const provSelect = document.getElementById('provinsi');
const kotaSelect = document.getElementById('kota');
const kecSelect = document.getElementById('kecamatan');
const desaSelect = document.getElementById('desa');

const provName = document.getElementById('provinsi_name');
const kotaName = document.getElementById('kota_name');
const kecName = document.getElementById('kecamatan_name');
const desaName = document.getElementById('desa_name');
const shipCostInput = document.getElementById('shipping_cost');

const displayShip = document.getElementById('display_shipping_cost');
const displayGrand = document.getElementById('display_grand_total');

// Format Rupiah
const formatRp = (angka) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
};

// Kalkulasi Ongkir berdasar pulau
function getShippingCost(provinceName) {
    const prov = (provinceName || '').toUpperCase();
    if (!prov) return 0;
    if (prov.includes('SUMATERA') || prov.includes('ACEH') || prov.includes('RIAU') || prov.includes('JAMBI') || prov.includes('BENGKULU') || prov.includes('LAMPUNG') || prov.includes('BANGKA')) return 25000;
    if (prov.includes('JAWA') || prov.includes('JAKARTA') || prov.includes('BANTEN') || prov.includes('YOGYAKARTA')) return 15000;
    if (prov.includes('BALI') || prov.includes('NUSA TENGGARA')) return 30000;
    if (prov.includes('KALIMANTAN')) return 35000;
    if (prov.includes('SULAWESI') || prov.includes('GORONTALO')) return 40000;
    if (prov.includes('MALUKU') || prov.includes('PAPUA')) return 50000;
    return 15000;
}

function updateOngkir(prov) {
    const ongkir = getShippingCost(prov);
    shipCostInput.value = ongkir;
    displayShip.textContent = formatRp(ongkir);
    displayGrand.textContent = formatRp(base_cart_total + ongkir);
}

// Load Provinsi
fetch(`${base_url_api}/provinsi.json`)
    .then(res => res.json())
    .then(data => {
        data.forEach(p => {
            provSelect.innerHTML += `<option value="${p.id}" data-name="${p.nama}">${p.nama}</option>`;
        });
    });

// Event Provinsi Change
provSelect.addEventListener('change', function() {
    kotaSelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
    kotaSelect.disabled = true;
    kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
    kecSelect.disabled = true;
    desaSelect.innerHTML = '<option value="">Pilih Desa/Kelurahan</option>';
    desaSelect.disabled = true;

    if(this.value) {
        const selectedOption = this.options[this.selectedIndex];
        provName.value = selectedOption.getAttribute('data-name');
        
        updateOngkir(provName.value);
        
        kotaSelect.disabled = false;
        fetch(`${base_url_api}/kabupaten/${this.value}.json`)
            .then(res => res.json())
            .then(data => {
                data.forEach(k => {
                    kotaSelect.innerHTML += `<option value="${k.id}" data-name="${k.nama}">${k.nama}</option>`;
                });
            });
    } else {
        provName.value = '';
        updateOngkir('');
    }
});

kotaSelect.addEventListener('change', function() {
    kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
    kecSelect.disabled = true;
    desaSelect.innerHTML = '<option value="">Pilih Desa/Kelurahan</option>';
    desaSelect.disabled = true;

    if(this.value) {
        const selectedOption = this.options[this.selectedIndex];
        kotaName.value = selectedOption.getAttribute('data-name');
        
        kecSelect.disabled = false;
        fetch(`${base_url_api}/kecamatan/${this.value}.json`)
            .then(res => res.json())
            .then(data => {
                data.forEach(k => {
                    kecSelect.innerHTML += `<option value="${k.id}" data-name="${k.nama}">${k.nama}</option>`;
                });
            });
    } else {
        kotaName.value = '';
    }
});

kecSelect.addEventListener('change', function() {
    desaSelect.innerHTML = '<option value="">Pilih Desa/Kelurahan</option>';
    desaSelect.disabled = true;

    if(this.value) {
        const selectedOption = this.options[this.selectedIndex];
        kecName.value = selectedOption.getAttribute('data-name');
        
        desaSelect.disabled = false;
        fetch(`${base_url_api}/kelurahan/${this.value}.json`)
            .then(res => res.json())
            .then(data => {
                data.forEach(d => {
                    desaSelect.innerHTML += `<option value="${d.id}" data-name="${d.nama}">${d.nama}</option>`;
                });
            });
    } else {
        kecName.value = '';
    }
});

desaSelect.addEventListener('change', function() {
    if(this.value) {
        const selectedOption = this.options[this.selectedIndex];
        desaName.value = selectedOption.getAttribute('data-name');
    } else {
        desaName.value = '';
    }
});
</script>
