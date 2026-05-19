# 📄 Product Requirements Document (PRD)
# Sistem E-Commerce: Warung Senja Sore

> **Versi:** 1.0  
> **Tanggal:** 18 Mei 2026  
> **Status:** Draft

---

## 1. Ringkasan Proyek (Project Overview)

| Item | Detail |
|------|--------|
| **Nama Sistem** | E-Commerce Warung Senja Sore |
| **Konsep & Tema** | *Aesthetic Chocolate* — hangat, menenangkan, dipadukan warna ceria khas senja sore (oranye hangat & krem cerah). Modern, clean layout, cheerful. |
| **Tujuan** | Membangun toko online mandiri yang responsif, ringan, dan fungsional berbasis native tech stack. Memfasilitasi penjualan produk langsung & pengelolaan konten via dashboard admin. |

---

## 2. Spesifikasi Teknologi (Tech Stack)

### Front-End
- **HTML5** — Struktur semantik halaman web
- **CSS3** — Styling, layout (Flexbox & Grid), variabel warna tema
- **Vanilla JavaScript** — DOM manipulation, keranjang belanja, AJAX (`fetch` API)

### Back-End
- **PHP 8 (Native)** — Logika bisnis, session management, routing sederhana

### Database
- **MySQL** — RDBMS untuk data pengguna, produk, transaksi, dan konfigurasi

### Server
- **XAMPP** — Apache + MySQL lokal untuk pengembangan

---

## 3. Panduan Visual & Tema (UI/UX Style Guide)

### Palet Warna

| Fungsi | Warna | Kode Hex | Penggunaan |
|--------|-------|----------|------------|
| **Utama (Chocolate)** | Cokelat Hangat | `#4A3728` / `#8B5A2B` | Header, tombol aksi utama, judul |
| **Background** | Krem Cerah | `#FFFDD0` / `#FDFBF7` | Latar belakang halaman |
| **Aksen (Sunset)** | Oranye Senja | `#FF7F50` / `#E97451` | Badge diskon, hover, ikon keranjang, notifikasi |
| **Teks Utama** | Cokelat Gelap | `#3E2723` | Body text |
| **Teks Sekunder** | Abu Hangat | `#8D6E63` | Subtitle, deskripsi |
| **Success** | Hijau Olive | `#6B8E23` | Notifikasi sukses |
| **Danger** | Merah Lembut | `#C0392B` | Error, hapus |

### Tipografi
- **Heading:** `Playfair Display` atau `Merriweather` (serif, elegan)
- **Body:** `Inter` atau `Poppins` (sans-serif, modern, mudah dibaca)
- **Sumber:** Google Fonts

### Prinsip Desain
- Clean layout dengan whitespace yang cukup
- Rounded corners pada card & tombol (`border-radius: 8-12px`)
- Subtle shadow (`box-shadow`) untuk depth
- Micro-animations pada hover & transisi halaman
- Mobile-first responsive design

---

## 4. Peran Pengguna (User Roles)

| Peran | Deskripsi | Akses |
|-------|-----------|-------|
| **Customer** | Pengguna umum / pembeli | Registrasi, login, jelajah katalog, keranjang, checkout, riwayat pesanan, profil |
| **Admin** | Pengelola toko | Dashboard, CRUD produk & kategori, manajemen pesanan, pengaturan sistem |

---

## 5. Kebutuhan Fungsional (Functional Requirements)

### 5.1 Fitur Pelanggan (Customer Features)

#### A. Autentikasi
- Registrasi akun: Nama, Email, No. WhatsApp, Password
- Login & Logout menggunakan PHP Session
- Validasi input: format email, panjang password min. 6 karakter, field wajib
- Flash message untuk feedback sukses/gagal

#### B. Beranda Dinamis
- **Hero Section** — Banner promo dengan judul, subjudul, dan gambar dari database (tabel `settings`)
- **Running Text** — Pengumuman toko yang dapat diubah admin
- **Produk Terbaru** — Grid layout produk terbaru
- **Produk Terpopuler** — Berdasarkan jumlah pembelian
- **Pencarian** — Search by nama produk
- **Filter Kategori** — Filter produk berdasarkan kategori

#### C. Halaman Katalog Produk
- Grid layout responsif dengan card produk
- Informasi: nama, harga, gambar, kategori
- **Pagination** — Batasi tampilan per halaman (misal 12 produk/halaman)
- Sorting: terbaru, harga terendah, harga tertinggi

