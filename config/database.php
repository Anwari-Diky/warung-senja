<?php
/**
 * Database Connection - Warung Senja Sore
 * Koneksi PDO MySQL dengan error handling
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'warung_senja');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Base URL untuk path absolut
define('BASE_URL', '/warung-senja');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    // Tampilkan pesan error yang aman (jangan tampilkan detail di production)
    die("Koneksi database gagal. Silakan coba lagi nanti.");
}

// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
