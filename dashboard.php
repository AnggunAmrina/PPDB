<?php
session_start();
include 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Check if export requested
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Location: export_excel.php");
    exit();
}

// Get sorting parameter (default to terbaru if nilai columns don't exist)
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

// Cek apakah kolom nilai sudah ada dengan try-catch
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

// Set default sort to nilai if columns exist
if ($has_nilai_columns && !isset($_GET['sort'])) {
    $sort = 'nilai';
}

// Build query based on sorting
if ($has_nilai_columns) {
    switch ($sort) {
        case 'nilai':
            $order_by = 'nilai_rata DESC';
            break;
        case 'nama':
            $order_by = 'nama_lengkap ASC';
            break;
        case 'sekolah':
            $order_by = 'asal_sekolah ASC';
            break;
        case 'terbaru':
            $order_by = 'created_at DESC';
            break;
        default:
            $order_by = 'nilai_rata DESC';
    }
} else {
    switch ($sort) {
        case 'nama':
            $order_by = 'nama_lengkap ASC';
            break;
        case 'sekolah':
            $order_by = 'asal_sekolah ASC';
            break;
        default:
            $order_by = 'created_at DESC';
    }
}

// Count total registrants
$sql = "SELECT COUNT(*) as total FROM pendaftar";
$result = $conn->query($sql);
$total_pendaftar = 0;
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_pendaftar = $row['total'];
}

// Get registrants with sorting
try {
    if ($has_nilai_columns) {
        $sql = "SELECT id, nama_lengkap, nisn, asal_sekolah, nilai_rata, created_at FROM pendaftar ORDER BY $order_by";
    } else {
        $sql = "SELECT id, nama_lengkap, nisn, asal_sekolah, created_at FROM pendaftar ORDER BY $order_by";
    }
    $all_pendaftar = $conn->query($sql);
} catch (Exception $e) {
    // Fallback jika ada error
    $sql = "SELECT id, nama_lengkap, nisn, asal_sekolah, created_at FROM pendaftar ORDER BY created_at DESC";
    $all_pendaftar = $conn->query($sql);
    $has_nilai_columns = false;
}

// Get top 10 (by nilai if available, otherwise by date)
try {
    if ($has_nilai_columns) {
        $sql_top = "SELECT id, nama_lengkap, nisn, asal_sekolah, nilai_rata FROM pendaftar ORDER BY nilai_rata DESC LIMIT 10";
    } else {
        $sql_top = "SELECT id, nama_lengkap, nisn, asal_sekolah FROM pendaftar ORDER BY created_at DESC LIMIT 10";
    }
    $top_pendaftar = $conn->query($sql_top);
} catch (Exception $e) {
    // Fallback jika ada error
    $sql_top = "SELECT id, nama_lengkap, nisn, asal_sekolah FROM pendaftar ORDER BY created_at DESC LIMIT 10";
    $top_pendaftar = $conn->query($sql_top);
}
?>

<?php include 'includes/header.php'; ?>

