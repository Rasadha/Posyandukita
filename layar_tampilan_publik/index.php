<?php
/**
 * Layar Tampilan Publik - Posyandu Kita
 * Tampilan TV / Monitor Ruang Tunggu & Peserta
 * Desain Modern, Bersih, Proporsional (100% Fit Se-Window)
 */
require_once __DIR__ . '/../config/database.php';

$hari_ini = tanggal_hari_ini();

// Data awal
$stmt = $pdo->prepare("SELECT nomor_antrian, nama_peserta FROM antrian WHERE status = 'dilayani' AND tanggal = ? ORDER BY waktu_panggil DESC LIMIT 1");
$stmt->execute([$hari_ini]);
$sedang_dilayani = $stmt->fetch();

$stmt = $pdo->prepare("SELECT nomor_antrian, nama_peserta, is_prioritas FROM antrian WHERE status = 'menunggu' AND tanggal = ? ORDER BY is_prioritas DESC, waktu_daftar ASC LIMIT 4");
$stmt->execute([$hari_ini]);
$daftar_berikutnya = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT nomor_antrian, nama_peserta FROM antrian WHERE status = 'selesai' AND tanggal = ? ORDER BY waktu_selesai DESC LIMIT 3");
$stmt->execute([$hari_ini]);
$sebelumnya = $stmt->fetchAll();

// Statistik
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM antrian WHERE status = 'menunggu' AND tanggal = ?");
$stmt->execute([$hari_ini]);
$sisa_menunggu = (int) $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM antrian WHERE status = 'selesai' AND tanggal = ?");
$stmt->execute([$hari_ini]);
$total_selesai = (int) $stmt->fetch()['total'];

$nomor_sekarang = $sedang_dilayani ? str_pad($sedang_dilayani['nomor_antrian'], 3, '0', STR_PAD_LEFT) : '---';
$nama_sekarang = ($sedang_dilayani && !empty($sedang_dilayani['nama_peserta'])) ? $sedang_dilayani['nama_peserta'] : '';

