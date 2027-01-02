# Web Perpustakaan Mini

Aplikasi **Web Perpustakaan Mini** sederhana berbasis PHP Native dan MySQL dengan fitur CRUD berelasi (`buku`, `anggota`, dan `peminjaman`).

## Fitur Utama
- **Dashboard (`index.php`)**: Ringkasan jumlah buku, anggota, dan buku yang sedang dipinjam.
- **CRUD Buku (`buku.php`)**: Tambah, edit, lihat, dan hapus data buku dalam satu halaman.
- **CRUD Anggota (`anggota.php`)**: Kelola data anggota perpustakaan dalam satu halaman.
- **CRUD Peminjaman (`peminjaman.php`)**: Catat dan kelola peminjaman/pengembalian buku berelasi dengan tabel buku dan anggota.

## Struktur Folder
```text
web-perpustakaan-mini/
├── koneksi.php        # Konfigurasi koneksi database MySQL
├── index.php          # Dashboard & menu navigasi
├── buku.php           # CRUD data buku (List + Form + Hapus)
├── anggota.php        # CRUD data anggota (List + Form + Hapus)
├── peminjaman.php     # CRUD data peminjaman (List + Form + Hapus)
├── database.sql       # Skema database & data awal
└── README.md          # Dokumentasi proyek



<!-- git add README.md
git commit -m "docs: tambahkan README.md panduan instalasi dan fitur aplikasi"
git push -->