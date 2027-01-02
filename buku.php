<?php
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM buku WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: buku.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $id         = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $kode_buku  = $_POST['kode_buku'] ?? '';
    $judul      = $_POST['judul'] ?? '';
    $penulis    = $_POST['penulis'] ?? '';
    $stok       = (int) ($_POST['stok'] ?? 0);

    if ($id === 0) {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO buku (kode_buku, judul, penulis, stok) VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'sssi', $kode_buku, $judul, $penulis, $stok);
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE buku SET kode_buku = ?, judul = ?, penulis = ?, stok = ? WHERE id = ?'
        );
        mysqli_stmt_bind_param($stmt, 'sssii', $kode_buku, $judul, $penulis, $stok, $id);
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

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
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $edit_data = $row;
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 15px; text-decoration: none; font-weight: bold; color: #0056b3; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        form { background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-top: 15px; max-width: 400px; }
        input { width: 95%; padding: 6px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Data Buku</h2>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="anggota.php">Data Anggota</a>
        <a href="peminjaman.php">Data Peminjaman</a>
    </nav>
    <hr>

    <form method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string) $edit_data['id'], ENT_QUOTES, 'UTF-8'); ?>">
    <label>Kode Buku:</label><br>
    <input type="text" name="kode_buku" value="<?= htmlspecialchars((string) $edit_data['kode_buku'], ENT_QUOTES, 'UTF-8'); ?>" required><br>
    <label>Judul Buku:</label><br>
    <input type="text" name="judul" value="<?= htmlspecialchars((string) $edit_data['judul'], ENT_QUOTES, 'UTF-8'); ?>" required><br>
    <label>Penulis:</label><br>
    <input type="text" name="penulis" value="<?= htmlspecialchars((string) $edit_data['penulis'], ENT_QUOTES, 'UTF-8'); ?>" required><br>
    <label>Stok:</label><br>
    <input type="number" name="stok" min="0" value="<?= (int) $edit_data['stok']; ?>" required><br>
    <button type="submit" name="simpan"><?= !empty($edit_data['id']) ? 'Update Buku' : 'Tambah Buku'; ?></button>
    <?php if (!empty($edit_data['id'])): ?>
        <a href="buku.php">Batal</a>
    <?php endif; ?>
</form>


    <table>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
$no    = 1;
$query = mysqli_query($koneksi, 'SELECT * FROM buku ORDER BY id DESC');
while ($row = mysqli_fetch_assoc($query)):
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars((string) $row['kode_buku'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars((string) $row['judul'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= htmlspecialchars((string) $row['penulis'], ENT_QUOTES, 'UTF-8'); ?></td>
        <td><?= (int) $row['stok']; ?></td>
        <td>
            <a href="buku.php?edit=<?= (int) $row['id']; ?>">Edit</a> |
            <a href="buku.php?hapus=<?= (int) $row['id']; ?>" onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
        </td>
    </tr>
<?php endwhile; ?>
</table>
</body>

</html>


