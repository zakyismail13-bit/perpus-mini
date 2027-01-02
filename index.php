<?php
include 'koneksi.php';

$jml_buku       = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));
$jml_anggota    = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM anggota"));
$jml_peminjaman = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE status = 'Dipinjam'"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Perpustakaan Mini</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        nav a { margin-right: 15px; text-decoration: none; font-weight: bold; color: #0056b3; }
        .card-container { display: flex; gap: 15px; margin-top: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); width: 200px; }
        .card h3 { margin: 0 0 10px; font-size: 16px; color: #555; }
        .card p { font-size: 28px; margin: 0; font-weight: bold; color: #333; }
    </style>
</head>
<body>
    <h2>Sistem Perpustakaan Mini</h2>
   <nav>
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="anggota.php">Data Anggota</a>
        <a href="peminjaman.php">Data Peminjaman</a>
    </nav>
    <hr>
    <div class="card-container">
        <div class="card">
            <h3>Total Judul Buku</h3>
            <p><?= htmlspecialchars((string) ($jml_buku ?? 0), ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="card">
            <h3>Total Anggota</h3>
            <p><?= htmlspecialchars((string) ($jml_anggota ?? 0), ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
        <div class="card">
            <h3>Sedang Dipinjam</h3>
            <p><?= htmlspecialchars((string) ($jml_peminjaman ?? 0), ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>
</body>

</html>


