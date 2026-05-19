-- ============================================
-- Database: warung_senja
-- Warung Senja Sore E-Commerce System
-- ============================================

CREATE DATABASE IF NOT EXISTS `warung_senja` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `warung_senja`;

-- ============================================
-- Tabel: users
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `whatsapp` VARCHAR(20) DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Tabel: categories
-- ============================================
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_name` VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

-- ============================================
-- Tabel: products
-- ============================================
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT NOT NULL,
    `product_name` VARCHAR(150) NOT NULL,
    `price` INT NOT NULL,
    `stock` INT NOT NULL DEFAULT 0,
    `description` TEXT DEFAULT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel: orders
-- ============================================
CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `total_price` INT NOT NULL,
    `shipping_cost` INT NOT NULL DEFAULT 0,
    `shipping_courier` VARCHAR(50) DEFAULT NULL,
    `shipping_address` TEXT NOT NULL,
    `whatsapp` VARCHAR(20) NOT NULL,
    `status` ENUM('pending', 'paid', 'shipped', 'completed') NOT NULL DEFAULT 'pending',
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel: order_items
-- ============================================
CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `quantity` INT NOT NULL,
    `price` INT NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Tabel: settings
-- ============================================
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(50) NOT NULL UNIQUE,
    `setting_value` TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- ============================================
-- Tabel: wishlist
-- ============================================
CREATE TABLE IF NOT EXISTS `wishlist` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `user_product` (`user_id`, `product_id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- ============================================

-- Admin default (password: admin123)
INSERT INTO `users` (`name`, `email`, `whatsapp`, `password`, `role`) VALUES
('Admin Warung', 'admin@warungsenja.com', '628123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Kategori awal
INSERT INTO `categories` (`category_name`) VALUES
('Kopi'),
('Cokelat'),
('Kue & Pastry'),
('Minuman'),
('Snack');

-- Settings awal
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('shop_name', 'Warung Senja Sore'),
('shop_description', 'Toko oleh-oleh khas dengan varian cokelat estetik dan kopi pilihan terbaik.'),
('shop_address', 'Jl. Senja No. 12, Kota Indah'),
('whatsapp_num', '628123456789'),
('banner_title', 'Seduhan Hangat di Kala Senja'),
('banner_subtitle', 'Nikmati varian cokelat estetik terbaik kami dengan diskon 15%!'),
('banner_image', 'hero-senja.jpg'),
('shop_status', 'open'),
('announcement', 'Selamat datang di Warung Senja Sore! Free ongkir untuk pembelian di atas Rp100.000'),
('about_text', 'Berawal dari kecintaan kami pada ketenangan sore hari, Warung Senja Sore didirikan untuk menjadi teman setia di kala senja.'),
('operational_hours', 'Senin - Jumat: 10:00 - 20:00\nSabtu - Minggu: 13:00 - 22:00'),
('shop_logo', ''),
('payment_bank', ''),
('payment_dana', ''),
('payment_gopay', '');

-- Produk contoh
INSERT INTO `products` (`category_id`, `product_name`, `price`, `stock`, `description`, `image`) VALUES
(1, 'Kopi Senja Robusta', 25000, 50, 'Kopi robusta pilihan dari dataran tinggi, disangrai medium untuk cita rasa yang bold dan earthy.', NULL),
(1, 'Kopi Arabika Gayo', 35000, 30, 'Arabika single origin dari Gayo, Aceh. Aroma floral dengan aftertaste manis.', NULL),
(2, 'Cokelat Bar Dark 70%', 45000, 40, 'Dark chocolate premium dengan kandungan kakao 70%. Rasa pahit manis yang sempurna.', NULL),
(2, 'Cokelat Susu Almond', 38000, 35, 'Cokelat susu lembut dengan taburan almond panggang yang renyah.', NULL),
(2, 'Truffle Cokelat Isi 6', 55000, 20, 'Set 6 truffle cokelat handmade dengan berbagai filling: hazelnut, caramel, dan matcha.', NULL),
(3, 'Brownies Panggang', 32000, 25, 'Brownies cokelat panggang yang fudgy dan rich, dipanggang sempurna setiap hari.', NULL),
(3, 'Cookies Double Choc', 28000, 45, 'Soft cookies dengan double chocolate chips. Satu toples berisi 10 keping.', NULL),
(4, 'Cokelat Panas Spesial', 18000, 100, 'Minuman cokelat panas khas Warung Senja, disajikan dengan whipped cream.', NULL),
(4, 'Es Kopi Susu Senja', 22000, 80, 'Espresso shot dengan susu segar dan gula aren. Segar untuk menemani sore hari.', NULL),
(5, 'Granola Bar Cokelat', 15000, 60, 'Snack bar sehat dengan oat, madu, dan chip cokelat. Cocok untuk camilan on-the-go.', NULL),
(5, 'Kacang Mete Cokelat', 42000, 30, 'Kacang mete premium dibalut cokelat susu. Kemasan 200gr.', NULL),
(5, 'Biscotti Almond', 26000, 35, 'Biscotti renyah khas Italia dengan almond panggang. Cocok dicelup kopi.', NULL);
