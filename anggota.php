<?php
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id   = (int)$_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM anggota WHERE id_anggota = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i',$id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: anggota.php');
    exit;
}

if (isset($_POST['simpan'])) {$id_anggota = isset($_POST['id_anggota']) ? (int)$_POST['id_anggota'] : 0;
    $nim        = trim($_POST['nim'] ?? '');
    $nama       = trim($_POST['nama'] ?? '');
    $prodi      = trim($_POST['prodi'] ?? '');
    $no_hp      = trim($_POST['no_hp'] ?? '');

    if ($nim !== '' && $nama !== '' &&$prodi !== '') {
        if ($id_anggota === 0) {
            $stmt = mysqli_prepare($koneksi,
                'INSERT INTO anggota (nim, nama, prodi, no_hp) VALUES (?, ?, ?, ?)'
            );
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssss', $nim,$nama, $prodi,$no_hp);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $stmt = mysqli_prepare($koneksi,
                'UPDATE anggota SET nim = ?, nama = ?, prodi = ?, no_hp = ? WHERE id_anggota = ?'
            );
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssssi',$nim, $nama,$prodi, $no_hp,$id_anggota);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }

    header('Location: anggota.php');
    exit;
}

$edit_data = [
    'id_anggota' => '',
    'nim'        => '',
    'nama'       => '',
    'prodi'      => '',
    'no_hp'      => '',
];

if (isset($_GET['edit'])) {
    $id   = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM anggota WHERE id_anggota = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i',$id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $edit_data =$row;
        }

        mysqli_stmt_close($stmt);
    }
}

$rows         = [];
$query        = mysqli_query($koneksi, 'SELECT * FROM anggota ORDER BY id_anggota DESC');
if ($query) {
    while ($r = mysqli_fetch_assoc($query)) {
        $rows[] =$r;
    }
}

$is_edit      = !empty($edit_data['id_anggota']);
$total_member = count($rows);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Perpustakaan Mini</title>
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
            background: #d1fae5;
            color: #065f46;
            white-space: nowrap;
        }

        .mode-badge.is-edit {
            background: #fef3c7;
            color: #b45309;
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

        input[type="text"],
        input[type="tel"],
        input[type="search"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            font-size: 14px;
            background: #f8fafc;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }

        form input {
            margin-bottom: 13px;
        }

        input:focus {
            outline: none;
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .toolbar {
            margin-bottom: 14px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 4px;
        }

        .btn-submit {
            flex: 1;
            border: 0;
            cursor: pointer;
            padding: 11px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
            background: linear-gradient(135deg, #059669, #10b981);
            box-shadow: 0 8px 18px rgba(5, 150, 105, 0.22);
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-submit.is-edit {
            background: linear-gradient(135deg, #d97706, #ea580c);
            box-shadow: 0 8px 18px rgba(217, 119, 6, 0.22);
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            filter: brightness(1.05);
        }

        .btn-cancel {
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            background: #e2e8f0;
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

        .nim-pill {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 8px;
            background: #e0e7ff;
            color: #3730a3;
        }

        .prodi-pill {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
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

        .btn-edit { background: #fef3c7; color: #92400e; }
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
                    <h1>Manajemen Data Anggota</h1>
                    <p>Kelola pendaftaran, identitas mahasiswa, dan kontak anggota aktif</p>
                </div>
                <div class="chip-group">
                    <span class="chip">Member CRUD</span>
                    <span class="chip"><?= $total_member; ?> Anggota</span>
                </div>
            </div>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="buku.php">Data Buku</a>
                <a href="anggota.php" class="active">Data Anggota</a>
                <a href="peminjaman.php">Data Peminjaman</a>
            </nav>
        </header>

        <div class="layout">
            <section class="card">
                <div class="card-header">
                    <h2><?= $is_edit ? 'Edit Anggota' : 'Tambah Anggota'; ?></h2>
                    <span class="mode-badge <?= $is_edit ? 'is-edit' : ''; ?>">
                        <?= $is_edit ? 'Mode Edit' : 'Baru'; ?>
                    </span>
                </div>

                <form method="POST">
                    <input type="hidden" name="id_anggota" value="<?= htmlspecialchars((string) $edit_data['id_anggota'], ENT_QUOTES, 'UTF-8'); ?>">

                    <label for="nim">NIM / ID Anggota</label>
                    <input id="nim" type="text" name="nim" value="<?= htmlspecialchars((string) $edit_data['nim'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 250411100001" required>

                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" type="text" name="nama" value="<?= htmlspecialchars((string) $edit_data['nama'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan nama anggota" required>

                    <label for="prodi">Program Studi</label>
                    <input id="prodi" type="text" name="prodi" value="<?= htmlspecialchars((string) $edit_data['prodi'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Teknik Informatika" required>

                    <label for="no_hp">No. HP / WhatsApp</label>
                    <input id="no_hp" type="tel" name="no_hp" value="<?= htmlspecialchars((string) $edit_data['no_hp'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 081234567890">

                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn-submit <?= $is_edit ? 'is-edit' : ''; ?>">
                            <?= $is_edit ? 'Update Anggota' : 'Tambah Anggota'; ?>
                        </button>
                        <?php if ($is_edit): ?>
                            <a href="anggota.php" class="btn-cancel">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Daftar Anggota</h2>
                    <span class="count-badge"><?= $total_member; ?> Member</span>
                </div>

                <div class="toolbar">
                    <input id="cariAnggota" type="search" placeholder="Cari NIM, nama, prodi, atau no. HP...">
                </div>

                <div class="table-wrap">
                    <table id="tabelAnggota">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th>No. HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_member > 0): ?>
                                <?php foreach ($rows as $idx =>$row): ?>
                                    <tr>
                                        <td><?= $idx + 1; ?></td>
                                        <td><span class="nim-pill"><?= htmlspecialchars((string) $row['nim'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                        <td><strong><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                        <td><span class="prodi-pill"><?= htmlspecialchars((string) $row['prodi'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                        <td><?=htmlspecialchars((string) ($row['tanggal_kembali'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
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
