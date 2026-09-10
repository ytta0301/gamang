<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ==========================
// KONFIGURASI DATABASE MYSQL
// ==========================
$dbHost     = 'localhost';          // ganti kalau host MySQL berbeda
$dbName     = 'website_asanagi';    // nama database
$dbUser     = 'root';               // user MySQL
$dbPassword = '';                   // password MySQL (kosongkan kalau tidak ada)
$dbPort     = '3306';               // port default MySQL

try {
    $koneksi = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Koneksi database gagal: ' . $exception->getMessage());
}