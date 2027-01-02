<?php
include 'koneksi.php';

if (isset($_GET['kembali'])) {
    $id = (int) $_GET['kembali'];
    $tgl_kembali = date('Y-m-d');

    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE peminjaman SET status = 'kembali', tanggal_kembali = ? WHERE id_peminjaman = ?"
    );
    mysqli_stmt_bind_param($stmt, 'si', $tgl_kembali, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: peminjaman.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($koneksi, 'DELETE FROM peminjaman WHERE id_peminjaman = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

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
        mysqli_stmt_bind_param($stmt, 'iis', $id_anggota, $id_buku, $tanggal_pinjam);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header('Location: peminjaman.php');
    exit;
}

$anggota_list = mysqli_query($koneksi, 'SELECT id_anggota, nama FROM anggota ORDER BY nama ASC');
$buku_list = mysqli_query($koneksi, 'SELECT id, judul FROM buku ORDER BY judul ASC');


$riwayat = mysqli_query(
    $koneksi,
    "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.status,
            a.nama AS nama_anggota, b.judul AS judul_buku
     FROM peminjaman p
     JOIN anggota a ON p.id_anggota = a.id_anggota
     JOIN buku b ON p.id_buku = b.id
     ORDER BY p.id_peminjaman DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
</head>
<body>
    <h2>Data Peminjaman</h2>

    <form method="POST">
        <label>Anggota:</label><br>
        <select name="id_anggota" required>
            <option value="">-- Pilih Anggota --</option>
            <?php while ($a = mysqli_fetch_assoc($anggota_list)): ?>
                <option value="<?= (int) $a['id_anggota']; ?>">
                    <?= htmlspecialchars((string) $a['nama'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Buku:</label><br>
        <select name="id_buku" required>
            <option value="">-- Pilih Buku --</option>
            <?php while ($b = mysqli_fetch_assoc($buku_list)): ?>
                <option value="<?= (int) $b['id_buku']; ?>">
                    <?= htmlspecialchars((string) $b['judul'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Tanggal Pinjam:</label><br>
        <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d'); ?>" required><br>

        <button type="submit" name="simpan">Catat Peminjaman</button>
    </form>

    <table border="1" cellpadding="6" cellspacing="0">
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
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars((string) $row['nama_anggota'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $row['judul_buku'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $row['tanggal_pinjam'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) ($row['tanggal_kembali'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars((string) $row['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <?php if ($row['status'] === 'dipinjam'): ?>
                            <a href="peminjaman.php?kembali=<?= (int) $row['id_peminjaman']; ?>">Kembalikan</a> |
                        <?php endif; ?>
                        <a href="peminjaman.php?hapus=<?= (int) $row['id_peminjaman']; ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