#### D. Detail Produk
- Nama, kategori, harga, deskripsi, sisa stok, foto produk
- Tombol "Tambah ke Keranjang"
- Indikator stok (tersedia / habis)

#### E. Keranjang Belanja (Cart)
- Penyimpanan via **PHP Session**
- Tambah, kurangi, hapus kuantitas item
- Validasi stok sebelum menambah
- Ringkasan total harga
- Tombol lanjut ke checkout

#### F. Checkout & Transaksi
- Form alamat pengiriman & konfirmasi nomor WhatsApp
- Ringkasan pesanan (produk, qty, harga satuan, subtotal)
- Perhitungan otomatis total belanja
- **Integrasi WhatsApp** — Tombol checkout mengarah ke WhatsApp admin (nomor dari `settings`) dengan pesan terformat otomatis berisi detail pesanan
- Pencatatan pesanan ke database (tabel `orders` & `order_items`)
- **Proteksi Toko Tutup** — Jika `shop_status = closed`, tombol checkout disabled + teks "Toko Sedang Tutup"

#### G. Profil Pelanggan
- Lihat & edit data profil (nama, email, WhatsApp)
- **Riwayat Pesanan** — Daftar pesanan dengan status (pending, paid, shipped, completed)
- Detail pesanan (item yang dibeli, total, tanggal)

#### H. Halaman Statis
- **Tentang Kami** — Informasi toko (konten dari `settings`)
- **Kontak** — Alamat toko, WhatsApp, jam operasional

### 5.2 Fitur Admin (Admin Dashboard)

#### A. Dashboard Overview
- Total produk aktif
- Jumlah pesanan baru (status: pending)
- Total omzet pendapatan
- Grafik ringkas (opsional)

#### B. Manajemen Kategori (CRUD)
- Tambah kategori baru
- Edit nama kategori
- Hapus kategori (dengan validasi relasi produk)

#### C. Manajemen Produk (CRUD)
- Tambah produk: nama, kategori, harga, stok, deskripsi, upload gambar
- Daftar produk dengan pagination
- Edit informasi produk
- Hapus produk
- Upload gambar ke direktori server (`uploads/products/`)

#### D. Manajemen Pesanan
- Daftar pesanan urut terbaru
- Detail pesanan (item, pelanggan, total)
- Ubah status pesanan: `pending` → `paid` → `shipped` → `completed`
- Pagination daftar pesanan

#### E. Pengaturan Sistem (Settings)
Konfigurasi halaman customer tanpa mengubah kode:

| Setting Key | Deskripsi | Tipe Input |
|-------------|-----------|------------|
| `shop_name` | Nama Toko | Text |
| `shop_description` | Deskripsi Singkat Toko | Textarea |
| `shop_address` | Alamat Toko (footer) | Textarea |
| `whatsapp_num` | No. WhatsApp Admin | Text |
| `banner_title` | Judul Hero Banner | Text |
| `banner_subtitle` | Sub-judul Hero Banner | Text |
| `banner_image` | Gambar Hero Banner | File Upload |
| `shop_status` | Status Operasional | Toggle (open/closed) |
| `announcement` | Running Text Pengumuman | Textarea |

---

## 6. Arsitektur Basis Data (Database Schema)

### 6.1 Diagram Relasi (ERD)

```
┌──────────┐     ┌────────────┐     ┌───────────┐
│  users   │     │  products  │────▶│categories │
│──────────│     │────────────│     │───────────│
│ id (PK)  │     │ id (PK)    │     │ id (PK)   │
│ name     │     │ category_id│(FK) │ cat_name  │
│ email    │     │ prod_name  │     └───────────┘
│ whatsapp │     │ price      │
│ password │     │ stock      │
│ role     │     │ description│
│created_at│     │ image      │
└────┬─────┘     │ created_at │
     │           └─────┬──────┘
     │                 │
     ▼                 ▼
┌──────────┐     ┌─────────────┐     ┌──────────┐
│  orders  │────▶│ order_items │     │ settings │
│──────────│     │─────────────│     │──────────│
│ id (PK)  │     │ id (PK)     │     │ id (PK)  │
│ user_id  │(FK) │ order_id(FK)│     │ key      │
│ total    │     │ product_id  │(FK) │ value    │
│ status   │     │ quantity    │     └──────────┘
│ address  │     │ price       │
│ whatsapp │     └─────────────┘
│ order_dt │
└──────────┘
```

### 6.2 Definisi Tabel

