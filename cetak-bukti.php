<?php
session_start();
include 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['pendaftar_id'])) {
    header("Location: index.php");
    exit();
}

// Get pendaftar data
$stmt = $conn->prepare("SELECT * FROM pendaftar WHERE id = ?");
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}
$stmt->bind_param("i", $_SESSION['pendaftar_id']);
$stmt->execute();
$result = $stmt->get_result();
$pendaftar = $result->fetch_assoc();

if (!$pendaftar) {
    header("Location: index.php");
    exit();
}

$stmt->close();
?>

<?php include 'includes/header.php'; ?>

<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-blue-600">BUKTI PENDAFTARAN</h2>
        <p class="text-gray-600">PPDB SMA N 2 CIREBON Tahun 2025</p>
    </div>
    
    <div class="border-2 border-gray-300 rounded-lg p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <table class="w-full">
                    <tr>
                        <td class="font-medium w-1/3 py-2">Nomor Pendaftaran</td>
                        <td class="py-2">: <?php echo sprintf("PPDB-%05d", $pendaftar['id']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Nama Lengkap</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">NISN</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['nisn']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Jenis Kelamin</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Tempat, Tanggal Lahir</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['tempat_lahir']) . ', ' . date('d F Y', strtotime($pendaftar['tanggal_lahir'])); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Alamat</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['alamat']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Asal Sekolah</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Nomor Telepon/HP</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['no_hp']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Email</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['email']); ?></td>
                    </tr>
                    <?php if (isset($pendaftar['nilai_un'])): ?>
                    <!-- Nilai Section -->
                    <tr>
                        <td class="font-medium py-2">Nilai UN</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['nilai_un']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Nilai US</td>
                        <td class="py-2">: <?php echo htmlspecialchars($pendaftar['nilai_us']); ?></td>
                    </tr>
                    <tr>
                        <td class="font-medium py-2">Nilai Rata-rata</td>
                        <td class="py-2 font-semibold">: <?php echo number_format($pendaftar['nilai_rata'], 2); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td class="font-medium py-2">Tanggal Pendaftaran</td>
                        <td class="py-2">: <?php echo date('d F Y H:i:s', strtotime($pendaftar['created_at'])); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="flex justify-center items-start">
                <?php if (!empty($pendaftar['foto'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($pendaftar['foto']); ?>" alt="Foto Pendaftar" class="w-48 h-48 object-cover border border-gray-300">
                <?php else: ?>
                    <div class="w-48 h-48 bg-gray-200 flex items-center justify-center border border-gray-300">
                        <span class="text-gray-500">Foto tidak tersedia</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
        <p class="text-yellow-700">
            <strong>Perhatian:</strong> Harap simpan bukti pendaftaran ini. Bawa bukti ini saat verifikasi berkas di sekolah.
        </p>
    </div>
    
    <div class="text-center">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
            Cetak Bukti Pendaftaran
        </button>
        <a href="logout.php" class="ml-4 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
            Selesai
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>