<?php
include 'koneksi.php';

$edit_data = [
    'id_anggota'   => '',
    'kode_anggota' => '',
    'nama'         => '',
    'alamat'       => '',
    'no_hp'        => '',
];

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM anggota WHERE id_anggota = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: anggota.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $id           = isset($_POST['id_anggota']) ? (int) $_POST['id_anggota'] : 0;
    $kode_anggota = $_POST['kode_anggota'] ?? '';
    $nama         = $_POST['nama'] ?? '';
    $alamat       = $_POST['alamat'] ?? '';
    $no_hp        = $_POST['no_hp'] ?? '';

    if ($id === 0) {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO anggota (kode_anggota, nama, alamat, no_hp) VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'ssss', $kode_anggota, $nama, $alamat, $no_hp);
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE anggota SET kode_anggota = ?, nama = ?, alamat = ?, no_hp = ? WHERE id_anggota = ?'
        );
        mysqli_stmt_bind_param($stmt, 'ssssi', $kode_anggota, $nama, $alamat, $no_hp, $id);
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: anggota.php');
    exit;
}

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($koneksi, 'SELECT * FROM anggota WHERE id_anggota = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $edit_data = $row;
    }
    mysqli_stmt_close($stmt);
}

$result = mysqli_query($koneksi, 'SELECT * FROM anggota ORDER BY id_anggota DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
</head>
<body>
    <h2>Data Anggota</h2>

    <form method="POST">
        <input type="hidden" name="id_anggota" value="<?= htmlspecialchars((string) $edit_data['id_anggota'], ENT_QUOTES, 'UTF-8'); ?>">
        <label>Kode Anggota:</label><br>
        <input type="text" name="kode_anggota" value="<?= htmlspecialchars((string) $edit_data['kode_anggota'], ENT_QUOTES, 'UTF-8'); ?>" required><br>
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars((string) $edit_data['nama'], ENT_QUOTES, 'UTF-8'); ?>" required><br>
        <label>Alamat:</label><br>
        <input type="text" name="alamat" value="<?= htmlspecialchars((string) $edit_data['alamat'], ENT_QUOTES, 'UTF-8'); ?>"><br>
        <label>No HP:</label><br>
        <input type="text" name="no_hp" value="<?= htmlspecialchars((string) $edit_data['no_hp'], ENT_QUOTES, 'UTF-8'); ?>"><br>
        <button type="submit" name="simpan"><?= !empty($edit_data['id_anggota']) ? 'Update Anggota' : 'Tambah Anggota'; ?></button>
        <?php if (!empty($edit_data['id_anggota'])): ?>
            <a href="anggota.php">Batal</a>
        <?php endif; ?>
    </form>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars((string) $row['kode_anggota'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $row['alamat'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $row['no_hp'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="anggota.php?edit=<?= (int) $row['id_anggota']; ?>">Edit</a> |
                        <a href="anggota.php?hapus=<?= (int) $row['id_anggota']; ?>" onclick="return confirm('Yakin hapus anggota ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