#### Tabel `users`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | INT | PK, AI | ID unik |
| `name` | VARCHAR(100) | NOT NULL | Nama lengkap |
| `email` | VARCHAR(100) | UNIQUE, NOT NULL | Email login |
| `whatsapp` | VARCHAR(20) | NULL | Nomor WhatsApp |
| `password` | VARCHAR(255) | NOT NULL | Password (bcrypt hash) |
| `role` | ENUM('admin','customer') | DEFAULT 'customer' | Hak akses |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu daftar |

#### Tabel `categories`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | INT | PK, AI | ID unik |
| `category_name` | VARCHAR(50) | NOT NULL | Nama kategori |

#### Tabel `products`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | INT | PK, AI | ID unik |
| `category_id` | INT | FK → categories.id | Relasi kategori |
| `product_name` | VARCHAR(150) | NOT NULL | Nama produk |
| `price` | INT | NOT NULL | Harga jual |
| `stock` | INT | NOT NULL, DEFAULT 0 | Stok tersedia |
| `description` | TEXT | NULL | Deskripsi detail |
| `image` | VARCHAR(255) | NULL | Path file gambar |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu dibuat |

#### Tabel `orders`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | INT | PK, AI | ID unik transaksi |
| `user_id` | INT | FK → users.id | Pembeli |
| `total_price` | INT | NOT NULL | Total nominal |
| `shipping_address` | TEXT | NOT NULL | Alamat pengiriman |
| `whatsapp` | VARCHAR(20) | NOT NULL | WA konfirmasi |
| `status` | ENUM('pending','paid','shipped','completed') | DEFAULT 'pending' | Status pesanan |
| `order_date` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu transaksi |

#### Tabel `order_items`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | INT | PK, AI | ID unik item |
| `order_id` | INT | FK → orders.id | Induk transaksi |
| `product_id` | INT | FK → products.id | Produk dibeli |
| `quantity` | INT | NOT NULL | Jumlah qty |
| `price` | INT | NOT NULL | Harga saat beli |

#### Tabel `settings`
| Kolom | Tipe | Constraint | Keterangan |
|-------|------|-----------|------------|
| `id` | INT | PK, AI | ID unik |
| `setting_key` | VARCHAR(50) | UNIQUE, NOT NULL | Kunci konfigurasi |
| `setting_value` | TEXT | NULL | Nilai konfigurasi |

### 6.3 Seed Data

#### Admin Default
```
name: Admin Warung
email: admin@warungsenja.com
password: [bcrypt hash]
role: admin
```

#### Settings Awal
| Key | Value |
|-----|-------|
| `shop_name` | Warung Senja Sore |
| `shop_description` | Toko oleh-oleh khas dengan varian cokelat estetik dan kopi pilihan |
| `shop_address` | Jl. Senja No. 12, Kota Indah |
| `whatsapp_num` | 628123456789 |
| `banner_title` | Seduhan Hangat di Kala Senja |
| `banner_subtitle` | Nikmati varian cokelat estetik terbaik kami dengan diskon 15%! |
| `banner_image` | hero-senja.jpg |
| `shop_status` | open |
| `announcement` | Selamat datang di Warung Senja Sore! Free ongkir untuk pembelian di atas Rp100.000 |

#### Kategori Awal
| Nama Kategori |
|---------------|
| Kopi |
| Cokelat |
| Kue & Pastry |
| Minuman |
| Snack |

---

## 7. Kebutuhan Non-Fungsional

### 7.1 Keamanan (Security)
- Password di-hash dengan `password_hash($pass, PASSWORD_BCRYPT)`
- Prepared Statements (PDO) untuk cegah SQL Injection
- `htmlspecialchars()` untuk cegah XSS
- Validasi & sanitasi input di sisi server
- Session management: regenerate session ID setelah login
- Proteksi halaman admin: cek `role === 'admin'` di setiap endpoint

### 7.2 Responsivitas (Responsive Layout)
- Mobile-first design menggunakan CSS Flexbox & Grid
- Breakpoints: Mobile (< 768px), Tablet (768-1024px), Desktop (> 1024px)
- Navigasi mobile menggunakan hamburger menu

### 7.3 Performa (Performance)
- AJAX (`fetch` API) untuk interaksi dinamis (cart, settings update)
- Lazy loading gambar produk
- Kompresi gambar saat upload
- Minimalkan full page reload

### 7.4 Validasi Input
- **Client-side:** Validasi format email, field wajib, panjang password
- **Server-side:** Validasi ulang semua input, cek stok sebelum checkout
- Flash messages / toast notification untuk feedback aksi

