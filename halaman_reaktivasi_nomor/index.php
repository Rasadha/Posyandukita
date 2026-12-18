<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
redirect_jika_belum_login('../');

$hari_ini = tanggal_hari_ini();
$stmt = $pdo->prepare("SELECT id, nomor_antrian, nama_peserta, status, waktu_selesai FROM antrian WHERE tanggal = ? AND status IN ('selesai', 'dilewati') ORDER BY waktu_selesai DESC");
$stmt->execute([$hari_ini]);
$daftar_selesai = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id" style="">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?= get_csrf_token() ?>" />
    <link rel="icon" href="../images/logo.png" type="image/png">
    <link href="../css/style.css" rel="stylesheet" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Reaktivasi Nomor Antrian - Posyandu Kita</title>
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
                <a class="h-full flex items-center text-on-surface-variant hover:text-primary transition-colors active:scale-95 duration-200"
                    href="../dashboard_antrian_admin_updated_layout/index.php">
                    <span class="font-body-md text-body-md">Dashboard</span>
                </a>
                <a class="h-full flex items-center text-on-surface-variant hover:text-primary transition-colors active:scale-95 duration-200"
                    href="../halaman_terbitkan_nomor_updated_layout/index.php">
                    <span class="font-body-md text-body-md">Terbitkan Nomor</span>
                </a>
                <a class="h-full flex items-center text-primary font-bold border-b-2 border-primary hover:text-primary transition-colors active:scale-95 duration-200"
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
                <a class="bg-secondary-container text-on-secondary-container rounded-lg mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150"
                    href="../halaman_reaktivasi_nomor/index.php">
                    <svg class="icon-filled" stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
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
            <div class="md:hidden px-margin-mobile py-4 border-b border-outline-variant bg-surface-container-lowest">
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">Reaktivasi Nomor Antrian
                </h1>
                <p class="text-on-surface-variant mt-1">Kelola nomor antrian fisik yang telah selesai.</p>
            </div>
            <div class="hidden md:block px-margin-desktop py-8 max-w-[1200px] mx-auto w-full mt-[80px]">
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Reaktivasi Nomor Antrian</h1>
                <p class="text-on-surface-variant mt-2 text-lg">Daftar nomor antrian dengan status "Selesai". Aktifkan
                    kembali untuk digunakan ulang.</p>
            </div>
            <div class="px-margin-mobile md:px-margin-desktop w-full max-w-[1200px] mx-auto py-stack-gap pb-32 md:pb-8">
                <!-- Info Banner -->
                <div
                    class="bg-surface-container-low border border-outline-variant rounded-xl p-4 flex gap-4 items-start mb-6">
                    <svg class="text-primary mt-1" stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z">
                        </path>
                    </svg>
                    <div>
                        <h3 class="font-label-bold text-label-bold text-on-surface">Petunjuk Reaktivasi</h3>
                        <p class="text-on-surface-variant mt-1">Pastikan kartu fisik nomor antrian sudah dikembalikan ke
                            meja pendaftaran sebelum melakukan reaktivasi di sistem.</p>
                    </div>
                </div>

                <!-- Search & Filter Bar -->
                <div
                    class="mb-6 bg-surface-container-lowest border border-outline-variant rounded-xl p-4 shadow-sm flex flex-col sm:flex-row gap-4 items-center justify-between">
                    <div class="relative w-full sm:max-w-md">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none"
                            stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                            style="display:inline-block;vertical-align:middle" height="1.2em" width="1.2em"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill="none" d="M0 0h24v24H0z"></path>
                            <path
                                d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z">
                            </path>
                        </svg>
                        <input type="text" id="searchInput" oninput="filterCards()"
                            placeholder="Cari nomor antrean atau nama peserta..."
                            class="w-full h-12 pl-12 pr-10 rounded-lg bg-surface-container-low border border-outline-variant text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none transition-colors font-body-md text-body-md" />
                        <button id="clearSearchBtn" onclick="clearSearch()"
                            class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface p-1">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                height="1.2em" width="1.2em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z">
                                </path>
                            </svg>
                        </button>
                    </div>
                    <div class="text-sm font-label-bold text-on-surface-variant w-full sm:w-auto text-right">
                        Menampilkan <span id="countVisible"
                            class="text-primary font-bold"><?= count($daftar_selesai) ?></span> nomor
                    </div>
                </div>

                <!-- Grid -->
                <div id="gridReaktivasi" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                    <div id="noSearchResult"
                        class="hidden col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center">
                        <svg class="text-6xl text-outline mb-4" stroke="currentColor" fill="currentColor"
                            stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                            height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path fill="none" d="M0 0h24v24H0z"></path>
                            <path
                                d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z">
                            </path>
                        </svg>
                        <h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ditemukan</h3>
                        <p class="text-on-surface-variant max-w-md mt-2">Tidak ada nomor antrean atau nama peserta yang
                            cocok dengan kata kunci pencarian.</p>
                    </div>
                    <?php if (empty($daftar_selesai)): ?>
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
                            <h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ada Nomor</h3>
                            <p class="text-on-surface-variant max-w-md mt-2">Saat ini tidak ada nomor antrian dengan status
                                selesai yang perlu direaktivasi.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($daftar_selesai as $item): ?>
                            <div class="card-reaktivasi bg-surface-container-lowest rounded-xl p-6 border border-outline-variant shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between h-full relative overflow-hidden group"
                                id="card-<?= $item['id'] ?>"
                                data-nomor="<?= str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?> <?= $item['nomor_antrian'] ?>"
                                data-nama="<?= htmlspecialchars(strtolower($item['nama_peserta'] ?? '')) ?>">
                                <div
                                    class="absolute -right-8 -top-8 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:bg-primary-container transition-colors duration-500">
                                </div>
                                <div class="relative z-10">
                                    <div class="flex justify-between items-start mb-4">
                                        <div
                                            class="bg-tertiary-container text-on-tertiary rounded-lg px-3 py-1 font-label-bold text-sm inline-flex items-center gap-1">
                                            <svg class="text-[16px]" stroke="currentColor" fill="currentColor" stroke-width="0"
                                                viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                                                height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                                <path fill="none" d="M0 0h24v24H0z"></path>
                                                <path
                                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                                                </path>
                                            </svg> <?= $item['status'] === 'selesai' ? 'Selesai' : 'Dilewati' ?>
                                        </div>
                                    </div>
                                    <div class="flex items-end gap-2 mb-2">
                                        <span
                                            class="font-headline-lg text-headline-lg text-on-surface text-5xl"><?= str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?></span>
                                    </div>
                                    <p class="text-on-surface-variant mb-6 text-sm">Waktu selesai:
                                        <?= $item['waktu_selesai'] ? date('H:i', strtotime($item['waktu_selesai'])) . ' WIB' : '-' ?><br><?= $item['nama_peserta'] ? 'Peserta Posyandu: <strong class="text-on-surface">' . htmlspecialchars($item['nama_peserta']) . '</strong>' : '' ?>
                                    </p>
                                </div>
                                <button
                                    class="w-full bg-primary text-on-primary font-label-bold text-label-bold h-[56px] rounded-lg flex items-center justify-center gap-2 hover:bg-on-primary-fixed-variant transition-colors active:scale-95 duration-150 z-10 relative shadow-sm"
                                    onclick="openModal(<?= $item['id'] ?>, '<?= str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?>')">
                                    <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24"
                                        style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill="none" d="M0 0h24v24H0V0z"></path>
                                        <path
                                            d="M12 5V2L8 6l4 4V7c3.31 0 6 2.69 6 6 0 2.97-2.17 5.43-5 5.91v2.02c3.95-.49 7-3.85 7-7.93 0-4.42-3.58-8-8-8zM6 13c0-1.65.67-3.15 1.76-4.24L6.34 7.34A8.014 8.014 0 0 0 4 13c0 4.08 3.05 7.44 7 7.93v-2.02c-2.83-.48-5-2.94-5-5.91z">
                                        </path>
                                    </svg>
                                    Aktifkan Kembali
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
            <a class="flex flex-col items-center justify-center w-full h-full text-primary"
                href="../halaman_reaktivasi_nomor/index.php">
                <div class="bg-secondary-container rounded-full px-4 py-1 mb-1 flex items-center justify-center">
                    <svg class="icon-filled text-on-secondary-container" stroke="currentColor" fill="currentColor"
                        stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                        height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M17.65 6.35A7.958 7.958 0 0 0 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0 1 12 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z">
                        </path>
                    </svg>
                </div>
                <span class="text-xs font-label-bold font-bold">Reaktivasi</span>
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
    <!-- Modal -->
    <div class="fixed inset-0 bg-on-background/40 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4"
        id="confirmationModal">
        <div class="bg-surface-container-lowest rounded-xl w-full max-w-md shadow-lg border border-primary/20 transform scale-95 opacity-0 transition-all duration-200"
            id="modalContent">
            <div class="p-6 pb-0 flex gap-4 items-start">
                <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center shrink-0">
                    <svg class="text-on-secondary-container icon-filled" stroke="currentColor" fill="currentColor"
                        stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                        height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-headline-md text-headline-md text-on-surface mb-1">Konfirmasi Reaktivasi</h2>
                    <p class="text-on-surface-variant">Anda akan mengaktifkan kembali nomor antrian <strong
                            class="text-on-surface" id="modalQueueNumber">---</strong>.</p>
                </div>
            </div>
            <div class="p-6 py-4">
                <div class="bg-surface-container-low p-4 rounded-lg border border-outline-variant mt-2">
                    <p class="text-sm text-on-surface-variant flex items-start gap-2">
                        <svg class="text-[20px] text-primary shrink-0" stroke="currentColor" fill="currentColor"
                            stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                            height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                            <path fill="none" d="M0 0h24v24H0z"></path>
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                            </path>
                        </svg>
                        <span>Tindakan ini akan mengembalikan nomor ke dalam daftar tunggu aktif. Pastikan kartu fisik
                            telah tersedia di meja pendaftaran.</span>
                    </p>
                </div>
            </div>
            <div class="p-6 pt-0 flex gap-3 justify-end mt-4">
                <button
                    class="px-6 h-[48px] rounded-lg font-label-bold text-label-bold text-primary hover:bg-surface-container-highest transition-colors active:scale-95 duration-150"
                    onclick="closeModal()">
                    Batal
                </button>
                <button
                    class="px-6 h-[48px] rounded-lg font-label-bold text-label-bold bg-primary text-on-primary hover:bg-on-primary-fixed-variant transition-colors active:scale-95 duration-150 flex items-center gap-2"
                    onclick="confirmActivation()">
                    <svg class="text-[20px]" stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"></path>
                    </svg>
                    Ya, Aktifkan
                </button>
            </div>
        </div>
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
        const modal = document.getElementById('confirmationModal');
        const modalContent = document.getElementById('modalContent');
        const modalNumberEl = document.getElementById('modalQueueNumber');
        const toast = document.getElementById('toast');
        let currentId = null;
        let currentNomor = null;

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

        function openModal(id, nomor) {
            currentId = id;
            currentNomor = nomor;
            modalNumberEl.textContent = nomor;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModal() {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                currentId = null;
            }, 200);
        }

        function filterCards() {
            const query = document.getElementById('searchInput').value.toLowerCase().trim();
            const clearBtn = document.getElementById('clearSearchBtn');
            const cards = document.querySelectorAll('.card-reaktivasi');
            const noResult = document.getElementById('noSearchResult');
            const countVisibleEl = document.getElementById('countVisible');

            if (query) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }

            let visibleCount = 0;
            cards.forEach(card => {
                const nomor = (card.getAttribute('data-nomor') || '').toLowerCase();
                const nama = (card.getAttribute('data-nama') || '').toLowerCase();
                if (nomor.includes(query) || nama.includes(query)) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });

            if (countVisibleEl) countVisibleEl.textContent = visibleCount;

            if (noResult) {
                if (visibleCount === 0 && cards.length > 0) {
                    noResult.classList.remove('hidden');
                } else {
                    noResult.classList.add('hidden');
                }
            }
        }

        function clearSearch() {
            const input = document.getElementById('searchInput');
            input.value = '';
            filterCards();
            input.focus();
        }

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        }

        async function confirmActivation() {
            try {
                const f = new FormData();
                f.append('id', currentId);
                const r = await fetch('../api/reaktivasi.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: f
                });
                const d = await r.json();
                closeModal();
                if (d.success) {
                    showToast(d.message);
                    const c = document.getElementById('card-' + currentId);
                    if (c) {
                        c.style.transition = 'all 0.3s';
                        c.style.opacity = '0';
                        c.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            c.remove();
                            filterCards();
                        }, 300);
                    }
                } else {
                    showToast(d.message);
                }
            } catch (e) {
                closeModal();
                showToast('Terjadi kesalahan saat mengaktifkan nomor.');
            }
        }

        function showToast(message) {
            document.getElementById('toastMessage').textContent = message;
            toast.classList.remove('-translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('-translate-y-20', 'opacity-0');
            }, 3000);
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Background polling silent setiap 3 detik (sama persis seperti layar_tampilan_publik tanpa ubah UI)
        let lastReaktivasiHash = '';

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        async function pollReaktivasi() {
            if (currentId !== null) return;

            try {
                const res = await fetch('../api/daftar_reaktivasi.php');
                const result = await res.json();
                if (!result.success) return;

                const newHash = JSON.stringify(result.data);
                if (newHash === lastReaktivasiHash) return;
                lastReaktivasiHash = newHash;

                renderReaktivasiSilent(result.data);
            } catch (e) {}
        }

        function renderReaktivasiSilent(items) {
            const grid = document.getElementById('gridReaktivasi');
            const countEl = document.getElementById('countVisible');
            if (!grid) return;

            if (!items || items.length === 0) {
                grid.innerHTML = `
                    <div id="noSearchResult" class="hidden col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center">
                        <svg class="text-6xl text-outline mb-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path></svg>
                        <h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ditemukan</h3>
                        <p class="text-on-surface-variant max-w-md mt-2">Tidak ada nomor antrean atau nama peserta yang cocok dengan kata kunci pencarian.</p>
                    </div>
                    <div class="col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center">
                        <svg class="text-6xl text-outline mb-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M19 3H4.99c-1.11 0-1.98.89-1.98 2L3 19c0 1.1.88 2 1.99 2H19c1.1 0 2-.9 2-2V5a2 2 0 0 0-2-2zm0 12h-4c0 1.66-1.35 3-3 3s-3-1.34-3-3H4.99V5H19v10z"></path></svg>
                        <h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ada Nomor</h3>
                        <p class="text-on-surface-variant max-w-md mt-2">Saat ini tidak ada nomor antrian dengan status selesai yang perlu direaktivasi.</p>
                    </div>
                `;
                if (countEl) countEl.textContent = '0';
                return;
            }

            let cardsHtml = `
                <div id="noSearchResult" class="hidden col-span-full bg-surface-container-lowest rounded-xl p-12 border border-outline-variant flex flex-col items-center justify-center text-center">
                    <svg class="text-6xl text-outline mb-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path fill="none" d="M0 0h24v24H0z"></path><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"></path></svg>
                    <h3 class="font-headline-md text-headline-md text-on-surface">Tidak Ditemukan</h3>
                    <p class="text-on-surface-variant max-w-md mt-2">Tidak ada nomor antrean atau nama peserta yang cocok dengan kata kunci pencarian.</p>
                </div>
            `;

            items.forEach(item => {
                const namaEscaped = escapeHtml(item.nama_peserta);
                const statusBadge = item.status === 'selesai' ? 'Selesai' : 'Dilewati';
                cardsHtml += `
                    <div class="card-reaktivasi bg-surface-container-lowest rounded-xl p-6 border border-outline-variant shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between h-full relative overflow-hidden group"
                        id="card-${item.id}"
                        data-nomor="${item.nomor} ${item.nomor_int}"
                        data-nama="${escapeHtml(item.nama_peserta.toLowerCase())}">
                        <div class="absolute -right-8 -top-8 w-24 h-24 bg-surface-container rounded-full opacity-50 group-hover:bg-primary-container transition-colors duration-500"></div>
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-tertiary-container text-on-tertiary rounded-lg px-3 py-1 font-label-bold text-sm inline-flex items-center gap-1">
                                    <svg class="text-[16px]" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                        <path fill="none" d="M0 0h24v24H0z"></path>
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path>
                                    </svg> ${statusBadge}
                                </div>
                            </div>
                            <div class="flex items-end gap-2 mb-2">
                                <span class="font-headline-lg text-headline-lg text-on-surface text-5xl">${item.nomor}</span>
                            </div>
                            <p class="text-on-surface-variant mb-6 text-sm">Waktu selesai: ${item.waktu_selesai}<br>${item.nama_peserta ? 'Peserta Posyandu: <strong class="text-on-surface">' + namaEscaped + '</strong>' : ''}</p>
                        </div>
                        <button class="w-full bg-primary text-on-primary font-label-bold text-label-bold h-[56px] rounded-lg flex items-center justify-center gap-2 hover:bg-on-primary-fixed-variant transition-colors active:scale-95 duration-150 z-10 relative shadow-sm cursor-pointer"
                            onclick="openModal(${item.id}, '${item.nomor}')">
                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0V0z"></path>
                                <path d="M12 5V2L8 6l4 4V7c3.31 0 6 2.69 6 6 0 2.97-2.17 5.43-5 5.91v2.02c3.95-.49 7-3.85 7-7.93 0-4.42-3.58-8-8-8zM6 13c0-1.65.67-3.15 1.76-4.24L6.34 7.34A8.014 8.014 0 0 0 4 13c0 4.08 3.05 7.44 7 7.93v-2.02c-2.83-.48-5-2.94-5-5.91z"></path>
                            </svg>
                            Aktifkan Kembali
                        </button>
                    </div>
                `;
            });

            grid.innerHTML = cardsHtml;
            filterCards();
        }

        setInterval(pollReaktivasi, 3000);
    </script>
</body>

</html>