<?php
/**
 * API: Ganti Password & Profil Admin
 * Method: POST
 * Memerlukan autentikasi & CSRF token
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

if (!sudah_login()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Sesi login telah berakhir. Silakan login kembali.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metode HTTP tidak diizinkan.']);
    exit;
}

// Cek CSRF Token
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Sesi keamanan formulir telah kedaluwarsa. Silakan muat ulang halaman.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$password_lama = $_POST['password_lama'] ?? '';
$password_baru = $_POST['password_baru'] ?? '';
$konfirmasi_password = $_POST['konfirmasi_password'] ?? '';
$nama_lengkap = sanitize_text($_POST['nama_lengkap'] ?? '', 100);

if (empty($password_lama)) {
    echo json_encode(['success' => false, 'message' => 'Password saat ini harus diisi untuk konfirmasi keamanan.']);
    exit;
}

if (empty($password_baru)) {
    echo json_encode(['success' => false, 'message' => 'Password baru tidak boleh kosong.']);
    exit;
}

if (strlen($password_baru) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter.']);
    exit;
}

if ($password_baru !== $konfirmasi_password) {
    echo json_encode(['success' => false, 'message' => 'Konfirmasi password baru tidak cocok.']);
    exit;
}

try {
    // Ambil data user saat ini
    $stmt = $pdo->prepare("SELECT id, password, nama_lengkap FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan.']);
        exit;
    }

    // Verifikasi password saat ini
    if (!password_verify($password_lama, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password saat ini yang Anda masukkan salah.']);
        exit;
    }

    // Hash password baru
    $password_hash = password_hash($password_baru, PASSWORD_BCRYPT);
    $nama_final = !empty($nama_lengkap) ? $nama_lengkap : $user['nama_lengkap'];

    // Update password dan nama
    $stmt = $pdo->prepare("UPDATE users SET password = ?, nama_lengkap = ? WHERE id = ?");
    $stmt->execute([$password_hash, $nama_final, $user_id]);

    // Update data sesi
    $_SESSION['nama_lengkap'] = $nama_final;

    echo json_encode([
        'success' => true,
        'message' => 'Password dan profil berhasil diperbarui!',
        'nama_lengkap' => $nama_final
    ]);
} catch (PDOException $e) {
    error_log("Error ganti password: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan pada database.']);
}
