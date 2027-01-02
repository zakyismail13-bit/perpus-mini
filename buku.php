<?php
include 'koneksi.php';

if (isset(\$_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query(\$koneksi, "DELETE FROM buku WHERE id = \$id");
    header("Location: buku.php");
    exit;
}

if (isset($_POST['simpan'])) {$id        = $_POST['id'];$kode_buku = mysqli_real_escape_string($koneksi,$_POST['kode_buku']);
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);$penulis   = mysqli_real_escape_string($koneksi,$_POST['penulis']);
    $stok      = (int)$_POST['stok'];

    if (\$id == "") {
        mysqli_query(\$koneksi, "INSERT INTO buku (kode_buku, judul, penulis, stok) VALUES ('$kode_buku', '$judul', '$penulis',$stok)");
    } else {
        mysqli_query(\$koneksi, "UPDATE buku SET kode_buku='\$kode_buku', judul='$judul', penulis='$penulis', stok=$stok WHERE id=$id");
    }
    header("Location: buku.php");
    exit;
}

\$edit_data = ['id' => '', 'kode_buku' => '', 'judul' => '', 'penulis' => '', 'stok' => 1];
if (isset(\$_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($koneksi, "SELECT * FROM buku WHERE id = \$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $edit_data =$row;
    }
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
        <input type="hidden" name="id" value="<?= \$edit_data['id']; ?>">
        <label>Kode Buku:</label><br>
        <input type="text" name="kode_buku" value="<?= \$edit_data['kode_buku']; ?>" required><br>
        <label>Judul Buku:</label><br>
        <input type="text" name="judul" value="<?= \$edit_data['judul']; ?>" required><br>
        <label>Penulis:</label><br>
        <input type="text" name="penulis" value="<?= \$edit_data['penulis']; ?>" required><br>
        <label>Stok:</label><br>
        <input type="number" name="stok" min="0" value="<?= \$edit_data['stok']; ?>" required><br>
        <button type="submit" name="simpan"><?= \$edit_data['id'] ? 'Update Buku' : 'Tambah Buku'; ?></button>
        <?php if (\$edit_data['id']): ?>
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
        \$no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($query)):
        ?>
        <tr>
            <td><?= \$no++; ?></td>
            <td><?= \$row['kode_buku']; ?></td>
            <td><?= \$row['judul']; ?></td>
            <td><?= \$row['penulis']; ?></td>
            <td><?= \$row['stok']; ?></td>
            <td>
                <a href="buku.php?edit=<?= \$row['id']; ?>">Edit</a> |
                <a href="buku.php?hapus=<?= \$row['id']; ?>" onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>


<!-- git add buku.php
git commit -m "feat(buku): implementasi CRUD satu halaman pada buku.php"
git push -->