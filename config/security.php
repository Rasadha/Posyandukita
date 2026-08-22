<?php
/**
 * Security Helper - Posyandu Kita
 * Modul keamanan terpusat: Session Hardening, CSRF Protection, Anti Brute-Force, 
 * XSS Prevention, Security Headers, dan Safe Error Handling.
 */

// 1. Hardened Session Settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $is_https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// 2. Dispatch Security Headers
function send_security_headers()
{
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Permissions-Policy: geolocation=(), camera=(), microphone=()");
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' data: https://fonts.gstatic.com; img-src 'self' data:; media-src 'self' data:; connect-src 'self';");
}

send_security_headers();

// 3. CSRF Protection
function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token']) || empty($_SESSION['csrf_token_time']) || (time() - $_SESSION['csrf_token_time'] > 7200)) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

function get_csrf_token()
{
    return generate_csrf_token();
}

function verify_csrf_token($token = null)
{
    if ($token === null) {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
    }
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function require_csrf()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'DELETE' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
        if (!verify_csrf_token()) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Token keamanan (CSRF) tidak valid atau telah kedaluwarsa. Silakan muat ulang halaman.'
            ]);
            exit;
        }
    }
}

// 4. Anti Brute-Force & Rate Limiting (File-based)
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 menit (dalam detik)

function get_client_ip()
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($parts[0]);
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1';
}

function get_rate_limit_file($key)
{
    $dir = sys_get_temp_dir() . '/posyandu_sec';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    return $dir . '/rl_' . md5($key) . '.json';
}

function is_login_locked($identifier = '')
{
    $ip = get_client_ip();
    $key = 'login_' . $ip . '_' . strtolower($identifier);
    $file = get_rate_limit_file($key);

    if (file_exists($file)) {
        $data = json_decode(@file_get_contents($file), true);
        if ($data && isset($data['attempts'], $data['lock_until'])) {
            if ($data['lock_until'] > time()) {
                $remaining = ceil(($data['lock_until'] - time()) / 60);
                return [
                    'locked' => true,
                    'remaining_minutes' => $remaining,
                    'lock_until' => $data['lock_until']
                ];
            } elseif ($data['lock_until'] <= time() && $data['attempts'] >= LOGIN_MAX_ATTEMPTS) {
                // Reset setelah periode lockout usai
                @unlink($file);
            }
        }
    }
    return ['locked' => false, 'remaining_minutes' => 0];
}

function record_failed_login($identifier = '')
{
    $ip = get_client_ip();
    $key = 'login_' . $ip . '_' . strtolower($identifier);
    $file = get_rate_limit_file($key);

    $data = ['attempts' => 0, 'first_attempt' => time(), 'lock_until' => 0];
    if (file_exists($file)) {
        $existing = json_decode(@file_get_contents($file), true);
        if ($existing) {
            $data = $existing;
        }
    }

    $data['attempts']++;
    $data['last_attempt'] = time();

    if ($data['attempts'] >= LOGIN_MAX_ATTEMPTS) {
        $data['lock_until'] = time() + LOGIN_LOCKOUT_TIME;
    }

    @file_put_contents($file, json_encode($data));

    return [
        'attempts' => $data['attempts'],
        'remaining_attempts' => max(0, LOGIN_MAX_ATTEMPTS - $data['attempts']),
        'is_locked' => ($data['attempts'] >= LOGIN_MAX_ATTEMPTS)
    ];
}

function clear_failed_login($identifier = '')
{
    $ip = get_client_ip();
    $key = 'login_' . $ip . '_' . strtolower($identifier);
    $file = get_rate_limit_file($key);
    if (file_exists($file)) {
        @unlink($file);
    }
}

// 5. Input Sanitization & XSS Prevention
function sanitize_text($input, $max_len = 100)
{
    if ($input === null)
        return null;
    $clean = strip_tags(trim($input));
    $clean = preg_replace('/[\x00-\x1F\x7F]/u', '', $clean);
    return mb_substr($clean, 0, $max_len, 'UTF-8');
}

function e($string)
{
    return htmlspecialchars((string) $string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 6. Safe API Response Helpers
function api_success($data = [])
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(['success' => true], $data));
    exit;
}

function api_error($message, $code = 400, $data = [])
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge([
        'success' => false,
        'message' => $message
    ], $data));
    exit;
}
