<?php
/**
 * API: Panggil Nomor Berikutnya
 * - Set nomor saat ini → status "selesai"
 * - Ambil nomor menunggu terlama → set status "dilayani"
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
    $pdo->beginTransaction();

    // 1. Ambil nomor menunggu terlama (prioritaskan is_prioritas = 1)
    $stmt = $pdo->prepare("
        SELECT id, nomor_antrian, nama_peserta, is_prioritas 
        FROM antrian 
        WHERE status = 'menunggu' AND tanggal = ? 
        ORDER BY is_prioritas DESC, waktu_daftar ASC 
        LIMIT 1
    ");
    $stmt->execute([$hari_ini]);
    $next = $stmt->fetch();

    if ($next) {
        $waktu_sekarang = date('Y-m-d H:i:s');

        // 2. Set nomor yang sedang dilayani sebelumnya → selesai
        $stmt = $pdo->prepare("
            UPDATE antrian 
            SET status = 'selesai', waktu_selesai = ? 
            WHERE status = 'dilayani' AND tanggal = ?
        ");
        $stmt->execute([$waktu_sekarang, $hari_ini]);

        // 3. Set nomor berikutnya → dilayani
        $stmt = $pdo->prepare("
            UPDATE antrian 
            SET status = 'dilayani', waktu_panggil = ? 
            WHERE id = ?
        ");
        $stmt->execute([$waktu_sekarang, $next['id']]);

        $pdo->commit();

        // Hitung sisa antrean
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as sisa 
            FROM antrian 
            WHERE status = 'menunggu' AND tanggal = ?
        ");
        $stmt->execute([$hari_ini]);
        $sisa = $stmt->fetch()['sisa'];

        api_success([
            'nomor' => str_pad($next['nomor_antrian'], 3, '0', STR_PAD_LEFT),
            'nomor_int' => (int)$next['nomor_antrian'],
            'nama_peserta' => $next['nama_peserta'] ? sanitize_text($next['nama_peserta']) : null,
            'sisa_antrian' => (int)$sisa
        ]);
    } else {
        $pdo->commit();
        echo json_encode([
            'success' => false,
            'message' => 'Tidak ada nomor antrean berikutnya yang menunggu'
        ]);
        exit;
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Error in panggil_berikutnya: " . $e->getMessage());
    api_error('Gagal memproses panggilan nomor berikutnya.', 500);
}

