<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
redirect_jika_belum_login('../');

$hari_ini = tanggal_hari_ini();
$stmt = $pdo->prepare("SELECT id, nomor_antrian, status, nama_peserta FROM antrian WHERE tanggal = ? ORDER BY nomor_antrian ASC");
$stmt->execute([$hari_ini]);
$antrian_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

$status_map = [];
foreach ($antrian_list as $row) {
    $num = (int)$row['nomor_antrian'];
    $status_map[$num] = [
        'id' => (int)$row['id'],
        'status' => $row['status'],
        'nama' => $row['nama_peserta'] ?? ''
    ];
}
?>
<!DOCTYPE html>
<html lang="id" style="">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?= get_csrf_token() ?>" />
    <link rel="icon" href="../images/logo.png" type="image/png">
    <link href="../css/style.css" rel="stylesheet" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Terbitkan Nomor Antrian - Posyandu Kita</title>
    <style>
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
                <a class="h-full flex items-center text-on-surface-variant hover:text-primary transition-colors active:scale-95 duration-200"
                    href="../dashboard_antrian_admin_updated_layout/index.php">
                    <span class="font-body-md text-body-md">Dashboard</span>
                </a>
                <a class="h-full flex items-center text-primary font-bold border-b-2 border-primary hover:text-primary transition-colors active:scale-95 duration-200"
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
        <!-- SideNavBar (Web) -->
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
                <a class="text-on-surface-variant mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 rounded-lg"
                    href="../dashboard_antrian_admin_updated_layout/index.php">
                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                    </svg>
                    <span class="font-label-bold text-label-bold">Dashboard</span>
                </a>
                <a class="bg-secondary-container text-on-secondary-container rounded-lg mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150"
                    href="../halaman_terbitkan_nomor_updated_layout/index.php">
                    <svg class="icon-filled" stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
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
            <!-- Mobile Header -->
            <div
                class="md:hidden px-margin-mobile py-4 border-b border-outline-variant bg-surface-container-lowest flex justify-between items-center">
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">Terbitkan Nomor</h1>
                <button class="p-2 text-on-surface"><svg stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"></path>
                    </svg></button>
            </div>
            <!-- Desktop Header -->
            <div class="hidden md:block px-margin-desktop py-8 max-w-[1200px] mx-auto w-full mt-[80px]">
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Terbitkan Nomor Antrian</h1>
            </div>
            <!-- Content -->
            <div
                class="px-margin-mobile md:px-margin-desktop w-full max-w-[1200px] mx-auto py-stack-gap pb-32 md:pb-8 flex items-center justify-center">
                <div
                    class="w-full max-w-2xl bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,78,69,0.1)] p-8 border border-outline-variant/30 text-center relative overflow-hidden">
                    <!-- Decorative Elements -->
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary-container/20 rounded-bl-full -z-10"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-secondary-container/20 rounded-tr-full -z-10">
                    </div>
                    <h2
                        class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-2">
                        Terbitkan Nomor Antrian</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-8">Masukkan nomor antrian manual (Nomor 1 sampai 50)
                        untuk menerbitkan tiket peserta posyandu baru ke dalam sistem.</p>
                    <form class="flex flex-col gap-6 items-center w-full" id="issueForm"
                        onsubmit="event.preventDefault(); terbitkanNomor();">
                        <div class="w-full max-w-sm">
                            <label class="sr-only" for="queueNumber">Nomor Antrian</label>
                            <div class="relative">
                                <input
                                    class="w-full h-24 text-center text-[4rem] font-bold text-primary bg-surface-container-low border-2 border-outline-variant rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-outline-variant"
                                    id="queueNumber" max="50" min="1" placeholder="01" required="" type="number">
                            </div>
                            <span class="text-xs text-on-surface-variant mt-1.5 block">Batas nomor: 01 - 50</span>
                            <!-- Live Hint Deteksi Status Nomor (Tersedia / Aktif / Masuk Reaktivasi) -->
                            <div id="numberStatusHint" class="hidden mt-2 text-left"></div>
                        </div>
                        <div class="w-full max-w-sm">
                            <input
                                class="w-full h-14 text-center bg-surface-container-low border-2 border-outline-variant rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all placeholder:text-outline-variant font-body-md text-body-md"
                                id="namaPeserta" placeholder="Nama peserta (opsional)" type="text">
                        </div>
                        <!-- Priority Toggle -->
                        <div
                            class="w-full max-w-sm flex items-center justify-between p-4 bg-amber-500/10 border-2 border-amber-500/30 rounded-xl hover:border-amber-500/60 transition-colors">
                            <label for="isPrioritas"
                                class="flex items-center gap-3 cursor-pointer select-none text-left">
                                <span class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center shadow-sm shrink-0">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M7 2v11h3v9l7-12h-4l3-8z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="font-label-bold text-label-bold text-on-surface block">Antrean Prioritas</span>
                                    <span class="text-xs text-on-surface-variant">Lansia, ibu hamil, atau balita (naik duluan)</span>
                                </div>
                            </label>
                            <input type="checkbox" id="isPrioritas" class="w-6 h-6 accent-amber-600 cursor-pointer">
                        </div>
                        <!-- Toggle Langsung Selesai -->
                        <div
                            class="w-full max-w-sm flex items-center justify-between p-4 bg-teal-500/10 border-2 border-teal-500/30 rounded-xl hover:border-teal-500/60 transition-colors">
                            <label for="isLangsungSelesai"
                                class="flex items-center gap-3 cursor-pointer select-none text-left">
                                <span class="w-7 h-7 rounded-lg bg-teal-600 text-white flex items-center justify-center font-bold text-xs">
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3 3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4 9.91 6.09 12 8.18V4z"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="font-label-bold text-label-bold text-on-surface block">Langsung
                                        Selesai</span>
                                    <span class="text-xs text-on-surface-variant">Tidak masuk antrian & tidak
                                        bersuara</span>
                                </div>
                            </label>
                            <input type="checkbox" id="isLangsungSelesai"
                                class="w-6 h-6 accent-teal-600 cursor-pointer">
                        </div>
                        <button
                            id="btnSubmitTerbitkan"
                            class="w-full max-w-sm h-14 bg-primary hover:bg-primary-container text-on-primary font-label-bold text-label-bold rounded-full transition-all active:scale-[0.98] shadow-sm flex items-center justify-center gap-2"
                            type="submit">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z">
                                </path>
                            </svg>
                            Terbitkan Nomor
                        </button><button type="button" onclick="resetForm()"
                            class="w-full max-w-sm h-14 border-2 border-error text-error hover:bg-error-container/10 font-label-bold text-label-bold rounded-full transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z">
                                </path>
                            </svg>
                            Hapus Nomor
                        </button>
                    </form>
                    <!-- Success Message -->
                    <div class="hidden absolute inset-0 bg-surface-container-lowest/95 backdrop-blur-sm flex flex-col items-center justify-center p-8 z-10 transition-opacity duration-300"
                        id="successMessage">
                        <div
                            class="w-20 h-20 bg-primary-container text-on-primary-container rounded-full flex items-center justify-center mb-6">
                            <svg class="text-[40px]" stroke="currentColor" fill="currentColor" stroke-width="0"
                                viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                                </path>
                            </svg>
                        </div>
                        <h2 class="font-headline-md text-headline-md text-primary mb-4" id="successText">Berhasil</h2>
                        <button
                            class="px-8 h-12 bg-surface-container-high hover:bg-surface-variant text-on-surface font-label-bold text-label-bold rounded-full transition-all active:scale-95"
                            onclick="resetForm()">
                            Kembali
                        </button>
                    </div>
                    <div class="hidden mt-4 bg-error-container border border-error rounded-lg p-4 text-on-error-container font-body-md text-body-md"
                        id="errorMessage"></div>
                </div>
            </div>
        </main>
    </div>
    <!-- BottomNavBar (Mobile) -->
    <nav class="md:hidden bg-surface-container-lowest shadow-[0_-2px_8px_rgba(0,0,0,0.05)] fixed bottom-0 w-full z-50">
        <div class="flex justify-around items-center h-[80px] pb-2">
            <a class="flex flex-col items-center justify-center w-full h-full text-on-surface-variant"
                href="../dashboard_antrian_admin_updated_layout/index.php">
                <svg class="mb-1" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                    style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill="none" d="M0 0h24v24H0z"></path>
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                </svg>
                <span class="text-xs font-label-bold">Dashboard</span>
            </a>
            <a class="flex flex-col items-center justify-center w-full h-full text-primary"
                href="../halaman_terbitkan_nomor_updated_layout/index.php">
                <div class="bg-secondary-container rounded-full px-4 py-1 mb-1 flex items-center justify-center">
                    <svg class="icon-filled text-on-secondary-container" stroke="currentColor" fill="currentColor"
                        stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                        height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M22 10V6a2 2 0 0 0-2-2H4c-1.1 0-1.99.89-1.99 2v4c1.1 0 1.99.9 1.99 2s-.89 2-2 2v4c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-4c-1.1 0-2-.9-2-2s.9-2 2-2zm-9 7.5h-2v-2h2v2zm0-4.5h-2v-2h2v2zm0-4.5h-2v-2h2v2z">
                        </path>
                    </svg>
                </div>
                <span class="text-xs font-label-bold font-bold">Terbitkan</span>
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
        class="bg-surface-container dark:bg-surface-container-highest w-full py-8 md:pl-64 z-30 relative hidden md:block">
        <div
            class="flex flex-col md:flex-row justify-between items-center px-margin-desktop w-full max-w-[1200px] mx-auto">
            <div class="font-label-bold text-label-bold text-on-surface mb-4 md:mb-0">
                © 2026 Posyandu Kita. Selalu Menjaga Kesehatan Masyarakat.
            </div>
            <div class="flex gap-6">
                <a class="text-on-surface-variant hover:underline font-body-md text-body-md"
                    href="../halaman_panduan_pengguna_updated_layout/index.php">Panduan Pengguna</a>
            </div>
        </div>
    </footer>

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
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Simpan Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast -->
    <div class="fixed top-4 left-1/2 transform -translate-x-1/2 bg-surface-container-highest border border-outline text-on-surface px-6 py-3 rounded-lg shadow-md font-label-bold text-label-bold flex items-center gap-2 z-[130] transition-all duration-300 -translate-y-20 opacity-0 pointer-events-none"
        id="toast">
        <svg class="text-primary" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" height="1em" width="1em"><path fill="none" d="M0 0h24v24H0z"></path><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path></svg>
        <span id="toastMessage"></span>
    </div>

    <script>
        const EYE_SVG = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        const EYE_OFF_SVG = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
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

            const origBtnHtml = btn.innerHTML;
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
                btn.innerHTML = origBtnHtml;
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

        let statusMapHariIni = <?= json_encode($status_map) ?>;

        const queueInput = document.getElementById('queueNumber');
        const hintBox = document.getElementById('numberStatusHint');
        const btnSubmit = document.getElementById('btnSubmitTerbitkan');

        function checkNumberStatus(val) {
            if (!hintBox) return;
            const n = parseInt(val, 10);
            if (isNaN(n) || n < 1 || n > 50) {
                hintBox.className = 'hidden';
                hintBox.innerHTML = '';
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                return;
            }

            const formattedNum = String(n).padStart(3, '0');
            const data = statusMapHariIni[n];

            if (data && (data.status === 'selesai' || data.status === 'dilewati')) {
                // Masuk ke Reaktivasi: Tolak penerbitan manual
                hintBox.className = 'mt-2.5 p-3 rounded-xl bg-blue-500/10 border border-blue-500/30 text-blue-900 text-left';
                hintBox.innerHTML = `
                    <div class="flex items-start gap-2.5">
                        <svg class="text-blue-700 shrink-0 mt-0.5" width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                        <div class="flex-1">
                            <div class="font-bold text-xs text-blue-900">Nomor ${formattedNum} Masuk Daftar Reaktivasi</div>
                            <p class="text-[11px] text-blue-700 mt-0.5">Nomor ini sudah selesai/dilewati hari ini dan <strong>tidak dapat diterbitkan ulang</strong>. Aktifkan kembali lewat menu Reaktivasi jika peserta hadir.</p>
                            <a href="../halaman_reaktivasi_nomor/index.php" class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 bg-blue-700 hover:bg-blue-800 text-white rounded-md text-[11px] font-bold transition-all shadow-sm">
                                Buka Menu Reaktivasi Nomor →
                            </a>
                        </div>
                    </div>
                `;
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                }
            } else if (data && (data.status === 'menunggu' || data.status === 'dilayani')) {
                // Sedang aktif dalam antrean
                hintBox.className = 'mt-2.5 p-3 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-900 text-left';
                hintBox.innerHTML = `
                    <div class="flex items-start gap-2">
                        <svg class="text-amber-700 shrink-0 mt-0.5" width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                        <div class="flex-1">
                            <div class="font-bold text-xs text-amber-900">Nomor ${formattedNum} Sedang Aktif</div>
                            <p class="text-[11px] text-amber-800 mt-0.5">Nomor ini saat ini berstatus <strong>${data.status}</strong> dalam antrean hari ini.</p>
                        </div>
                    </div>
                `;
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                }
            } else {
                // Tersedia untuk diterbitkan
                hintBox.className = 'mt-2 px-3 py-1.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 text-xs flex items-center gap-1.5';
                hintBox.innerHTML = `
                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    <span>Nomor <strong>${formattedNum}</strong> tersedia untuk diterbitkan</span>
                `;
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        if (queueInput) {
            queueInput.addEventListener('input', function() {
                checkNumberStatus(this.value);
            });
        }

        async function terbitkanNomor() {
            const n = document.getElementById('queueNumber').value;
            const nm = document.getElementById('namaPeserta').value;
            const isP = document.getElementById('isPrioritas').checked ? '1' : '0';
            const isLS = document.getElementById('isLangsungSelesai').checked ? '1' : '0';
            const e = document.getElementById('errorMessage');
            e.classList.add('hidden');

            const numVal = parseInt(n, 10);
            if (isNaN(numVal) || numVal < 1 || numVal > 50) {
                e.textContent = 'Nomor antrean harus antara 1 sampai 50.';
                e.classList.remove('hidden');
                return;
            }

            // Validasi lokal sebelum kirim ke server
            if (statusMapHariIni[numVal]) {
                const st = statusMapHariIni[numVal].status;
                if (st === 'selesai' || st === 'dilewati') {
                    checkNumberStatus(numVal);
                    return;
                }
            }

            try {
                const f = new FormData();
                f.append('nomor', n);
                f.append('nama', nm);
                f.append('is_prioritas', isP);
                f.append('langsung_selesai', isLS);
                const r = await fetch('../api/terbitkan_nomor.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: f
                });
                const d = await r.json();
                if (d.success) {
                    // Update cache status lokal
                    statusMapHariIni[numVal] = {
                        status: isLS === '1' ? 'selesai' : 'menunggu',
                        nama: nm
                    };

                    // Update counter ringkasan jika ada
                    const statTersedia = document.getElementById('statTersedia');
                    const statAktif = document.getElementById('statAktif');
                    const statReaktivasi = document.getElementById('statReaktivasi');
                    if (statTersedia) statTersedia.textContent = Math.max(0, parseInt(statTersedia.textContent || '0') - 1);
                    if (isLS === '1') {
                        if (statReaktivasi) statReaktivasi.textContent = parseInt(statReaktivasi.textContent || '0') + 1;
                    } else {
                        if (statAktif) statAktif.textContent = parseInt(statAktif.textContent || '0') + 1;
                    }

                    let label = 'Nomor ' + d.nomor;
                    if (d.langsung_selesai) {
                        label += ' (Langsung Selesai)';
                    } else if (isP === '1') {
                        label += ' (PRIORITAS)';
                    }
                    label += ' Berhasil Diterbitkan';
                    document.getElementById('successText').textContent = label;
                    document.getElementById('successMessage').classList.remove('hidden');
                } else {
                    if (d.is_reaktivasi) {
                        e.innerHTML = `
                            <div class="flex items-start gap-2 text-left">
                                <svg class="text-error shrink-0 mt-0.5" width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                <div>
                                    <div class="font-bold">${escapeHtml(d.message)}</div>
                                    <p class="text-xs mt-1 opacity-90">Nomor ini tidak bisa diterbitkan ulang kecuali saat reset antrean harian.</p>
                                    <a href="../halaman_reaktivasi_nomor/index.php" class="inline-flex items-center gap-1.5 mt-2.5 px-3 py-1.5 bg-primary text-on-primary rounded-lg text-xs font-bold hover:bg-primary-container transition-all">
                                        Buka Menu Reaktivasi Nomor →
                                    </a>
                                </div>
                            </div>
                        `;
                    } else {
                        e.textContent = d.message;
                    }
                    e.classList.remove('hidden');
                }
            } catch (err) {
                e.textContent = 'Terjadi kesalahan saat menerbitkan nomor.';
                e.classList.remove('hidden');
            }
        }

        function resetForm() {
            document.getElementById('queueNumber').value = '';
            document.getElementById('namaPeserta').value = '';
            document.getElementById('isPrioritas').checked = false;
            document.getElementById('isLangsungSelesai').checked = false;
            document.getElementById('successMessage').classList.add('hidden');
            document.getElementById('errorMessage').classList.add('hidden');
            checkNumberStatus('');
            document.getElementById('queueNumber').focus();
        }
    </script>
</body>

</html>