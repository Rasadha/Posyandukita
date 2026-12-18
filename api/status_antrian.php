<?php
/**
 * API: Status Antrean
 * Mengembalikan data lengkap antrean untuk layar publik dan dashboard
 * Endpoint ini TIDAK memerlukan login (untuk layar publik)
 */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

$hari_ini = tanggal_hari_ini();

try {
    // 1. Nomor yang sedang dilayani
    $stmt = $pdo->prepare("
        SELECT nomor_antrian, nama_peserta, waktu_panggil 
        FROM antrian 
        WHERE status = 'dilayani' AND tanggal = ? 
        ORDER BY waktu_panggil DESC 
        LIMIT 1
    ");
    $stmt->execute([$hari_ini]);
    $sedang_dilayani = $stmt->fetch();

    // 2. Daftar menunggu (prioritaskan urgent is_prioritas = 1 lebih dulu)
    $stmt = $pdo->prepare("
        SELECT id, nomor_antrian, nama_peserta, is_prioritas, waktu_daftar 
        FROM antrian 
        WHERE status = 'menunggu' AND tanggal = ? 
        ORDER BY is_prioritas DESC, waktu_daftar ASC
    ");
    $stmt->execute([$hari_ini]);
    $daftar_menunggu = $stmt->fetchAll();

    // 3. Panggilan sebelumnya (2 terakhir yang selesai)
    $stmt = $pdo->prepare("
        SELECT nomor_antrian, nama_peserta, waktu_selesai 
        FROM antrian 
        WHERE status = 'selesai' AND tanggal = ? 
        ORDER BY waktu_selesai DESC 
        LIMIT 2
    ");
    $stmt->execute([$hari_ini]);
    $sebelumnya = $stmt->fetchAll();

    // 4. Statistik (hemat round-trip ke database cloud)
    $sisa_menunggu = count($daftar_menunggu);
    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END), 0) as total_selesai,
            COUNT(*) as total_hari_ini 
        FROM antrian 
        WHERE tanggal = ?
    ");
    $stmt->execute([$hari_ini]);
    $stats = $stmt->fetch();
    $total_selesai = (int)($stats['total_selesai'] ?? 0);
    $total_hari_ini = (int)($stats['total_hari_ini'] ?? 0);

    // Estimasi waktu tunggu
    $estimasi_per_orang = intval(get_pengaturan($pdo, 'estimasi_waktu_per_orang', '3'));
    $estimasi_total = $sisa_menunggu * $estimasi_per_orang;

    // Format data aman
    $result = [
        'success' => true,
        'sedang_dilayani' => $sedang_dilayani ? [
            'nomor' => str_pad($sedang_dilayani['nomor_antrian'], 3, '0', STR_PAD_LEFT),
            'nomor_int' => (int)$sedang_dilayani['nomor_antrian'],
            'nama_peserta' => $sedang_dilayani['nama_peserta'] ? sanitize_text($sedang_dilayani['nama_peserta']) : null,
            'waktu_panggil' => $sedang_dilayani['waktu_panggil']
        ] : null,
        'daftar_menunggu' => array_map(function($item) {
            $jam = '-';
            if (!empty($item['waktu_daftar'])) {
                $ts = strtotime($item['waktu_daftar']);
                if ($ts !== false) {
                    $jam = date('H:i', $ts);
                }
            }
            return [
                'id' => (int)$item['id'],
                'nomor' => str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT),
                'nomor_int' => (int)$item['nomor_antrian'],
                'nama_peserta' => $item['nama_peserta'] ? sanitize_text($item['nama_peserta']) : null,
                'is_prioritas' => intval($item['is_prioritas'] ?? 0),
                'waktu_daftar' => $item['waktu_daftar'],
                'jam_daftar' => $jam
            ];
        }, $daftar_menunggu),
        'sebelumnya' => array_map(function($item) {
            return [
                'nomor' => str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT),
                'nama_peserta' => $item['nama_peserta'] ? sanitize_text($item['nama_peserta']) : null
            ];
        }, $sebelumnya),
        'statistik' => [
            'sisa_menunggu' => $sisa_menunggu,
            'total_selesai' => $total_selesai,
            'total_hari_ini' => $total_hari_ini,
            'estimasi_tunggu_menit' => $estimasi_total
        ]
    ];

    echo json_encode($result);

} catch (Throwable $e) {
    error_log("Error in status_antrian: " . $e->getMessage());
    api_error('Gagal memuat status antrean.', 500);
}

