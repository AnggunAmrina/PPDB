<?php
session_start();
include 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Get pendaftar ID from URL
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);

// Get photo filename before deletion
$stmt = $conn->prepare("SELECT foto FROM pendaftar WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pendaftar = $result->fetch_assoc();

if ($pendaftar) {
    // Delete photo file if exists
    if (!empty($pendaftar['foto']) && file_exists("uploads/" . $pendaftar['foto'])) {
        unlink("uploads/" . $pendaftar['foto']);
    }
    
    // Delete from database
    $stmt = $conn->prepare("DELETE FROM pendaftar WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Data pendaftar berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data pendaftar.";
    }
    
    $stmt->close();
}

$conn->close();

header("Location: dashboard.php");
exit();
?>