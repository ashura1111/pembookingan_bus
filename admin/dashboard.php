<?php $activeMenu = 'dashboard'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bus Dashboard</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
    </style>
</head>
<body class="w-full min-h-screen bg-gray-50 flex flex-col">
    <?php include '../templates/navbar.php'; ?>

    <main class="flex-1">
        <div class="w-full px-0 py-0">
            <h1 class="text-3xl font-bold text-center mb-10 text-green-700 pt-10">Dashboard Admin PT SITOERAH</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6 pb-12">
                <!-- Card Armada -->
                <div class="bg-white rounded-2xl shadow-lg p-6 flex items-center gap-5 transition hover:shadow-xl">
                    <div class="card-icon bg-blue-600 text-white rounded-full w-14 h-14 flex items-center justify-center text-2xl shadow">
                        <i class="fas fa-bus"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-700 mb-1">Total Armada</h3>
                        <p class="text-3xl font-bold text-gray-900">6 Bus</p>
                    </div>
                </div>
                <!-- Card Rute -->
                <div class="bg-white rounded-2xl shadow-lg p-6 flex items-center gap-5 transition hover:shadow-xl">
                    <div class="card-icon bg-green-600 text-white rounded-full w-14 h-14 flex items-center justify-center text-2xl shadow">
                        <i class="fas fa-route"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-700 mb-1">Rute Aktif</h3>
                        <p class="text-3xl font-bold text-gray-900">4 Rute</p>
                    </div>
                </div>
                <!-- Card Pendapatan -->
                <div class="bg-white rounded-2xl shadow-lg p-6 flex items-center gap-5 transition hover:shadow-xl">
                    <div class="card-icon bg-red-600 text-white rounded-full w-14 h-14 flex items-center justify-center text-2xl shadow">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-gray-700 mb-1">Pendapatan</h3>
                        <p class="text-3xl font-bold text-gray-900">
                            <?php
                            require_once("../config/koneksi.php");
                            $qPendapatan = mysqli_query($koneksi, "SELECT SUM(harga) as total_pendapatan FROM tbl_pesanan");
                            $rowPendapatan = mysqli_fetch_assoc($qPendapatan);
                            $totalPendapatan = $rowPendapatan['total_pendapatan'] ?? 0;
                            echo 'Rp ' . number_format($totalPendapatan, 0, ',', '.');
                            ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 px-6 pb-12">
                <!-- Card Pemesanan Terakhir -->
                <section class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-history"></i> Pemesanan Terakhir
                    </h2>
                    <div>
                        <div class="flex font-semibold border-b border-gray-200 pb-2 text-gray-700 text-base">
                            <span class="w-1/3">Tipe Bus</span>
                            <span class="w-1/3">Rute</span>
                            <span class="w-1/3">Nama Pemesan</span>
                        </div>
                        <?php
                        // Koneksi ke database
                        require_once("../config/koneksi.php");
                        if (!isset($koneksi) || !$koneksi) {
                            echo '<div class="py-4 text-red-500">Koneksi ke database gagal.</div>';
                        } else {
                            $sql = "SELECT p.nama_lengkap, a.tipe, r.nama_rute
                                    FROM tbl_pesanan p
                                    JOIN tbl_armada a ON p.id_armada = a.id_armada
                                    JOIN tbl_rute r ON p.id_rute = r.id_rute
                                    ORDER BY p.created_at DESC
                                    LIMIT 5";
                            $result = mysqli_query($koneksi, $sql);
                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<div class="flex border-b border-gray-100 py-3 text-gray-700 text-base">';
                                    echo '<span class="w-1/3">' . htmlspecialchars($row['tipe']) . '</span>';
                                    echo '<span class="w-1/3">' . htmlspecialchars($row['nama_rute']) . '</span>';
                                    echo '<span class="w-1/3">' . htmlspecialchars($row['nama_lengkap']) . '</span>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<div class="py-4 text-gray-500">Belum ada pemesanan.</div>';
                            }
                        }
                        ?>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        // Dashboard functionality
        // const scheduleList = [
        //     { bus: 'B-1234AC', route: 'Padang-Bukittinggi', departure: '08:00', arrival: '11:00' },
        //     { bus: 'B-5678DA', route: 'Padang-Pariaman', departure: '10:30', arrival: '16:00' },
        //     { bus: 'B-9101SJ', route: 'Padang-Payakumbuh', departure: '13:45', arrival: '15:30' }
        // };

        // function populateSchedule() {
        //     const container = document.querySelector('.schedule-list');
        //     scheduleList.forEach(schedule => {
        //         container.innerHTML += `
        //             <div class="flex flex-wrap border-b border-gray-100 py-2 text-gray-700">
        //                 <span class="w-1/4 font-semibold">${schedule.bus}</span>
        //                 <span class="w-1/2">${schedule.route}</span>
        //                 <span class="w-1/4">${schedule.departure} - ${schedule.arrival}</span>
        //             </div>
        //         `;
        //     });
        // }
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', () => {
            // populateSchedule(); // Dihapus
        });

        // Toggle mobile menu
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');

        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking on a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        // Set active link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('.nav-links a').forEach(el => {
                    el.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
        
    </script>

<?php include '../templates/footer.php'; ?>
</body>
</html>


