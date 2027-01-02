<?php
include 'koneksi.php';

if (isset(\$_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query(\$koneksi, "DELETE FROM peminjaman WHERE id = \$id");
    header("Location: peminjaman.php");
    exit;
}

if (isset($_POST['simpan'])) {$id              = $_POST['id'];$id_buku         = (int)$_POST['id_buku'];$id_anggota      = (int)$_POST['id_anggota'];$tanggal_pinjam  = $_POST['tanggal_pinjam'];$tanggal_kembali = $_POST['tanggal_kembali'] ? "'" . $_POST['tanggal_kembali'] . "'" : "NULL";
    $status          =$_POST['status'];

    if (\$id == "") {
        mysqli_query(\$koneksi, "INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam, tanggal_kembali, status) VALUES (\$id_buku, $id_anggota, '$tanggal_pinjam', $tanggal_kembali, '$status')");
    } else {
        mysqli_query(\$koneksi, "UPDATE peminjaman SET id_buku=$id_buku, id_anggota=$id_anggota, tanggal_pinjam='$tanggal_pinjam', tanggal_kembali=$tanggal_kembali, status='$status' WHERE id=$id");
    }
    header("Location: peminjaman.php");
    exit;
}

\$edit_data = ['id' => '', 'id_buku' => '', 'id_anggota' => '', 'tanggal_pinjam' => date('Y-m-d'), 'tanggal_kembali' => '', 'status' => 'Dipinjam'];
if (isset(\$_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id = \$id");
    if ($row = mysqli_fetch_assoc($res)) {
        $edit_data =$row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 15px; text-decoration: none; font-weight: bold; color: #0056b3; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        form { background: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-top: 15px; max-width: 400px; }
        input, select { width: 95%; padding: 6px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Data Peminjaman Buku</h2>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="anggota.php">Data Anggota</a>
        <a href="peminjaman.php">Data Peminjaman</a>
    </nav>
    <hr>

    <form method="POST">
        <input type="hidden" name="id" value="<?= \$edit_data['id']; ?>">
        <label>Buku:</label><br>
        <select name="id_buku" required>
            <option value="">-- Pilih Buku --</option>
            <?php
            $q_buku = mysqli_query($koneksi, "SELECT * FROM buku");
            while (\$b = mysqli_fetch_assoc($q_buku)):$selected = ($b['id'] ==$edit_data['id_buku']) ? 'selected' : '';
            ?>
                <option value="<?= $b['id']; ?>" <?= $selected; ?>><?= $b['kode_buku']; ?> - <?=$b['judul']; ?></option>
            <?php endwhile; ?>
        </select><br>
        <label>Anggota:</label><br>
        <select name="id_anggota" required>
            <option value="">-- Pilih Anggota --</option>
            <?php
            $q_agt = mysqli_query($koneksi, "SELECT * FROM anggota");
            while (\$a = mysqli_fetch_assoc($q_agt)):$selected = ($a['id'] ==$edit_data['id_anggota']) ? 'selected' : '';
            ?>
                <option value="<?= $a['id']; ?>" <?= $selected; ?>><?= $a['nim']; ?> - <?=$a['nama']; ?></option>
            <?php endwhile; ?>
        </select><br>
        <label>Tanggal Pinjam:</label><br>
        <input type="date" name="tanggal_pinjam" value="<?= \$edit_data['tanggal_pinjam']; ?>" required><br>
        <label>Tanggal Kembali (Opsional):</label><br>
        <input type="date" name="tanggal_kembali" value="<?= \$edit_data['tanggal_kembali']; ?>"><br>
        <label>Status:</label><br>
        <select name="status" required>
            <option value="Dipinjam" <?= (\$edit_data['status'] == 'Dipinjam') ? 'selected' : ''; ?>>Dipinjam</option>
            <option value="Kembali" <?= (\$edit_data['status'] == 'Kembali') ? 'selected' : ''; ?>>Kembali</option>
        </select><br>
        <button type="submit" name="simpan"><?= \$edit_data['id'] ? 'Update Peminjaman' : 'Simpan Peminjaman'; ?></button>
        <?php if (\$edit_data['id']): ?>
            <a href="peminjaman.php">Batal</a>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>No</th>
            <th>Buku</th>
            <th>Peminjam</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        \$no = 1;
        $query = mysqli_query($koneksi, "
            SELECT p.*, b.judul, a.nama, a.nim
            FROM peminjaman p
            JOIN buku b ON p.id_buku = b.id
            JOIN anggota a ON p.id_anggota = a.id
            ORDER BY p.id DESC
        ");
        while ($row = mysqli_fetch_assoc($query)):
        ?>
        <tr>
            <td><?= \$no++; ?></td>
            <td><?= \$row['judul']; ?></td>
            <td><?= $row['nim']; ?> - <?=$row['nama']; ?></td>
            <td><?= \$row['tanggal_pinjam']; ?></td>
            <td><?= \$row['tanggal_kembali'] ?: '-'; ?></td>
            <td><?= \$row['status']; ?></td>
            <td>
                <a href="peminjaman.php?edit=<?= \$row['id']; ?>">Edit</a> |
                <a href="peminjaman.php?hapus=<?= \$row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>


<!-- git add peminjaman.php
git commit -m "feat(peminjaman): implementasi CRUD berelasi pada peminjaman.php"
git push -->