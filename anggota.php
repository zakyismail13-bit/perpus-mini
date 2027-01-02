g<?php
include 'koneksi.php';

if (isset(\$_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query(\$koneksi, "DELETE FROM anggota WHERE id = \$id");
    header("Location: anggota.php");
    exit;
}

if (isset($_POST['simpan'])) {$id    = $_POST['id'];$nim   = mysqli_real_escape_string($koneksi,$_POST['nim']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);$kelas = mysqli_real_escape_string($koneksi,$_POST['kelas']);

    if (\$id == "") {
        mysqli_query(\$koneksi, "INSERT INTO anggota (nim, nama, kelas) VALUES ('\$nim', '$nama', '$kelas')");
    } else {
        mysqli_query(\$koneksi, "UPDATE anggota SET nim='$nim', nama='$nama', kelas='$kelas' WHERE id=$id");
    }
    header("Location: anggota.php");
    exit;
}

\$edit_data = ['id' => '', 'nim' => '', 'nama' => '', 'kelas' => ''];
if (isset(\$_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id = \$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $edit_data =$row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota</title>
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
    <h2>Data Anggota</h2>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="anggota.php">Data Anggota</a>
        <a href="peminjaman.php">Data Peminjaman</a>
    </nav>
    <hr>

    <form method="POST">
        <input type="hidden" name="id" value="<?= \$edit_data['id']; ?>">
        <label>NIM:</label><br>
        <input type="text" name="nim" value="<?= \$edit_data['nim']; ?>" required><br>
        <label>Nama Anggota:</label><br>
        <input type="text" name="nama" value="<?= \$edit_data['nama']; ?>" required><br>
        <label>Kelas:</label><br>
        <input type="text" name="kelas" value="<?= \$edit_data['kelas']; ?>" required><br>
        <button type="submit" name="simpan"><?= \$edit_data['id'] ? 'Update Anggota' : 'Tambah Anggota'; ?></button>
        <?php if (\$edit_data['id']): ?>
            <a href="anggota.php">Batal</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
        <?php
        \$no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($query)):
        ?>
        <tr>
            <td><?= \$no++; ?></td>
            <td><?= \$row['nim']; ?></td>
            <td><?= \$row['nama']; ?></td>
            <td><?= \$row['kelas']; ?></td>
            <td>
                <a href="anggota.php?edit=<?= \$row['id']; ?>">Edit</a> |
                <a href="anggota.php?hapus=<?= \$row['id']; ?>" onclick="return confirm('Yakin hapus anggota ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>


<!-- git add anggota.php
git commit -m "feat(anggota): implementasi CRUD satu halaman pada anggota.php"
git push -->