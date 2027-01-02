<<<<<<< HEAD
CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(20) NOT NULL UNIQUE,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 1
);

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(30) NOT NULL
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_buku INT NOT NULL,
    id_anggota INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    status ENUM('Dipinjam', 'Kembali') NOT NULL DEFAULT 'Dipinjam',
    FOREIGN KEY (id_buku) REFERENCES buku(id) ON DELETE CASCADE,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE CASCADE
);

INSERT INTO buku (kode_buku, judul, penulis, stok) VALUES
('BK001', 'Pemrograman Web dengan PHP', 'Budi Raharjo', 5),
('BK002', 'Belajar Basis Data MySQL', 'Abdul Kadir', 3);

INSERT INTO anggota (nim, nama, kelas) VALUES
('2301001', 'Andi Pratama', 'TI-3A'),
('2301002', 'Siti Rahma', 'TI-3B');


-- git add database.sql
-- git commit -m "init: tambah database.sql dengan tabel buku, anggota, dan peminjaman"
-- git push -u origin main
=======
CREATE DATABASE  IF NOT EXISTS db_perpus;
USE db_perpus;

CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR (150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  stok INT NOT NULL DEFAULT 0
);
>>>>>>> origin/main
