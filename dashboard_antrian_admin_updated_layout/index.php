<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
redirect_jika_belum_login('../');

$hari_ini = tanggal_hari_ini();
$stmt = $pdo->prepare("SELECT nomor_antrian, nama_peserta FROM antrian WHERE status = 'dilayani' AND tanggal = ? ORDER BY waktu_panggil DESC LIMIT 1");
$stmt->execute([$hari_ini]);
$sedang_dilayani = $stmt->fetch();

$stmt = $pdo->prepare("SELECT id, nomor_antrian, nama_peserta, is_prioritas, waktu_daftar FROM antrian WHERE status = 'menunggu' AND tanggal = ? ORDER BY is_prioritas DESC, waktu_daftar ASC");
$stmt->execute([$hari_ini]);
$daftar_menunggu = $stmt->fetchAll();

$sisa_menunggu = count($daftar_menunggu);
$estimasi_per_orang = intval(get_pengaturan($pdo, 'estimasi_waktu_per_orang', '3'));
$estimasi_total = $sisa_menunggu * $estimasi_per_orang;

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM antrian WHERE tanggal = ?");
$stmt->execute([$hari_ini]);
$total_hari_ini = $stmt->fetch()['total'];
$progress = $total_hari_ini > 0 ? round((($total_hari_ini - $sisa_menunggu) / $total_hari_ini) * 100) : 0;

