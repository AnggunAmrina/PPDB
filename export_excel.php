<?php
session_start();
include 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Cek apakah kolom nilai sudah ada
$has_nilai_columns = false;
try {
    $check_columns_sql = "SHOW COLUMNS FROM pendaftar LIKE 'nilai_rata'";
    $result = $conn->query($check_columns_sql);
    if ($result && $result->num_rows > 0) {
        $has_nilai_columns = true;
    }
} catch (Exception $e) {
    $has_nilai_columns = false;
}

// Get all registrants data
if ($has_nilai_columns) {
    $sql = "SELECT id, nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, no_hp, email, nilai_un, nilai_us, nilai_rata, created_at FROM pendaftar ORDER BY nilai_rata DESC";
} else {
    $sql = "SELECT id, nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, no_hp, email, created_at FROM pendaftar ORDER BY created_at DESC";
}
$result = $conn->query($sql);

// Set headers for CSV export
header('Content-Type: text/csv');
if ($has_nilai_columns) {
    header('Content-Disposition: attachment; filename="data_pendaftar_ppdb_sma_n_2_cirebon_nilai_tertinggi.csv"');
} else {
    header('Content-Disposition: attachment; filename="data_pendaftar_ppdb_sma_n_2_cirebon.csv"');
}

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Output the column headings
if ($has_nilai_columns) {
    fputcsv($output, array(
        'No', 
        'Nomor Pendaftaran', 
        'Nama Lengkap', 
        'NISN', 
        'Jenis Kelamin', 
        'Tempat Lahir', 
        'Tanggal Lahir', 
        'Alamat', 
        'Asal Sekolah', 
        'No HP', 
        'Email', 
        'Nilai UN', 
        'Nilai US', 
        'Nilai Rata-rata', 
        'Tanggal Pendaftaran'
    ));
} else {
    fputcsv($output, array(
        'No', 
        'Nomor Pendaftaran', 
        'Nama Lengkap', 
        'NISN', 
        'Jenis Kelamin', 
        'Tempat Lahir', 
        'Tanggal Lahir', 
        'Alamat', 
        'Asal Sekolah', 
        'No HP', 
        'Email', 
        'Tanggal Pendaftaran'
    ));
}

// Loop through the data and output each row
$no = 1;
while ($row = $result->fetch_assoc()) {
    if ($has_nilai_columns) {
        fputcsv($output, array(
            $no++,
            'PPDB-' . str_pad($row['id'], 5, '0', STR_PAD_LEFT),
            $row['nama_lengkap'],
            $row['nisn'],
            $row['jenis_kelamin'],
            $row['tempat_lahir'],
            $row['tanggal_lahir'],
            $row['alamat'],
            $row['asal_sekolah'],
            $row['no_hp'],
            $row['email'],
            $row['nilai_un'],
            $row['nilai_us'],
            number_format($row['nilai_rata'], 2),
            $row['created_at']
        ));
    } else {
        fputcsv($output, array(
            $no++,
            'PPDB-' . str_pad($row['id'], 5, '0', STR_PAD_LEFT),
            $row['nama_lengkap'],
            $row['nisn'],
            $row['jenis_kelamin'],
            $row['tempat_lahir'],
            $row['tanggal_lahir'],
            $row['alamat'],
            $row['asal_sekolah'],
            $row['no_hp'],
            $row['email'],
            $row['created_at']
        ));
    }
}

fclose($output);
$conn->close();
exit();
?>