<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
redirect_jika_belum_login('../');

$nama_posyandu = get_pengaturan($pdo, 'nama_posyandu', 'Posyandu Kita');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?= get_csrf_token() ?>" />
    <link rel="icon" href="../images/logo.png" type="image/png">
    <link href="../css/style.css" rel="stylesheet" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Panduan Pengguna - <?= htmlspecialchars($nama_posyandu) ?></title>
    <style>
        .guide-step-number {
            width: 28px;
            height: 28px;
            border-radius: 9999px;
            background-color: #004e45;
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .guide-tip-box {
            border-left: 4px solid #004e45;
            background-color: #e6f4f1;
            padding: 12px 16px;
            border-radius: 0 8px 8px 0;
            font-size: 13px;
            color: #004e45;
            margin-top: 14px;
        }

        .preview-mockup {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 14px;
            margin-top: 14px;
            font-size: 13px;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col font-body-md text-body-md antialiased">
    <!-- TopNavBar (Web) -->
    <nav
        class="hidden md:flex bg-surface-container-lowest shadow-sm docked full-width top-0 border-b border-outline-variant z-50">
        <div class="flex justify-between items-center px-6 w-full h-touch-target">
            <div class="font-headline-md text-headline-md font-bold text-primary flex items-center gap-2.5">
                <img src="../images/logo.png" alt="Logo Posyandu Kita" style="width: 40px; height: 40px; object-fit: contain;" class="shrink-0">
                Posyandu Kita
            </div>
            <div class="flex items-center gap-8 h-full">
                <a class="h-full flex items-center text-on-surface-variant hover:text-primary transition-colors active:scale-95 duration-200"
                    href="../dashboard_antrian_admin_updated_layout/index.php">
                    <span class="font-body-md text-body-md">Dashboard</span>
                </a>
                <a class="h-full flex items-center text-on-surface-variant hover:text-primary transition-colors active:scale-95 duration-200"
                    href="../halaman_terbitkan_nomor_updated_layout/index.php">
                    <span class="font-body-md text-body-md">Terbitkan Nomor</span>
                </a>
                <a class="h-full flex items-center text-on-surface-variant hover:text-primary transition-colors active:scale-95 duration-200"
                    href="../halaman_reaktivasi_nomor/index.php">
                    <span class="font-body-md text-body-md">Reaktivasi Nomor</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="flex flex-1 relative">
        <!-- SideNavBar (Web - Standard Admin Layout) -->
        <aside class="hidden md:flex bg-surface-container-low h-screen w-64 fixed left-0 top-0 flex-col py-stack-gap z-40 border-r border-outline-variant pt-[80px]">
            <div class="px-6 mb-8 mt-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-lg">
                    <span id="sidebarInitial"><?= strtoupper(substr(get_nama_user(), 0, 1)) ?></span>
                </div>
                <div>
                    <div class="font-label-bold text-label-bold text-primary" id="sidebarNamaUser">
                        <?= htmlspecialchars(get_nama_user()) ?>
                    </div>
                    <div class="font-body-md text-body-md text-sm text-on-surface-variant">Posyandu Tugujaya</div>
                </div>
            </div>

            <nav class="flex-1 flex flex-col gap-2">
                <a class="text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg"
                    href="../dashboard_antrian_admin_updated_layout/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Dashboard</span>
                </a>
                <a class="text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg"
                    href="../halaman_terbitkan_nomor_updated_layout/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M22 10V6a2 2 0 0 0-2-2H4c-1.1 0-1.99.89-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Terbitkan Nomor</span>
                </a>
                <a class="text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg"
                    href="../halaman_reaktivasi_nomor/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M17.65 6.35A7.958 7.958 0 0 0 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0 1 12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Reaktivasi Nomor</span>
                </a>
                <a class="bg-secondary-container text-on-secondary-container rounded-lg mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150"
                    href="../halaman_panduan_pengguna_updated_layout/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 16h-2v-2h2v2zm1.07-7.75-.9.92C12.45 11.9 12 12.5 12 14h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold font-bold">Panduan Pengguna</span>
                </a>
                <button onclick="openPasswordModal()" class="text-left text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg w-[calc(100%-16px)]">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1.1em" width="1.1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Ganti Password</span>
                </button>
            </nav>

            <div class="mt-auto px-4 pb-4">
                <a href="../api/logout.php" class="w-full flex items-center justify-center gap-2 font-label-bold text-label-bold text-error p-4 hover:bg-error-container rounded-lg transition-colors">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="m17 7-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"></path>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content Canvas -->
        <main class="flex-1 w-full md:pl-64 pt-touch-target md:pt-0">
            <!-- Mobile Header Area -->
            <div
                class="md:hidden px-margin-mobile py-4 border-b border-outline-variant bg-surface-container-lowest flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <img src="../images/logo.png" alt="Logo" class="w-8 h-8 object-contain">
                    <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">Panduan Pengguna</h1>
                </div>
            </div>

            <div class="px-margin-mobile md:px-margin-desktop py-8 max-w-[1200px] mx-auto w-full pb-24 md:pb-12">
                <!-- Hero Section -->
                <section class="mb-10 text-center md:text-left bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant shadow-sm">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-label-bold mb-3">
                        Pusat Dokumentasi & Bantuan
                    </div>
                    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface mb-3 font-bold">
                        Panduan Operasional Posyandu Kita
                    </h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed">
                        Panduan lengkap langkah demi langkah bagi kader untuk mengoperasikan sistem antrean digital posyandu, mulai dari penerbitan tiket, pemanggilan bersuara, penanganan prioritas, hingga penutupan sesi harian.
                    </p>
                </section>

                <!-- 6 Kartu Panduan Utama -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Card 1: Cara Login & Keamanan Akun -->
                    <article class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-headline-md text-lg font-bold text-on-surface">1. Masuk & Keamanan Akun</h2>
                                    <p class="text-xs text-on-surface-variant">Autentikasi admin dan pengaturan kata sandi.</p>
                                </div>
                            </div>
                            <div class="space-y-3 pl-1 text-sm text-on-surface">
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">1</span>
                                    <span>Buka halaman login pada URL server web yang telah disediakan.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">2</span>
                                    <span>Ketik <strong>Username</strong> dan <strong>Password</strong> akun kader Anda.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">3</span>
                                    <span>Klik tombol <strong>Masuk Admin</strong> untuk diarahkan langsung ke Dashboard.</span>
                                </div>
                            </div>
                        </div>
                        <div class="guide-tip-box">
                            <strong>Tips Keamanan:</strong> Sistem membatasi percobaan login salah maksimal 5 kali. Jika lupa kata sandi atau ingin mengganti nama profil, klik menu <strong>Ganti Password</strong> di sidebar.
                        </div>
                    </article>

                    <!-- Card 2: Mengelola Antrean & Pemanggilan Suara -->
                    <article class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-headline-md text-lg font-bold text-on-surface">2. Mengelola & Panggil Antrean</h2>
                                    <p class="text-xs text-on-surface-variant">Memanggil pasien ke meja pemeriksaan.</p>
                                </div>
                            </div>
                            <div class="space-y-3 pl-1 text-sm text-on-surface">
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">1</span>
                                    <span>Buka menu <strong>Dashboard</strong> untuk memantau antrean aktif dan daftar tunggu.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">2</span>
                                    <span>Klik <strong>Panggil Berikutnya</strong>. Suara pengumuman akan berbunyi dan nomor sebelumnya otomatis ditandai selesai.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">3</span>
                                    <span>Jika warga belum terdengar, klik <strong>Panggil Ulang Suara</strong> untuk memutar suara panggilan kembali.</span>
                                </div>
                            </div>
                        </div>
                        <div class="guide-tip-box">
                            <strong>Audio Otomatis:</strong> Suara panggilan antrean akan berbunyi di komputer admin sekaligus di Layar Tampilan Publik (TV) ruang tunggu.
                        </div>
                    </article>

                    <!-- Card 3: Menerbitkan Nomor Antrean -->
                    <article class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-tertiary-container text-on-tertiary flex items-center justify-center shrink-0">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-headline-md text-lg font-bold text-on-surface">3. Menerbitkan Nomor Baru</h2>
                                    <p class="text-xs text-on-surface-variant">Registrasi warga yang baru tiba di posyandu.</p>
                                </div>
                            </div>
                            <div class="space-y-3 pl-1 text-sm text-on-surface">
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">1</span>
                                    <span>Pilih menu <strong>Terbitkan Nomor</strong> di navigasi.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">2</span>
                                    <span>Pilih atau ketik nomor antrean (antara 01 sampai 50) dan masukkan nama warga (opsional).</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">3</span>
                                    <span>Centang opsi <strong>Antrean Prioritas</strong> bila pasien adalah bayi baru lahir, ibu hamil trimester akhir, atau lansia.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">4</span>
                                    <span>Klik <strong>Terbitkan Nomor</strong> untuk memasukkan ke antrean aktif.</span>
                                </div>
                            </div>
                        </div>
                        <div class="guide-tip-box">
                            <strong>Langsung Selesai:</strong> Gunakan opsi "Langsung Selesai" jika peserta hanya mengambil berkas/vitamin singkat dan tidak perlu dipanggil ke meja periksa.
                        </div>
                    </article>

                    <!-- Card 4: Reaktivasi Nomor Terlewat -->
                    <article class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-surface-variant text-on-surface-variant flex items-center justify-center shrink-0">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.65 6.35A7.958 7.958 0 0 0 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0 1 12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-headline-md text-lg font-bold text-on-surface">4. Reaktivasi Nomor</h2>
                                    <p class="text-xs text-on-surface-variant">Mengaktifkan kembali nomor warga yang terlewat.</p>
                                </div>
                            </div>
                            <div class="space-y-3 pl-1 text-sm text-on-surface">
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">1</span>
                                    <span>Buka menu <strong>Reaktivasi Nomor</strong> di sidebar.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">2</span>
                                    <span>Cari nomor peserta yang sebelumnya sempat terlewat karena terlambat hadir.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">3</span>
                                    <span>Klik tombol <strong>Aktifkan Kembali</strong> pada baris nomor tersebut.</span>
                                </div>
                            </div>
                        </div>
                        <div class="guide-tip-box">
                            <strong>Otomatis Kembali:</strong> Nomor yang direaktivasi akan langsung berpindah status menjadi "Menunggu" dan tampil di daftar tunggu Dashboard.
                        </div>
                    </article>

                    <!-- Card 5: Layar Tampilan Publik (TV Ruang Tunggu) -->
                    <article class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2h8v-2h5c1.1 0 1.99-.9 1.99-2L23 5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-headline-md text-lg font-bold text-on-surface">5. Layar Publik (TV Ruang Tunggu)</h2>
                                    <p class="text-xs text-on-surface-variant">Tampilan monitor untuk kenyamanan warga.</p>
                                </div>
                            </div>
                            <div class="space-y-3 pl-1 text-sm text-on-surface">
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">1</span>
                                    <span>Buka browser di Smart TV atau tablet ruang tunggu, lalu akses URL: <br><code class="text-xs bg-surface-container px-2 py-1 rounded mt-1 inline-block text-primary">/layar_tampilan_publik/</code></span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">2</span>
                                    <span>Tekan tombol <strong>F11</strong> di keyboard untuk masuk ke mode layar penuh (*fullscreen*).</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">3</span>
                                    <span>Layar akan otomatis memperbarui nomor setiap 3 detik tanpa perlu di-refresh secara manual.</span>
                                </div>
                            </div>
                        </div>
                        <div class="guide-tip-box">
                            <strong>Tanpa Login:</strong> Halaman layar publik dapat dibuka oleh siapa saja tanpa perlu memasukkan username & password admin.
                        </div>
                    </article>

                    <!-- Card 6: Reset Antrean Sesi Baru -->
                    <article class="bg-surface-container-lowest rounded-2xl border border-outline-variant p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-start gap-4 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-error-container text-on-error-container flex items-center justify-center shrink-0">
                                    <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 4V1L8 5l4 4V6c3.31 0 6 2.69 6 6 0 1.01-.25 1.97-.7 2.8l1.46 1.46C19.54 15.03 20 13.57 20 12c0-4.42-3.58-8-8-8zm0 14c-3.31 0-6-2.69-6-6 0-1.01.25-1.97.7-2.8L5.24 7.74C4.46 8.97 4 10.43 4 12c0 4.42 3.58 8 8 8v3l4-4-4-4v3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-headline-md text-lg font-bold text-on-surface">6. Reset Antrean Harian</h2>
                                    <p class="text-xs text-on-surface-variant">Memulai sesi baru di hari pelayanan berikutnya.</p>
                                </div>
                            </div>
                            <div class="space-y-3 pl-1 text-sm text-on-surface">
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">1</span>
                                    <span>Pastikan semua pelayanan posyandu pada hari tersebut telah selesai.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">2</span>
                                    <span>Di halaman <strong>Dashboard</strong>, klik tombol <strong>Reset Antrean Hari Ini</strong> di bagian kanan atas.</span>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="guide-step-number">3</span>
                                    <span>Konfirmasi pada jendela peringatan untuk membersihkan seluruh antrean hari ini dan memulai kembali dari nomor 001.</span>
                                </div>
                            </div>
                        </div>
                        <div class="guide-tip-box">
                            <strong>Penting:</strong> Tindakan reset hanya menghapus antrean pada tanggal berjalan dan tidak menghapus akun kader ataupun pengaturan posyandu.
                        </div>
                    </article>

                </div>

                <!-- Bagian Bantuan Tambahan / Troubleshooting -->
                <section class="mt-10 bg-surface-container-low p-6 rounded-2xl border border-outline-variant">
                    <h3 class="font-headline-md text-base font-bold text-on-surface mb-2">Tanya Jawab Cepat (Troubleshooting)</h3>
                    <div class="space-y-3 text-sm text-on-surface-variant">
                        <div>
                            <strong class="text-on-surface">T: Suara panggilan tidak terdengar di laptop/TV?</strong>
                            <p class="mt-0.5">J: Pastikan browser diizinkan memutar suara (*sound allowed*) dan volume speaker dalam keadaan aktif. Di Chrome/Edge, klik satu kali di area layar publik untuk memberi izin pemutaran audio otomatis.</p>
                        </div>
                        <div class="pt-2 border-t border-outline-variant/40">
                            <strong class="text-on-surface">T: Apakah data aman jika koneksi internet terputus?</strong>
                            <p class="mt-0.5">J: Data antrean tersimpan aman di database cloud Supabase. Saat internet tersambung kembali, dashboard dan layar akan otomatis tersinkronisasi tanpa ada data yang hilang.</p>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- BottomNavBar (Mobile) -->
    <nav class="md:hidden bg-surface-container-lowest shadow-[0_-2px_8px_rgba(0,0,0,0.05)] fixed bottom-0 w-full z-50">
        <div class="flex justify-around items-center h-[80px] pb-2">
            <a class="flex flex-col items-center justify-center w-full h-full text-on-surface-variant"
                href="../dashboard_antrian_admin_updated_layout/index.php">
                <svg class="mb-1" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                </svg>
                <span class="text-xs font-label-bold">Dashboard</span>
            </a>
            <a class="flex flex-col items-center justify-center w-full h-full text-on-surface-variant"
                href="../halaman_terbitkan_nomor_updated_layout/index.php">
                <svg class="mb-1" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path d="M22 10V6a2 2 0 0 0-2-2H4c-1.1 0-1.99.89-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z"></path>
                </svg>
                <span class="text-xs font-label-bold">Terbitkan</span>
            </a>
            <a class="flex flex-col items-center justify-center w-full h-full text-on-surface-variant"
                href="../halaman_reaktivasi_nomor/index.php">
                <svg class="mb-1" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path d="M17.65 6.35A7.958 7.958 0 0 0 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0 1 12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"></path>
                </svg>
                <span class="text-xs font-label-bold">Reaktivasi</span>
            </a>
            <a class="flex flex-col items-center justify-center w-full h-full text-primary"
                href="../halaman_panduan_pengguna_updated_layout/index.php">
                <div class="bg-secondary-container rounded-full px-4 py-1 mb-1 flex items-center justify-center">
                    <svg class="text-on-secondary-container" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 16h-2v-2h2v2zm1.07-7.75-.9.92C12.45 11.9 12 12.5 12 14h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"></path>
                    </svg>
                </div>
                <span class="text-xs font-label-bold font-bold">Panduan</span>
            </a>
        </div>
    </nav>

    <!-- Footer Web -->
    <footer class="bg-surface-container dark:bg-surface-container-highest w-full py-8 md:pl-64 z-30 relative hidden md:block mt-auto">
        <div class="flex flex-col md:flex-row justify-between items-center px-margin-desktop w-full max-w-[1200px] mx-auto">
            <div class="font-label-bold text-label-bold text-on-surface mb-4 md:mb-0">
                &copy; 2026 <?= htmlspecialchars($nama_posyandu) ?>. Selalu Menjaga Kesehatan Masyarakat.
            </div>
            <div class="flex gap-6">
                <a class="text-on-surface-variant hover:underline font-body-md text-body-md" href="../halaman_panduan_pengguna_updated_layout/index.php">Panduan Pengguna</a>
            </div>
        </div>
    </footer>

    <!-- Modal Ganti Password & Profil -->
    <div class="fixed inset-0 bg-on-background/40 backdrop-blur-sm z-[120] hidden items-center justify-center p-4" id="passwordModal" style="display:none">
        <div class="bg-surface-container-lowest rounded-2xl w-full max-w-md shadow-xl border border-outline-variant transform transition-all duration-200 overflow-hidden" id="passwordModalContent">
            <div class="p-6 pb-4 border-b border-outline-variant/40 flex items-center justify-between bg-surface-container-low">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-sm">
                        K
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-on-surface">Pengaturan Akun & Password</h2>
                        <p class="text-xs text-on-surface-variant">Ubah nama profil atau perbarui password admin</p>
                    </div>
                </div>
                <button onclick="closePasswordModal()" class="text-on-surface-variant hover:text-on-surface p-1 rounded-lg hover:bg-surface-container-high">✕</button>
            </div>
            <form id="formGantiPassword" onsubmit="event.preventDefault(); submitPasswordChange();" class="p-6 flex flex-col gap-4">
                <div id="passAlertBox" class="hidden p-3 rounded-lg text-xs font-medium"></div>

                <div>
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Nama Lengkap Petugas</label>
                    <input type="text" id="editNamaLengkap" value="<?= htmlspecialchars(get_nama_user()) ?>" 
                        class="w-full h-11 px-3 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" required />
                </div>

                <div>
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Password Saat Ini <span class="text-error">*</span></label>
                    <div class="relative">
                        <input type="password" id="inputPassLama" placeholder="Masukkan password saat ini"
                            class="w-full h-11 px-3 pr-10 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" required />
                    </div>
                </div>

                <div class="pt-2 border-t border-outline-variant/30">
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Password Baru (Minimal 6 karakter) <span class="text-error">*</span></label>
                    <div class="relative">
                        <input type="password" id="inputPassBaru" placeholder="Masukkan password baru" minlength="6"
                            class="w-full h-11 px-3 pr-10 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" required />
                    </div>
                </div>

                <div>
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Konfirmasi Password Baru <span class="text-error">*</span></label>
                    <div class="relative">
                        <input type="password" id="inputPassKonfirmasi" placeholder="Ulangi password baru" minlength="6"
                            class="w-full h-11 px-3 pr-10 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none" required />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-outline-variant/40">
                    <button type="button" onclick="closePasswordModal()" class="px-4 py-2 rounded-lg border border-outline-variant text-on-surface text-sm font-label-bold hover:bg-surface-container transition-all">Batal</button>
                    <button type="submit" id="btnSubmitPass" class="px-5 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary text-sm font-label-bold transition-all shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '';
        }

        function openPasswordModal() {
            const m = document.getElementById('passwordModal');
            m.style.display = 'flex';
            m.classList.remove('hidden');
            const alertBox = document.getElementById('passAlertBox');
            alertBox.classList.add('hidden');
            alertBox.textContent = '';
            document.getElementById('inputPassLama').value = '';
            document.getElementById('inputPassBaru').value = '';
            document.getElementById('inputPassKonfirmasi').value = '';
        }

        function closePasswordModal() {
            const m = document.getElementById('passwordModal');
            m.style.display = 'none';
            m.classList.add('hidden');
        }

        async function submitPasswordChange() {
            const btn = document.getElementById('btnSubmitPass');
            const alertBox = document.getElementById('passAlertBox');
            const nama = document.getElementById('editNamaLengkap').value.trim();
            const passLama = document.getElementById('inputPassLama').value;
            const passBaru = document.getElementById('inputPassBaru').value;
            const passKonfirmasi = document.getElementById('inputPassKonfirmasi').value;

            if (passBaru !== passKonfirmasi) {
                alertBox.className = 'p-3 rounded-lg text-xs font-medium bg-error-container text-on-error-container border border-error';
                alertBox.textContent = 'Konfirmasi password baru tidak cocok!';
                alertBox.classList.remove('hidden');
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            try {
                const formData = new FormData();
                formData.append('nama_lengkap', nama);
                formData.append('password_lama', passLama);
                formData.append('password_baru', passBaru);
                formData.append('konfirmasi_password', passKonfirmasi);
                formData.append('csrf_token', getCsrfToken());

                const res = await fetch('../api/ganti_password.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: formData
                });

                const data = await res.json();

                if (data.success) {
                    alertBox.className = 'p-3 rounded-lg text-xs font-medium bg-primary/10 text-primary border border-primary/30';
                    alertBox.textContent = data.message || 'Password berhasil diperbarui!';
                    alertBox.classList.remove('hidden');

                    if (data.nama_lengkap) {
                        const namaEl = document.getElementById('sidebarNamaUser');
                        const initialEl = document.getElementById('sidebarInitial');
                        if (namaEl) namaEl.textContent = data.nama_lengkap;
                        if (initialEl) initialEl.textContent = data.nama_lengkap.charAt(0).toUpperCase();
                    }

                    setTimeout(() => {
                        closePasswordModal();
                    }, 1500);
                } else {
                    alertBox.className = 'p-3 rounded-lg text-xs font-medium bg-error-container text-on-error-container border border-error';
                    alertBox.textContent = data.message || 'Gagal mengubah password.';
                    alertBox.classList.remove('hidden');
                }
            } catch (err) {
                alertBox.className = 'p-3 rounded-lg text-xs font-medium bg-error-container text-on-error-container border border-error';
                alertBox.textContent = 'Terjadi kesalahan koneksi.';
                alertBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Simpan Perubahan';
            }
        }
    </script>
</body>
</html>