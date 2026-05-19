# Desain Rules — Warung Senja Sore

> **Referensi:** [prd.md](file:///c:/xampp/htdocs/warung-senja/prd.md)
> **Versi:** 1.0 | **Tanggal:** 18 Mei 2026

---

## 1. Identitas Tema

**Konsep:** *Aesthetic Chocolate meets Sunset Cheerful*
- Nuansa cokelat hangat sebagai fondasi visual → elegan, menenangkan
- Aksen oranye senja sebagai energi ceria → hidup, tidak membosankan
- Latar krem cerah → bersih, terang, kontras tinggi

**Mood:** Hangat · Bersih · Ceria · Modern · Premium

---

## 2. Palet Warna (Color Tokens)

### 2.1 CSS Custom Properties

```css
:root {
  /* === PRIMARY — Chocolate Aesthetic === */
  --color-primary:         #4A3728;
  --color-primary-light:   #8B5A2B;
  --color-primary-hover:   #5C4533;
  --color-primary-rgb:     74, 55, 40;

  /* === BACKGROUND — Krem Cerah === */
  --color-bg-main:         #FDFBF7;
  --color-bg-warm:         #FFFDD0;
  --color-bg-card:         #FFFFFF;
  --color-bg-section:      #FFF8F0;

  /* === ACCENT — Sunset Cheerful === */
  --color-accent:          #FF7F50;
  --color-accent-deep:     #E97451;
  --color-accent-hover:    #FF6B3D;
  --color-accent-light:    #FFE0D0;
  --color-accent-rgb:      255, 127, 80;

  /* === TEXT === */
  --color-text-primary:    #3E2723;
  --color-text-secondary:  #8D6E63;
  --color-text-muted:      #BCAAA4;
  --color-text-inverse:    #FFFFFF;

  /* === SEMANTIC === */
  --color-success:         #6B8E23;
  --color-success-light:   #E8F5E9;
  --color-danger:          #C0392B;
  --color-danger-light:    #FFEBEE;
  --color-warning:         #F39C12;
  --color-warning-light:   #FFF8E1;
  --color-info:            #2980B9;
  --color-info-light:      #E3F2FD;

  /* === BORDER === */
  --color-border:          #E0D5C8;
  --color-border-light:    #F0EAE0;

  /* === SHADOW === */
  --shadow-sm:   0 1px 3px rgba(74, 55, 40, 0.08);
  --shadow-md:   0 4px 12px rgba(74, 55, 40, 0.10);
  --shadow-lg:   0 8px 24px rgba(74, 55, 40, 0.12);
  --shadow-xl:   0 12px 36px rgba(74, 55, 40, 0.15);
  --shadow-glow: 0 0 20px rgba(255, 127, 80, 0.25);
}
```

### 2.2 Aturan Penggunaan Warna

| Token | Gunakan Untuk | Jangan Untuk |
|-------|--------------|--------------|
| `--color-primary` | Header, navbar, tombol CTA utama, footer | Background luas (terlalu gelap) |
| `--color-primary-light` | Judul section, aksen teks, link aktif | Teks body panjang |
| `--color-bg-main` | Background utama halaman | — |
| `--color-bg-card` | Card produk, modal, form container | — |
| `--color-accent` | Badge diskon, hover tombol, ikon cart, notif aktif | Background luas |
| `--color-accent-light` | Background badge, highlight ringan | Teks |
| `--color-success` | Status berhasil, stok tersedia | Dekorasi |
| `--color-danger` | Error, tombol hapus, stok habis | Dekorasi |

---

## 3. Tipografi

### 3.1 Font Stack

```css
/* Google Fonts Import */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap');

:root {
  --font-heading:  'Playfair Display', 'Georgia', serif;
  --font-body:     'Inter', 'Segoe UI', sans-serif;
}
```

### 3.2 Skala Tipografi

```css
:root {
  /* Font Sizes */
  --text-xs:    0.75rem;    /* 12px */
  --text-sm:    0.875rem;   /* 14px */
  --text-base:  1rem;       /* 16px */
  --text-lg:    1.125rem;   /* 18px */
  --text-xl:    1.25rem;    /* 20px */
  --text-2xl:   1.5rem;     /* 24px */
  --text-3xl:   1.875rem;   /* 30px */
  --text-4xl:   2.25rem;    /* 36px */
  --text-5xl:   3rem;       /* 48px */

  /* Font Weights */
  --font-light:     300;
  --font-regular:   400;
  --font-medium:    500;
  --font-semibold:  600;
  --font-bold:      700;

  /* Line Heights */
  --leading-tight:  1.25;
  --leading-normal: 1.5;
  --leading-relaxed:1.75;
}
```

### 3.3 Aturan Tipografi

| Elemen | Font | Size | Weight | Contoh |
|--------|------|------|--------|--------|
| H1 (Hero) | Heading | `--text-5xl` | Bold | Judul banner promo |
| H2 (Section) | Heading | `--text-3xl` | SemiBold | "Produk Terbaru" |
| H3 (Card Title) | Heading | `--text-xl` | SemiBold | Nama produk |
| Body | Body | `--text-base` | Regular | Deskripsi, paragraf |
| Small / Caption | Body | `--text-sm` | Regular | Kategori, metadata |
| Badge / Label | Body | `--text-xs` | SemiBold | "DISKON 15%" |
| Button | Body | `--text-sm` | SemiBold | "Tambah ke Keranjang" |
| Navbar Link | Body | `--text-base` | Medium | Menu navigasi |
| Price | Body | `--text-xl` | Bold | "Rp 45.000" |

---

## 4. Spacing & Layout

### 4.1 Spacing Scale

```css
:root {
  --space-1:  0.25rem;   /* 4px */
  --space-2:  0.5rem;    /* 8px */
  --space-3:  0.75rem;   /* 12px */
  --space-4:  1rem;      /* 16px */
  --space-5:  1.25rem;   /* 20px */
  --space-6:  1.5rem;    /* 24px */
  --space-8:  2rem;      /* 32px */
  --space-10: 2.5rem;    /* 40px */
  --space-12: 3rem;      /* 48px */
  --space-16: 4rem;      /* 64px */
  --space-20: 5rem;      /* 80px */
}
```

### 4.2 Container & Grid

```css
:root {
  --container-max:  1200px;
  --container-pad:  var(--space-4);  /* 16px mobile, 24px desktop */
  --grid-gap:       var(--space-6);
}

/* Product Grid: 4 kolom desktop, 2 tablet, 1 mobile */
/* Admin Table: full-width dengan horizontal scroll di mobile */
```

### 4.3 Breakpoints

```css
/* Mobile First */
/* sm */  @media (min-width: 576px)  { }
/* md */  @media (min-width: 768px)  { }
/* lg */  @media (min-width: 1024px) { }
/* xl */  @media (min-width: 1200px) { }
```

| Breakpoint | Lebar | Grid Produk | Navigasi |
|------------|-------|-------------|----------|
| Mobile | < 576px | 1 kolom | Hamburger menu |
| Small | 576-767px | 2 kolom | Hamburger menu |
| Tablet | 768-1023px | 3 kolom | Horizontal nav |
| Desktop | 1024-1199px | 4 kolom | Horizontal nav |
| Wide | ≥ 1200px | 4 kolom | Horizontal nav |

---

## 5. Komponen UI

### 5.1 Border Radius

```css
:root {
  --radius-sm:   6px;
  --radius-md:   10px;
  --radius-lg:   16px;
  --radius-xl:   24px;
  --radius-full: 9999px;
}
```

| Komponen | Radius |
|----------|--------|
| Button | `--radius-md` |
| Card Produk | `--radius-lg` |
| Input / Select | `--radius-md` |
| Badge / Tag | `--radius-full` |
| Modal | `--radius-lg` |
| Avatar | `--radius-full` |
| Image Produk | `--radius-md` (atas) |

### 5.2 Tombol (Buttons)

```css
/* Primary Button */
.btn-primary {
  background: var(--color-primary);
  color: var(--color-text-inverse);
  padding: var(--space-3) var(--space-6);
  border-radius: var(--radius-md);
  font-family: var(--font-body);
  font-weight: var(--font-semibold);
  font-size: var(--text-sm);
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
}
.btn-primary:hover {
  background: var(--color-accent);
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}

/* Accent Button */
.btn-accent {
  background: var(--color-accent);
  color: var(--color-text-inverse);
}
.btn-accent:hover {
  background: var(--color-accent-deep);
}

/* Outline Button */
.btn-outline {
  background: transparent;
  color: var(--color-primary);
  border: 2px solid var(--color-primary);
}
.btn-outline:hover {
  background: var(--color-primary);
  color: var(--color-text-inverse);
}

/* Danger Button */
.btn-danger {
  background: var(--color-danger);
  color: var(--color-text-inverse);
}

/* Disabled State */
.btn:disabled, .btn-disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none !important;
}
```

**Variasi Ukuran:**

| Ukuran | Padding | Font Size |
|--------|---------|-----------|
| Small | `8px 16px` | `--text-xs` |
| Default | `12px 24px` | `--text-sm` |
| Large | `16px 32px` | `--text-base` |

### 5.3 Card Produk

```css
.product-card {
  background: var(--color-bg-card);
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  transition: all 0.3s ease;
  border: 1px solid var(--color-border-light);
}
.product-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
}
.product-card .card-image {
  width: 100%;
  aspect-ratio: 1 / 1;
  object-fit: cover;
}
.product-card .card-body {
  padding: var(--space-4);
}
.product-card .card-category {
  font-size: var(--text-xs);
  color: var(--color-accent);
  font-weight: var(--font-semibold);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
.product-card .card-title {
  font-family: var(--font-heading);
  font-size: var(--text-lg);
  color: var(--color-text-primary);
  margin: var(--space-2) 0;
}
.product-card .card-price {
  font-size: var(--text-xl);
  font-weight: var(--font-bold);
  color: var(--color-primary);
}
```

### 5.4 Form Input

```css
.form-input {
  width: 100%;
  padding: var(--space-3) var(--space-4);
  border: 2px solid var(--color-border);
  border-radius: var(--radius-md);
  font-family: var(--font-body);
  font-size: var(--text-base);
  color: var(--color-text-primary);
  background: var(--color-bg-card);
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.form-input:focus {
  outline: none;
  border-color: var(--color-accent);
  box-shadow: 0 0 0 3px rgba(var(--color-accent-rgb), 0.15);
}
.form-input::placeholder {
  color: var(--color-text-muted);
}
.form-label {
  display: block;
  font-weight: var(--font-medium);
  color: var(--color-text-primary);
  margin-bottom: var(--space-2);
  font-size: var(--text-sm);
}
```

### 5.5 Badge & Tag

```css
.badge {
  display: inline-block;
  padding: var(--space-1) var(--space-3);
  border-radius: var(--radius-full);
  font-size: var(--text-xs);
  font-weight: var(--font-semibold);
}
.badge-discount {
  background: var(--color-accent-light);
  color: var(--color-accent-deep);
}
.badge-status-pending {
  background: var(--color-warning-light);
  color: var(--color-warning);
}
.badge-status-paid {
  background: var(--color-info-light);
  color: var(--color-info);
}
.badge-status-shipped {
  background: var(--color-accent-light);
  color: var(--color-accent-deep);
}
.badge-status-completed {
  background: var(--color-success-light);
  color: var(--color-success);
}
.badge-stock-available {
  background: var(--color-success-light);
  color: var(--color-success);
}
.badge-stock-empty {
  background: var(--color-danger-light);
  color: var(--color-danger);
}
```

### 5.6 Toast / Flash Message

```css
.toast {
  position: fixed;
  top: var(--space-6);
  right: var(--space-6);
  padding: var(--space-4) var(--space-6);
  border-radius: var(--radius-md);
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  box-shadow: var(--shadow-lg);
  z-index: 9999;
  animation: slideInRight 0.4s ease, fadeOut 0.4s ease 3.6s forwards;
}
.toast-success {
  background: var(--color-success);
  color: white;
}
.toast-error {
  background: var(--color-danger);
  color: white;
}
.toast-warning {
  background: var(--color-warning);
  color: white;
}
```

---

## 6. Navigasi & Header

### 6.1 Navbar Customer

```
┌──────────────────────────────────────────────────────────────────┐
│  [coffee] Warung Senja Sore    Beranda  Katalog  Tentang  Kontak │
│                                   [search]  [cart](3)  [user]   │
└──────────────────────────────────────────────────────────────────┘
```

> Keterangan ikon: `[coffee]` = lucide-coffee, `[search]` = lucide-search,
> `[cart]` = lucide-shopping-cart, `[user]` = lucide-user

**Aturan:**
- Background: `--color-primary` dengan `backdrop-filter: blur(10px)` saat scroll
- Logo + nama toko di kiri, menu di tengah/kanan
- Sticky navbar (fixed on scroll)
- Cart badge menggunakan `--color-accent` dengan counter
- Mobile: hamburger menu → slide-in sidebar dari kanan
- Active link: underline `--color-accent` dengan animasi

### 6.2 Sidebar Admin

```
┌────────────────────┐
│ [coffee] Admin Panel│
│────────────────────│
│ [bar-chart] Dashboard │
│ [folder] Kategori     │
│ [package] Produk      │
│ [clipboard] Pesanan   │
│ [settings] Pengaturan │
│────────────────────│
│ [log-out] Logout      │
└────────────────────┘
```

> Keterangan ikon: `lucide-bar-chart`, `lucide-folder`, `lucide-package`,
> `lucide-clipboard-list`, `lucide-settings`, `lucide-log-out`

**Aturan:**
- Sidebar kiri fixed, lebar `260px` desktop
- Background: `--color-primary` gelap
- Text & icon: `--color-text-inverse`
- Active item: highlight `--color-accent` dengan left-border accent
- Mobile: slide-in overlay dengan hamburger trigger
- Content area: background `--color-bg-section`

---

## 7. Layout Halaman

### 7.1 Beranda (Customer)

```
┌──────────────────────────────────────┐
│            NAVBAR (sticky)           │
├──────────────────────────────────────┤
│  [megaphone] Running Text / Announcement │
├──────────────────────────────────────┤
│                                      │
│         [image] HERO SECTION         │
│      Judul Banner (dari DB)          │
│      Subjudul Banner (dari DB)       │
│      [ Belanja Sekarang ]            │
│                                      │
├──────────────────────────────────────┤
│                                      │
│   [sparkles] Produk Terbaru          │
│   ┌────┐ ┌────┐ ┌────┐ ┌────┐      │
│   │Card│ │Card│ │Card│ │Card│      │
│   └────┘ └────┘ └────┘ └────┘      │
│                                      │
├──────────────────────────────────────┤
│                                      │
│   [flame] Produk Terpopuler          │
│   ┌────┐ ┌────┐ ┌────┐ ┌────┐      │
│   │Card│ │Card│ │Card│ │Card│      │
│   └────┘ └────┘ └────┘ └────┘      │
│                                      │
├──────────────────────────────────────┤
│            FOOTER                    │
│  Info Toko  |  Link  |  WhatsApp     │
└──────────────────────────────────────┘
```

### 7.2 Katalog Produk

```
┌──────────────────────────────────────┐
│            NAVBAR                    │
├──────────────────────────────────────┤
│  [search] Search Bar  Filter: [Semua]│
│                    Sort: [Terbaru ▼] │
├──────────────────────────────────────┤
│  ┌────┐ ┌────┐ ┌────┐ ┌────┐      │
│  │    │ │    │ │    │ │    │      │
│  └────┘ └────┘ └────┘ └────┘      │
│  ┌────┐ ┌────┐ ┌────┐ ┌────┐      │
│  │    │ │    │ │    │ │    │      │
│  └────┘ └────┘ └────┘ └────┘      │
├──────────────────────────────────────┤
│       « 1  2  3  4  5 »             │
└──────────────────────────────────────┘
```

### 7.3 Admin Dashboard

```
┌─────────┬────────────────────────────┐
│         │  Dashboard Overview        │
│ SIDEBAR │────────────────────────────│
│         │ ┌──────┐ ┌──────┐ ┌─────┐ │
│  Menu   │ │Produk│ │Order │ │Omzet│ │
│  Items  │ │ 120  │ │  15  │ │ 5jt │ │
│         │ └──────┘ └──────┘ └─────┘ │
│         │────────────────────────────│
│         │  Pesanan Terbaru (Tabel)   │
│         │  ...                       │
└─────────┴────────────────────────────┘
```

---

## 8. Animasi & Transisi

### 8.1 Keyframes

```css
/* Fade In */
@keyframes fadeIn {
  from { opacity: 0; }
  to   { opacity: 1; }
}

/* Slide Up */
@keyframes slideUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* Slide In Right (Toast) */
@keyframes slideInRight {
  from { opacity: 0; transform: translateX(100px); }
  to   { opacity: 1; transform: translateX(0); }
}

/* Fade Out */
@keyframes fadeOut {
  from { opacity: 1; }
  to   { opacity: 0; }
}

/* Pulse (Cart Badge) */
@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50%      { transform: scale(1.15); }
}

/* Marquee (Running Text) */
@keyframes marquee {
  0%   { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
```

### 8.2 Aturan Transisi

| Elemen | Efek | Durasi | Easing |
|--------|------|--------|--------|
| Button hover | translateY(-2px) + shadow | 0.3s | ease |
| Card hover | translateY(-4px) + shadow | 0.3s | ease |
| Nav link hover | Color + underline | 0.2s | ease |
| Input focus | Border color + glow | 0.3s | ease |
| Page load | Fade in | 0.4s | ease-out |
| Product card appear | Slide up stagger | 0.4s | ease-out |
| Modal open | Fade + scale(0.95→1) | 0.3s | ease |
| Toast appear | Slide in right | 0.4s | ease |
| Cart badge update | Pulse | 0.3s | ease |
| Running text | Marquee scroll | 15s | linear |

### 8.3 Prinsip Animasi
- **Subtle & purposeful** — animasi harus memperkuat UX, bukan mengganggu
- **Durasi pendek** — max 0.4s untuk interaksi, lebih lama untuk dekoratif
- **Gunakan `ease` / `ease-out`** — hindari `linear` kecuali untuk marquee
- **Respect `prefers-reduced-motion`:**

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

## 9. Ikon & Gambar

### 9.1 Library Ikon: Lucide Icons

**Sumber:** [https://lucide.dev](https://lucide.dev)  
**Metode:** CDN `<script>` tag atau copy SVG inline

```html
<!-- CDN Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>

<!-- Penggunaan di HTML -->
<i data-lucide="shopping-cart"></i>
<i data-lucide="search"></i>
<i data-lucide="user"></i>
```

**Aturan Ikon:**
- **WAJIB menggunakan Lucide Icons** — JANGAN gunakan emoji berwarna
- Ikon bersifat **monokrom** (satu warna), mengikuti `color` parent
- **Ukuran default:** 20px (navbar), 24px (section heading), 16px (inline/tabel)
- **Stroke width:** 2px (default Lucide)
- **Warna ikon:** `inherit` dari parent, atau `--color-accent` untuk aksen

```css
/* Aturan CSS ikon */
.lucide {
  width: 20px;
  height: 20px;
  stroke: currentColor;  /* inherit warna parent */
  fill: none;
}
.icon-sm  { width: 16px; height: 16px; }
.icon-md  { width: 20px; height: 20px; }
.icon-lg  { width: 24px; height: 24px; }
.icon-xl  { width: 32px; height: 32px; }
```

**Mapping Ikon yang Digunakan:**

| Fungsi | Nama Lucide | Penggunaan |
|--------|-------------|------------|
| Logo toko | `coffee` | Navbar, sidebar admin |
| Pencarian | `search` | Search bar |
| Keranjang | `shopping-cart` | Navbar, tombol cart |
| User / Profil | `user` | Navbar, halaman profil |
| Dashboard | `bar-chart-2` | Sidebar admin |
| Kategori | `folder` | Sidebar admin |
| Produk | `package` | Sidebar admin |
| Pesanan | `clipboard-list` | Sidebar admin |
| Pengaturan | `settings` | Sidebar admin |
| Logout | `log-out` | Sidebar admin |
| Tambah | `plus` | Tombol tambah |
| Edit | `pencil` | Tombol edit |
| Hapus | `trash-2` | Tombol hapus |
| WhatsApp | `message-circle` | Link WA checkout |
| Alamat | `map-pin` | Footer, kontak |
| Telepon | `phone` | Kontak |
| Pengumuman | `megaphone` | Running text |
| Gambar | `image` | Hero section |
| Stok tersedia | `check-circle` | Badge stok |
| Stok habis | `x-circle` | Badge stok |
| Toko buka | `circle` (filled) | Status indikator |
| Toko tutup | `circle` (filled) | Status indikator |

### 9.2 Gambar Produk
- **Aspect ratio:** `1:1` (square) di card, bebas di detail
- **Object-fit:** `cover` untuk konsistensi
- **Placeholder:** background `--color-bg-section` dengan ikon produk
- **Lazy loading:** `loading="lazy"` pada semua `<img>`
- **Format upload:** JPG / PNG / WebP, max 2MB

### 9.3 Hero Banner
- **Aspect ratio:** `16:9` desktop, `4:3` mobile
- **Overlay:** gradient `rgba(74,55,40, 0.5)` agar teks terbaca
- **Teks:** warna putih dengan text-shadow

---

## 10. State & Feedback Visual

### 10.1 Status Toko

| Status | Visual |
|--------|--------|
| **Buka** | Badge hijau dengan `lucide-circle` (filled hijau via CSS) + teks "Toko Buka", checkout aktif |
| **Tutup** | Badge merah dengan `lucide-circle` (filled merah via CSS) + teks "Toko Tutup", tombol checkout disabled + opacity 0.5, overlay teks "Toko Sedang Tutup" |

```css
/* Status indicator dot — bukan emoji, pakai CSS */
.status-dot {
  display: inline-block;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  margin-right: var(--space-2);
}
.status-dot-open   { background: var(--color-success); }
.status-dot-closed { background: var(--color-danger); }
```

### 10.2 Status Stok

| Kondisi | Visual |
|---------|--------|
| Tersedia (> 5) | Badge hijau "Tersedia" |
| Hampir habis (1-5) | Badge oranye "Sisa X" |
| Habis (0) | Badge merah "Habis", tombol cart disabled |

### 10.3 Status Pesanan

| Status | Warna Badge |
|--------|-------------|
| `pending` | Kuning/Warning |
| `paid` | Biru/Info |
| `shipped` | Oranye/Accent |
| `completed` | Hijau/Success |

### 10.4 Form Validation

| State | Visual |
|-------|--------|
| Default | Border `--color-border` |
| Focus | Border `--color-accent` + glow |
| Valid | Border `--color-success` + ✓ |
| Error | Border `--color-danger` + pesan error merah di bawah |

---

## 11. Konvensi Penamaan CSS

### 11.1 Naming Convention
Gunakan **BEM-like** yang disederhanakan:

```css
/* Block */
.product-card { }
.nav-bar { }
.hero-section { }

/* Element (gunakan __ atau langsung child) */
.product-card .card-image { }
.product-card .card-title { }
.product-card .card-price { }

/* Modifier */
.btn-primary { }
.btn-accent { }
.btn-danger { }
.badge-status-pending { }
```

### 11.2 Urutan Properti CSS
```css
.element {
  /* 1. Positioning */
  position, top, right, z-index

  /* 2. Display & Box Model */
  display, flex, grid, width, height, margin, padding

  /* 3. Typography */
  font-family, font-size, font-weight, color, text-align

  /* 4. Visual */
  background, border, border-radius, box-shadow, opacity

  /* 5. Animation */
  transition, animation, transform
}
```

---

## 12. Checklist Implementasi Desain

- [ ] CSS custom properties (variabel) terdefinisi di `:root`
- [ ] Google Fonts (Playfair Display + Inter) ter-import
- [ ] Responsive breakpoints (mobile, tablet, desktop)
- [ ] Navbar sticky dengan hamburger menu mobile
- [ ] Hero section dengan overlay gradient
- [ ] Card produk dengan hover animation
- [ ] Form inputs dengan focus state
- [ ] Button variants (primary, accent, outline, danger, disabled)
- [ ] Badge/tag untuk status & kategori
- [ ] Toast notification system
- [ ] Pagination styling
- [ ] Admin sidebar layout
- [ ] Status toko (buka/tutup) visual
- [ ] `prefers-reduced-motion` media query
- [ ] Lazy loading gambar

---

> **Dokumen ini wajib diikuti saat mengimplementasikan UI/UX Warung Senja Sore.**
> **Semua komponen harus menggunakan CSS custom properties, bukan hardcode warna/ukuran.**
