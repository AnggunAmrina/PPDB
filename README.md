# Sistem PPDB (Penerimaan Peserta Didik Baru) - SMA N 2 CIREBON

## Deskripsi
Sistem PPDB berbasis web menggunakan PHP murni tanpa framework dengan database MySQL dan tampilan menggunakan TailwindCSS.

## Fitur
1. Halaman utama dengan informasi PPDB dan jumlah pendaftar
2. Formulir pendaftaran online untuk calon siswa dengan input nilai
3. Upload foto 3x4
4. Sistem admin dengan login
5. Dashboard admin untuk melihat data pendaftar dengan pengurutan berdasarkan nilai
6. Detail pendaftar dan fungsi hapus
7. Cetak bukti pendaftaran
8. Export data ke Excel
9. Fitur nilai dengan pengurutan nilai tertinggi

## Struktur Database
- Database: `ppdb`
- Tabel: `pendaftar` dan `admin`

## Instalasi
1. Buat database menggunakan file `ppdb_database.sql`
2. Sesuaikan koneksi database di `config/database.php`
3. Pastikan folder `uploads` memiliki permission untuk write
4. Akses halaman utama melalui browser

## Admin Default
- Username: admin
- Password: admin123

## Pembaruan Database (PENTING)
Jika Anda sudah memiliki database lama tanpa kolom nilai, jalankan:
1. Akses file `update_database.php` di browser
2. Atau jalankan SQL berikut di phpMyAdmin:
```sql
USE ppdb;
ALTER TABLE pendaftar 
ADD COLUMN nilai_un VARCHAR(10) AFTER foto,
ADD COLUMN nilai_us VARCHAR(10) AFTER nilai_un,
ADD COLUMN nilai_rata FLOAT AFTER nilai_us;
```

## Kompatibilitas Database
Sistem ini dirancang untuk bekerja dengan database lama (tanpa kolom nilai) dan database baru (dengan kolom nilai). 
Jika Anda menggunakan database lama, sistem akan berjalan normal tanpa fitur nilai.
Jika Anda memperbarui database dengan kolom nilai, sistem akan secara otomatis menggunakan fitur nilai.

## Teknologi
- Backend: PHP murni (tanpa framework)
- Database: MySQL
- Frontend: HTML5, TailwindCSS (CDN)
- Keamanan: Prepared statements, password hashing

## Struktur Folder
```
ppdb/
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── uploads/
├── index.php
├── formulir-pribadi.php
├── proses_pendaftaran.php
├── cetak-bukti.php
├── login.php
├── proses_login.php
├── dashboard.php
├── detail_pendaftar.php
├── hapus_pendaftar.php
├── export_excel.php
├── update_database.php
└── logout.php
```