$nama_posyandu = get_pengaturan($pdo, 'nama_posyandu', 'Posyandu Kita');
$nama_klinik = get_pengaturan($pdo, 'nama_klinik', 'Klinik Kesehatan Utama');
$jam_operasional = get_pengaturan($pdo, 'jam_operasional', '08.00 - 16.00 WIB');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
    <title>Layar Antrean Publik - <?= htmlspecialchars($nama_posyandu) ?></title>
    <link rel="icon" href="../images/logo.png" type="image/png">
    <link href="../css/style.css" rel="stylesheet" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap');

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            height: 100vh;
            width: 100vw;
            max-width: 100vw;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            user-select: none;
        }

        /* HEADER */
        .app-header {
            background: linear-gradient(135deg, #004e45 0%, #00675b 100%);
            color: #ffffff;
            padding: 10px 24px;
            box-shadow: 0 2px 10px rgba(0, 78, 69, 0.15);
            flex-shrink: 0;
            z-index: 20;
        }

        .header-inner {
            max-width: 1080px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 50%;
            padding: 2px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.01em;
            line-height: 1.2;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.05em;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            background-color: #10b981;
            border-radius: 50%;
            box-shadow: 0 0 6px #10b981;
            animation: pulseDot 1.8s infinite;
        }

        @keyframes pulseDot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.4;
                transform: scale(0.85);
            }
        }

        .brand-subtitle {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.82);
            margin-top: 1px;
            font-weight: 500;
        }

        .time-group {
            text-align: right;
        }

        .clock-display {
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: 0.02em;
        }

        .date-display {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            margin-top: 1px;
        }

        /* MAIN STAGE */
        .stage-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 20px;
            overflow: hidden;
        }

        .display-grid {
            width: 100%;
            max-width: 1080px;
            height: 100%;
            max-height: 520px;
            display: flex;
            gap: 20px;
            align-items: stretch;
        }

        /* HERO CARD (KIRI) */
        .hero-card {
            flex: 1.35 1 0%;
            min-width: 0;
            background: #ffffff;
            border-radius: 20px;
            padding: 20px 24px;
            box-shadow: 0 4px 20px rgba(0, 78, 69, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: '';
            position: absolute;
            top: -60px;
            left: -60px;
            width: 160px;
            height: 160px;
            background: radial-gradient(circle, rgba(0, 78, 69, 0.06) 0%, rgba(255, 255, 255, 0) 70%);
            pointer-events: none;
        }

        .card-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
            position: relative;
            z-index: 2;
        }

        .badge-icon-title {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .icon-box {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #e6f4f1;
            color: #004e45;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-title-text {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .room-badge {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        /* CENTER HERO DISPLAY */
        .hero-display-box {
            margin: auto 0;
            padding: 8px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }

        .number-stage {
            width: 100%;
            max-width: 380px;
            background: linear-gradient(180deg, #f0fdf9 0%, #e6f7f3 100%);
            border: 2px solid #a7f3d0;
            border-radius: 24px;
            padding: 20px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 24px rgba(0, 78, 69, 0.08);
            position: relative;
        }

        .calling-tag {
            font-size: 11px;
            font-weight: 800;
            color: #00796b;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .hero-big-number {
            font-size: clamp(54px, 6.5vw, 88px);
            font-weight: 900;
            color: #004e45;
            line-height: 1;
            letter-spacing: -0.03em;
            margin: 4px 0 8px 0;
            text-shadow: 0 2px 10px rgba(0, 78, 69, 0.12);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .number-pop {
            animation: popNumber 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popNumber {
            0% {
                transform: scale(0.85);
                opacity: 0.5;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .patient-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            margin-bottom: 8px;
            max-width: 90%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #004e45;
            color: #ffffff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(0, 78, 69, 0.25);
        }

        /* FOOTER HERO */
        .hero-footer-bar {
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 2;
        }

        .prev-box {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .prev-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
        }

        .prev-chips {
            display: flex;
            gap: 5px;
        }

        .prev-chip {
            background: #f1f5f9;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .stats-summary {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .stat-val-highlight {
            color: #004e45;
            font-weight: 800;
        }

        /* QUEUE CARD (KANAN) */
        .queue-card {
            flex: 1 1 0%;
            min-width: 0;
            background: #ffffff;
            border-radius: 20px;
            padding: 20px 20px;
            box-shadow: 0 4px 20px rgba(0, 78, 69, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .queue-list-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 12px 0;
            overflow-y: auto;
        }

        /* ROW ITEM ANTREAN */
        .queue-row {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.2s ease;
        }

        .queue-row:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
        }

        .queue-row.priority {
            background: #fffbeb;
            border-color: #fcd34d;
        }

        .queue-left-info {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .order-badge {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: #e2e8f0;
            color: #475569;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .order-badge.first {
            background: #004e45;
            color: #ffffff;
        }

        .order-badge.priority {
            background: #f59e0b;
            color: #ffffff;
        }

        .queue-meta {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .queue-num-text {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
            letter-spacing: -0.01em;
        }

        .queue-name-text {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 140px;
        }

        .queue-state-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            flex-shrink: 0;
            letter-spacing: 0.02em;
        }

        .badge-bersiap {
            background: #e6f4f1;
            color: #004e45;
            border: 1px solid #bbf7d0;
        }

        .badge-menunggu {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .badge-urgent {
            background: #f59e0b;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(245, 158, 11, 0.3);
        }

        .empty-placeholder {
            margin: auto 0;
            text-align: center;
            color: #94a3b8;
            padding: 24px 12px;
        }

        .queue-bottom-hint {
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 11px;
            color: #64748b;
            font-weight: 500;
        }

        /* FOOTER TICKER */
        .app-footer {
            background: #0f172a;
            color: #94a3b8;
            height: 34px;
            overflow: hidden;
            display: flex;
            align-items: center;
            flex-shrink: 0;
            z-index: 20;
            border-top: 1px solid #1e293b;
        }

        .ticker-wrapper {
            width: 100%;
            overflow: hidden;
            white-space: nowrap;
        }

        .ticker-content {
            display: inline-flex;
            animation: marqueeScroll 26s linear infinite;
        }

        .ticker-content:hover {
            animation-play-state: paused;
        }

        .ticker-item {
            font-size: 11.5px;
            font-weight: 500;
            color: #e2e8f0;
            margin: 0 24px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        @keyframes marqueeScroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 768px) {
            body {
                height: auto;
                min-height: 100vh;
                overflow-y: auto;
            }

            .display-grid {
                flex-direction: column;
                max-height: none;
                height: auto;
            }

            .hero-card,
            .queue-card {
                flex: none;
                width: 100%;
            }

            .stage-container {
                height: auto;
                overflow-y: visible;
            }
        }
    </style>
</head>

<body>

    <!-- Header Bar -->
    <header class="app-header">
        <div class="header-inner">
            <div class="brand-group">
                <img src="../images/logo.png" alt="Logo" class="brand-logo">
                <div>
                    <div class="brand-title">
                        <span><?= htmlspecialchars($nama_posyandu) ?></span>
                        <span class="live-badge">
                            <span class="live-dot"></span> LIVE
                        </span>
                    </div>
                    <div class="brand-subtitle"><?= htmlspecialchars($nama_klinik) ?></div>
                </div>
            </div>

            <div class="time-group">
                <div class="clock-display" id="clock">--:-- WIB</div>
                <div class="date-display" id="date">Memuat...</div>
            </div>
        </div>
    </header>

    <!-- Main Stage -->
    <main class="stage-container">
        <div class="display-grid">

            <!-- Kartu Kiri: Panggilan Aktif -->
            <section class="hero-card">
                <!-- Top Bar -->
                <div class="card-header-bar">
                    <div class="badge-icon-title">
                        <div class="icon-box">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 19V5c0-1.1-.9-2-2-2H7c-1.1 0-2 .9-2 2v14H3v2h18v-2h-2zm-4-6h-2v-2h2v2z" />
                            </svg>
                        </div>
                        <span class="card-title-text">Nomor Sedang Dipanggil</span>
                    </div>
                    <span class="room-badge">Ruang Periksa Utama</span>
                </div>

                <!-- Center Display -->
                <div class="hero-display-box">
                    <div class="number-stage" id="mainStage">
                        <span class="calling-tag">PANGGILAN AKTIF</span>

                        <div class="hero-big-number" id="currentNumber"><?= $nomor_sekarang ?></div>

                        <div class="patient-pill <?= $nama_sekarang ? '' : 'style="display:none;"' ?>" id="currentName">
                            <span id="currentNameText"><?= htmlspecialchars($nama_sekarang) ?></span>
                        </div>

                        <div class="status-pill" id="currentStatus">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z" />
                            </svg>
                            <span><?= $sedang_dilayani ? 'Sedang Dilayani' : 'Menunggu Panggilan' ?></span>
                        </div>
                    </div>
                </div>

                <!-- Footer Bar -->
                <div class="hero-footer-bar">
                    <div class="prev-box">
                        <span class="prev-label">Sebelumnya:</span>
                        <div class="prev-chips" id="previousCalls">
                            <?php foreach ($sebelumnya as $prev): ?>
                                <span class="prev-chip"><?= str_pad($prev['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?></span>
                            <?php endforeach; ?>
                            <?php if (empty($sebelumnya)): ?>
                                <span class="prev-label" style="opacity: 0.7;">Belum ada</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="stats-summary">
                        <span>Sisa: <strong class="stat-val-highlight"
                                id="statSisa"><?= $sisa_menunggu ?></strong></span>
                        <span>•</span>
                        <span>Selesai: <strong class="stat-val-highlight" id="statSelesai"
                                style="color: #0f172a;"><?= $total_selesai ?></strong></span>
                    </div>
                </div>
            </section>

            <!-- Kartu Kanan: Antrean Berikutnya -->
            <section class="queue-card">
                <!-- Header -->
                <div class="card-header-bar">
                    <div class="badge-icon-title">
                        <div class="icon-box" style="background: #f1f5f9; color: #334155;">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 5v14H5V5h14m1.1-2H3.9c-.5 0-.9.4-.9.9v16.2c0 .4.4.9.9.9h16.2c.4 0 .9-.5.9-.9V3.9c0-.5-.5-.9-.9-.9zM11 7h6v2h-6V7zm0 4h6v2h-6v-2zm0 4h6v2h-6zM7 7h2v2H7zm0 4h2v2H7zm0 4h2v2H7z" />
                            </svg>
                        </div>
                        <span class="card-title-text" style="color: #1e293b;">Antrean Berikutnya</span>
                    </div>
                    <span class="room-badge"
                        style="background: #e6f4f1; color: #004e45; border-color: #bbf7d0; font-weight: 700;"
                        id="waitingBadge">
                        <?= count($daftar_berikutnya) ?> Bersiap
                    </span>
                </div>

                <!-- List Queue -->
                <div class="queue-list-container" id="upcomingList">
                    <?php if (empty($daftar_berikutnya)): ?>
                        <div class="empty-placeholder">
                            <svg width="32" height="32" fill="currentColor" opacity="0.3" viewBox="0 0 24 24"
                                style="margin: 0 auto 8px;">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                            </svg>
                            <p style="font-size: 13px; font-weight: 500;">Belum ada antrean berikutnya</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($daftar_berikutnya as $i => $item):
                            $isPrioritas = !empty($item['is_prioritas']);
                            ?>
                            <div class="queue-row <?= $isPrioritas ? 'priority' : '' ?>">
                                <div class="queue-left-info">
                                    <div class="order-badge <?= $isPrioritas ? 'priority' : ($i === 0 ? 'first' : '') ?>">
                                        <?= $isPrioritas ? '<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>' : ($i + 1) ?>
                                    </div>
                                    <div class="queue-meta">
                                        <span
                                            class="queue-num-text"><?= str_pad($item['nomor_antrian'], 3, '0', STR_PAD_LEFT) ?></span>
                                        <?php if (!empty($item['nama_peserta'])): ?>
                                            <span class="queue-name-text"><?= htmlspecialchars($item['nama_peserta']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div>
                                    <?php if ($isPrioritas): ?>
                                        <span class="queue-state-badge badge-urgent"><svg width="11" height="11" fill="currentColor" viewBox="0 0 24 24" style="display:inline-block;vertical-align:-1px;margin-right:4px;"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>Prioritas</span>
                                    <?php elseif ($i === 0): ?>
                                        <span class="queue-state-badge badge-bersiap">Bersiap</span>
                                    <?php else: ?>
                                        <span class="queue-state-badge badge-menunggu">Menunggu</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Bottom Hint -->
                <div class="queue-bottom-hint">
                    Harap tetap berada di ruang tunggu saat nomor Anda mendekati giliran.
                </div>
            </section>

        </div>
    </main>

    <!-- Footer Running Text Ticker -->
    <footer class="app-footer">
        <div class="ticker-wrapper">
            <div class="ticker-content">
                <span class="ticker-item">• Selamat datang di <?= htmlspecialchars($nama_posyandu) ?>.</span>
                <span class="ticker-item">• Jam Pelayanan: <?= htmlspecialchars($jam_operasional) ?>.</span>
                <span class="ticker-item">• Harap selalu memperhatikan layar & pengeras suara saat nomor antrean Anda dipanggil.</span>
                <!-- Duplicate for seamless scroll loop -->
                <span class="ticker-item">• Selamat datang di <?= htmlspecialchars($nama_posyandu) ?>.</span>
                <span class="ticker-item">• Jam Pelayanan: <?= htmlspecialchars($jam_operasional) ?>.</span>
                <span class="ticker-item">• Harap selalu memperhatikan layar & pengeras suara saat nomor antrean Anda dipanggil.</span>
            </div>
        </div>
    </footer>

    <script>
        // Jam Realtime
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', timeZone: 'Asia/Jakarta' }) + ' WIB';
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const dateString = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

            const clockEl = document.getElementById('clock');
            const dateEl = document.getElementById('date');
            if (clockEl) clockEl.textContent = timeString;
            if (dateEl) dateEl.textContent = dateString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        let lastCalledNum = '<?= $nomor_sekarang ?>';
        let publicAudio = null;

        function playPublicAudio(nomorInt, namaPeserta = '') {
            if (!nomorInt) return;
            try {
                if (publicAudio) {
                    publicAudio.pause();
                    publicAudio.currentTime = 0;
                }

                const audioSrc = `../audio/nomor ${nomorInt}.mp3`;
                publicAudio = new Audio(audioSrc);
                publicAudio.play().catch(() => {
                    if ('speechSynthesis' in window) {
                        try {
                            window.speechSynthesis.cancel();
                            const text = `Nomor antrean ${String(nomorInt).padStart(3, '0')}${namaPeserta ? ', ' + namaPeserta : ''}, silakan menuju ruang periksa.`;
                            const u = new SpeechSynthesisUtterance(text);
                            u.lang = 'id-ID';
                            u.rate = 0.9;
                            window.speechSynthesis.speak(u);
                        } catch (e) { }
                    }
                });
            } catch (e) { }
        }

        // Auto-polling status antrean setiap 3 detik
        async function pollStatus() {
            try {
                const res = await fetch('../api/status_antrian.php');
                const data = await res.json();
                if (!data.success) return;

                // 1. Update Nomor Sedang Dilayani
                const numEl = document.getElementById('currentNumber');
                const namePill = document.getElementById('currentName');
                const nameText = document.getElementById('currentNameText');
                const newNumber = data.sedang_dilayani ? data.sedang_dilayani.nomor : '---';

                if (numEl && numEl.textContent !== newNumber) {
                    numEl.textContent = newNumber;
                    numEl.classList.add('number-pop');
                    setTimeout(() => numEl.classList.remove('number-pop'), 400);

                    if (data.sedang_dilayani && lastCalledNum !== newNumber && newNumber !== '---') {
                        playPublicAudio(data.sedang_dilayani.nomor_int, data.sedang_dilayani.nama_peserta || '');
                    }
                    lastCalledNum = newNumber;
                }

                if (namePill && nameText) {
                    if (data.sedang_dilayani && data.sedang_dilayani.nama_peserta) {
                        nameText.textContent = data.sedang_dilayani.nama_peserta;
                        namePill.style.display = 'flex';
                    } else {
                        nameText.textContent = '';
                        namePill.style.display = 'none';
                    }
                }

                // 2. Update Status Pill
                const statusEl = document.getElementById('currentStatus');
                if (statusEl) {
                    statusEl.innerHTML = `
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
                <span>${data.sedang_dilayani ? 'Sedang Dilayani' : 'Menunggu Panggilan'}</span>`;
                }

                // 3. Update Panggilan Sebelumnya & Statistik
                const prevContainer = document.getElementById('previousCalls');
                if (prevContainer) {
                    if (data.sebelumnya && data.sebelumnya.length > 0) {
                        prevContainer.innerHTML = data.sebelumnya.map(item => `
                    <span class="prev-chip">${escapeHtml(item.nomor)}</span>
                `).join('');
                    } else {
                        prevContainer.innerHTML = '<span class="prev-label" style="opacity: 0.7;">Belum ada</span>';
                    }
                }

                const statSisaEl = document.getElementById('statSisa');
                const statSelesaiEl = document.getElementById('statSelesai');
                if (statSisaEl && data.statistik) statSisaEl.textContent = data.statistik.sisa_menunggu;
                if (statSelesaiEl && data.statistik) statSelesaiEl.textContent = data.statistik.total_selesai;

                // 4. Update Daftar Antrean Berikutnya
                const upcomingContainer = document.getElementById('upcomingList');
                const waitingBadge = document.getElementById('waitingBadge');

                if (waitingBadge && data.daftar_menunggu) {
                    waitingBadge.textContent = `${data.daftar_menunggu.length} Bersiap`;
                }

                if (upcomingContainer) {
                    if (!data.daftar_menunggu || data.daftar_menunggu.length === 0) {
                        upcomingContainer.innerHTML = `
                    <div class="empty-placeholder">
                        <svg width="32" height="32" fill="currentColor" opacity="0.3" viewBox="0 0 24 24" style="margin: 0 auto 8px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        <p style="font-size: 13px; font-weight: 500;">Belum ada antrean berikutnya</p>
                    </div>`;
                    } else {
                        upcomingContainer.innerHTML = data.daftar_menunggu.slice(0, 4).map((item, i) => {
                            const isPrioritas = item.is_prioritas === 1 || item.is_prioritas === true;
                            const orderClass = isPrioritas ? 'priority' : (i === 0 ? 'first' : '');
                            const badgeHtml = isPrioritas
                                ? '<span class="queue-state-badge badge-urgent"><svg width="11" height="11" fill="currentColor" viewBox="0 0 24 24" style="display:inline-block;vertical-align:-1px;margin-right:4px;"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>Prioritas</span>'
                                : (i === 0
                                    ? '<span class="queue-state-badge badge-bersiap">Bersiap</span>'
                                    : '<span class="queue-state-badge badge-menunggu">Menunggu</span>');

                            const rowClass = isPrioritas ? 'queue-row priority' : 'queue-row';
                            const namaHtml = item.nama_peserta ? `<span class="queue-name-text">${escapeHtml(item.nama_peserta)}</span>` : '';

                            return `
                    <div class="${rowClass}">
                        <div class="queue-left-info">
                            <div class="order-badge ${orderClass}">
                                ${isPrioritas ? '<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2v11h3v9l7-12h-4l3-8z"/></svg>' : (i + 1)}
                            </div>
                            <div class="queue-meta">
                                <span class="queue-num-text">${escapeHtml(item.nomor)}</span>
                                ${namaHtml}
                            </div>
                        </div>
                        <div>
                            ${badgeHtml}
                        </div>
                    </div>`;
                        }).join('');
                    }
                }
            } catch (e) { /* silent polling */ }
        }

        setInterval(pollStatus, 3000);
    </script>
</body>

</html>