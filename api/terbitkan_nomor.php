<?php
/**
 * API: Terbitkan Nomor Antrean Baru
 * Insert nomor baru ke tabel antrian dengan status "menunggu"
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

$nomor = filter_var($_POST['nomor'] ?? 0, FILTER_VALIDATE_INT);
$nama_raw = $_POST['nama'] ?? '';
$nama = !empty($nama_raw) ? sanitize_text($nama_raw, 100) : null;
$is_prioritas = (!empty($_POST['is_prioritas']) && ($_POST['is_prioritas'] === '1' || $_POST['is_prioritas'] === 1 || $_POST['is_prioritas'] === 'true')) ? 1 : 0;
$langsung_selesai = (!empty($_POST['langsung_selesai']) && ($_POST['langsung_selesai'] === '1' || $_POST['langsung_selesai'] === 1 || $_POST['langsung_selesai'] === 'true')) ? true : false;

if (!$nomor || $nomor < 1 || $nomor > 999) {
    api_error('Nomor antrean tidak valid (harus berupa angka 1 - 999).', 400);
}

$hari_ini = tanggal_hari_ini();

try {
    // Cek apakah nomor sudah aktif (menunggu/dilayani) hari ini
    $stmt = $pdo->prepare("
        SELECT id, status FROM antrian 
        WHERE nomor_antrian = ? AND tanggal = ?
    ");
    $stmt->execute([$nomor, $hari_ini]);
    $existing = $stmt->fetch();

    if ($existing) {
        if (in_array($existing['status'], ['menunggu', 'dilayani'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'Nomor ' . $nomor . ' sedang aktif dalam antrean hari ini.'
            ]);
            exit;
        }
        // Nomor ada tapi statusnya selesai/dilewati — hapus dulu supaya bisa dipakai ulang
        $stmt = $pdo->prepare("DELETE FROM antrian WHERE id = ?");
        $stmt->execute([$existing['id']]);
    }

    // Insert nomor baru
    if ($langsung_selesai) {
        // Langsung selesai — tidak masuk antrian aktif, tidak bersuara
        $stmt = $pdo->prepare("
            INSERT INTO antrian (nomor_antrian, nama_peserta, is_prioritas, status, waktu_selesai, tanggal) 
            VALUES (?, ?, ?, 'selesai', NOW(), ?)
        ");
        $stmt->execute([$nomor, $nama, $is_prioritas, $hari_ini]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO antrian (nomor_antrian, nama_peserta, is_prioritas, status, tanggal) 
            VALUES (?, ?, ?, 'menunggu', ?)
        ");
        $stmt->execute([$nomor, $nama, $is_prioritas, $hari_ini]);
    }

    // Hitung total antrean menunggu
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total FROM antrian 
        WHERE status = 'menunggu' AND tanggal = ?
    ");
    $stmt->execute([$hari_ini]);
    $total = $stmt->fetch()['total'];

    api_success([
        'message' => 'Nomor ' . str_pad($nomor, 3, '0', STR_PAD_LEFT) . ' berhasil diterbitkan' . ($langsung_selesai ? ' (langsung selesai)' : ''),
        'nomor' => str_pad($nomor, 3, '0', STR_PAD_LEFT),
        'total_menunggu' => (int)$total,
        'langsung_selesai' => $langsung_selesai
    ]);
} catch (Throwable $e) {
    error_log("Error in terbitkan_nomor: " . $e->getMessage());
    api_error('Gagal menerbitkan nomor antrean.', 500);
}

