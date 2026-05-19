    </main>
    <!-- End Main Content -->

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">

                <!-- Info Toko -->
                <div class="footer-col">
                    <h3 class="footer-title">
                        <i data-lucide="coffee" class="icon-sm" style="margin-right: 8px;"></i>
                        <?= sanitize($settings['shop_name'] ?? 'Warung Senja Sore') ?>
                    </h3>
                    <p class="footer-desc">
                        <?= sanitize($settings['shop_description'] ?? 'Toko oleh-oleh khas dengan varian cokelat estetik dan kopi pilihan terbaik.') ?>
                    </p>
                </div>

                <!-- Navigasi -->
                <div class="footer-col">
                    <h3 class="footer-title">Tautan Cepat</h3>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/">Beranda</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/products.php">Katalog Produk</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php">Tentang Kami</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/cart.php">Keranjang Belanja</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div class="footer-col">
                    <h3 class="footer-title">Hubungi Kami</h3>
                    <ul class="footer-links">
                        <li style="display: flex; gap: 8px; margin-bottom: 12px;">
                            <i data-lucide="map-pin" class="icon-sm" style="flex-shrink: 0; margin-top: 4px;"></i>
                            <span><?= sanitize($settings['shop_address'] ?? 'Alamat toko belum diatur.') ?></span>
                        </li>
                        <li style="display: flex; gap: 8px;">
                            <i data-lucide="message-circle" class="icon-sm" style="flex-shrink: 0;"></i>
                            <a href="https://wa.me/<?= sanitize($settings['whatsapp_num'] ?? '') ?>" target="_blank">
                                WhatsApp
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= sanitize($settings['shop_name'] ?? 'Warung Senja Sore') ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <?php
    $waNumber = sanitize($settings['whatsapp_num'] ?? '');
    // Ensure standard WA format
    if (strpos($waNumber, '0') === 0) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waText = urlencode("Halo Admin Warung Senja, saya ingin bertanya...");
    ?>
    <a href="https://wa.me/<?= $waNumber ?>?text=<?= $waText ?>" class="floating-wa" target="_blank" aria-label="Tanya via WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z" />
        </svg>
    </a>

    <!-- JavaScript -->
    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
    </body>

    </html>