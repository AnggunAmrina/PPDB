<?php
session_start();
include 'config/database.php';

// Redirect if already registered
if (isset($_SESSION['pendaftar_id'])) {
    header("Location: cetak-bukti.php");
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
?>

<?php include 'includes/header.php'; ?>

<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Formulir Pendaftaran - Data Pribadi</h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <form action="proses_pendaftaran.php" method="POST" enctype="multipart/form-data">
        <div class="mb-6">
            <label for="nama_lengkap" class="block text-gray-700 font-medium mb-2">Nama Lengkap *</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="nisn" class="block text-gray-700 font-medium mb-2">NISN *</label>
                <input type="text" id="nisn" name="nisn" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label for="jenis_kelamin" class="block text-gray-700 font-medium mb-2">Jenis Kelamin *</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="tempat_lahir" class="block text-gray-700 font-medium mb-2">Tempat Lahir *</label>
                <input type="text" id="tempat_lahir" name="tempat_lahir" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label for="tanggal_lahir" class="block text-gray-700 font-medium mb-2">Tanggal Lahir *</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        
        <div class="mb-6">
            <label for="alamat" class="block text-gray-700 font-medium mb-2">Alamat Lengkap *</label>
            <textarea id="alamat" name="alamat" rows="3" required 
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="asal_sekolah" class="block text-gray-700 font-medium mb-2">Asal Sekolah *</label>
                <input type="text" id="asal_sekolah" name="asal_sekolah" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label for="no_hp" class="block text-gray-700 font-medium mb-2">Nomor Telepon/HP *</label>
                <input type="text" id="no_hp" name="no_hp" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        
        <div class="mb-6">
            <label for="email" class="block text-gray-700 font-medium mb-2">Email *</label>
            <input type="email" id="email" name="email" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <?php if ($has_nilai_columns): ?>
        <!-- Nilai Section -->
        <div class="border-t border-gray-200 pt-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">Nilai Akademik</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                <div>
                    <label for="nilai_un" class="block text-gray-700 font-medium mb-2">Nilai UN *</label>
                    <input type="number" step="0.01" min="0" max="100" id="nilai_un" name="nilai_un" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="nilai_us" class="block text-gray-700 font-medium mb-2">Nilai US *</label>
                    <input type="number" step="0.01" min="0" max="100" id="nilai_us" name="nilai_us" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label for="nilai_rata" class="block text-gray-700 font-medium mb-2">Nilai Rata-rata</label>
                    <input type="number" step="0.01" min="0" max="100" id="nilai_rata" name="nilai_rata" readonly 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100">
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="mb-6">
            <label for="foto" class="block text-gray-700 font-medium mb-2">Upload Foto 3x4 *</label>
            <input type="file" id="foto" name="foto" accept="image/*" required 
                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <p class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG (Maks. 2MB)</p>
        </div>
        
        <div class="flex justify-between">
            <button type="reset" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                Reset
            </button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Simpan dan Lanjutkan
            </button>
        </div>
    </form>
</div>

<?php if ($has_nilai_columns): ?>
<script>
// Calculate average when nilai_un or nilai_us changes
document.getElementById('nilai_un').addEventListener('input', calculateAverage);
document.getElementById('nilai_us').addEventListener('input', calculateAverage);

function calculateAverage() {
    const un = parseFloat(document.getElementById('nilai_un').value) || 0;
    const us = parseFloat(document.getElementById('nilai_us').value) || 0;
    const average = (un + us) / 2;
    document.getElementById('nilai_rata').value = average.toFixed(2);
}
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>