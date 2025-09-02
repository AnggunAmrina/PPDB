<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'ppdb';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8");

// Nonaktifkan exception mode untuk mencegah error
mysqli_report(MYSQLI_REPORT_OFF);
?>