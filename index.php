<?php
include 'koneksi.php';

$q_buku       = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku");
$q_anggota    = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota");
$q_peminjaman = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM peminjaman WHERE LOWER(status) = 'dipinjam'");

$jml_buku       = $q_buku ? (int) mysqli_fetch_assoc($q_buku)['total'] : 0;
$jml_anggota    = $q_anggota ? (int) mysqli_fetch_assoc($q_anggota)['total'] : 0;
$jml_peminjaman = $q_peminjaman ? (int) mysqli_fetch_assoc($q_peminjaman)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Mini</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --blue: #2563eb;
            --emerald: #059669;
            --amber: #d97706;
            --indigo: #4f46e5;
        }

        * { box-sizing: border-box; }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            padding: 24px;
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 45%, #ecfdf5 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .wrapper {
            max-width: 920px;
            margin: 0 auto;
        }

        .topbar {
            background: linear-gradient(120deg, #1d4ed8 0%, #4f46e5 55%, #0ea5e9 100%);
            color: #fff;
            padding: 22px 26px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(29, 78, 216, 0.2);
        }

        .topbar h2 {
            margin: 0 0 14px;
            font-size: 24px;
            letter-spacing: 0.2px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        nav a {
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            color: #e0e7ff;
            background: rgba(255, 255, 255, 0.16);
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            transition: transform 0.15s ease, background 0.15s ease;
        }

        nav a:hover,
        nav a.active {
            background: #ffffff;
            color: #1e3a8a;
            transform: translateY(-1px);
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-top: 24px;
        }

        .card {
            background: var(--surface);
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
            border-top: 5px solid var(--blue);
            position: relative;
            overflow: hidden;
        }

        .card.buku { border-top-color: var(--blue); background: linear-gradient(180deg, #eff6ff 0%, #ffffff 38%); }
        .card.anggota { border-top-color: var(--emerald); background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 38%); }
        .card.pinjam { border-top-color: var(--amber); background: linear-gradient(180deg, #fffbeb 0%, #ffffff 38%); }

        .badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .buku .badge { background: #dbeafe; color: #1d4ed8; }
        .anggota .badge { background: #d1fae5; color: #047857; }
        .pinjam .badge { background: #fef3c7; color: #b45309; }

        .card h3 {
            margin: 0 0 8px;
            font-size: 15px;
            color: var(--muted);
            font-weight: 600;
        }

        .card p {
            font-size: 34px;
            margin: 0;
            font-weight: 800;
            color: var(--text);
        }

        .buku p { color: #1e40af; }
        .anggota p { color: #065f46; }
        .pinjam p { color: #92400e; }
    </style>
</head>
<body>
    <div class="wrapper">
        <header class="topbar">
            <h2>Sistem Perpustakaan Mini</h2>
            <nav>
                <a href="index.php" class="active">Dashboard</a>
                <a href="buku.php">Data Buku</a>
                <a href="anggota.php">Data Anggota</a>
                <a href="peminjaman.php">Data Peminjaman</a>
            </nav>
        </header>

        <section class="card-container">
            <div class="card buku">
                <span class="badge">Katalog</span>
                <h3>Total Judul Buku</h3>
                <p><?= htmlspecialchars((string) $jml_buku, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="card anggota">
                <span class="badge">Member</span>
                <h3>Total Anggota</h3>
                <p><?= htmlspecialchars((string) $jml_anggota, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="card pinjam">
                <span class="badge">Aktif</span>
                <h3>Sedang Dipinjam</h3>
                <p><?= htmlspecialchars((string) $jml_peminjaman, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </section>
    </div>
</body>
</html>
