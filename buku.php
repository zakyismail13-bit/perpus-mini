<?php
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM buku WHERE id = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: buku.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $id         = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $kode_buku  = trim($_POST['kode_buku'] ?? '');
    $judul      = trim($_POST['judul'] ?? '');
    $penulis    = trim($_POST['penulis'] ?? '');
    $stok       = (int) ($_POST['stok'] ?? 0);

    if ($id === 0) {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO buku (kode_buku, judul, penulis, stok) VALUES (?, ?, ?, ?)'
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssi', $kode_buku, $judul, $penulis, $stok);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE buku SET kode_buku = ?, judul = ?, penulis = ?, stok = ? WHERE id = ?'
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssii', $kode_buku, $judul, $penulis, $stok, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header('Location: buku.php');
    exit;
}

$edit_data = [
    'id'        => '',
    'kode_buku' => '',
    'judul'     => '',
    'penulis'   => '',
    'stok'      => 1,
];

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM buku WHERE id = ?');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($res && ($row = mysqli_fetch_assoc($res))) {
            $edit_data = $row;
        }

        mysqli_stmt_close($stmt);
    }
}

$query   = mysqli_query($koneksi, 'SELECT * FROM buku ORDER BY id DESC');
$is_edit = !empty($edit_data['id']);
$total_judul = $query ? (int) mysqli_num_rows($query) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Perpustakaan Mini</title>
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
            background: #dbeafe;
            color: #1d4ed8;
            white-space: nowrap;
        }

        .mode-badge.is-edit {
            background: #fef3c7;
            color: #b45309;
        }

        label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            font-size: 14px;
            background: #f8fafc;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }

        input:focus {
            outline: none;
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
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
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.22);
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

        .kode-pill {
            display: inline-block;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 8px;
            background: #e0e7ff;
            color: #3730a3;
        }

        .stok-pill {
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
            background: #d1fae5;
            color: #065f46;
        }

        .stok-pill.habis {
            background: #fee2e2;
            color: #991b1b;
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
                    <h1>Manajemen Data Buku</h1>
                    <p>Tambah, perbarui, dan pantau ketersediaan stok koleksi perpustakaan</p>
                </div>
                <span class="chip">Katalog CRUD</span>
            </div>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="buku.php" class="active">Data Buku</a>
                <a href="anggota.php">Data Anggota</a>
                <a href="peminjaman.php">Data Peminjaman</a>
            </nav>
        </header>

        <div class="layout">
            <section class="card">
                <div class="card-header">
                    <h2><?= $is_edit ? 'Edit Buku' : 'Tambah Buku'; ?></h2>
                    <span class="mode-badge <?= $is_edit ? 'is-edit' : ''; ?>">
                        <?= $is_edit ? 'Mode Edit' : 'Baru'; ?>
                    </span>
                </div>

                <form method="POST">
                    <input type="hidden" name="id" value="<?= htmlspecialchars((string) $edit_data['id'], ENT_QUOTES, 'UTF-8'); ?>">

                    <label for="kode_buku">Kode Buku</label>
                    <input id="kode_buku" type="text" name="kode_buku" value="<?= htmlspecialchars((string) $edit_data['kode_buku'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: BK-001" required>

                    <label for="judul">Judul Buku</label>
                    <input id="judul" type="text" name="judul" value="<?= htmlspecialchars((string) $edit_data['judul'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Masukkan judul buku" required>

                    <label for="penulis">Penulis</label>
                    <input id="penulis" type="text" name="penulis" value="<?= htmlspecialchars((string) $edit_data['penulis'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Nama penulis" required>

                    <label for="stok">Stok</label>
                    <input id="stok" type="number" name="stok" min="0" value="<?= (int) $edit_data['stok']; ?>" required>

                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn-submit <?= $is_edit ? 'is-edit' : ''; ?>">
                            <?= $is_edit ? 'Update Buku' : 'Tambah Buku'; ?>
                        </button>
                        <?php if ($is_edit): ?>
                            <a href="buku.php" class="btn-cancel">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2>Daftar Koleksi Buku</h2>
                    <span class="mode-badge"><?= $total_judul; ?> Judul</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($query && $total_judul > 0):
                                while ($row = mysqli_fetch_assoc($query)):
                                    $stok_val = (int) $row['stok'];
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><span class="kode-pill"><?= htmlspecialchars((string) $row['kode_buku'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                                    <td><strong><?= htmlspecialchars((string) $row['judul'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                    <td><?= htmlspecialchars((string) $row['penulis'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <span class="stok-pill <?= $stok_val <= 0 ? 'habis' : ''; ?>">
                                            <?= $stok_val > 0 ? $stok_val . ' tersedia' : 'Habis'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="aksi">
                                            <a href="buku.php?edit=<?= (int) $row['id']; ?>" class="btn-edit">Edit</a>
                                            <a href="buku.php?hapus=<?= (int) $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="6" class="empty-state">Belum ada data buku. Tambahkan koleksi pertama lewat form di samping.</td>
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