$nomor_sekarang = $sedang_dilayani ? str_pad($sedang_dilayani['nomor_antrian'], 3, '0', STR_PAD_LEFT) : '---';
$nama_sekarang = ($sedang_dilayani && !empty($sedang_dilayani['nama_peserta'])) ? $sedang_dilayani['nama_peserta'] : '';
?>
<!DOCTYPE html>
<html lang="id" style="">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?= get_csrf_token() ?>" />
    <link rel="icon" href="../images/logo.png" type="image/png">
    <link href="../css/style.css" rel="stylesheet" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Admin Queue Dashboard - Posyandu Kita</title>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .icon-filled {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col font-body-md text-body-md">
    <!-- TopNavBar (Web) -->
    <nav
        class="hidden md:flex bg-surface-container-lowest shadow-sm docked full-width top-0 border-b border-outline-variant z-50">
        <div class="flex justify-between items-center px-6 w-full h-touch-target">
            <div class="font-headline-md text-headline-md font-bold text-primary flex items-center gap-2.5">
                <img src="../images/logo.png" alt="Logo Posyandu Kita" style="width: 40px; height: 40px; object-fit: contain;" class="shrink-0">
                Posyandu Kita
            </div>
            <div class="flex items-center gap-8 h-full">
                <a class="h-full flex items-center text-primary font-bold border-b-2 border-primary hover:text-primary transition-colors active:scale-95 duration-200"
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
        <aside
            class="hidden md:flex bg-surface-container-low h-screen w-64 fixed left-0 top-0 flex-col py-stack-gap z-40 border-r border-outline-variant pt-[80px]">
            <div class="px-6 mb-8 mt-4 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-lg">
                    <span id="sidebarInitial"><?= strtoupper(substr(get_nama_user(), 0, 1)) ?></span></div>
                <div>
                    <div class="font-label-bold text-label-bold text-primary" id="sidebarNamaUser"><?= htmlspecialchars(get_nama_user()) ?>
                    </div>
                    <div class="font-body-md text-body-md text-sm text-on-surface-variant">Posyandu Tugujaya</div>
                </div>
            </div>
            <nav class="flex-1 flex flex-col gap-2">
                <a class="bg-secondary-container text-on-secondary-container rounded-lg mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150"
                    href="../dashboard_antrian_admin_updated_layout/index.php">
                    <svg class="icon-filled" stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Dashboard</span>
                </a>
                <a class="text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg"
                    href="../halaman_terbitkan_nomor_updated_layout/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M22 10V6a2 2 0 0 0-2-2H4c-1.1 0-1.99.89-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z">
                        </path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Terbitkan Nomor</span>
                </a>
                <a class="text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg"
                    href="../halaman_reaktivasi_nomor/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M17.65 6.35A7.958 7.958 0 0 0 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0 1 12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z">
                        </path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Reaktivasi Nomor</span>
                </a>
                <button onclick="openPasswordModal()" class="text-left text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg w-[calc(100%-16px)]">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1.1em" width="1.1em"><path fill="none" d="M0 0h24v24H0z"></path><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"></path></svg>
                    <span class="font-label-bold text-label-bold">Ganti Password</span>
                </button>
            </nav>
            <div class="mt-auto px-4 pb-4">
                <a href="../api/logout.php"
                    class="w-full flex items-center justify-center gap-2 font-label-bold text-label-bold text-error p-4 hover:bg-error-container rounded-lg transition-colors">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="m17 7-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z">
                        </path>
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
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">Dashboard</h1>
                <button class="p-2 text-on-surface"><svg stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"></path>
                    </svg></button>
            </div>
            <!-- Desktop Header Area -->
            <div class="hidden md:block px-margin-desktop py-8 max-w-[1200px] mx-auto w-full mt-[80px]">
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Dashboard Antrean</h1>
            </div>
            <!-- Content Container -->
            <div
                class="px-margin-mobile md:px-margin-desktop w-full max-w-[1200px] mx-auto py-stack-gap pb-32 md:pb-8 flex flex-col gap-gutter">
                <!-- Top Section -->
                <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                    <div
                        class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-8 border border-outline-variant/30 flex flex-col items-center justify-center shadow-sm min-h-[300px]">
                        <h2 class="font-body-lg text-body-lg text-on-surface-variant mb-2">Nomor Antrean Saat Ini</h2>
                        <div id="nomorSekarang"
                            class="font-headline-lg text-[120px] leading-none text-primary font-bold mb-1 tracking-tighter">
                            <?= $nomor_sekarang ?></div>
                        <div id="namaSekarang"
                            class="font-headline-md text-headline-md text-on-surface mb-3 font-semibold <?= $nama_sekarang ? '' : 'hidden' ?>">
                            <?= htmlspecialchars($nama_sekarang) ?></div>
                        <div id="statusLabel"
                            class="inline-flex items-center gap-2 <?= $sedang_dilayani ? 'bg-primary-container/20 text-on-primary-container' : 'bg-surface-variant/50 text-on-surface-variant' ?> px-4 py-2 rounded-full font-label-bold text-label-bold">
                            <svg class="text-sm" stroke="currentColor" fill="currentColor" stroke-width="0"
                                viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <circle cx="9" cy="9" r="4"></circle>
                                <path
                                    d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z">
                                </path>
                            </svg>
                            <?= $sedang_dilayani ? 'Sedang Dilayani' : 'Belum Ada Antrean' ?>
                        </div>
                    </div>
                    <div class="lg:col-span-4 flex flex-col gap-stack-gap">
                        <button onclick="panggilBerikutnya()"
                            class="w-full h-[120px] bg-primary text-on-primary rounded-xl flex flex-col items-center justify-center gap-2 hover:bg-primary/90 active:scale-[0.98] transition-all shadow-sm">
                            <svg class="text-4xl" stroke="currentColor" fill="currentColor" stroke-width="0"
                                viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z">
                                </path>
                            </svg>
                            <span class="font-headline-md text-headline-md">Panggil Berikutnya</span>
                        </button><button onclick="panggilUlang()"
                            class="w-full py-3 border border-primary text-primary rounded-xl flex items-center justify-center gap-2 hover:bg-primary/5 active:scale-[0.98] transition-all font-label-bold text-label-bold"><svg
                                stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 7.97v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z">
                                </path>
                            </svg>Panggil Ulang Suara</button>
                        <a class="w-full py-3 border border-outline-variant text-on-surface-variant rounded-xl flex items-center justify-center gap-2 hover:bg-surface-variant/50 active:scale-[0.98] transition-all font-label-bold text-label-bold"
                            href="../layar_tampilan_publik/index.php" target="_blank"><svg stroke="currentColor"
                                fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2h8v-2h5c1.1 0 1.99-.9 1.99-2L23 5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z">
                                </path>
                            </svg>Buka Layar Tampilan Publik</a>
                        <!-- Quick Stats -->
                        <div
                            class="bg-surface-container-low rounded-xl p-6 border border-outline-variant/30 flex-1 flex flex-col justify-center">
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-body-md text-body-md text-on-surface-variant">Sisa Antrean</span>
                                <span id="sisaAntrean"
                                    class="font-headline-md text-headline-md text-secondary"><?= $sisa_menunggu ?></span>
                            </div>
                            <div class="w-full h-3 bg-surface-variant rounded-full overflow-hidden">
                                <div id="progressBar"
                                    class="h-full bg-secondary rounded-full transition-all duration-500"
                                    style="width: <?= $progress ?>%"></div>
                            </div>
                            <div class="mt-4 flex justify-between items-center">
                                <span class="font-body-md text-body-md text-on-surface-variant">Estimasi Tunggu</span>
                                <span id="estimasiTunggu"
                                    class="font-label-bold text-label-bold text-on-surface">~<?= $estimasi_total ?>
                                    mnt</span>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Waiting List Section -->
                <section class="mt-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z">
                                </path>
                            </svg>
                            Daftar Tunggu
                        </h3>
                        <button onclick="resetAntrean()"
                            class="text-error hover:bg-error-container px-4 py-2 rounded-lg font-label-bold text-label-bold transition-colors flex items-center gap-2">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z">
                                </path>
                            </svg>
                            Reset Hari Ini</button>
                    </div>
                    <div id="daftarTunggu" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-stack-gap">
                        <?php if (empty($daftar_menunggu)): ?>
                            <div
                                class="col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center">
                                <svg class="text-6xl text-outline mb-4" stroke="currentColor" fill="currentColor"
                                    stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                                    height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="none" d="M0 0h24v24H0V0z"></path>
                                    <path
                                        d="M19 3H4.99c-1.11 0-1.98.89-1.98 2L3 19c0 1.1.88 2 1.99 2H19c1.1 0 2-.9 2-2V5a2 2 0 0 0-2-2zm0 12h-4c0 1.66-1.35 3-3 3s-3-1.34-3-3H4.99V5H19v10z">
                                    </path>
                                </svg>
                                <h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ada Antrean</h3>
                                <p class="text-on-surface-variant max-w-md mt-2">Belum ada nomor antrean yang menunggu.
                                    Terbitkan nomor baru terlebih dahulu.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($daftar_menunggu as $item):
                                $isP = !empty($item['is_prioritas']);
                                $borderClass = $isP ? 'border-amber-500 bg-amber-500/5 shadow-sm' : 'border-outline-variant/30';
                                ?>
                                <div
                                    class="bg-surface-container-lowest border <?= $borderClass ?> rounded-xl p-4 flex items-center justify-between hover:border-primary/50 transition-colors">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-16 h-16 <?= $isP ? 'bg-amber-500 text-white font-bold' : 'bg-surface-container text-on-surface' ?> flex items-center justify-center rounded-lg font-headline-md text-headline-md">
                                            <?= str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?></div>
                                        <div>
                                            <p class="font-label-bold text-label-bold text-on-surface">
                                                <?= date('H:i', strtotime($item['waktu_daftar'])) ?></p>
                                            <?php if ($item['nama_peserta']): ?>
                                                <p class="text-sm text-on-surface-variant font-medium">
                                                    <?= htmlspecialchars($item['nama_peserta']) ?></p><?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <?php if ($isP): ?>
                                            <span
                                                class="bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-label-bold flex items-center gap-1.5 shadow-sm">
                                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>
                                                Prioritas
                                            </span>
                                            <button onclick="setPrioritas(<?= $item['id'] ?>, 0)" title="Batalkan prioritas"
                                                class="px-2.5 py-1 rounded-lg border border-amber-500/30 text-amber-700 dark:text-amber-300 hover:bg-amber-500/20 text-xs font-label-bold transition-all">Batal Prioritas</button>
                                        <?php else: ?>
                                            <span
                                                class="bg-surface-variant/50 text-on-surface-variant px-3 py-1 rounded-full text-xs font-label-bold">Menunggu</span>
                                            <button onclick="setPrioritas(<?= $item['id'] ?>, 1)"
                                                title="Jadikan prioritas urgent (naik duluan)"
                                                class="px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500 text-amber-800 hover:text-white dark:text-amber-300 font-label-bold text-xs flex items-center gap-1.5 transition-all active:scale-95">
                                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>
                                                Prioritas
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </main>
    </div>
    <!-- BottomNavBar (Mobile) -->
    <nav class="md:hidden bg-surface-container-lowest shadow-[0_-2px_8px_rgba(0,0,0,0.05)] fixed bottom-0 w-full z-50">
        <div class="flex justify-around items-center h-[80px] pb-2">
            <a class="flex flex-col items-center justify-center w-full h-full text-primary"
                href="../dashboard_antrian_admin_updated_layout/index.php">
                <div class="bg-secondary-container rounded-full px-4 py-1 mb-1 flex items-center justify-center">
                    <svg class="icon-filled text-on-secondary-container" stroke="currentColor" fill="currentColor"
                        stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                        height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                    </svg>
                </div>
                <span class="text-xs font-label-bold font-bold">Dashboard</span>
            </a>
            <a class="flex flex-col items-center justify-center w-full h-full text-on-surface-variant"
                href="../halaman_terbitkan_nomor_updated_layout/index.php">
                <svg class="mb-1" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                    style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path
                        d="M22 10V6a2 2 0 0 0-2-2H4c-1.1 0-1.99.89-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z">
                    </path>
                </svg>
                <span class="text-xs font-label-bold">Terbitkan</span>
            </a>
            <a class="flex flex-col items-center justify-center w-full h-full text-on-surface-variant"
                href="../halaman_reaktivasi_nomor/index.php">
                <svg class="mb-1" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                    style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path
                        d="M17.65 6.35A7.958 7.958 0 0 0 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0 1 12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z">
                    </path>
                </svg>
                <span class="text-xs font-label-bold">Reaktivasi</span>
            </a>
        </div>
    </nav>
    <!-- Footer -->
    <footer
        class="bg-surface-container dark:bg-surface-container-highest w-full py-8 md:pl-64 z-30 relative hidden md:block mt-auto">
        <div
            class="flex flex-col md:flex-row justify-between items-center px-margin-desktop w-full max-w-[1200px] mx-auto">
            <div class="font-label-bold text-label-bold text-on-surface mb-4 md:mb-0">
                © 2026 Posyandu Kita. Selalu Menjaga Kesehatan Masyarakat.<br></div>
            <div class="flex gap-6">
                <a class="text-on-surface-variant hover:underline font-body-md text-body-md"
                    href="../halaman_panduan_pengguna_updated_layout/index.php">Panduan Pengguna</a>
            </div>
        </div>
    </footer>

    <!-- Toast -->
    <div class="fixed top-4 left-1/2 transform -translate-x-1/2 bg-surface-container-highest border border-outline text-on-surface px-6 py-3 rounded-lg shadow-md font-label-bold text-label-bold flex items-center gap-2 z-[110] transition-all duration-300 -translate-y-20 opacity-0 pointer-events-none"
        id="toast">
        <svg class="text-primary" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
            style="display:inline-block;vertical-align:middle" height="1em" width="1em"
            xmlns="http://www.w3.org/2000/svg">
            <path fill="none" d="M0 0h24v24H0z"></path>
            <path
                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
            </path>
        </svg>
        <span id="toastMessage"></span>
    </div>

    <!-- Modal Ganti Password & Profil -->
    <div class="fixed inset-0 bg-on-background/40 backdrop-blur-sm hidden items-center justify-center p-4"
        id="passwordModal" style="display:none; z-index: 9999;">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl border border-outline-variant transform transition-all duration-200 overflow-hidden relative"
            id="passwordModalContent" style="background-color: #ffffff; z-index: 10000;">
            <!-- Header Modal -->
            <div class="p-6 pb-4 border-b border-outline-variant/40 flex items-center justify-between bg-surface-container-low" style="background-color: #f1f4f5;">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-on-surface">Pengaturan Akun & Password</h2>
                        <p class="text-xs text-on-surface-variant">Ubah nama profil atau perbarui password admin</p>
                    </div>
                </div>
                <button type="button" onclick="closePasswordModal()" class="text-on-surface-variant hover:text-on-surface p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" title="Tutup">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Form Body -->
            <form id="formGantiPassword" onsubmit="event.preventDefault(); submitPasswordChange();" class="p-6 flex flex-col gap-4">
                <div id="passAlertBox" class="hidden p-3 rounded-lg text-xs font-medium"></div>

                <div>
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Nama Lengkap Petugas</label>
                    <input type="text" id="editNamaLengkap" value="<?= htmlspecialchars(get_nama_user()) ?>" 
                        class="w-full h-11 px-3 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors" required />
                </div>

                <div>
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Password Saat Ini <span class="text-error">*</span></label>
                    <div class="relative">
                        <input type="password" id="inputPassLama" placeholder="Masukkan password saat ini"
                            style="padding-right: 40px;"
                            class="w-full h-11 px-3 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors" required />
                        <button type="button" onclick="togglePassVis('inputPassLama', this)" 
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; padding: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 5;"
                            class="text-on-surface-variant hover:text-on-surface transition-colors"
                            title="Tampilkan password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2 border-t border-outline-variant/30">
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Password Baru (Minimal 6 karakter) <span class="text-error">*</span></label>
                    <div class="relative">
                        <input type="password" id="inputPassBaru" placeholder="Masukkan password baru" minlength="6"
                            style="padding-right: 40px;"
                            class="w-full h-11 px-3 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors" required />
                        <button type="button" onclick="togglePassVis('inputPassBaru', this)" 
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; padding: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 5;"
                            class="text-on-surface-variant hover:text-on-surface transition-colors"
                            title="Tampilkan password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block font-label-bold text-xs text-on-surface-variant mb-1">Konfirmasi Password Baru <span class="text-error">*</span></label>
                    <div class="relative">
                        <input type="password" id="inputPassKonfirmasi" placeholder="Ulangi password baru" minlength="6"
                            style="padding-right: 40px;"
                            class="w-full h-11 px-3 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface text-sm focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors" required />
                        <button type="button" onclick="togglePassVis('inputPassKonfirmasi', this)" 
                            style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; padding: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 5;"
                            class="text-on-surface-variant hover:text-on-surface transition-colors"
                            title="Tampilkan password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-3 flex gap-3 justify-end">
                    <button type="button" onclick="closePasswordModal()"
                        class="px-5 h-10 rounded-lg font-label-bold text-sm text-on-surface hover:bg-surface-container-high transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="btnSimpanPassword"
                        class="px-6 h-10 rounded-lg font-label-bold text-sm bg-primary text-on-primary hover:bg-primary/90 transition-all flex items-center gap-2 shadow-sm">
                        <span>Simpan Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Reset -->
    <div class="fixed inset-0 bg-on-background/40 backdrop-blur-sm z-[120] hidden items-center justify-center p-4"
        id="resetModal" style="display:none">
        <div class="bg-surface-container-lowest rounded-xl w-full max-w-sm shadow-lg border border-error/20 transform transition-all duration-200"
            id="resetModalContent">
            <div class="p-6 flex gap-4 items-start">
                <div class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center shrink-0">
                    <svg class="text-error" stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" height="1.3em" width="1.3em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-headline-md text-headline-md text-on-surface mb-1">Reset Antrean?</h2>
                    <p class="text-on-surface-variant text-sm">Semua data antrean hari ini akan dihapus permanen.
                        Tindakan ini tidak bisa dibatalkan.</p>
                </div>
            </div>
            <div class="p-6 pt-0 flex gap-3 justify-end">
                <button
                    class="px-6 h-11 rounded-lg font-label-bold text-label-bold text-on-surface hover:bg-surface-container-high transition-colors"
                    onclick="closeResetModal()">Batal</button>
                <button
                    class="px-6 h-11 rounded-lg font-label-bold text-label-bold bg-error text-on-error hover:bg-error/90 transition-colors flex items-center gap-2"
                    onclick="doReset()">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em"
                        width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"></path>
                    </svg>
                    Ya, Reset
                </button>
            </div>
        </div>
    </div>

    <script>
        let nomorDilayaniSekarang = <?= $sedang_dilayani ? intval($sedang_dilayani['nomor_antrian']) : 'null' ?>;

        const EYE_SVG = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        const EYE_OFF_SVG = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

        function openPasswordModal() {
            const m = document.getElementById('passwordModal');
            const alertBox = document.getElementById('passAlertBox');
            if (alertBox) alertBox.className = 'hidden';
            ['inputPassLama', 'inputPassBaru', 'inputPassKonfirmasi'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.value = '';
                    el.type = 'password';
                    const btn = el.nextElementSibling;
                    if (btn) {
                        btn.innerHTML = EYE_SVG;
                        btn.title = 'Tampilkan password';
                    }
                }
            });
            m.style.display = 'flex';
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').style.display = 'none';
        }

        function togglePassVis(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = EYE_OFF_SVG;
                btn.title = 'Sembunyikan password';
            } else {
                input.type = 'password';
                btn.innerHTML = EYE_SVG;
                btn.title = 'Tampilkan password';
            }
        }

        async function submitPasswordChange() {
            const nama = document.getElementById('editNamaLengkap').value.trim();
            const passLama = document.getElementById('inputPassLama').value;
            const passBaru = document.getElementById('inputPassBaru').value;
            const passKonfirmasi = document.getElementById('inputPassKonfirmasi').value;
            const alertBox = document.getElementById('passAlertBox');
            const btn = document.getElementById('btnSimpanPassword');

            if (!passLama || !passBaru || !passKonfirmasi) {
                showAlertBox('Harap isi semua kolom password yang berbintang (*).', 'error');
                return;
            }

            if (passBaru.length < 6) {
                showAlertBox('Password baru minimal 6 karakter.', 'error');
                return;
            }

            if (passBaru !== passKonfirmasi) {
                showAlertBox('Konfirmasi password baru tidak sesuai.', 'error');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span>Menyimpan...</span>';

            try {
                const formData = new FormData();
                formData.append('nama_lengkap', nama);
                formData.append('password_lama', passLama);
                formData.append('password_baru', passBaru);
                formData.append('konfirmasi_password', passKonfirmasi);

                const res = await fetch('../api/ganti_password.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: formData
                });
                const data = await res.json();

                if (data.success) {
                    showToast(data.message);
                    closePasswordModal();
                    if (data.nama_lengkap) {
                        const namaEl = document.getElementById('sidebarNamaUser');
                        const initEl = document.getElementById('sidebarInitial');
                        if (namaEl) namaEl.textContent = data.nama_lengkap;
                        if (initEl) initEl.textContent = data.nama_lengkap.charAt(0).toUpperCase();
                    }
                } else {
                    showAlertBox(data.message || 'Gagal mengubah password', 'error');
                }
            } catch (err) {
                showAlertBox('Terjadi kesalahan jaringan atau server.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<span>Simpan Password</span>';
            }
        }

        function showAlertBox(msg, type) {
            const box = document.getElementById('passAlertBox');
            box.textContent = msg;
            if (type === 'error') {
                box.className = 'p-3 rounded-lg text-xs font-medium bg-error-container text-on-error-container border border-error/30';
            } else {
                box.className = 'p-3 rounded-lg text-xs font-medium bg-primary-container/20 text-primary border border-primary/30';
            }
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            document.getElementById('toastMessage').textContent = msg;
            t.classList.remove('-translate-y-20', 'opacity-0');
            t.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                t.classList.remove('translate-y-0', 'opacity-100');
                t.classList.add('-translate-y-20', 'opacity-0');
            }, 3000);
        }

        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        }

        let currentAudio = null;

        function playAudioNomor(nomorInt) {
            if (!nomorInt) return;
            try {
                if (currentAudio) {
                    currentAudio.pause();
                    currentAudio.currentTime = 0;
                }

                const audioSrc = `../audio/nomor ${nomorInt}.mp3`;
                currentAudio = new Audio(audioSrc);

                currentAudio.play().catch(function(err) {
                    console.log('Audio playback info:', err);
                });
            } catch (err) {
                console.log('Audio playback error:', err);
            }
        }

        async function panggilBerikutnya() {
            try {
                const r = await fetch('../api/panggil_berikutnya.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    }
                });
                const d = await r.json();
                if (d.success) {
                    document.getElementById('nomorSekarang').textContent = d.nomor;
                    const namaEl = document.getElementById('namaSekarang');
                    if (d.nama_peserta) {
                        namaEl.textContent = d.nama_peserta;
                        namaEl.classList.remove('hidden');
                    } else {
                        namaEl.textContent = '';
                        namaEl.classList.add('hidden');
                    }
                    document.getElementById('statusLabel').innerHTML = '<svg class="text-sm" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><circle cx="9" cy="9" r="4"></circle><path d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z"></path></svg> Sedang Dilayani';
                    document.getElementById('statusLabel').className = 'inline-flex items-center gap-2 bg-primary-container/20 text-on-primary-container px-4 py-2 rounded-full font-label-bold text-label-bold';
                    nomorDilayaniSekarang = d.nomor_int;
                    playAudioNomor(d.nomor_int);
                    showToast('Nomor ' + d.nomor + ' sedang dipanggil');
                    refreshDaftarTunggu();
                } else {
                    showToast(d.message || 'Tidak ada antrean berikutnya');
                }
            } catch (e) {
                console.error(e);
                showToast('Gagal memanggil antrean');
            }
        }

        async function panggilUlang() {
            try {
                const r = await fetch('../api/panggil_ulang.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    }
                });
                const d = await r.json();
                if (d.success) {
                    playAudioNomor(d.nomor_int);
                    showToast('Memanggil ulang nomor ' + d.nomor);
                } else {
                    showToast(d.message || 'Tidak ada nomor yang sedang dilayani');
                }
            } catch (e) {
                console.error(e);
                showToast('Gagal memanggil ulang');
            }
        }

        function resetAntrean() {
            const modal = document.getElementById('resetModal');
            modal.style.display = 'flex';
        }

        function closeResetModal() {
            document.getElementById('resetModal').style.display = 'none';
        }

        async function doReset() {
            closeResetModal();
            try {
                const r = await fetch('../api/reset_antrian.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    }
                });
                const d = await r.json();
                if (d.success) {
                    showToast(d.message);
                    document.getElementById('nomorSekarang').textContent = '---';
                    const namaEl = document.getElementById('namaSekarang');
                    if (namaEl) { namaEl.textContent = ''; namaEl.classList.add('hidden'); }
                    document.getElementById('statusLabel').innerHTML = '<svg class="text-sm" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><circle cx="9" cy="9" r="4"></circle><path d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z"></path></svg> Belum Ada Antrean';
                    document.getElementById('statusLabel').className = 'inline-flex items-center gap-2 bg-surface-variant/50 text-on-surface-variant px-4 py-2 rounded-full font-label-bold text-label-bold';
                    document.getElementById('sisaAntrean').textContent = '0';
                    document.getElementById('estimasiTunggu').textContent = '~0 mnt';
                    document.getElementById('progressBar').style.width = '0%';
                    document.getElementById('daftarTunggu').innerHTML = '<div class="col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center"><h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ada Antrean</h3><p class="text-on-surface-variant mt-2">Belum ada nomor.</p></div>';
                    nomorDilayaniSekarang = null;
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(d.message || 'Gagal mereset antrean');
                }
            } catch (e) {
                showToast('Gagal: ' + e.message);
            }
        }

        async function refreshDaftarTunggu() {
            try {
                const r = await fetch('../api/status_antrian.php');
                const d = await r.json();
                if (!d.success) return;

                // Update nomor antrean saat ini & status label & nama peserta
                const nomorSekarangEl = document.getElementById('nomorSekarang');
                const namaSekarangEl = document.getElementById('namaSekarang');
                const statusLabelEl = document.getElementById('statusLabel');
                if (d.sedang_dilayani) {
                    nomorSekarangEl.textContent = d.sedang_dilayani.nomor;
                    if (d.sedang_dilayani.nama_peserta) {
                        namaSekarangEl.textContent = d.sedang_dilayani.nama_peserta;
                        namaSekarangEl.classList.remove('hidden');
                    } else {
                        namaSekarangEl.textContent = '';
                        namaSekarangEl.classList.add('hidden');
                    }
                    statusLabelEl.innerHTML = '<svg class="text-sm" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><circle cx="9" cy="9" r="4"></circle><path d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z"></path></svg> Sedang Dilayani';
                    statusLabelEl.className = 'inline-flex items-center gap-2 bg-primary-container/20 text-on-primary-container px-4 py-2 rounded-full font-label-bold text-label-bold';
                    nomorDilayaniSekarang = d.sedang_dilayani.nomor_int;
                } else {
                    nomorSekarangEl.textContent = '---';
                    namaSekarangEl.textContent = '';
                    namaSekarangEl.classList.add('hidden');
                    statusLabelEl.innerHTML = '<svg class="text-sm" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><circle cx="9" cy="9" r="4"></circle><path d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z"></path></svg> Belum Ada Antrean';
                    statusLabelEl.className = 'inline-flex items-center gap-2 bg-surface-variant/50 text-on-surface-variant px-4 py-2 rounded-full font-label-bold text-label-bold';
                    nomorDilayaniSekarang = null;
                }

                // Update statistik
                document.getElementById('sisaAntrean').textContent = d.statistik.sisa_menunggu;
                document.getElementById('estimasiTunggu').textContent = '~' + d.statistik.estimasi_tunggu_menit + ' mnt';
                const p = d.statistik.total_hari_ini > 0 ? Math.round(((d.statistik.total_hari_ini - d.statistik.sisa_menunggu) / d.statistik.total_hari_ini) * 100) : 0;
                document.getElementById('progressBar').style.width = p + '%';

                // Update daftar tunggu dengan sanitasi XSS (escapeHtml)
                const c = document.getElementById('daftarTunggu');
                if (d.daftar_menunggu.length === 0) {
                    c.innerHTML = '<div class="col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center"><h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ada Antrean</h3><p class="text-on-surface-variant mt-2">Belum ada nomor.</p></div>';
                } else {
                    c.innerHTML = d.daftar_menunggu.map(i => {
                        const isP = i.is_prioritas === 1 || i.is_prioritas === true;
                        const borderClass = isP ? 'border-amber-500 bg-amber-500/5 shadow-sm' : 'border-outline-variant/30';
                        const numBg = isP ? 'bg-amber-500 text-white font-bold' : 'bg-surface-container text-on-surface';
                        const badge = isP
                            ? '<span class="bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-label-bold flex items-center gap-1.5 shadow-sm"><svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>Prioritas</span>'
                            : '<span class="bg-surface-variant/50 text-on-surface-variant px-3 py-1 rounded-full text-xs font-label-bold">Menunggu</span>';
                        const btnAction = isP
                            ? `<button onclick="setPrioritas(${parseInt(i.id, 10)}, 0)" title="Batalkan prioritas" class="px-2.5 py-1 rounded-lg border border-amber-500/30 text-amber-700 dark:text-amber-300 hover:bg-amber-500/20 text-xs font-label-bold transition-all">Batal Prioritas</button>`
                            : `<button onclick="setPrioritas(${parseInt(i.id, 10)}, 1)" title="Jadikan prioritas urgent (naik duluan)" class="px-3 py-1.5 rounded-lg bg-amber-500/10 hover:bg-amber-500 text-amber-800 hover:text-white dark:text-amber-300 font-label-bold text-xs flex items-center gap-1.5 transition-all active:scale-95"><svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>Prioritas</button>`;
                        const namaHtml = i.nama_peserta ? `<p class="text-sm text-on-surface-variant font-medium">${escapeHtml(i.nama_peserta)}</p>` : '';

                        return `<div class="bg-surface-container-lowest border ${borderClass} rounded-xl p-4 flex items-center justify-between hover:border-primary/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 ${numBg} flex items-center justify-center rounded-lg font-headline-md text-headline-md">${escapeHtml(i.nomor)}</div>
                        <div>
                            <p class="font-label-bold text-label-bold text-on-surface">${escapeHtml(i.jam_daftar || formatJam(i.waktu_daftar))}</p>
                            ${namaHtml}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        ${badge}
                        ${btnAction}
                    </div>
                </div>`;
                    }).join('');
                }
            } catch (e) { }
        }

        async function setPrioritas(id, status) {
            try {
                const f = new FormData();
                f.append('id', id);
                f.append('is_prioritas', status);
                const r = await fetch('../api/set_prioritas.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: f
                });
                const d = await r.json();
                if (d.success) {
                    showToast(d.message);
                    refreshDaftarTunggu();
                } else {
                    showToast(d.message || 'Gagal mengatur prioritas');
                }
            } catch (e) {
                showToast('Gagal: ' + e.message);
            }
        }

        function formatJam(str) {
            if (!str) return '-';
            const parts = str.split(' ');
            if (parts.length === 2) {
                return parts[1].substring(0, 5);
            }
            return str;
        }

        // Auto polling setiap 3 detik agar selalu sinkron dengan database
        setInterval(refreshDaftarTunggu, 3000);
    </script>
</body>

</html>