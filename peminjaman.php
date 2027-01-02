<?php
include 'koneksi.php';

if (isset($_GET['kembali'])) {
    $id          = (int) $_GET['kembali'];
    $tgl_kembali = date('Y-m-d');

    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE peminjaman SET status = 'kembali', tanggal_kembali = ? WHERE id_peminjaman = ?"
    );
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'si', $tgl_kembali, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: peminjaman.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($koneksi, 'DELETE FROM peminjaman WHERE id_peminjaman = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: peminjaman.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $id_anggota     = (int) ($_POST['id_anggota'] ?? 0);
    $id_buku        = (int) ($_POST['id_buku'] ?? 0);
    $tanggal_pinjam = $_POST['tanggal_pinjam'] ?? date('Y-m-d');

    if ($id_anggota > 0 && $id_buku > 0) {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, status) VALUES (?, ?, ?, 'dipinjam')"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'iis', $id_anggota, $id_buku, $tanggal_pinjam);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header('Location: peminjaman.php');
    exit;
}

$anggota_rows = [];
$anggota_list = mysqli_query($koneksi, 'SELECT id_anggota, nama FROM anggota ORDER BY nama ASC');
if ($anggota_list) {
    while ($a = mysqli_fetch_assoc($anggota_list)) {
        $anggota_rows[] = $a;
    }
}

$buku_rows = [];
$buku_list = mysqli_query($koneksi, 'SELECT id, judul, stok FROM buku ORDER BY judul ASC');
if ($buku_list) {
    while ($b = mysqli_fetch_assoc($buku_list)) {
        $buku_rows[] = $b;
    }
}

$riwayat_rows = [];
$aktif_count  = 0;
$riwayat      = mysqli_query(
    $koneksi,
    "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.status,
            a.nama AS nama_anggota, b.judul AS judul_buku
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b ON p.id_buku = b.id
     ORDER BY p.id_peminjaman DESC"
);
if ($riwayat) {
    while ($row = mysqli_fetch_assoc($riwayat)) {
        $riwayat_rows[] = $row;
        if (strtolower((string) $row['status']) === 'dipinjam') {
            $aktif_count++;
        }
    }
}

