<?php
/**
 * API: Panggil Ulang (Recall) nomor yang sedang dilayani
 * Mengembalikan data nomor yang saat ini sedang dilayani
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!sudah_login()) {
    api_error('Sesi login telah berakhir. Silakan login kembali.', 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    api_error('Method request tidak diizinkan.', 405);
}

require_csrf();

$hari_ini = tanggal_hari_ini();

try {
    $stmt = $pdo->prepare("
        SELECT nomor_antrian, nama_peserta 
        FROM antrian 
        WHERE status = 'dilayani' AND tanggal = ? 
        LIMIT 1
    ");
    $stmt->execute([$hari_ini]);
    $current = $stmt->fetch();

    if ($current) {
        api_success([
            'nomor' => str_pad($current['nomor_antrian'], 3, '0', STR_PAD_LEFT),
            'nomor_int' => (int)$current['nomor_antrian'],
            'nama_peserta' => $current['nama_peserta'] ? sanitize_text($current['nama_peserta']) : null
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Tidak ada nomor yang sedang dilayani saat ini'
        ]);
        exit;
    }
} catch (Throwable $e) {
    error_log("Error in panggil_ulang: " . $e->getMessage());
    api_error('Gagal memanggil ulang antrean.', 500);
}

