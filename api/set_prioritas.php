<?php
/**
 * API: Set / Toggle Prioritas Antrean
 * Mengubah status prioritas antrean sehingga langsung naik ke antrean paling depan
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
    // Ambil data antrean
    $stmt = $pdo->prepare("SELECT id, nomor_antrian, nama_peserta, is_prioritas, status FROM antrian WHERE id = ? AND tanggal = ?");
    $stmt->execute([$id, $hari_ini]);
    $item = $stmt->fetch();

    if (!$item) {
        api_error('Data antrean tidak ditemukan.', 404);
    }

    if ($item['status'] !== 'menunggu') {
        api_error('Hanya antrean dengan status menunggu yang dapat diatur prioritas.', 400);
    }

    // Toggle prioritas (atau set sesuai param jika dikirim)
    $new_priority = isset($_POST['is_prioritas']) ? (intval($_POST['is_prioritas']) ? 1 : 0) : ($item['is_prioritas'] ? 0 : 1);

    $stmt = $pdo->prepare("UPDATE antrian SET is_prioritas = ? WHERE id = ?");
    $stmt->execute([$new_priority, $id]);

    $nomor_formatted = str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT);
    $msg = $new_priority 
        ? "Nomor {$nomor_formatted} berhasil dijadikan PRIORITAS URGENT (naik duluan) ⚡" 
        : "Prioritas nomor {$nomor_formatted} telah dinonaktifkan.";

    api_success([
        'message' => $msg,
        'id' => $id,
        'nomor' => $nomor_formatted,
        'is_prioritas' => $new_priority
    ]);
} catch (Throwable $e) {
    error_log("Error in set_prioritas: " . $e->getMessage());
    api_error('Gagal memperbarui prioritas antrean.', 500);
}

