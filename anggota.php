<?php
include 'koneksi.php';

$columns_meta = [];
$col_res = mysqli_query($koneksi, 'SHOW COLUMNS FROM anggota');
if ($col_res) {
    while ($col = mysqli_fetch_assoc($col_res)) {
        $columns_meta[$col['Field']] = $col;
    }
}

$pk_col = 'id_anggota';
foreach ($columns_meta as $field => $meta) {
    if (($meta['Key'] ?? '') === 'PRI') {
        $pk_col = $field;
        break;
    }
}

$editable_cols = array_values(array_filter(
    array_keys($columns_meta),
    static fn($col) => $col !== $pk_col
));

if (isset($_GET['hapus'])) {
    $id   = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, "DELETE FROM anggota WHERE `{$pk_col}` = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: anggota.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $id_val = isset($_POST['id_record']) ? (int) $_POST['id_record'] : 0;
    $values = [];

    foreach ($editable_cols as $col) {
        $values[$col] = trim((string) ($_POST[$col] ?? ''));
    }

    if ($id_val === 0) {
        $col_sql  = implode(', ', array_map(static fn($c) => "`{$c}`", $editable_cols));
        $placeholders = implode(', ', array_fill(0, count($editable_cols), '?'));
        $types    = str_repeat('s', count($editable_cols));
        $params   = array_values($values);

        $stmt = mysqli_prepare($koneksi, "INSERT INTO anggota ({$col_sql}) VALUES ({$placeholders})");
        if ($stmt && $editable_cols !== []) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    } else {
        $set_sql = implode(', ', array_map(static fn($c) => "`{$c}` = ?", $editable_cols));
        $types   = str_repeat('s', count($editable_cols)) . 'i';
        $params  = [...array_values($values), $id_val];

        $stmt = mysqli_prepare($koneksi, "UPDATE anggota SET {$set_sql} WHERE `{$pk_col}` = ?");
        if ($stmt && $editable_cols !== []) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header('Location: anggota.php');
    exit;
}

$edit_data = [];
if (isset($_GET['edit'])) {
    $id   = (int) $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM anggota WHERE `{$pk_col}` = ?");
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

$rows  = [];
$query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY `{$pk_col}` DESC");
if ($query) {
    while ($r = mysqli_fetch_assoc($query)) {
        $rows[] = $r;
    }
}

$is_edit      = !empty($edit_data[$pk_col]);
$total_member = count($rows);

function label_kolom(string $col): string
{
    $map = [
        'nim'   => 'NIM',
        'nama'  => 'Nama Lengkap',
        'prodi' => 'Program Studi',
        'no_hp' => 'No. HP / WhatsApp',
    ];
    return $map[$col] ?? ucwords(str_replace('_', ' ', $col));
}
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
            --amber: #d97706;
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

        .wrapper { max-width: 1100px; margin: 0 auto; }

        .hero {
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

        .hero h1 { margin: 0; font-size: 25px; font-weight: 800; }
        .hero p { margin: 4px 0 0; font-size: 13.5px; color: rgba(255, 255, 255, 0.86); }

        .chip-group { display: flex; flex-wrap: wrap; gap: 8px; }
        .chip {
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        nav { display: flex; flex-wrap: wrap; gap: 10px; }
        nav a {
            text-decoration: none;
            font-weight: 700;
            font-size: 13.5px;
            color: #f8fafc;
            background: rgba(255, 255, 255, 0.14);
            padding: 9px 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.22);
        }
        nav a.active { background: #fff; color: #1e1b4b; }

        .layout {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 22px;
            margin-top: 24px;
            align-items: start;
        }
        @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }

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
        .card-header h2 { margin: 0; font-size: 17px; font-weight: 800; }

        .mode-badge, .count-badge {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .mode-badge { background: #d1fae5; color: #065f46; }
        .mode-badge.is-edit { background: #fef3c7; color: #b45309; }
        .count-badge { background: #dbeafe; color: #1d4ed8; }

        label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        input[type="text"], input[type="search"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            font-size: 14px;
            background: #f8fafc;
        }
        form input { margin-bottom: 13px; }
        .toolbar { margin-bottom: 14px; }

        .form-actions { display: flex; gap: 10px; align-items: center; }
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
        }
        .btn-submit.is-edit { background: linear-gradient(135deg, #d97706, #ea580c); }
        .btn-cancel {
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            background: #e2e8f0;
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 14px; }
        th {
            background: linear-gradient(90deg, #eff6ff, #eef2ff);
            color: #1e3a8a;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            padding: 12px 14px;
            text-align: left;
            border-bottom: 2px solid #c7d2fe;
        }
        td { padding: 12px 14px; border-bottom: 1px solid #e2e8f0; }
        tbody tr:hover { background: #f8fafc; }

        .aksi { display: flex; gap: 8px; flex-wrap: wrap; }
        .aksi a {
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 9px;
        }
        .btn-edit { background: #fef3c7; color: #92400e; }
        .btn-hapus { background: #ffe4e6; color: #be123c; }
        .empty-state { text-align: center; color: var(--muted); padding: 28px 12px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <header class="hero">
            <div class="hero-top">
                <div>
                    <h1>Manajemen Data Anggota</h1>
                    <p>Menyesuaikan otomatis dengan kolom tabel anggota di database</p>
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
                    <input type="hidden" name="id_record" value="<?= htmlspecialchars((string) ($edit_data[$pk_col] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">

                    <?php foreach ($editable_cols as $col): ?>
                        <?php
                        $val = (string) ($edit_data[$col] ?? '');
                        $is_required = stripos($col, 'nama') !== false;
                        ?>
                        <label for="col_<?= htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>">
                            <?= htmlspecialchars(label_kolom($col), ENT_QUOTES, 'UTF-8'); ?>
                        </label>
                        <input
                            id="col_<?= htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>"
                            type="text"
                            name="<?= htmlspecialchars($col, ENT_QUOTES, 'UTF-8'); ?>"
                            value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>"
                            <?= $is_required ? 'required' : ''; ?>
                        >
                    <?php endforeach; ?>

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
                    <input id="cariAnggota" type="search" placeholder="Cari data anggota...">
                </div>

                <div class="table-wrap">
                    <table id="tabelAnggota">
                        <thead>
                            <tr>
                                <th>No</th>
                                <?php foreach ($editable_cols as $col): ?>
                                    <th><?= htmlspecialchars(label_kolom($col), ENT_QUOTES, 'UTF-8'); ?></th>
                                <?php endforeach; ?>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($total_member > 0): ?>
                                <?php foreach ($rows as $idx => $row): ?>
                                    <?php $row_id = (int) ($row[$pk_col] ?? 0); ?>
                                    <tr>
                                        <td><?= $idx + 1; ?></td>
                                        <?php foreach ($editable_cols as $col): ?>
                                            <td><?= htmlspecialchars((string) ($row[$col] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <?php endforeach; ?>
                                        <td>
                                            <div class="aksi">
                                                <a href="anggota.php?edit=<?= $row_id; ?>" class="btn-edit">Edit</a>
                                                <a href="anggota.php?hapus=<?= $row_id; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus anggota ini?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= count($editable_cols) + 2; ?>" class="empty-state">
                                        Belum ada data anggota.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <script>
        const cariInput = document.getElementById('cariAnggota');
        const rows = document.querySelectorAll('#tabelAnggota tbody tr');
        cariInput?.addEventListener('input', () => {
            const q = cariInput.value.trim().toLowerCase();
            rows.forEach((tr) => {
                if (tr.querySelector('.empty-state')) return;
                tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
