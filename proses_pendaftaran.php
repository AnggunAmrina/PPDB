<?php
session_start();
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
    $nisn = $conn->real_escape_string($_POST['nisn']);
    $jenis_kelamin = $conn->real_escape_string($_POST['jenis_kelamin']);
    $tempat_lahir = $conn->real_escape_string($_POST['tempat_lahir']);
    $tanggal_lahir = $conn->real_escape_string($_POST['tanggal_lahir']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $asal_sekolah = $conn->real_escape_string($_POST['asal_sekolah']);
    $no_hp = $conn->real_escape_string($_POST['no_hp']);
    $email = $conn->real_escape_string($_POST['email']);
    
    // Handle file upload
    $foto = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/";
        $file_type = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $allowed_types = array("jpg", "jpeg", "png");
        
        // Check file type
        if (in_array($file_type, $allowed_types)) {
            // Check file size (max 2MB)
            if ($_FILES["foto"]["size"] <= 2000000) {
                // Generate unique filename
                $foto = uniqid() . '.' . $file_type;
                $target_file = $target_dir . $foto;
                
                // Upload file
                if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                    $foto = '';
                }
            }
        }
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
    
    if ($has_nilai_columns) {
        // Jika kolom nilai sudah ada, gunakan query dengan kolom nilai
        $nilai_un = $conn->real_escape_string($_POST['nilai_un']);
        $nilai_us = $conn->real_escape_string($_POST['nilai_us']);
        $nilai_rata = $conn->real_escape_string($_POST['nilai_rata']);
        
        $stmt = $conn->prepare("INSERT INTO pendaftar (nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, no_hp, email, foto, nilai_un, nilai_us, nilai_rata) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    } else {
        // Jika kolom nilai belum ada, gunakan query tanpa kolom nilai
        $stmt = $conn->prepare("INSERT INTO pendaftar (nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, asal_sekolah, no_hp, email, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    }
    
    // Periksa apakah prepare berhasil
    if ($stmt === false) {
        $_SESSION['error'] = "Terjadi kesalahan dalam persiapan query: " . $conn->error;
        header("Location: formulir-pribadi.php");
        exit();
    }
    
    if ($has_nilai_columns) {
        $stmt->bind_param("sssssssssssss", $nama_lengkap, $nisn, $jenis_kelamin, $tempat_lahir, $tanggal_lahir, $alamat, $asal_sekolah, $no_hp, $email, $foto, $nilai_un, $nilai_us, $nilai_rata);
    } else {
        $stmt->bind_param("ssssssssss", $nama_lengkap, $nisn, $jenis_kelamin, $tempat_lahir, $tanggal_lahir, $alamat, $asal_sekolah, $no_hp, $email, $foto);
    }
    
    // Eksekusi statement
    if ($stmt->execute()) {
        // Save pendaftar ID to session
        $_SESSION['pendaftar_id'] = $stmt->insert_id;
        $_SESSION['pendaftar_nama'] = $nama_lengkap;
        $stmt->close();
        header("Location: cetak-bukti.php");
        exit();
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat menyimpan data: " . $stmt->error;
        $stmt->close();
        header("Location: formulir-pribadi.php");
        exit();
    }
    
    $stmt->close();
}

$conn->close();
?>