---

## 8. Struktur Direktori Proyek

```
warung-senja/
├── index.php                  # Entry point / Beranda
├── config/
│   └── database.php           # Koneksi PDO MySQL
├── assets/
│   ├── css/
│   │   └── style.css          # Stylesheet utama
│   ├── js/
│   │   └── app.js             # JavaScript utama
│   └── images/                # Aset gambar statis
├── uploads/
│   ├── products/              # Gambar produk
│   └── banners/               # Gambar banner hero
├── includes/
│   ├── header.php             # Header & navigasi
│   ├── footer.php             # Footer
│   └── functions.php          # Helper functions
├── pages/
│   ├── auth/
│   │   ├── login.php
│   │   ├── register.php
│   │   └── logout.php
│   ├── products.php           # Katalog produk
│   ├── product-detail.php     # Detail produk
│   ├── cart.php               # Keranjang belanja
│   ├── checkout.php           # Proses checkout
│   ├── profile.php            # Profil pelanggan
│   ├── order-history.php      # Riwayat pesanan
│   ├── about.php              # Tentang kami
│   └── contact.php            # Kontak
├── admin/
│   ├── index.php              # Dashboard admin
│   ├── categories.php         # CRUD kategori
│   ├── products.php           # CRUD produk
│   ├── orders.php             # Manajemen pesanan
│   └── settings.php           # Pengaturan sistem
├── api/
│   ├── cart.php               # AJAX endpoint keranjang
│   └── settings.php           # AJAX endpoint settings
└── sql/
    └── warung_senja.sql       # SQL schema & seed data
```

---

## 9. Sitemap & Routing

### Halaman Publik (Customer)
| URL | Halaman | Deskripsi |
|-----|---------|-----------|
| `/` | `index.php` | Beranda dengan hero, produk terbaru |
| `/pages/auth/login.php` | Login | Form login |
| `/pages/auth/register.php` | Register | Form registrasi |
| `/pages/products.php` | Katalog | Daftar semua produk |
| `/pages/product-detail.php?id=X` | Detail | Detail produk |
| `/pages/cart.php` | Keranjang | Keranjang belanja |
| `/pages/checkout.php` | Checkout | Proses checkout → WhatsApp |
| `/pages/profile.php` | Profil | Data diri pelanggan |
| `/pages/order-history.php` | Riwayat | Riwayat pesanan |
| `/pages/about.php` | Tentang | Info toko |
| `/pages/contact.php` | Kontak | Kontak & lokasi |

### Halaman Admin
| URL | Halaman | Deskripsi |
|-----|---------|-----------|
| `/admin/` | Dashboard | Ringkasan statistik |
| `/admin/categories.php` | Kategori | CRUD kategori |
| `/admin/products.php` | Produk | CRUD produk |
| `/admin/orders.php` | Pesanan | Manajemen pesanan |
| `/admin/settings.php` | Pengaturan | Konfigurasi sistem |

---

## 10. Catatan Tambahan

### Fitur yang Ditambahkan dari Rancangan Awal
Berikut fitur-fitur yang ditambahkan untuk melengkapi sistem e-commerce:

1. **Kolom `whatsapp` & `created_at` di tabel `users`** — Menyimpan nomor WA pelanggan langsung di profil
2. **Kolom `shipping_address` & `whatsapp` di tabel `orders`** — Menyimpan alamat kirim per pesanan
3. **Kolom `created_at` di tabel `products`** — Untuk sorting produk terbaru
4. **Profil Pelanggan & Riwayat Pesanan** — Halaman khusus pelanggan melihat data diri & histori order
5. **Pagination** — Untuk katalog produk dan daftar pesanan admin
6. **Sorting Produk** — Urutkan berdasarkan harga atau terbaru
7. **Flash Messages / Toast** — Notifikasi visual untuk feedback aksi
8. **Halaman Statis** — Tentang Kami & Kontak
9. **Running Text / Announcement** — Setting key `announcement` di tabel settings
10. **Struktur Direktori Proyek** — Panduan organisasi file
11. **Sitemap & Routing** — Peta navigasi lengkap
12. **Seed Data Lengkap** — Admin default, kategori awal, settings awal
13. **Validasi Input Client & Server** — Keamanan berlapis
14. **Session Regeneration** — Keamanan session setelah login

---

> **Dokumen ini menjadi acuan utama pengembangan sistem e-commerce Warung Senja Sore.**  
> **Setiap perubahan fitur harus didokumentasikan dalam revisi PRD ini.**
