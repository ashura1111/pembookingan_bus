<?php
require_once("../config/koneksi.php");

$pesanan_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($pesanan_id === 0) {
    header("Location: ../index.php");
    exit();
}

// Ambil data pesanan lengkap dengan join
$sql = "SELECT p.*, a.tipe, a.kapasitas, a.fasilitas, r.nama_rute 
        FROM tbl_pesanan p 
        JOIN tbl_armada a ON p.id_armada = a.id_armada 
        JOIN tbl_rute r ON p.id_rute = r.id_rute 
        WHERE p.id_pesanan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $pesanan_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

if (!$pesanan) {
    header("Location: ../index.php");
    exit();
}

// Generate nomor tiket
$nomor_tiket = "ST" . str_pad($pesanan['id_pesanan'], 6, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - PT SITOERAH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">
    <div class="min-h-screen py-8">
        <div class="container mx-auto px-6 max-w-4xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex justify-center items-center mb-4">
                    <img src="../img/logositoerah.png" alt="Logo Sitoerah" class="h-20 w-auto object-contain">
                </div>
                <h1 class="text-3xl font-bold text-green-900 mb-2">Konfirmasi Pesanan</h1>
                <p class="text-gray-600">Pesanan Anda telah berhasil disimpan</p>
            </div>

            <!-- Ticket Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-green-900 to-green-700 text-white p-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold mb-2">Tiket Sewa Bus</h2>
                            <p class="text-green-200">Nomor Tiket: <?php echo $nomor_tiket; ?></p>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl mb-2">
                                <i class="fas fa-bus"></i>
                            </div>
                            <p class="text-sm">PT SITOERAH</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- Detail Perjalanan -->
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-route text-green-700 mr-2"></i>
                                Detail Perjalanan
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tipe Bus:</span>
                                    <span class="font-semibold"><?php echo htmlspecialchars($pesanan['tipe']); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Kapasitas:</span>
                                    <span class="font-semibold"><?php echo htmlspecialchars($pesanan['kapasitas']); ?> Seat</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Rute:</span>
                                    <span class="font-semibold"><?php echo htmlspecialchars($pesanan['nama_rute']); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tanggal Keberangkatan:</span>
                                    <span class="font-semibold"><?php echo date('d F Y', strtotime($pesanan['tanggal_berangkat'])); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Lama Sewa:</span>
                                    <span class="font-semibold"><?php echo htmlspecialchars($pesanan['lama_sewa']); ?> Hari</span>
                                </div>
                            </div>
                        </div>

                        <!-- Detail Pemesan -->
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-user text-green-700 mr-2"></i>
                                Detail Pemesan
                            </h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Nama Lengkap:</span>
                                    <span class="font-semibold"><?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">No. Telepon:</span>
                                    <span class="font-semibold"><?php echo htmlspecialchars($pesanan['no_telp']); ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tanggal Pesanan:</span>
                                    <span class="font-semibold"><?php echo date('d F Y H:i', strtotime($pesanan['created_at'] ?? 'now')); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Harga -->
                    <div class="border-t mt-8 pt-6">
                        <div class="flex justify-between items-center text-2xl font-bold text-gray-800">
                            <span>Total Harga:</span>
                            <span class="text-green-700">Rp <?php echo number_format($pesanan['harga'], 0, ',', '.'); ?></span>
                        </div>
                    </div>

                    <!-- Fasilitas Bus -->
                    <?php if (!empty($pesanan['fasilitas'])): ?>
                    <div class="border-t mt-6 pt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-star text-green-700 mr-2"></i>
                            Fasilitas Bus
                        </h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                            <?php 
                            $fasilitas = explode(',', $pesanan['fasilitas']);
                            foreach ($fasilitas as $f): 
                            ?>
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check text-green-600 mr-2"></i>
                                <?php echo htmlspecialchars(trim($f)); ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="unduh_tiket.php?id=<?php echo $pesanan_id; ?>" 
                   class="bg-green-700 hover:bg-green-800 text-white px-8 py-3 rounded-lg font-semibold transition flex items-center justify-center"
                   target="_blank">
                    <i class="fas fa-download mr-2"></i>
                    Unduh Tiket
                </a>
                <a href="../index.php" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold transition flex items-center justify-center">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Beranda
                </a>
            </div>

            <!-- Notice -->
            <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex">
                    <i class="fas fa-info-circle text-blue-500 mr-3 mt-1"></i>
                    <div>
                        <h4 class="font-semibold text-blue-800 mb-1">Informasi Penting</h4>
                        <p class="text-sm text-blue-700">
                            Simpan tiket ini sebagai bukti pemesanan. Tim kami akan menghubungi Anda untuk konfirmasi detail perjalanan dalam 1x24 jam.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
