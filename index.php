<?php
include 'koneksi.php';

$q_buku       = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM buku');
$q_stok       = mysqli_query($koneksi, 'SELECT COALESCE(SUM(stok), 0) AS total_stok FROM buku');
$q_anggota    = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM anggota');
$q_peminjaman = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE LOWER(status) = 'dipinjam'");
$q_kembali    = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE LOWER(status) = 'kembali'");

$jml_buku       = $q_buku ? (int) mysqli_fetch_assoc($q_buku)['total'] : 0;
$total_stok     = $q_stok ? (int) mysqli_fetch_assoc($q_stok)['total_stok'] : 0;
$jml_anggota    = $q_anggota ? (int) mysqli_fetch_assoc($q_anggota)['total'] : 0;
$jml_peminjaman = $q_peminjaman ? (int) mysqli_fetch_assoc($q_peminjaman)['total'] : 0;
$jml_kembali    = $q_kembali ? (int) mysqli_fetch_assoc($q_kembali)['total'] : 0;

$total_transaksi = $jml_peminjaman + $jml_kembali;
$persen_kembali  = $total_transaksi > 0 ? round(($jml_kembali / $total_transaksi) * 100) : 0;

$riwayat = mysqli_query(
    $koneksi,
    "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.status,
            a.nama AS nama_anggota, b.judul AS judul_buku
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b ON p.id_buku = b.id
     ORDER BY p.id_peminjaman DESC
     LIMIT 6"
);
$riwayat_rows = [];
if ($riwayat) {
    while ($r = mysqli_fetch_assoc($riwayat)) {
        $riwayat_rows[] = $r;
    }
}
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
            --card: rgba(255, 255, 255, 0.94);
            --border: rgba(148, 163, 184, 0.25);
            --blue: #2563eb;
            --violet: #7c3aed;
            --amber: #d97706;
            --rose: #e11d48;
            --emerald: #059669;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 26px 18px 48px;
            color: var(--ink);
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 10%, rgba(56, 189, 248, 0.22), transparent 38%),
                radial-gradient(circle at 90% 16%, rgba(167, 139, 250, 0.2), transparent 40%),
                radial-gradient(circle at 50% 100%, rgba(52, 211, 153, 0.16), transparent 45%),
                #f8fafc;
        }

        .wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #0f172a 0%, #1d4ed8 48%, #7c3aed 88%, #06b6d4 120%);
            color: #fff;
            padding: 26px 28px;
            border-radius: 22px;
            box-shadow: 0 20px 42px rgba(29, 78, 216, 0.22);
        }

        .hero-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .hero h1 {
            margin: 0;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .hero p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.86);
        }

        .chip-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #34d399;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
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
            transition: transform 0.16s ease, background 0.16s ease;
        }

        nav a:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.25);
        }

        nav a.active {
            background: #fff;
            color: #1e1b4b;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .stat-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 34px rgba(15, 23, 42, 0.1);
        }

        .stat-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .icon-box {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            color: #fff;
        }

        .stat-buku .icon-box { background: linear-gradient(135deg, #2563eb, #4f46e5); }
        .stat-anggota .icon-box { background: linear-gradient(135deg, #059669, #10b981); }
        .stat-pinjam .icon-box { background: linear-gradient(135deg, #d97706, #ea580c); }

        .mode-badge {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            white-space: nowrap;
        }

        .stat-anggota .mode-badge { background: #d1fae5; color: #065f46; }
        .stat-pinjam .mode-badge { background: #fef3c7; color: #b45309; }

        .stat-label {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: var(--muted);
        }

        .stat-value {
            margin: 4px 0 0;
            font-size: 36px;
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -0.6px;
        }

        .stat-buku .stat-value { color: #1e3a8a; }
        .stat-anggota .stat-value { color: #064e3b; }
        .stat-pinjam .stat-value { color: #9a3412; }

        .layout {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 22px;
            margin-top: 22px;
            align-items: start;
        }

        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .panel-desc {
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
            background: linear-gradient(90deg, #2563eb, #7c3aed, #10b981);
        }

        .progress-meta {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 18px;
        }

        .btn {
            text-decoration: none;
            text-align: center;
            font-size: 13.5px;
            font-weight: 700;
            padding: 11px 15px;
            border-radius: 12px;
            color: #fff;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn-blue { background: linear-gradient(135deg, #2563eb, #4f46e5); }
        .btn-emerald { background: linear-gradient(135deg, #059669, #10b981); }
        .btn-amber { background: linear-gradient(135deg, #d97706, #ea580c); }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 14px;
        }

        th {
            background: linear-gradient(90deg, #eff6ff, #eef2ff);
            color: #1e3a8a;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 14px;
            text-align: left;
            border-bottom: 2px solid #c7d2fe;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status-pill {
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
        }

        .status-pill.kembali {
            background: #d1fae5;
            color: #065f46;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 28px 12px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <header class="hero">
            <div class="hero-top">
                <div>
                    <h1>Sistem Perpustakaan Mini</h1>
                    <p>Ringkasan koleksi, anggota, dan sirkulasi peminjaman aktif</p>
                </div>
                <div class="chip-group">
                    <span class="chip"><span class="dot"></span> Terhubung</span>
                    <span class="chip"><?= $total_stok; ?> Total Stok</span>
                </div>
            </div>
            <nav>
                <a href="index.php" class="active">Dashboard</a>
                <a href="buku.php">Data Buku</a>
                <a href="anggota.php">Data Anggota</a>
                <a href="peminjaman.php">Data Peminjaman</a>
            </nav>
        </header>

        <section class="stats-grid">
            <article class="card stat-card stat-buku">
                <div class="stat-head">
                    <div class="icon-box" aria-hidden="true">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    </div>
                    <span class="mode-badge">Katalog</span>
                </div>
                <p class="stat-label">Total Judul Buku</p>
                <p class="stat-value"><?= $jml_buku; ?></p>
            </article>

            <article class="card stat-card stat-anggota">
                <div class="stat-head">
                    <div class="icon-box" aria-hidden="true">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <span class="mode-badge">Member</span>
                </div>
                <p class="stat-label">Total Anggota</p>
                <p class="stat-value"><?= $jml_anggota; ?></p>
            </article>

            <article class="card stat-card stat-pinjam">
                <div class="stat-head">
                    <div class="icon-box" aria-hidden="true">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <path d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <span class="mode-badge">Aktif</span>
                </div>
                <p class="stat-label">Sedang Dipinjam</p>
                <p class="stat-value"><?= $jml_peminjaman; ?></p>
            </article>
        </section>

        <div class="layout">
            <section class="card">
                <div class="card-header">
                    <h2>Ringkasan Sirkulasi</h2>
                    <span class="mode-badge"><?= $persen_kembali; ?>% Kembali</span>
                </div>
                <p class="panel-desc">Persentase transaksi berstatus <strong>kembali</strong> dari total riwayat peminjaman.</p>
                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>
                <div class="progress-meta">
                    <span><?= $jml_kembali; ?> kembali</span>
                    <span><?= $total_transaksi; ?> total</span>
                </div>

                <div class="actions">
                    <a class="btn btn-blue" href="buku.php">+ Kelola Buku</a>
                    <a class="btn btn-emerald" href="anggota.php">+ Kelola Anggota</a>
                    <a class="btn btn-amber" href="peminjaman.php">+ Catat Peminjaman</a>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Aktivitas Peminjaman Terbaru</h2>
                    <span class="mode-badge"><?= count($riwayat_rows); ?> Data</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($riwayat_rows)): ?>
                                <?php foreach ($riwayat_rows as $idx => $row): ?>
                                    <?php $is_kembali = strtolower((string) $row['status']) === 'kembali'; ?>
                                    <tr>
                                        <td><?= $idx + 1; ?></td>
                                        <td><strong><?= htmlspecialchars((string) $row['nama_anggota'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                        <td><?= htmlspecialchars((string) $row['judul_buku'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars((string) $row['tanggal_pinjam'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <span class="status-pill <?= $is_kembali ? 'kembali' : ''; ?>">
                                                <?= htmlspecialchars((string) $row['status'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="empty-state">Belum ada transaksi peminjaman tercatat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
