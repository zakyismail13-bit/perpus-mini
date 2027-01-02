<?php
include 'koneksi.php';

$q_buku       = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku");
$q_anggota    = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota");
$q_peminjaman = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE LOWER(status) = 'dipinjam'");
$q_kembali    = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE LOWER(status) = 'kembali'");

$jml_buku       = $q_buku ? (int) mysqli_fetch_assoc($q_buku)['total'] : 0;
$jml_anggota    = $q_anggota ? (int) mysqli_fetch_assoc($q_anggota)['total'] : 0;
$jml_peminjaman = $q_peminjaman ? (int) mysqli_fetch_assoc($q_peminjaman)['total'] : 0;
$jml_kembali    = $q_kembali ? (int) mysqli_fetch_assoc($q_kembali)['total'] : 0;

$total_transaksi = $jml_peminjaman + $jml_kembali;
$persen_kembali  = $total_transaksi > 0 ? round(($jml_kembali / $total_transaksi) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Mini</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --card: rgba(255, 255, 255, 0.92);
            --border: rgba(148, 163, 184, 0.22);
            --blue: #2563eb;
            --cyan: #06b6d4;
            --emerald: #10b981;
            --amber: #f59e0b;
            --rose: #f43f5e;
            --violet: #7c3aed;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 28px 18px 48px;
            color: var(--ink);
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 10%, rgba(56, 189, 248, 0.22), transparent 36%),
                radial-gradient(circle at 90% 18%, rgba(167, 139, 250, 0.22), transparent 38%),
                radial-gradient(circle at 50% 100%, rgba(52, 211, 153, 0.18), transparent 42%),
                #f8fafc;
        }

        .wrapper {
            max-width: 1020px;
            margin: 0 auto;
        }

        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #0f172a 0%, #1d4ed8 45%, #7c3aed 82%, #ec4899 115%);
            color: #fff;
            padding: 28px 30px;
            border-radius: 22px;
            box-shadow: 0 20px 45px rgba(29, 78, 216, 0.24);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: -70px;
            top: -90px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.28), transparent 70%);
            pointer-events: none;
        }

        .hero-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .hero-sub {
            margin: 4px 0 0;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.85);
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(16, 185, 129, 0.22);
            border: 1px solid rgba(167, 243, 208, 0.45);
            color: #ecfdf5;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 4px rgba(52, 211, 153, 0.25);
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        nav a {
            text-decoration: none;
            font-weight: 700;
            font-size: 13.5px;
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.14);
            padding: 9px 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(8px);
            transition: transform 0.18s ease, background 0.18s ease, color 0.18s ease;
        }

        nav a:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.26);
        }

        nav a.active {
            background: #ffffff;
            color: #1e1b4b;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.11);
        }

        .stat-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .icon-box {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: #fff;
        }

        .stat-buku .icon-box { background: linear-gradient(135deg, #2563eb, #06b6d4); }
        .stat-anggota .icon-box { background: linear-gradient(135deg, #059669, #34d399); }
        .stat-pinjam .icon-box { background: linear-gradient(135deg, #d97706, #f43f5e); }

        .tag {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .stat-buku .tag { background: #dbeafe; color: #1d4ed8; }
        .stat-anggota .tag { background: #d1fae5; color: #047857; }
        .stat-pinjam .tag { background: #fef3c7; color: #b45309; }

        .stat-label {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: var(--muted);
        }

        .stat-value {
            margin: 4px 0 0;
            font-size: 38px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.8px;
        }

        .stat-buku .stat-value { color: #1e3a8a; }
        .stat-anggota .stat-value { color: #064e3b; }
        .stat-pinjam .stat-value { color: #9a3412; }

        .panel-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 20px;
            margin-top: 22px;
        }

        @media (max-width: 760px) {
            .panel-grid { grid-template-columns: 1fr; }
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px 24px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
        }

        .panel h3 {
            margin: 0 0 6px;
            font-size: 16px;
            font-weight: 800;
        }

        .panel p {
            margin: 0 0 14px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .progress-track {
            width: 100%;
            height: 12px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: <?= (int) $persen_kembali; ?>%;
            border-radius: 999px;
            background: linear-gradient(90deg, #10b981, #06b6d4, #6366f1);
        }

        .progress-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 15px;
            border-radius: 12px;
            color: #fff;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn:hover { transform: translateY(-2px); filter: brightness(1.05); }
        .btn-blue { background: linear-gradient(135deg, #2563eb, #4f46e5); }
        .btn-emerald { background: linear-gradient(135deg, #059669, #0d9488); }
        .btn-amber { background: linear-gradient(135deg, #d97706, #ea580c); }
    </style>
</head>
<body>
    <div class="wrapper">
        <header class="hero">
            <div class="hero-top">
                <div>
                    <h1 class="hero-title">Sistem Perpustakaan Mini</h1>
                    <p class="hero-sub">Ringkasan koleksi, anggota, dan sirkulasi peminjaman aktif</p>
                </div>
                <span class="status-chip"><span class="dot"></span> Database Terhubung</span>
            </div>
            <nav>
                <a href="index.php" class="active">Dashboard</a>
                <a href="buku.php">Data Buku</a>
                <a href="anggota.php">Data Anggota</a>
                <a href="peminjaman.php">Data Peminjaman</a>
            </nav>
        </header>

        <section class="stats-grid">
            <article class="stat-card stat-buku">
                <div class="stat-head">
                    <div class="icon-box" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <span class="tag">Katalog</span>
                </div>
                <p class="stat-label">Total Judul Buku</p>
                <p class="stat-value"><?= htmlspecialchars((string) $jml_buku, ENT_QUOTES, 'UTF-8'); ?></p>
            </article>

            <article class="stat-card stat-anggota">
                <div class="stat-head">
                    <div class="icon-box" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <span class="tag">Member</span>
                </div>
                <p class="stat-label">Total Anggota</p>
                <p class="stat-value"><?= htmlspecialchars((string) $jml_anggota, ENT_QUOTES, 'UTF-8'); ?></p>
            </article>

            <article class="stat-card stat-pinjam">
                <div class="stat-head">
                    <div class="icon-box" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <span class="tag">Aktif</span>
                </div>
                <p class="stat-label">Sedang Dipinjam</p>
                <p class="stat-value"><?= htmlspecialchars((string) $jml_peminjaman, ENT_QUOTES, 'UTF-8'); ?></p>
            </article>
        </section>

        <section class="panel-grid">
            <div class="panel">
                <h3>Rasio Pengembalian Buku</h3>
                <p>Persentase transaksi yang sudah berstatus <strong>kembali</strong> dibanding total riwayat.</p>
                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>
                <div class="progress-meta">
                    <span><?= (int) $jml_kembali; ?> sudah kembali</span>
                    <span><?= (int) $persen_kembali; ?>% (dari <?= (int) $total_transaksi; ?> transaksi)</span>
                </div>
            </div>

            <div class="panel">
                <h3>Aksi Cepat</h3>
                <p>Buka modul utama untuk menambah atau memperbarui data.</p>
                <div class="actions">
                    <a class="btn btn-blue" href="buku.php">+ Kelola Buku</a>
                    <a class="btn btn-emerald" href="anggota.php">+ Kelola Anggota</a>
                    <a class="btn btn-amber" href="peminjaman.php">+ Catat Pinjam</a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
