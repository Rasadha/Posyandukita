<?php
/**
 * API: Daftar Antrean Reaktivasi
 * Mengembalikan daftar antrean hari ini yang berstatus "selesai" atau "dilewati"
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!sudah_login()) {
    api_error('Sesi login telah berakhir.', 401);
}

$hari_ini = tanggal_hari_ini();

try {
    $stmt = $pdo->prepare("
        SELECT id, nomor_antrian, nama_peserta, status, waktu_selesai 
        FROM antrian 
        WHERE tanggal = ? AND status IN ('selesai', 'dilewati') 
        ORDER BY waktu_selesai DESC, id DESC
    ");
    $stmt->execute([$hari_ini]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $data = array_map(function($item) {
        $waktu = '-';
        if (!empty($item['waktu_selesai'])) {
            $ts = strtotime($item['waktu_selesai']);
            if ($ts !== false) {
                $waktu = date('H:i', $ts) . ' WIB';
            }
        }
        return [
            'id' => (int)$item['id'],
            'nomor' => str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT),
            'nomor_int' => (int)$item['nomor_antrian'],
            'nama_peserta' => $item['nama_peserta'] ? sanitize_text($item['nama_peserta']) : '',
            'status' => $item['status'],
            'status_label' => $item['status'] === 'selesai' ? 'Selesai' : 'Dilewati',
            'waktu_selesai' => $waktu
        ];
    }, $items);

    echo json_encode([
        'success' => true,
        'total' => count($data),
        'data' => $data
    ]);
} catch (Throwable $e) {
    error_log("Error in daftar_reaktivasi: " . $e->getMessage());
    api_error('Gagal memuat daftar reaktivasi.', 500);
}
