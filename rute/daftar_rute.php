<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rute Transportasi Sumatera Barat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"><!-- Tambahkan ini jika belum ada -->
    <style>
        .route-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .map-container {
            height: 400px;
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../templates/navbar.php'; ?>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">

        <!-- Routes Section -->
        <section class="mb-12">
            <h2 class="text-3xl font-semibold mb-6 text-gray-800 border-b pb-2">Daftar Rute Tersedia</h2>
            <a href="tambah_rute.php" class="bg-green-900 text-white px-2 py-2 rounded hover:bg-green-700 ">
                <i class="fas fa-plus"></i> Tambah Rute
            </a>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                require_once("../config/koneksi.php");
                $q = mysqli_query($koneksi, "SELECT * FROM tbl_rute ORDER BY id_rute DESC");
                while ($row = mysqli_fetch_assoc($q)):
                ?>
                <div class="route-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 flex flex-col h-full relative">
                    <div class="h-48 overflow-hidden">
                        <img src="../img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['nama_rute']); ?>" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($row['nama_rute']); ?></h3>
                        <div class="flex justify-between text-sm text-gray-500 mb-1">
                            <span>Jarak: <?php echo htmlspecialchars($row['jarak_km']); ?> km</span>
                            <span>Waktu: <?php echo htmlspecialchars($row['waktu_tempuh']); ?></span>
                        </div>
                        <div class="flex space-x-2 mt-auto pt-2">
                            <a href="edit_rute.php?id_rute=<?php echo $row['id_rute']; ?>"
                               class="flex items-center px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-xs font-semibold shadow transition"
                               onclick="event.stopPropagation();">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <a href="hapus_rute.php?id_rute=<?php echo $row['id_rute']; ?>"
                               class="flex items-center px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs font-semibold shadow transition"
                               onclick="event.stopPropagation(); return confirm('Yakin ingin menghapus rute ini?');">
                                <i class="fas fa-trash mr-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

    </main>

    <script>
        // Menambahkan interaktivitas sederhana
        document.addEventListener('DOMContentLoaded', function() {
            const routeCards = document.querySelectorAll('.route-card');
            
            routeCards.forEach(card => {
                card.addEventListener('click', function() {
                    const routeName = this.querySelector('h3').textContent;
                    alert(`Anda memilih rute ${routeName}. Silakan hubungi kami untuk informasi lebih lanjut.`);
                });
            });
        });
    </script>
</body>

</body>
<?php include '../templates/footer.php'; ?>
</html>
