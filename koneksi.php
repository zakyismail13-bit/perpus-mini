<?php
\$host = "localhost";
\$user = "root";
\$pass = "";
\$db   = "db_perpustakaan";

\$koneksi = mysqli_connect($host,$user, $pass,$db);

if (!\$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

<!-- git add koneksi.php
git commit -m "feat: tambah koneksi.php untuk koneksi ke database MySQL"
git push -->