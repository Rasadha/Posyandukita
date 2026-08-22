<?php
/**
 * API: Reset Antrean
 * Menghapus semua data antrean hari ini (untuk mulai sesi/hari baru)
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
    // Hapus data antrean hari ini
    $stmt = $pdo->prepare("DELETE FROM antrian WHERE tanggal = ?");
    $stmt->execute([$hari_ini]);
    $jumlah = $stmt->rowCount();

    api_success([
        'message' => "Antrean berhasil di-reset ({$jumlah} data dibersihkan).",
        'jumlah_dihapus' => $jumlah
    ]);
} catch (Throwable $e) {
    error_log("Error in reset_antrian: " . $e->getMessage());
    api_error('Gagal mereset antrean.', 500);
}