<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-blue-600 mb-6">Dashboard Admin - SMA N 2 CIREBON</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-100 rounded-lg p-6 text-center">
                <h3 class="text-3xl font-bold text-blue-800"><?php echo $total_pendaftar; ?></h3>
                <p class="text-blue-600">Total Pendaftar</p>
            </div>
            
            <div class="bg-green-100 rounded-lg p-6 text-center">
                <h3 class="text-3xl font-bold text-green-800">
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM pendaftar WHERE jenis_kelamin='Laki-laki'";
                    $result = $conn->query($sql);
                    $laki = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['total'] : 0;
                    echo $laki;
                    ?>
                </h3>
                <p class="text-green-600">Laki-laki</p>
            </div>
            
            <div class="bg-pink-100 rounded-lg p-6 text-center">
                <h3 class="text-3xl font-bold text-pink-800">
                    <?php
                    $sql = "SELECT COUNT(*) as total FROM pendaftar WHERE jenis_kelamin='Perempuan'";
                    $result = $conn->query($sql);
                    $perempuan = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['total'] : 0;
                    echo $perempuan;
                    ?>
                </h3>
                <p class="text-pink-600">Perempuan</p>
            </div>
        </div>
        
        <!-- Top 10 Section -->
        <div class="mb-8">
            <h3 class="text-xl font-semibold mb-4">Top 10 <?php echo $has_nilai_columns ? 'Nilai Tertinggi' : 'Pendaftar Terbaru'; ?></h3>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border-b text-left">No</th>
                            <th class="py-2 px-4 border-b text-left">Nama</th>
                            <th class="py-2 px-4 border-b text-left">NISN</th>
                            <th class="py-2 px-4 border-b text-left">Asal Sekolah</th>
                            <?php if ($has_nilai_columns): ?>
                            <th class="py-2 px-4 border-b text-left">Nilai Rata-rata</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($top_pendaftar && $top_pendaftar->num_rows > 0): ?>
                            <?php $no = 1; while($row = $top_pendaftar->fetch_assoc()): ?>
                            <tr>
                                <td class="py-2 px-4 border-b"><?php echo $no++; ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($row['nisn']); ?></td>
                                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                                <?php if (isset($row['nilai_rata'])): ?>
                                <td class="py-2 px-4 border-b font-semibold"><?php echo number_format($row['nilai_rata'], 2); ?></td>
                                <?php endif; ?>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?php echo $has_nilai_columns ? '5' : '4'; ?>" class="py-2 px-4 text-center">Belum ada pendaftar</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Sorting Options -->
        <div class="mb-4 flex flex-wrap items-center">
            <span class="mr-4 font-medium">Urutkan berdasarkan:</span>
            <div class="flex flex-wrap gap-2">
                <?php if ($has_nilai_columns): ?>
                <a href="dashboard.php?sort=nilai" class="px-3 py-1 rounded <?php echo ($sort == 'nilai') ? 'bg-blue-600 text-white' : 'bg-gray-200'; ?>">
                    Nilai Tertinggi
                </a>
                <?php endif; ?>
                <a href="dashboard.php?sort=terbaru" class="px-3 py-1 rounded <?php echo ($sort == 'terbaru') ? 'bg-blue-600 text-white' : 'bg-gray-200'; ?>">
                    Terbaru
                </a>
                <a href="dashboard.php?sort=nama" class="px-3 py-1 rounded <?php echo ($sort == 'nama') ? 'bg-blue-600 text-white' : 'bg-gray-200'; ?>">
                    Nama
                </a>
                <a href="dashboard.php?sort=sekolah" class="px-3 py-1 rounded <?php echo ($sort == 'sekolah') ? 'bg-blue-600 text-white' : 'bg-gray-200'; ?>">
                    Asal Sekolah
                </a>
            </div>
        </div>
        
        <div class="mb-6 flex justify-between items-center">
            <h3 class="text-xl font-semibold">Daftar Pendaftar</h3>
            <a href="dashboard.php?export=excel" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded">
                Export ke Excel
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="py-2 px-4 border-b text-left">No</th>
                        <th class="py-2 px-4 border-b text-left">Nama</th>
                        <th class="py-2 px-4 border-b text-left">NISN</th>
                        <th class="py-2 px-4 border-b text-left">Asal Sekolah</th>
                        <?php if ($has_nilai_columns): ?>
                        <th class="py-2 px-4 border-b text-left">Nilai Rata-rata</th>
                        <?php endif; ?>
                        <th class="py-2 px-4 border-b text-left">Tanggal Daftar</th>
                        <th class="py-2 px-4 border-b text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($all_pendaftar && $all_pendaftar->num_rows > 0): ?>
                        <?php $no = 1; while($row = $all_pendaftar->fetch_assoc()): ?>
                        <tr>
                            <td class="py-2 px-4 border-b"><?php echo $no++; ?></td>
                            <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($row['nisn']); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                            <?php if (isset($row['nilai_rata'])): ?>
                            <td class="py-2 px-4 border-b font-semibold"><?php echo number_format($row['nilai_rata'], 2); ?></td>
                            <?php endif; ?>
                            <td class="py-2 px-4 border-b"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                            <td class="py-2 px-4 border-b">
                                <a href="detail_pendaftar.php?id=<?php echo $row['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-2">Detail</a>
                                <a href="hapus_pendaftar.php?id=<?php echo $row['id']; ?>" class="text-red-600 hover:text-red-800" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?php echo $has_nilai_columns ? '7' : '6'; ?>" class="py-2 px-4 text-center">Belum ada pendaftar</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>