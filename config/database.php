<?php
/**
 * Koneksi Database - Posyandu Kita
 * Menggunakan PDO dengan Prepared Statements & Real Prepares
 */

require_once __DIR__ . '/security.php';

// Muat file .env jika tersedia
$env_file = __DIR__ . '/../.env';
if (file_exists($env_file)) {
    $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if (!array_key_exists($key, $_ENV)) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
            }
        }
    }
}

// Konfigurasi Database (Membaca dari Environment Variables Render / .env)
define('DB_DRIVER', trim((string)(getenv('DB_DRIVER') ?: ($_ENV['DB_DRIVER'] ?? 'mysql'))));
define('DB_HOST',   trim((string)(getenv('DB_HOST')   ?: ($_ENV['DB_HOST']   ?? 'localhost'))));
define('DB_PORT',   trim((string)(getenv('DB_PORT')   ?: ($_ENV['DB_PORT']   ?? '3306'))));
define('DB_NAME',   trim((string)(getenv('DB_NAME')   ?: ($_ENV['DB_NAME']   ?? 'posyandu_kita'))));
define('DB_USER',   trim((string)(getenv('DB_USER')   ?: ($_ENV['DB_USER']   ?? 'root'))));
define('DB_PASS',   getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($_ENV['DB_PASS'] ?? ''));
define('DB_SSLMODE',trim((string)(getenv('DB_SSLMODE')?: ($_ENV['DB_SSLMODE']?? 'disable'))));

// Pastikan timezone PHP selalu Waktu Indonesia Barat (WIB / GMT+7)
date_default_timezone_set('Asia/Jakarta');

try {
    if (DB_DRIVER === 'pgsql') {
        // Cek apakah ekstensi pdo_pgsql aktif
        if (!extension_loaded('pdo_pgsql')) {
            throw new Exception("Ekstensi PHP 'pdo_pgsql' belum diaktifkan. Silakan aktifkan 'extension=pdo_pgsql' di php.ini XAMPP Anda.");
        }

        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";sslmode=" . DB_SSLMODE;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET timezone = 'Asia/Jakarta'");
    } else {
        // Fallback ke MySQL
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone = '+07:00'");
    }
} catch (Throwable $e) {
    error_log("Database connection error: " . $e->getMessage());
    $is_api = isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '/api/') !== false;
    if ($is_api) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Koneksi database gagal. Silakan periksa konfigurasi server.']);
        exit;
    }
    http_response_code(500);
    die("<h3>Koneksi Database Gagal</h3><p>Tidak dapat terhubung ke server database. Periksa kembali konfigurasi di file <code>.env</code> atau Environment Variables pada layanan hosting Anda.</p>");
}

/**
 * Helper: Ambil tanggal hari ini (format Y-m-d)
 */
function tanggal_hari_ini()
{
    return date('Y-m-d');
}

/**
 * Helper: Ambil pengaturan dari tabel pengaturan
 */
function get_pengaturan($pdo, $kunci, $default = '')
{
    try {
        $stmt = $pdo->prepare("SELECT nilai FROM pengaturan WHERE kunci = ?");
        $stmt->execute([$kunci]);
        $row = $stmt->fetch();
        return $row ? $row['nilai'] : $default;
    } catch (PDOException $e) {
        error_log("Error get_pengaturan: " . $e->getMessage());
        return $default;
    }
}

