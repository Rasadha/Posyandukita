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

if (!$nomor || $nomor < 1 || $nomor > 50) {
    api_error('Nomor antrean tidak valid (harus berupa angka 1 - 50).', 400);
}

$hari_ini = tanggal_hari_ini();

try {
    // Cek apakah nomor sudah ada dalam antrean hari ini
    $stmt = $pdo->prepare("
        SELECT id, nomor_antrian, status, nama_peserta FROM antrian 
        WHERE nomor_antrian = ? AND tanggal = ?
    ");
    $stmt->execute([$nomor, $hari_ini]);
    $existing = $stmt->fetch();

    if ($existing) {
        $nomorFormatted = str_pad($nomor, 3, '0', STR_PAD_LEFT);
        if (in_array($existing['status'], ['menunggu', 'dilayani'])) {
            echo json_encode([
                'success' => false, 
                'nomor' => $nomorFormatted,
                'status_antrian' => $existing['status'],
                'message' => 'Nomor ' . $nomorFormatted . ' sedang aktif dalam antrean saat ini.'
            ]);
            exit;
        }

        // Status selesai atau dilewati: Nomor sudah berada di daftar Reaktivasi
        echo json_encode([
            'success' => false,
            'is_reaktivasi' => true,
            'id_antrian' => (int)$existing['id'],
            'nomor' => $nomorFormatted,
            'status_antrian' => $existing['status'],
            'message' => 'Nomor ' . $nomorFormatted . ' sudah selesai/dilewati hari ini dan berada di menu Reaktivasi. Tidak dapat diterbitkan ulang kecuali saat reset antrean harian.'
        ]);
        exit;
    }

    // Insert nomor baru dengan waktu real-time (WIB)
    $waktu_sekarang = date('Y-m-d H:i:s');
    if ($langsung_selesai) {
        // Langsung selesai — tidak masuk antrian aktif, tidak bersuara
        $stmt = $pdo->prepare("
            INSERT INTO antrian (nomor_antrian, nama_peserta, is_prioritas, status, waktu_daftar, waktu_selesai, tanggal) 
            VALUES (?, ?, ?, 'selesai', ?, ?, ?)
        ");
        $stmt->execute([$nomor, $nama, $is_prioritas, $waktu_sekarang, $waktu_sekarang, $hari_ini]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO antrian (nomor_antrian, nama_peserta, is_prioritas, status, waktu_daftar, tanggal) 
            VALUES (?, ?, ?, 'menunggu', ?, ?)
        ");
        $stmt->execute([$nomor, $nama, $is_prioritas, $waktu_sekarang, $hari_ini]);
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