$total_transaksi = count($riwayat_rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - Perpustakaan Mini</title>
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
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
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

        .layout {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 22px;
            margin-top: 24px;
            align-items: start;
        }

        @media (max-width: 900px) {
            .layout { grid-template-columns: 1fr; }
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .mode-badge {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #fef3c7;
            color: #b45309;
            white-space: nowrap;
        }

        .count-badge {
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

        label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
        }

        select,
        input[type="date"],
        input[type="search"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            font-size: 14px;
            background: #f8fafc;
            color: var(--ink);
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }

        form select,
        form input {
            margin-bottom: 13px;
        }

        select:focus,
        input:focus {
            outline: none;
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
            align-items: center;
        }

        .toolbar input[type="search"] {
            flex: 1 1 220px;
        }

        .filter-group {
            display: flex;
            gap: 6px;
        }

        .filter-btn {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 12px;
            border-radius: 10px;
            cursor: pointer;
        }

        .filter-btn.active {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #fff;
        }

        .btn-submit {
            width: 100%;
            border: 0;
            cursor: pointer;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.22);
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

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

        .aksi {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .aksi a {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 9px;
            transition: transform 0.12s ease, filter 0.12s ease;
        }

        .aksi a:hover {
            transform: translateY(-1px);
            filter: brightness(0.96);
        }

        .btn-kembali { background: #d1fae5; color: #065f46; }
        .btn-hapus { background: #ffe4e6; color: #be123c; }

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
                    <h1>Manajemen Peminjaman</h1>
                    <p>Catat transaksi peminjaman baru, proses pengembalian, dan pantau riwayat</p>
                </div>
                <div class="chip-group">
                    <span class="chip">Sirkulasi CRUD</span>
                    <span class="chip"><?= $aktif_count; ?> Dipinjam</span>
                </div>
            </div>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="buku.php">Data Buku</a>
                <a href="anggota.php">Data Anggota</a>
                <a href="peminjaman.php" class="active">Data Peminjaman</a>
            </nav>
        </header>

        <div class="layout">
            <section class="card">
                <div class="card-header">
                    <h2>Catat Peminjaman</h2>
                    <span class="mode-badge">Transaksi</span>
                </div>

                <form method="POST">
                    <label for="id_anggota">Anggota</label>
                    <select id="id_anggota" name="id_anggota" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($anggota_rows as $a): ?>
                            <option value="<?= (int) $a['id_anggota']; ?>">
                                <?= htmlspecialchars((string) $a['nama'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="id_buku">Buku</label>
                    <select id="id_buku" name="id_buku" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php foreach ($buku_rows as $b): ?>
                            <?php $stok = (int) ($b['stok'] ?? 0); ?>
                            <option value="<?= (int) $b['id']; ?>">
                                <?= htmlspecialchars((string) $b['judul'], ENT_QUOTES, 'UTF-8'); ?> (stok: <?= $stok; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input id="tanggal_pinjam" type="date" name="tanggal_pinjam" value="<?= date('Y-m-d'); ?>" required>

                    <button type="submit" name="simpan" class="btn-submit">Catat Peminjaman</button>
                </form>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Riwayat Peminjaman</h2>
                    <span class="count-badge"><?= $total_transaksi; ?> Transaksi</span>
                </div>

                <div class="toolbar">
                    <input id="cariPinjam" type="search" placeholder="Cari nama anggota, judul buku, atau tanggal...">
                    <div class="filter-group" role="group" aria-label="Filter status">
                        <button type="button" class="filter-btn active" data-status="all">Semua</button>
                        <button type="button" class="filter-btn" data-status="dipinjam">Dipinjam</button>
                        <button type="button" class="filter-btn" data-status="kembali">Kembali</button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table id="tabelPinjam">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_transaksi > 0): ?>
                                <?php foreach ($riwayat_rows as $idx => $row): ?>
                                    <?php
                                    $status_raw = strtolower(trim((string) $row['status']));
                                    $is_kembali = $status_raw === 'kembali';
                                    ?>
                                    <tr data-status="<?= htmlspecialchars($status_raw, ENT_QUOTES, 'UTF-8'); ?>">
                                        <td><?= $idx + 1; ?></td>
                                        <td><strong><?= htmlspecialchars((string) $row['nama_anggota'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                        <td><?= htmlspecialchars((string) $row['judul_buku'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars((string) $row['tanggal_pinjam'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars((string) ($row['tanggal_kembali'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <span class="status-pill <?= $is_kembali ? 'kembali' : ''; ?>">
                                                <?= htmlspecialchars((string) $row['status'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="aksi">
                                                <?php if ($status_raw === 'dipinjam'): ?>
                                                    <a href="peminjaman.php?kembali=<?= (int) $row['id_peminjaman']; ?>" class="btn-kembali">Kembalikan</a>
                                                <?php endif; ?>
                                                <a href="peminjaman.php?hapus=<?= (int) $row['id_peminjaman']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty-state">Belum ada transaksi peminjaman. Catat transaksi pertama lewat form di samping.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script>
        const cariInput = document.getElementById('cariPinjam');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const rows = document.querySelectorAll('#tabelPinjam tbody tr');
        let activeStatus = 'all';

        function applyFilters() {
            const q = (cariInput?.value || '').trim().toLowerCase();
            rows.forEach((tr) => {
                if (tr.querySelector('.empty-state')) return;
                const rowStatus = tr.getAttribute('data-status') || '';
                const matchStatus = activeStatus === 'all' || rowStatus === activeStatus;
                const matchText = tr.textContent.toLowerCase().includes(q);
                tr.style.display = matchStatus && matchText ? '' : 'none';
            });
        }

        cariInput?.addEventListener('input', applyFilters);
        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                activeStatus = btn.getAttribute('data-status') || 'all';
                applyFilters();
            });
        });
    </script>
</body>
</html>
