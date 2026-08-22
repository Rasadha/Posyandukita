<?php
/**
 * Auth Helper - Posyandu Kita
 * Mengelola session dan autentikasi admin dengan proteksi Session Fixation & Hijacking
 */

require_once __DIR__ . '/security.php';

define('SESSION_TIMEOUT', 3600); // 1 jam masa aktif inaktif

/**
 * Cek apakah user sudah login dan sesi masih valid
 */
function sudah_login()
{
    if (empty($_SESSION['user_id'])) {
        return false;
    }

    // Cek idle session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        do_logout();
        return false;
    }

    // Cek User-Agent fingerprint sederhana (anti session hijacking dasar)
    $current_ua = md5($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (isset($_SESSION['user_agent_hash']) && $_SESSION['user_agent_hash'] !== $current_ua) {
        do_logout();
        return false;
    }

    // Update last activity timestamp
    $_SESSION['last_activity'] = time();
    return true;
}

/**
 * Redirect ke halaman login jika belum login
 * $base_path: relative path ke root project (misal: '../' atau '../../')
 */
function redirect_jika_belum_login($base_path = '../')
{
    if (!sudah_login()) {
        header("Location: {$base_path}halaman_login_admin/index.php");
        exit;
    }
}

/**
 * Set session login dengan regenerasi Session ID (mencegah session fixation)
 */
function set_login($user_id, $username, $nama_lengkap)
{
    if (!headers_sent()) {
        @session_regenerate_id(true); // Ganti ID sesi baru & hapus ID sesi lama
    }
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['nama_lengkap'] = $nama_lengkap;
    $_SESSION['last_activity'] = time();
    $_SESSION['user_agent_hash'] = md5($_SERVER['HTTP_USER_AGENT'] ?? '');
    generate_csrf_token();
}

/**
 * Logout: bersihkan session dan hancurkan cookie sesi
 */
function do_logout()
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Ambil nama user yang sedang login
 */
function get_nama_user()
{
    return $_SESSION['nama_lengkap'] ?? 'Admin';
}

/**
 * Ambil username yang sedang login
 */
function get_username()
{
    return $_SESSION['username'] ?? '';
}

