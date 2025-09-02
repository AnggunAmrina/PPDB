<?php
// File untuk memperbarui struktur database
include 'config/database.php';

echo "<h2>Memperbarui Struktur Database PPDB SMA N 2 CIREBON</h2>";
echo "<p>Memeriksa apakah kolom nilai sudah ada...</p>";

// Cek apakah kolom nilai_rata sudah ada
$check_sql = "SHOW COLUMNS FROM pendaftar LIKE 'nilai_rata'";
$result = $conn->query($check_sql);

if ($result && $result->num_rows > 0) {
    echo "<p style='color: blue;'>Kolom nilai sudah ada dalam tabel.</p>";
    
    // Periksa apakah semua kolom nilai ada
    $required_columns = ['nilai_un', 'nilai_us', 'nilai_rata'];
    $missing_columns = [];
    
    foreach ($required_columns as $column) {
        $check_sql = "SHOW COLUMNS FROM pendaftar LIKE '$column'";
        $result = $conn->query($check_sql);
        if (!$result || $result->num_rows == 0) {
            $missing_columns[] = $column;
        }
    }
    
    if (empty($missing_columns)) {
        echo "<p style='color: green;'>Semua kolom nilai sudah lengkap.</p>";
    } else {
        echo "<p style='color: orange;'>Beberapa kolom nilai masih kurang: " . implode(', ', $missing_columns) . "</p>";
        echo "<p>Menambahkan kolom yang kurang...</p>";
        
        foreach ($missing_columns as $column) {
            if ($column == 'nilai_un') {
                $sql = "ALTER TABLE pendaftar ADD COLUMN nilai_un VARCHAR(10) AFTER foto";
            } elseif ($column == 'nilai_us') {
                $sql = "ALTER TABLE pendaftar ADD COLUMN nilai_us VARCHAR(10) AFTER nilai_un";
            } elseif ($column == 'nilai_rata') {
                $sql = "ALTER TABLE pendaftar ADD COLUMN nilai_rata FLOAT AFTER nilai_us";
            }
            
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color: green;'>Berhasil menambahkan kolom $column.</p>";
            } else {
                echo "<p style='color: red;'>Gagal menambahkan kolom $column: " . $conn->error . "</p>";
            }
        }
    }
} else {
    echo "<p>Menambahkan kolom nilai ke tabel pendaftar...</p>";
    
    try {
        // Menambahkan kolom nilai ke tabel pendaftar
        $sql = "ALTER TABLE pendaftar 
                ADD COLUMN nilai_un VARCHAR(10) AFTER foto,
                ADD COLUMN nilai_us VARCHAR(10) AFTER nilai_un,
                ADD COLUMN nilai_rata FLOAT AFTER nilai_us";
        
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>Berhasil menambahkan kolom nilai ke tabel pendaftar.</p>";
        } else {
            echo "<p style='color: red;'>Gagal menambahkan kolom nilai: " . $conn->error . "</p>";
        }
        
        // Memperbarui data yang sudah ada (jika ada) dengan nilai default
        echo "<p>Memperbarui data yang sudah ada...</p>";
        $sql = "UPDATE pendaftar SET nilai_un = '0', nilai_us = '0', nilai_rata = 0 WHERE nilai_un IS NULL";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green;'>Berhasil memperbarui data yang sudah ada.</p>";
        } else {
            echo "<p style='color: orange;'>Tidak ada data yang perlu diperbarui atau terjadi kesalahan: " . $conn->error . "</p>";
        }
        
        echo "<p style='color: green; font-weight: bold;'>Database berhasil diperbarui!</p>";
        echo "<p>Sekarang sistem PPDB sudah dapat menggunakan fitur nilai.</p>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Terjadi kesalahan: " . $e->getMessage() . "</p>";
    }
}

$conn->close();

echo "<p><a href='index.php'>Kembali ke halaman utama</a></p>";
?>