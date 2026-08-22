<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
redirect_jika_belum_login('../');
?>
<!DOCTYPE html>
<html lang="id" style="">

<head>
    <meta charset="utf-8">
    <link href="../css/style.css" rel="stylesheet" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Panduan Pengguna - Posyandu Kita</title>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .icon-fill {
            font-variation-settings: 'FILL' 1;
        }

        .icon-filled {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col font-body-md text-body-md antialiased">
    <!-- TopNavBar (Web) -->
    <nav
        class="hidden md:flex shadow-sm docked full-width top-0 border-b border-outline-variant z-50 bg-surface-container-low">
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
        <!-- SideNavBar (Web) -->
        <aside
            class="hidden md:flex bg-surface-container-low h-[calc(100vh-64px)] w-64 fixed left-0 top-[64px] flex-col py-stack-gap z-40 border-r border-outline-variant">
            <div class="px-6 mb-8 mt-4 flex items-center gap-4">
                <div
                    class="w-12 h-12 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-lg">
                    <?= strtoupper(substr(get_nama_user(), 0, 1)) ?></div>
                <div>
                    <div class="font-label-bold text-label-bold text-primary"><?= htmlspecialchars(get_nama_user()) ?>
                    </div>
                    <div class="font-body-md text-body-md text-sm text-on-surface-variant">Posyandu Central</div>
                </div>
            </div>
            <nav class="flex-1 flex flex-col gap-2">
                <a class="rounded-lg mx-2 my-1 p-4 flex items-center gap-4 hover:bg-surface-container-highest transition-all active:scale-[0.98] duration-150 text-on-surface-variant"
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
            <div
                class="md:hidden px-margin-mobile py-4 border-b border-outline-variant bg-surface-container-lowest flex justify-between items-center">
                <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface">Pusat Bantuan</h1>
                <button class="p-2 text-on-surface"><svg stroke="currentColor" fill="currentColor" stroke-width="0"
                        viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em" width="1em"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"></path>
                    </svg></button>
            </div>
            <div class="px-margin-mobile md:px-margin-desktop py-8 max-w-[1200px] mx-auto w-full mt-[80px]">
                <section class="mb-12 text-center md:text-left">
                    <h1
                        class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface mb-4">
                        Panduan Pengguna Posyandu Kita</h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
                        Selamat datang di panduan penggunaan sistem antrean digital Posyandu. Kami merancang sistem ini
                        untuk memudahkan kader dalam melayani masyarakat dengan cepat, tertib, dan aman.
                    </p>
                </section>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <!-- Card 1: Cara Login -->
                    <article
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <div class="flex items-start gap-4 mb-4">
                            <div
                                class="w-12 h-12 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                                <svg class="icon-fill" stroke="currentColor" fill="currentColor" stroke-width="0"
                                    viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                    width="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <path
                                        d="M11 7 9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface mb-2">Cara Login</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Masuk ke sistem dengan
                                    mudah untuk memulai sesi pelayanan.</p>
                            </div>
                        </div>
                        <ul
                            class="list-decimal list-inside space-y-2 font-body-md text-body-md text-on-surface mb-6 pl-2">
                            <li>Buka halaman awal aplikasi di tablet atau komputer.</li>
                            <li>Masukkan <strong>Nama Pengguna</strong> dan <strong>Kata Sandi</strong> yang telah
                                diberikan oleh koordinator.</li>
                            <li>Tekan tombol <strong>Masuk</strong> berwarna hijau.</li>
                        </ul>
                        <div
                            class="w-full h-40 bg-surface-container rounded-lg overflow-hidden border border-outline-variant flex items-center justify-center">
                            <svg class="text-6xl text-outline" stroke="currentColor" fill="currentColor"
                                stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                                height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M11 7 9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z">
                                </path>
                            </svg>
                        </div>
                    </article>
                    <!-- Card 2: Mengelola Antrean -->
                    <article
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <div class="flex items-start gap-4 mb-4">
                            <div
                                class="w-12 h-12 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                                <svg class="icon-fill" stroke="currentColor" fill="currentColor" stroke-width="0"
                                    viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                    width="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <circle cx="9" cy="9" r="4"></circle>
                                    <path
                                        d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface mb-2">Mengelola Antrean
                                </h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Panduan memanggil peserta
                                    ke meja pelayanan.</p>
                            </div>
                        </div>
                        <ul
                            class="list-decimal list-inside space-y-2 font-body-md text-body-md text-on-surface mb-6 pl-2">
                            <li>Di halaman <strong>Dashboard</strong>, lihat daftar peserta yang menunggu.</li>
                            <li>Tekan tombol <strong>Panggil Berikutnya</strong> untuk mengundang nomor selanjutnya.
                            </li>
                            <li>Jika peserta tidak hadir, tekan tombol <strong>Panggil Ulang</strong> (ikon speaker).
                            </li>
                        </ul>
                        <div
                            class="w-full h-40 bg-surface-container rounded-lg overflow-hidden border border-outline-variant flex items-center justify-center">
                            <svg class="text-6xl text-outline" stroke="currentColor" fill="currentColor"
                                stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                                height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <circle cx="9" cy="9" r="4"></circle>
                                <path
                                    d="M9 15c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4zm7.76-9.64-1.68 1.69c.84 1.18.84 2.71 0 3.89l1.68 1.69c2.02-2.02 2.02-5.07 0-7.27zM20.07 2l-1.63 1.63c2.77 3.02 2.77 7.56 0 10.74L20.07 16c3.9-3.89 3.91-9.95 0-14z">
                                </path>
                            </svg>
                        </div>
                    </article>
                    <!-- Card 3: Menerbitkan Nomor -->
                    <article
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <div class="flex items-start gap-4 mb-4">
                            <div
                                class="w-12 h-12 rounded-lg bg-tertiary-container text-on-tertiary-container flex items-center justify-center shrink-0">
                                <svg class="icon-fill" stroke="currentColor" fill="currentColor" stroke-width="0"
                                    viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                    width="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <path
                                        d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface mb-2">Menerbitkan Nomor
                                </h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Memberikan nomor antrean
                                    baru kepada ibu dan anak yang baru datang.</p>
                            </div>
                        </div>
                        <ul
                            class="list-decimal list-inside space-y-2 font-body-md text-body-md text-on-surface mb-6 pl-2">
                            <li>Buka menu <strong>Terbitkan Nomor</strong> dari panel sebelah kiri.</li>
                            <li>Masukkan nomor antrian dan nama peserta (opsional).</li>
                            <li>Sistem akan mendaftarkan nomor ke daftar tunggu.</li>
                        </ul>
                        <div
                            class="w-full h-40 bg-surface-container rounded-lg overflow-hidden border border-outline-variant flex items-center justify-center">
                            <svg class="text-6xl text-outline" stroke="currentColor" fill="currentColor"
                                stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                                height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z">
                                </path>
                            </svg>
                        </div>
                    </article>
                    <!-- Card 4: Reaktivasi Nomor -->
                    <article
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                        <div class="flex items-start gap-4 mb-4">
                            <div
                                class="w-12 h-12 rounded-lg bg-error-container text-on-error-container flex items-center justify-center shrink-0">
                                <svg class="icon-fill" stroke="currentColor" fill="currentColor" stroke-width="0"
                                    viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle" height="1em"
                                    width="1em" xmlns="http://www.w3.org/2000/svg">
                                    <path fill="none" d="M0 0h24v24H0z"></path>
                                    <path
                                        d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-headline-md text-headline-md text-on-surface mb-2">Reaktivasi Nomor</h3>
                                <p class="font-body-md text-body-md text-on-surface-variant">Mengembalikan nomor antrean
                                    yang sempat terlewat karena peserta datang terlambat.</p>
                            </div>
                        </div>
                        <ul
                            class="list-decimal list-inside space-y-2 font-body-md text-body-md text-on-surface mb-6 pl-2">
                            <li>Buka menu <strong>Reaktivasi Nomor</strong>.</li>
                            <li>Cari nomor antrean peserta yang terlewat dalam daftar 'Terlewat'.</li>
                            <li>Tekan tombol <strong>Aktifkan Kembali</strong> agar nomor tersebut masuk ke urutan
                                berikutnya.</li>
                        </ul>
                        <div
                            class="w-full h-40 bg-surface-container rounded-lg overflow-hidden border border-outline-variant flex items-center justify-center">
                            <svg class="text-6xl text-outline" stroke="currentColor" fill="currentColor"
                                stroke-width="0" viewBox="0 0 24 24" style="display:inline-block;vertical-align:middle"
                                height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
                                <path fill="none" d="M0 0h24v24H0z"></path>
                                <path
                                    d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z">
                                </path>
                            </svg>
                        </div>
                    </article>
                </div>
            </div>
        </main>
    </div>
    <!-- Footer -->
    <footer
        class="bg-surface-container dark:bg-surface-container-highest w-full py-8 md:pl-64 z-30 relative hidden md:block mt-auto">
        <div
            class="flex flex-col md:flex-row justify-between items-center px-margin-desktop w-full max-w-[1200px] mx-auto">
            <div class="font-label-bold text-label-bold text-on-surface mb-4 md:mb-0">© 2026 Posyandu Kita. Selalu
                Menjaga Kesehatan Masyarakat.<br></div>
            <div class="flex gap-6"><a class="text-on-surface-variant hover:underline font-body-md text-body-md"
                    href="../halaman_panduan_pengguna_updated_layout/index.php">Panduan Pengguna</a></div>
        </div>
    </footer>
</body>

</html>