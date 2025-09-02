-- Menambahkan kolom nilai ke tabel pendaftar yang sudah ada
USE ppdb;

-- Menambahkan kolom nilai jika belum ada
ALTER TABLE pendaftar 
ADD COLUMN nilai_un VARCHAR(10) AFTER foto,
ADD COLUMN nilai_us VARCHAR(10) AFTER nilai_un,
ADD COLUMN nilai_rata FLOAT AFTER nilai_us;

-- Memperbarui data yang sudah ada (jika ada) dengan nilai default
-- Karena data lama tidak memiliki nilai, kita set ke 0
UPDATE pendaftar SET nilai_un = '0', nilai_us = '0', nilai_rata = 0 WHERE nilai_un IS NULL;