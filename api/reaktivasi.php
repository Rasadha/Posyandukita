<?php
/**
 * API: Reaktivasi Nomor Antrean
 * Mengembalikan nomor dari status "selesai"/"dilewati" → "menunggu"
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

$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    api_error('ID antrean tidak valid.', 400);
}

$hari_ini = tanggal_hari_ini();

try {
    // Cek apakah nomor ada dan berstatus selesai/dilewati
    $stmt = $pdo->prepare("
        SELECT id, nomor_antrian, nama_peserta 
        FROM antrian 
        WHERE id = ? AND tanggal = ? AND status IN ('selesai', 'dilewati')
    ");
    $stmt->execute([$id, $hari_ini]);
    $antrian = $stmt->fetch();

    if (!$antrian) {
        echo json_encode([
            'success' => false, 
            'message' => 'Nomor antrean tidak ditemukan atau tidak bisa direaktivasi.'
        ]);
        exit;
    }

    // Update status ke menunggu
    $waktu_sekarang = date('Y-m-d H:i:s');
    $stmt = $pdo->prepare("
        UPDATE antrian 
        SET status = 'menunggu', waktu_panggil = NULL, waktu_selesai = NULL, waktu_daftar = ?
        WHERE id = ?
    ");
    $stmt->execute([$waktu_sekarang, $id]);

    api_success([
        'message' => 'Nomor ' . str_pad($antrian['nomor_antrian'], 3, '0', STR_PAD_LEFT) . ' berhasil direaktivasi',
        'nomor' => str_pad($antrian['nomor_antrian'], 3, '0', STR_PAD_LEFT)
    ]);
} catch (Throwable $e) {
    error_log("Error in reaktivasi: " . $e->getMessage());
    api_error('Gagal mereaktivasi nomor antrean.', 500);
}

