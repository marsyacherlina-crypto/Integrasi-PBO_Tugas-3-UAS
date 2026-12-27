MINI PROJECT PBO - RIZKI MOTOR (Stok dan Faktur Sparepart)
Kelompok 1 - 3B Teknik Informatika
Dwinda Mardatilah. S 2530521036, Rayhan Abizard Putra Taufik 2530521045,
Muhammad Fadhlan Ardika 2530521047, Cherlina Marsya 2530521049,
Muhamad Ari Solehudin 2530521051

CARA MENJALANKAN (Laragon; XAMPP sama, hanya folder "htdocs")
1. Salin folder PBO/P13/Tugas3_Kelompok1_3B ke C:\laragon\www\
2. Start All (Apache dan MySQL).
3. Impor database/schema.sql lewat phpMyAdmin / HeidiSQL.
4. Sesuaikan config/Database.php bila port/password berbeda.
5. Buka http://localhost/PBO/P13/Tugas3_Kelompok1_3B/
6. Login, lalu isi: Data Spare Part -> kelola jenis -> tambah sparepart -> Faktur.

LOGIN
- Tanpa konfigurasi: tombol "Masuk mode demo" (hanya dari laptop sendiri).
- Login Google: buat OAuth Client ID (Web application) di console.cloud.google.com,
  Authorized redirect URI: http://localhost/PBO/P13/Tugas3_Kelompok1_3B/auth/callback.php
  lalu isi client_id, client_secret, dan email_diizinkan di config/google.php.
  Ekstensi PHP openssl harus aktif.

HALAMAN (sesuai wireframe proposal)
login.php               Halaman login
index.php               Menu Utama + barang perlu restock
pages/sparepart.php     Data Spare Part, barang masuk, penyesuaian (ubah stok)
pages/kategori.php      Jenis spare part
pages/faktur.php        Buat faktur, ringkasan, daftar faktur
pages/laporan.php       Laporan stok, filter, cetak

STRUKTUR
config/    konfigurasi database dan Google
classes/   model, logika bisnis, dan SQL
includes/  bootstrap (login, CSRF, validasi, escaping) dan layout
pages/     tampilan + penerimaan form (tanpa SQL)
demo_konsep.php  pembuktian konsep PBO
demo_crud.php    uji CRUD dari Tugas 2 (harus login dulu)

MATRIKS KONSEP PBO
Konsep          | File                        | Kelas / method               | Alasan
Inheritance     | Owner.php, Pembeli.php      | extends Pengguna             | Berbagi data dan validasi
Overriding      | Owner.php, Pembeli.php      | tampilkanInfo()              | Info berbeda tiap tipe
Polimorfisme    | demo_konsep.php             | tampilkanInfo(), identitas() | Satu perulangan, banyak bentuk
Encapsulation   | semua kelas                 | private + setter             | Data selalu valid
Abstract        | Pengguna.php                | peran()                      | Wajib diisi turunan
Final method    | Pengguna.php                | identitas()                  | Format tidak boleh diubah
Final class     | LaporanStok, KartuStok, CatatanSiklus | -                  | Tidak boleh diwarisi
Destructor      | LaporanStok.php             | __destruct()                 | Catatan siklus objek
__call          | LaporanStok.php             | cek nama dan jumlah argumen  | Method terbatas
Analogi friend  | KartuStok.php               | bukaUntuk(LaporanStok)       | Kolaborasi terbatas
(Hasil tiap demonstrasi: buka demo_konsep.php)

KEAMANAN
POST + token CSRF, konfirmasi hapus, validasi server-side, escaping e(), prepared statement.
