<?php
require_once("../config/koneksi.php");

// Ambil data pesanan join rute dan armada
$q = mysqli_query($koneksi, "
    SELECT p.*, r.nama_rute, a.tipe AS tipe_bus
    FROM tbl_pesanan p 
    JOIN tbl_rute r ON p.id_rute = r.id_rute 
    JOIN tbl_armada a ON p.id_armada = a.id_armada
    ORDER BY p.created_at DESC
");

// Ambil total pendapatan
$qPendapatan = mysqli_query($koneksi, "SELECT SUM(harga) as total_pendapatan FROM tbl_pesanan");
$rowPendapatan = mysqli_fetch_assoc($qPendapatan);
$totalPendapatan = $rowPendapatan['total_pendapatan'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan Bus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <?php include '../templates/navbar.php'; ?>
    <main class="container mx-auto px-4 py-8 flex-1">
        <h1 class="text-3xl font-bold text-green-800 mb-8">Daftar Pesanan Bus</h1>
        <!-- Card Pendapatan -->
        <div class="mb-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow p-6 flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-full p-3 mr-4">
                    <svg class="w-8 h-8 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zm0 0V4m0 16v-4m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-gray-500 text-sm">Total Pendapatan</div>
                    <div class="text-2xl font-bold text-green-900">
                        Rp <?php echo number_format($totalPendapatan, 0, ',', '.'); ?>
                    </div>
                </div>
            </div>
            <!-- ...bisa tambahkan card lain di sini jika perlu... -->
        </div>
        <div class="overflow-x-auto bg-white rounded-lg shadow p-6">
            <table class="min-w-full table-auto border-collapse">
                <thead>
                    <tr class="bg-green-900 text-white">
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Tipe Bus</th>
                        <th class="px-4 py-2">Rute</th>
                        <th class="px-4 py-2">Lama Sewa (hari)</th>
                        <th class="px-4 py-2">Tanggal Berangkat</th>
                        <th class="px-4 py-2">Nama Pemesan</th>
                        <th class="px-4 py-2">No Telepon</th>
                        <th class="px-4 py-2">Harga</th>
                        <th class="px-4 py-2">Tanggal Pesan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($q)): ?>
                    <tr class="border-b hover:bg-gray-100">
                        <td class="px-4 py-2 text-center"><?php echo $no++; ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['tipe_bus']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['nama_rute']); ?></td>
                        <td class="px-4 py-2 text-center"><?php echo htmlspecialchars($row['lama_sewa']); ?></td>
                        <td class="px-4 py-2 text-center"><?php echo htmlspecialchars($row['tanggal_berangkat']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td class="px-4 py-2"><?php echo htmlspecialchars($row['no_telp']); ?></td>
                        <td class="px-4 py-2 text-right">
                            <?php 
                                if (isset($row['harga']) && $row['harga'] !== null) {
                                    echo 'Rp ' . number_format($row['harga'], 0, ',', '.');
                                } else {
                                    echo '-';
                                }
                            ?>
                        </td>
                        <td class="px-4 py-2 text-center"><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($no === 1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-6 text-gray-500">Belum ada pesanan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
