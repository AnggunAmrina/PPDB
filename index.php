<?php
session_start();
include 'config/database.php';

// Count total registrants
$sql = "SELECT COUNT(*) as total FROM pendaftar";
$result = $conn->query($sql);
$total_pendaftar = 0;
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_pendaftar = $row['total'];
}

// Get highest score with error handling
$highest_score = 0;
try {
    // Cek apakah kolom nilai_rata ada
    $check_sql = "SHOW COLUMNS FROM pendaftar LIKE 'nilai_rata'";
    $result_check = $conn->query($check_sql);
    
    if ($result_check && $result_check->num_rows > 0) {
        $sql = "SELECT MAX(nilai_rata) as highest FROM pendaftar";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $highest_score = $row['highest'] ? number_format($row['highest'], 2) : 0;
        }
    }
} catch (Exception $e) {
    // Jika terjadi error, set nilai default
    $highest_score = 0;
}
?>

<?php include 'includes/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8 mb-8">
        <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">Penerimaan Peserta Didik Baru</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="text-xl font-semibold mb-4">Tentang PPDB</h3>
                <p class="text-gray-700 mb-4">
                    Selamat datang di sistem Penerimaan Peserta Didik Baru SMA Negeri 2 Cirebon. 
                    Kami menyediakan layanan pendaftaran online yang mudah dan cepat untuk 
                    memudahkan calon siswa baru mendaftar ke sekolah kami.
                </p>
                <p class="text-gray-700">
                    Silakan daftar menggunakan formulir yang telah kami sediakan. 
                    Pastikan semua data yang Anda masukkan adalah benar dan valid.
                </p>
            </div>
            
            <div class="bg-blue-50 p-6 rounded-lg">
                <h3 class="text-xl font-semibold mb-4">Informasi Penting</h3>
                <ul class="list-disc pl-5 space-y-2 text-gray-700">
                    <li>Pendaftaran dibuka mulai 1 Januari 2025</li>
                    <li>Biaya pendaftaran gratis</li>
                    <li>Persiapkan dokumen yang diperlukan</li>
                    <li>Pengumuman hasil seleksi: 30 Juni 2025</li>
                </ul>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded text-center">
                <strong>Jumlah Pendaftar Saat Ini: <?php echo $total_pendaftar; ?> orang</strong>
            </div>
            
            <div class="bg-purple-100 border border-purple-400 text-purple-700 px-4 py-3 rounded text-center">
                <strong>Nilai Tertinggi Saat Ini: <?php echo $highest_score; ?></strong>
            </div>
        </div>
        
        <div class="text-center">
            <a href="formulir-pribadi.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-lg inline-block">
                Daftar Sekarang
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>