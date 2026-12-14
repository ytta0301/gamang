<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$requestHost = strtolower((string) parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST));
$requestAddress = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocalHost = in_array($requestHost, ['localhost', '127.0.0.1', '::1'], true)
    && in_array($requestAddress, ['127.0.0.1', '::1'], true);

$dbHost = getenv('DB_HOST') ?: ($isLocalHost ? 'localhost' : '');
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: ($isLocalHost ? 'website_asanagi' : '');
$dbUser = getenv('DB_USERNAME') ?: getenv('DB_USER') ?: ($isLocalHost ? 'root' : '');
$dbPassword = getenv('DB_PASSWORD');
$dbPassword = $dbPassword === false ? '' : $dbPassword;

$requiredSettings = [
    'DB_HOST' => $dbHost,
    'DB_NAME' => $dbName,
    'DB_USERNAME/DB_USER' => $dbUser,
];
if (!$isLocalHost) {
    $requiredSettings['DB_PASSWORD'] = $dbPassword;
}

$missingSettings = array_keys(array_filter(
    $requiredSettings,
    static fn (string $value): bool => $value === ''
));
if ($missingSettings !== []) {
    error_log('Database configuration is incomplete. Missing: ' . implode(', ', $missingSettings));
    http_response_code(500);
    exit('Konfigurasi database online belum lengkap. Periksa Secrets DB_* di hosting.');
}

try {
    $koneksi = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbPort, $dbName),
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan MySQL.');
}