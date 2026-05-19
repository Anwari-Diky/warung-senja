# Planning — Warung Senja Sore

> **Referensi:** [prd.md](file:///c:/xampp/htdocs/warung-senja/prd.md) | [desain-rules.md](file:///c:/xampp/htdocs/warung-senja/desain-rules.md)
> **Versi:** 1.0 | **Tanggal:** 19 Mei 2026

---

## Ringkasan Fase Pengembangan

| Fase | Nama | Fokus | Estimasi |
|------|------|-------|----------|
| 0 | Setup & Fondasi | Struktur proyek, database, koneksi, helpers | 1 hari |
| 1 | Design System | CSS tokens, komponen dasar, layout template | 1 hari |
| 2 | Autentikasi | Register, login, logout, session | 1 hari |
| 3 | Katalog & Produk | Beranda, katalog, detail produk, pencarian | 1-2 hari |
| 4 | Keranjang & Checkout | Cart system, checkout, integrasi WhatsApp | 1-2 hari |
| 5 | Profil Pelanggan | Profil, riwayat pesanan | 1 hari |
| 6 | Admin Dashboard | Dashboard, CRUD kategori & produk | 2 hari |
| 7 | Admin Pesanan & Settings | Manajemen pesanan, pengaturan sistem | 1-2 hari |
| 8 | Halaman Statis & Polish | Tentang, kontak, animasi, testing | 1 hari |

**Total Estimasi: 10-13 hari kerja**

---

## Fase 0: Setup & Fondasi

### 0.1 Struktur Direktori
- [x] Buat seluruh folder sesuai PRD Bagian 8:
  ```
  config/, assets/css/, assets/js/, assets/images/,
  uploads/products/, uploads/banners/,
  includes/, pages/auth/, admin/, api/, sql/
  ```

### 0.2 Database
- [x] Buat file `sql/warung_senja.sql` berisi:
  - CREATE DATABASE `warung_senja`
  - CREATE TABLE `users` (dengan kolom `whatsapp`, `created_at`)
  - CREATE TABLE `categories`
  - CREATE TABLE `products` (dengan `created_at`)
  - CREATE TABLE `orders` (dengan `shipping_address`, `whatsapp`)
  - CREATE TABLE `order_items`
  - CREATE TABLE `settings`
- [x] INSERT seed data:
  - Admin default (`admin@warungsenja.com`, password bcrypt)
  - 9 setting keys (shop_name, whatsapp_num, banner_title, dll)
  - 5 kategori awal (Kopi, Cokelat, Kue & Pastry, Minuman, Snack)
- [x] Import SQL ke MySQL via phpMyAdmin / CLI

### 0.3 Koneksi Database
- [x] Buat `config/database.php`:
  - Koneksi PDO MySQL dengan error handling
  - Set `PDO::ATTR_ERRMODE` → `EXCEPTION`
  - Set `PDO::ATTR_DEFAULT_FETCH_MODE` → `FETCH_ASSOC`
  - Set charset `utf8mb4`

### 0.4 Helper Functions
- [x] Buat `includes/functions.php`:
  - `redirect($url)` — header redirect
  - `isLoggedIn()` — cek session login
  - `isAdmin()` — cek role admin
  - `flash($key, $message, $type)` — set flash message ke session
  - `displayFlash()` — render toast notification dari session
  - `sanitize($input)` — htmlspecialchars wrapper
  - `formatRupiah($number)` — format harga "Rp 45.000"
  - `getSettings($pdo)` — ambil semua settings sebagai assoc array
  - `getSetting($pdo, $key)` — ambil satu setting by key
  - `uploadImage($file, $targetDir)` — handle upload gambar + validasi

**Deliverables Fase 0:**
- Database terisi seed data, koneksi berjalan, helper functions siap

---

## Fase 1: Design System & Layout Template

### 1.1 CSS Design System
- [x] Buat `assets/css/style.css`:
  - Import Google Fonts (Playfair Display + Inter)
  - CSS custom properties `:root` (seluruh token dari desain-rules.md Bagian 2-4)
  - Reset CSS dasar (box-sizing, margin, padding)
  - Utility classes (container, grid, text-align, display, spacing)
  - Komponen: buttons (primary, accent, outline, danger, disabled)
  - Komponen: form inputs (default, focus, error state)
  - Komponen: card produk (dengan hover animation)
  - Komponen: badges (diskon, status pesanan, stok)
  - Komponen: toast notification (success, error, warning)
  - Komponen: pagination
  - Komponen: tabel (admin)
  - Responsive breakpoints (mobile, tablet, desktop)
  - Animasi keyframes (fadeIn, slideUp, slideInRight, fadeOut, pulse, marquee)
  - `prefers-reduced-motion` media query

### 1.2 Lucide Icons Setup
- [x] Tambahkan CDN Lucide Icons di header template
- [x] CSS untuk sizing ikon (icon-sm, icon-md, icon-lg, icon-xl)

### 1.3 Template Header & Footer
- [x] Buat `includes/header.php`:
  - `<!DOCTYPE html>`, meta tags, link CSS, Lucide CDN
  - Navbar customer (logo, menu, search icon, cart icon + counter, user icon)
  - Sticky navbar behavior
  - Hamburger menu untuk mobile
  - Running text / announcement bar (data dari settings)
  - Conditional: tampilkan menu berbeda jika login/logout
- [x] Buat `includes/footer.php`:
  - Info toko (nama, alamat, deskripsi — dari settings)
  - Link navigasi
  - WhatsApp link (dari settings)
  - Copyright
  - Script JS (app.js, Lucide init)

### 1.4 Admin Layout
- [x] Buat `admin/includes/admin-header.php`:
  - Sidebar navigasi admin (dashboard, kategori, produk, pesanan, pengaturan, logout)
  - Active state berdasarkan halaman aktif
  - Responsive sidebar (slide-in di mobile)
- [x] Buat `admin/includes/admin-footer.php`

### 1.5 JavaScript Base
- [x] Buat `assets/js/app.js`:
  - Hamburger menu toggle
  - Sticky navbar on scroll
  - Toast notification auto-dismiss (4 detik)
  - Lucide icons init (`lucide.createIcons()`)

**Deliverables Fase 1:**
- Halaman kosong dengan header + footer customer ter-render sempurna
- Layout admin dengan sidebar ter-render sempurna
- Semua komponen CSS siap dipakai

---

## Fase 2: Autentikasi

### 2.1 Registrasi
- [x] Buat `pages/auth/register.php`:
  - Form: Nama, Email, WhatsApp, Password, Konfirmasi Password
  - Validasi client-side (required, email format, password min 6, match confirm)
  - Validasi server-side (email unik, sanitasi input)
  - Hash password dengan `password_hash(PASSWORD_BCRYPT)`
  - INSERT ke tabel `users` (role: customer)
  - Flash message sukses → redirect ke login
  - Link "Sudah punya akun? Login"

### 2.2 Login
- [x] Buat `pages/auth/login.php`:
  - Form: Email, Password
  - Validasi server-side: cek email exists, `password_verify()`
  - Set session: `user_id`, `user_name`, `user_role`, `user_email`
  - `session_regenerate_id(true)` setelah login
  - Redirect: admin → `/admin/`, customer → `/`
  - Flash message gagal jika salah
  - Link "Belum punya akun? Daftar"

### 2.3 Logout
- [x] Buat `pages/auth/logout.php`:
  - `session_destroy()`, unset cookies
  - Redirect ke halaman utama

### 2.4 Middleware / Guard
- [x] Di `includes/functions.php`, pastikan:
  - `requireLogin()` — redirect ke login jika belum login
  - `requireAdmin()` — redirect ke beranda jika bukan admin
- [x] Terapkan di semua halaman yang butuh autentikasi

**Deliverables Fase 2:**
- User bisa register, login, logout
- Session terjaga, halaman terproteksi

---

## Fase 3: Katalog & Produk (Customer)

### 3.1 Beranda
- [x] Buat `index.php`:
  - Hero Section: gambar banner, judul, subjudul (dari settings)
  - Overlay gradient pada hero image
  - Tombol CTA "Belanja Sekarang" → link ke katalog
  - Section "Produk Terbaru" — 8 produk, ORDER BY `created_at DESC`
  - Section "Produk Terpopuler" — 8 produk, ORDER BY jumlah terjual (JOIN order_items)
  - Grid layout responsif (4 kolom desktop, 2 mobile)
  - Card produk: gambar, kategori, nama, harga, tombol "Tambah ke Keranjang"
  - Proteksi toko tutup: cek `shop_status` dari settings

### 3.2 Katalog Produk
- [x] Buat `pages/products.php`:
  - Search bar (GET parameter `?search=`)
  - Filter kategori (GET parameter `?category=`)
  - Sorting: terbaru, harga terendah, harga tertinggi (GET `?sort=`)
  - Grid produk dengan card
  - Pagination (12 produk/halaman, GET `?page=`)
  - Query SQL dinamis berdasarkan filter + search + sort + pagination

### 3.3 Detail Produk
- [x] Buat `pages/product-detail.php`:
  - Ambil produk berdasarkan `?id=` (prepared statement)
  - Tampilkan: gambar besar, nama, kategori, harga (format Rupiah), deskripsi, sisa stok
  - Badge stok: "Tersedia" (hijau), "Sisa X" (oranye), "Habis" (merah)
  - Tombol "Tambah ke Keranjang" (disabled jika stok 0 atau toko tutup)
  - Redirect ke 404 / beranda jika produk tidak ditemukan

**Deliverables Fase 3:**
- Beranda dinamis dengan hero + produk
- Katalog dengan search, filter, sort, pagination
- Detail produk lengkap

---

## Fase 4: Keranjang & Checkout

### 4.1 Sistem Keranjang (Session-based)
- [x] Buat `pages/cart.php`:
  - Tampilkan item keranjang dari `$_SESSION['cart']`
  - Setiap item: gambar, nama, harga satuan, qty control (+/-), subtotal, tombol hapus
  - Total keseluruhan di bawah
  - Tombol "Lanjut ke Checkout" (disabled jika toko tutup)
  - Tombol "Kosongkan Keranjang"
  - Pesan "Keranjang kosong" jika tidak ada item

### 4.2 API Cart (AJAX)
- [x] Buat `api/cart.php`:
  - Endpoint POST untuk: `add`, `update`, `remove`, `clear`
  - `add`: tambah produk ke session cart (validasi stok)
  - `update`: ubah qty (validasi stok, hapus jika qty = 0)
  - `remove`: hapus item dari cart
  - `clear`: kosongkan cart
  - Response JSON: `{ success, message, cart_count, cart_total }`
- [x] Update `assets/js/app.js`:
  - Fungsi `addToCart(productId)` — fetch ke api/cart.php
  - Update cart counter di navbar secara real-time
  - Toast notification setelah tambah ke cart

### 4.3 Checkout
- [x] Buat `pages/checkout.php`:
  - Require login (redirect jika belum)
  - Cek toko buka (redirect jika tutup)
  - Ringkasan pesanan (tabel item dari cart)
  - Form: Alamat Pengiriman (textarea), No. WhatsApp (pre-fill dari profil)
  - Total belanja
  - Tombol "Pesan via WhatsApp"
  - Proses checkout:
    1. Validasi input & stok ulang
    2. INSERT ke tabel `orders` (total, address, whatsapp, status: pending)
    3. INSERT ke tabel `order_items` (per item)
    4. Kurangi stok produk di tabel `products`
    5. Kosongkan cart session
    6. Generate pesan WhatsApp terformat → redirect ke `wa.me/{admin_wa}`
  - Format pesan WhatsApp:
    ```
    Halo, saya ingin memesan:
    - [Nama Produk] x[Qty] = Rp [Subtotal]
    - ...
    Total: Rp [Total]
    Alamat: [Alamat]
    Terima kasih!
    ```

**Deliverables Fase 4:**
- Cart berfungsi (tambah, ubah qty, hapus)
- Checkout → pesan terkirim via WhatsApp + tersimpan di database

---

## Fase 5: Profil Pelanggan

### 5.1 Halaman Profil
- [x] Buat `pages/profile.php`:
  - Require login
  - Tampilkan data: nama, email, WhatsApp
  - Form edit profil (nama, WhatsApp)
  - Update ke tabel `users`
  - Flash message sukses

### 5.2 Riwayat Pesanan
- [x] Buat `pages/order-history.php`:
  - Require login
  - Daftar pesanan user, ORDER BY `order_date DESC`
  - Per pesanan: ID order, tanggal, total, status (badge warna)
  - Klik → tampilkan detail item pesanan (modal atau expand)
  - Pagination jika pesanan banyak

**Deliverables Fase 5:**
- Pelanggan bisa lihat/edit profil dan lacak pesanan

---

## Fase 6: Admin — Dashboard, Kategori & Produk

### 6.1 Dashboard Admin
- [x] Buat `admin/index.php`:
  - Require admin
  - Card statistik: Total Produk, Pesanan Baru (pending), Total Omzet
  - Query: `COUNT products`, `COUNT orders WHERE status='pending'`, `SUM total_price`
  - Tabel "5 Pesanan Terbaru" (ID, customer, total, status, tanggal)
  - Link cepat ke halaman admin lain

### 6.2 Manajemen Kategori
- [x] Buat `admin/categories.php`:
  - Tabel daftar kategori (ID, nama, jumlah produk)
  - Form tambah kategori (inline atau modal)
  - Tombol edit (inline edit atau modal)
  - Tombol hapus (konfirmasi JS) — validasi: cek apakah ada produk di kategori ini
  - Flash message untuk setiap aksi

### 6.3 Manajemen Produk
- [x] Buat `admin/products.php`:
  - Tabel daftar produk (gambar thumbnail, nama, kategori, harga, stok, aksi)
  - Pagination
  - Tombol "Tambah Produk" → form:
    - Nama, Kategori (dropdown), Harga, Stok, Deskripsi (textarea), Upload Gambar
    - Validasi: field wajib, harga > 0, stok >= 0, gambar (JPG/PNG/WebP, max 2MB)
    - Upload gambar ke `uploads/products/` dengan nama unik (timestamp)
  - Tombol Edit → form pre-filled, gambar opsional (tetap jika tidak diubah)
  - Tombol Hapus → konfirmasi, hapus file gambar dari server juga

**Deliverables Fase 6:**
- Dashboard admin dengan statistik
- CRUD kategori & produk berfungsi penuh

---

## Fase 7: Admin — Pesanan & Settings

### 7.1 Manajemen Pesanan
- [x] Buat `admin/orders.php`:
  - Tabel daftar pesanan (ID, nama customer, total, status badge, tanggal, aksi)
  - ORDER BY `order_date DESC`
  - Pagination
  - Klik detail → tampilkan:
    - Info customer (nama, email, WhatsApp)
    - Alamat pengiriman
    - Tabel item pesanan (produk, qty, harga, subtotal)
    - Total
  - Dropdown ubah status: pending → paid → shipped → completed
  - Update status via form POST / AJAX
  - Flash message sukses

### 7.2 Pengaturan Sistem
- [x] Buat `admin/settings.php`:
  - Form dengan field per setting key:
    - Nama Toko (text)
    - Deskripsi Toko (textarea)
    - Alamat Toko (textarea)
    - No. WhatsApp (text)
    - Judul Banner (text)
    - Sub-judul Banner (text)
    - Gambar Banner (file upload) — preview gambar saat ini
    - Status Toko (toggle switch: Buka/Tutup)
    - Pengumuman / Running Text (textarea)
  - Submit → UPDATE tabel `settings` per key
  - Upload banner ke `uploads/banners/`
  - AJAX submit (tanpa reload) via `api/settings.php`
  - Flash message / toast sukses

### 7.3 API Settings
- [x] Buat `api/settings.php`:
  - Endpoint POST: update settings
  - Require admin session
  - Handle file upload untuk banner_image
  - Response JSON: `{ success, message }`

**Deliverables Fase 7:**
- Admin bisa kelola pesanan & ubah status
- Settings toko bisa diubah tanpa koding

---

## Fase 8: Halaman Statis & Polish

### 8.1 Halaman Statis
- [x] Buat `pages/about.php`:
  - Informasi toko (dari settings: nama, deskripsi)
  - Konten statis tentang visi/misi toko
- [x] Buat `pages/contact.php`:
  - Alamat toko (dari settings)
  - Link WhatsApp admin
  - Jam operasional (statis atau dari settings)

### 8.2 Polish & Animasi
- [x] Implementasi micro-animations:
  - Card produk fade-in stagger saat scroll (Intersection Observer)
  - Smooth page transitions
  - Button hover effects sesuai desain-rules
  - Hero section parallax ringan (opsional)
- [x] Running text marquee animation
- [x] Scroll-to-top button

### 8.3 Responsive Testing
- [x] Test semua halaman di:
  - Mobile (360px, 414px)
  - Tablet (768px)
  - Desktop (1024px, 1200px+)
- [x] Fix hamburger menu behavior
- [x] Fix tabel admin horizontal scroll di mobile
- [x] Fix form layout di mobile

### 8.4 Security Review
- [x] Pastikan semua query SQL menggunakan prepared statements
- [x] Pastikan semua output menggunakan `htmlspecialchars()`
- [x] Pastikan semua halaman admin ada guard `requireAdmin()`
- [x] Pastikan upload gambar divalidasi (tipe, ukuran)
- [x] Test SQL injection pada search & form
- [x] Test XSS pada input nama, deskripsi, alamat

### 8.5 Final Testing
- [x] Flow lengkap customer: register → login → browse → cart → checkout → WA
- [x] Flow lengkap admin: login → dashboard → CRUD produk → kelola pesanan → settings
- [x] Test proteksi toko tutup (checkout disabled)
- [x] Test edge case: stok habis, cart kosong, produk tidak ada
- [x] Test flash messages muncul di semua aksi
- [x] Cross-browser test (Chrome, Firefox, Edge)

**Deliverables Fase 8:**
- Semua halaman lengkap, animasi halus, responsif, aman, dan teruji

---

## Dependency Map (Urutan Pengerjaan)

```
Fase 0 ──► Fase 1 ──► Fase 2 ──┬──► Fase 3 ──► Fase 4 ──► Fase 5
                                │
                                └──► Fase 6 ──► Fase 7
                                
Fase 5 + Fase 7 ──► Fase 8 (Polish & Testing)
```

- Fase 0-2 harus berurutan (fondasi → desain → auth)
- Fase 3-5 (customer) dan Fase 6-7 (admin) bisa **paralel** setelah Fase 2
- Fase 8 dilakukan paling akhir setelah semua fitur selesai

---

## Daftar File yang Akan Dibuat

| # | File | Fase |
|---|------|------|
| 1 | `sql/warung_senja.sql` | 0 |
| 2 | `config/database.php` | 0 |
| 3 | `includes/functions.php` | 0 |
| 4 | `assets/css/style.css` | 1 |
| 5 | `assets/js/app.js` | 1 |
| 6 | `includes/header.php` | 1 |
| 7 | `includes/footer.php` | 1 |
| 8 | `admin/includes/admin-header.php` | 1 |
| 9 | `admin/includes/admin-footer.php` | 1 |
| 10 | `pages/auth/register.php` | 2 |
| 11 | `pages/auth/login.php` | 2 |
| 12 | `pages/auth/logout.php` | 2 |
| 13 | `index.php` | 3 |
| 14 | `pages/products.php` | 3 |
| 15 | `pages/product-detail.php` | 3 |
| 16 | `pages/cart.php` | 4 |
| 17 | `api/cart.php` | 4 |
| 18 | `pages/checkout.php` | 4 |
| 19 | `pages/profile.php` | 5 |
| 20 | `pages/order-history.php` | 5 |
| 21 | `admin/index.php` | 6 |
| 22 | `admin/categories.php` | 6 |
| 23 | `admin/products.php` | 6 |
| 24 | `admin/orders.php` | 7 |
| 25 | `admin/settings.php` | 7 |
| 26 | `api/settings.php` | 7 |
| 27 | `pages/about.php` | 8 |
| 28 | `pages/contact.php` | 8 |

**Total: 28 file**

---

> **Dokumen ini menjadi panduan langkah-demi-langkah pengembangan Warung Senja Sore.**
> **Centang setiap checklist saat task selesai dikerjakan.**
