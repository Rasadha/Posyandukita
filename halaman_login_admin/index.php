<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Jika sudah login, langsung ke dashboard
if (sudah_login()) {
    header("Location: ../dashboard_antrian_admin_updated_layout/index.php");
    exit;
}

$error = '';
$lockout_status = is_login_locked($_POST['username'] ?? '');

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_text($_POST['username'] ?? '', 50);
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    // 1. Cek Lockout
    $lockout_check = is_login_locked($username);
    if ($lockout_check['locked']) {
        $error = "Akun atau perangkat ini sementara dikunci karena terlalu banyak percobaan login yang gagal. Silakan coba lagi dalam {$lockout_check['remaining_minutes']} menit.";
    } elseif (!verify_csrf_token($csrf_token)) {
        // 2. Cek CSRF
        $error = 'Sesi keamanan formulir telah kedaluwarsa. Silakan muat ulang halaman.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password, nama_lengkap FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            clear_failed_login($username);
            set_login($user['id'], $user['username'], $user['nama_lengkap']);
            header("Location: ../dashboard_antrian_admin_updated_layout/index.php");
            exit;
        } else {
            $fail_info = record_failed_login($username);
            if ($fail_info['is_locked']) {
                $error = "Terlalu banyak percobaan login gagal. Akun dikunci selama 15 menit untuk keamanan.";
            } else {
                $error = "Username atau password salah. (Sisa percobaan: {$fail_info['remaining_attempts']})";
            }
        }
    }
}
?>
<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <link rel="icon" href="../images/logo.png" type="image/png">
    <link href="../css/style.css" rel="stylesheet" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Masuk Admin Posyandu Kita</title>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body
    class="bg-primary flex items-center justify-center min-h-screen p-margin-mobile md:p-margin-desktop font-body-md text-on-surface">
    <div
        class="w-full max-w-md bg-surface-container-lowest rounded-xl p-8 md:p-12 shadow-sm border border-outline-variant flex flex-col gap-8">
        <div class="flex flex-col items-center gap-2 text-center">
            <img src="../images/logo.png" alt="Logo Posyandu Kita" style="width: 90px; height: 90px; object-fit: contain;" class="drop-shadow-sm mb-1">
            <h1
                class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Masuk Admin <br>Posyandu Kita
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Silakan masukkan kredensial <br>Anda untuk mengelola antrean.
            </p>
        </div>

        <?php if ($error): ?>
        <div class="bg-error-container border border-error rounded-lg p-4 flex items-center gap-3">
            <svg class="text-error shrink-0" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                style="display:inline-block;vertical-align:middle" height="1.2em" width="1.2em"
                xmlns="http://www.w3.org/2000/svg">
                <path fill="none" d="M0 0h24v24H0z"></path>
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"></path>
            </svg>
            <span class="font-body-md text-body-md text-on-error-container"><?= e($error) ?></span>
        </div>
        <?php endif; ?>

        <form class="flex flex-col gap-6" method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?= get_csrf_token() ?>" />
            <div class="flex flex-col gap-2">
                <label class="font-label-bold text-label-bold text-on-surface" for="username">Username</label>
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none"
                        stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z">
                        </path>
                    </svg>
                    <input
                        class="w-full h-14 pl-12 pr-4 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none transition-colors font-body-md text-body-md"
                        id="username" name="username" placeholder="Masukkan username" type="text" 
                        autocomplete="username"
                        value="<?= e($_POST['username'] ?? '') ?>" required />
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label class="font-label-bold text-label-bold text-on-surface" for="password">Password</label>
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none"
                        stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z">
                        </path>
                    </svg>
                    <input
                        class="w-full h-14 pl-12 pr-12 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none transition-colors font-body-md text-body-md"
                        id="password" name="password" placeholder="Masukkan password" type="password" 
                        autocomplete="current-password"
                        style="padding-right: 48px;"
                        required />
                    <button type="button" id="togglePasswordBtn"
                        style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: transparent; border: none; padding: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10;"
                        class="text-on-surface-variant hover:text-on-surface focus:outline-none transition-colors"
                        aria-label="Tampilkan atau sembunyikan password" title="Tampilkan Password">
                        <!-- Icon Eye (Tampilkan Password) -->
                        <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <!-- Icon Eye Off (Sembunyikan Password) -->
                        <svg id="eyeOffIcon" style="display: none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="pt-2">
                <button
                    class="w-full h-14 bg-primary text-on-primary rounded-lg font-label-bold text-label-bold flex items-center justify-center gap-2 hover:bg-on-primary-fixed-variant active:scale-[0.98] transition-all duration-200"
                    type="submit">
                    Masuk
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="m12 4-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        if (togglePasswordBtn && passwordInput) {
            togglePasswordBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                if (isPassword) {
                    eyeIcon.style.display = 'none';
                    eyeOffIcon.style.display = 'block';
                    togglePasswordBtn.setAttribute('title', 'Sembunyikan Password');
                } else {
                    eyeIcon.style.display = 'block';
                    eyeOffIcon.style.display = 'none';
                    togglePasswordBtn.setAttribute('title', 'Tampilkan Password');
                }
            });
        }
    </script>
</body>

</html>

