<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT SITOERAH - Booking Bus Pariwisata Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background:
                linear-gradient(120deg,rgba(0,0,0,0.55) 0%,rgba(0,0,0,0.35) 100%),
                url('img/rumahgadangg.jpg') center center/cover no-repeat;
        }
        .bus-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.0);
        }
        .datepicker-cell.selected {
            background-color: #1e3a8a;
            color: white;
        }
    </style>
</head>
<body class="font-sans">
    <header class="gradient-bg text-white">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold flex items-center space-x-4">
                    <img src="img/logositoerah.png" alt="Logo Sitoerah" class="h-36 w-auto object-contain">
                    <span>
                        <span class="text-green-900">PT</span> SITOERAH
                    </span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#" class="hover:text-green-700">Beranda</a>
                    <a href="tentang_kami.php" class="hover:text-green-700">Tentang Kami</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="halaman_login.php" class="text-white hover:text-green-700 transition" title="Login">
                        <i class="fas fa-user-circle text-2xl"></i>
                    </a>
                    <button class="md:hidden">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </nav>

        <div class="container mx-auto px-6 py-16 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Perjalanan Nyaman dengan Bus Pariwisata Premium</h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Temukan pengalaman berkeliling yang tak terlupakan dengan armada terbaik dan pelayanan prima dari PT SITOERAH.</p>
            <button id="btnPesanSekarang" class="bg-green-900 hover:bg-green-700 text-white py-3 px-6 rounded-lg font-medium transition duration-300 mb-8">
                Pesan Sekarang
            </button>
            <?php
            // Pastikan file koneksi ada di lokasi yang benar
            require_once(__DIR__ . '/config/koneksi.php');

            // Ambil tipe bus dan id_armada
            $tipeBusList = [];
            $idArmadaByTipe = [];
            $qbus = mysqli_query($koneksi, "SELECT id_armada, tipe FROM tbl_armada ORDER BY tipe ASC");
            while ($b = mysqli_fetch_assoc($qbus)) {
                $tipeBusList[] = $b['tipe'];
                $idArmadaByTipe[$b['tipe']] = $b['id_armada'];
            }

            // Ambil rute dan siapkan untuk mapping JavaScript
            $ruteList = [];
            $ruteIdToNamaMapping = [];
            $qrute = mysqli_query($koneksi, "SELECT id_rute, nama_rute FROM tbl_rute ORDER BY nama_rute ASC");
            while ($r = mysqli_fetch_assoc($qrute)) {
                $ruteList[] = $r;
                $ruteIdToNamaMapping[(int)$r['id_rute']] = $r['nama_rute'];
            }
            ?>
            <div id="modalPesanan" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
                <div class="bg-gray rounded-xl shadow-2xl w-full max-w-md p-8 relative border border-gray-300" style="background-color:rgb(87, 160, 45);">
                    <button type="button" id="closeModalPesananBtn" class="absolute top-3 right-3 text-gray-900 hover:text-red-500 text-2xl">&times;</button>
                    <h2 class="text-2xl font-bold mb-6 text-green-800 flex items-center gap-2">
                        <i class="fas fa-ticket-alt"></i> Form Pesanan Bus
                    </h2>
                    <form id="formPesanan" method="post" action="pesanan/proses_pesanan.php" class="space-y-5">
                        <div>
                            <label for="tipe_bus" class="block text-base font-semibold text-black-700 mb-2">Tipe Bus <span class="text-red-500">*</span></label>
                            <select id="tipe_bus" name="tipe_bus" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-700 focus:border-green-700 bg-gray-50 text-gray-900">
                                <option value="">-- Pilih Tipe Bus --</option>
                                <?php foreach ($tipeBusList as $tipe): ?>
                                    <option value="<?php echo htmlspecialchars($tipe); ?>"><?php echo htmlspecialchars($tipe); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <!-- Hidden id_armada field -->
                            <input type="hidden" id="id_armada" name="id_armada" value="">
                        </div>
                        <div>
                            <label for="rute" class="block text-base font-semibold text-black-700 mb-2">Rute <span class="text-red-500">*</span></label>
                            <select id="rute" name="rute" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-500 focus:border-green-500 bg-gray-50 text-gray-900">
                                <option value="">-- Pilih Rute --</option>
                                <?php foreach ($ruteList as $r): ?>
                                    <option value="<?php echo $r['id_rute']; ?>"><?php echo htmlspecialchars($r['nama_rute']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="harga" class="block text-base font-semibold text-gray-700 mb-2">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-500 focus:border-green-500 bg-gray-50 text-gray-900" placeholder="Harga rute/bus" readonly>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <label for="lama_sewa" class="block text-base font-semibold text-gray-700 mb-2">Lama Sewa (hari) <span class="text-red-500">*</span></label>
                                <input type="number" min="1" id="lama_sewa" name="lama_sewa" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-500 focus:border-green-500 bg-gray-50 text-gray-900" placeholder="Contoh: 2">
                            </div>
                            <div class="flex-1">
                                <label for="tanggal_berangkat" class="block text-base font-semibold text-gray-700 mb-2">Tanggal Keberangkatan <span class="text-red-500">*</span></label>
                                <input type="date" id="tanggal_berangkat" name="tanggal_berangkat" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-500 focus:border-green-500 bg-gray-50 text-gray-900">
                            </div>
                        </div>
                        <div>
                            <label for="nama_lengkap" class="block text-base font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-500 focus:border-green-500 bg-gray-50 text-gray-900" placeholder="Nama Pemesan">
                        </div>
                        <div>
                            <label for="no_telp" class="block text-base font-semibold text-gray-700 mb-2">No Telepon <span class="text-red-500">*</span></label>
                            <input type="tel" id="no_telp" name="no_telp" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-green-500 focus:border-green-500 bg-gray-50 text-gray-900" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" id="cancelModalPesananBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-green-900 text-white rounded-lg text-base font-semibold hover:bg-green-700">Kirim Pesanan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12">Mengapa Memilih PT SITOERAH?</h2>
            <div class="grid md:grid-cols-2 gap-8 justify-center">
                <div class="bg-white p-8 rounded-xl shadow-md text-center">
                    <div class="text-green-900 text-4xl mb-4">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Armada Terawat</h3>
                    <p class="text-gray-600">Bus-bus kami selalu dalam kondisi prima dengan perawatan rutin untuk keamanan dan kenyamanan Anda.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-md text-center">
                    <div class="text-green-900 text-4xl mb-4">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Supir Berpengalaman</h3>
                    <p class="text-gray-900">Didukung oleh supir profesional yang telah berpengalaman melayani ribuan perjalanan.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12">Armada Kami</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $q = mysqli_query($koneksi, "SELECT * FROM tbl_armada ORDER BY kapasitas DESC");
                while ($row = mysqli_fetch_assoc($q)):
                    $fasilitas = !empty($row['fasilitas']) ? explode(',', $row['fasilitas']) : [];
                ?>
                <div class="armada-card bg-white rounded-xl shadow-md overflow-hidden flex flex-col">
                    <img src="img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['tipe']); ?>" class="w-full h-70 object-cover">
                    <div class="p-6 flex-1 flex flex-col">
                        <h2 class="text-xl font-semibold mb-2 text-gray-800 flex items-center gap-2">
                            <i class="fas fa-bus text-green-800"></i> <?php echo htmlspecialchars($row['tipe']); ?>
                        </h2>
                        <p class="text-gray-600 mb-2">Tipe: <?php echo htmlspecialchars($row['tipe']); ?></p>
                        <p class="text-gray-600 mb-2">Kapasitas: <?php echo htmlspecialchars($row['kapasitas']); ?> seat</p>
                        <?php if ($fasilitas): ?>
                        <div class="mb-4">
                            <span class="font-semibold text-gray-700 text-sm">Fasilitas:</span>
                            <ul class="text-sm text-gray-500 mt-1 list-disc list-inside space-y-1">
                                <?php foreach (array_slice($fasilitas, 0, 3) as $f): ?>
                                    <li><?php echo htmlspecialchars(trim($f)); ?></li>
                                <?php endforeach; ?>
                                <?php if (count($fasilitas) > 3): ?>
                                    <li class="italic text-gray-400">dan lainnya...</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        <button
                            class="lihat-detail-btn mt-2 bg-green-900 hover:bg-green-700 text-white px-3 py-1 rounded text-sm flex items-center gap-1"
                            data-tipe="<?php echo htmlspecialchars($row['tipe']); ?>"
                            data-kapasitas="<?php echo htmlspecialchars($row['kapasitas']); ?>"
                            data-gambar="img/<?php echo htmlspecialchars($row['gambar']); ?>"
                            data-fasilitas="<?php echo htmlspecialchars($row['fasilitas']); ?>"
                        >
                            <i class="fas fa-eye"></i> Lihat Detail
                        </button>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-lg p-6 max-w-lg mx-auto text-gray-800 relative">
            <button id="closeDetailModal" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
            <img id="modalGambar" src="" alt="Gambar Armada" class="w-full h-56 object-cover rounded mb-4">
            <h2 id="modalTitle" class="text-2xl font-bold mb-2">Detail Bus</h2>
            <p id="modalKapasitas" class="text-gray-600 mb-2"></p>
            <div id="modalFasilitas" class="mb-2"></div>
        </div>
    </div>

   

    <?php include 'templates/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Modal Pesanan Logika ---
        const btnPesanSekarang = document.getElementById('btnPesanSekarang');
        const modalPesanan = document.getElementById('modalPesanan');
        const closeModalPesananBtn = document.getElementById('closeModalPesananBtn');
        const cancelModalPesananBtn = document.getElementById('cancelModalPesananBtn');

        function closeModalPesanan() {
            modalPesanan.classList.add('hidden');
        }

        btnPesanSekarang.addEventListener('click', function() {
            modalPesanan.classList.remove('hidden');
            updateHarga(); // Panggil updateHarga saat modal dibuka
        });

        closeModalPesananBtn.addEventListener('click', closeModalPesanan);
        cancelModalPesananBtn.addEventListener('click', closeModalPesanan);

        modalPesanan.addEventListener('click', function(e) {
            if (e.target === modalPesanan) {
                closeModalPesanan();
            }
        });

        // --- Detail Armada Modal Logika ---
        const detailButtons = document.querySelectorAll('.lihat-detail-btn');
        const detailModal = document.getElementById('detailModal');
        const closeDetailModal = document.getElementById('closeDetailModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalKapasitas = document.getElementById('modalKapasitas');
        const modalFasilitas = document.getElementById('modalFasilitas');
        const modalGambar = document.getElementById('modalGambar');

        detailButtons.forEach(button => {
            button.addEventListener('click', function() {
                const tipe = button.getAttribute('data-tipe');
                const kapasitas = button.getAttribute('data-kapasitas');
                const gambar = button.getAttribute('data-gambar');
                const fasilitas = button.getAttribute('data-fasilitas');

                modalTitle.textContent = tipe;
                modalKapasitas.textContent = 'Kapasitas: ' + kapasitas + ' seat';
                modalGambar.src = gambar;

                // Tampilkan semua fasilitas di modal detail
                if (fasilitas && fasilitas.trim() !== '') {
                    const fasilitasArr = fasilitas.split(',');
                    modalFasilitas.innerHTML = '<span class="font-semibold text-gray-700 text-sm">Fasilitas:</span><ul class="text-sm text-gray-500 mt-1 list-disc list-inside space-y-1">' +
                        fasilitasArr.map(f => '<li>' + f.trim() + '</li>').join('') +
                        '</ul>';
                } else {
                    modalFasilitas.innerHTML = '';
                }
                detailModal.classList.remove('hidden');
            });
        });

        closeDetailModal.addEventListener('click', function() {
            detailModal.classList.add('hidden');
        });

        detailModal.addEventListener('click', function(e) {
            if (e.target === detailModal) {
                detailModal.classList.add('hidden');
            }
        });

        // --- Logika Harga Otomatis & id_armada ---
        const tipeBusSelect = document.getElementById('tipe_bus');
        const ruteSelect = document.getElementById('rute');
        const hargaInput = document.getElementById('harga');
        const idArmadaInput = document.getElementById('id_armada');

        // Data harga berdasarkan tipe bus dan rute (mapping sesuai permintaan)
        const hargaBusRute = {
            "Big Bus 44 Seat": {
                "Bukittinggi-Payakumbuh": 1700000,
                "Padang-Bukittinggi": 3300000,
                "Padang-Pariaman": 1700000,
                "Padang-Payakumbuh": 3500000,
                "Batusangkar-Padang": 3300000
            },
            "Medium Long Bus 39 Seat": {
                "Bukittinggi-Payakumbuh": 1500000,
                "Padang-Bukittinggi": 3000000,
                "Padang-Pariaman": 1300000,
                "Padang-Payakumbuh": 3200000,
                "Batusangkar-Padang": 3000000
            },
            "Medium Bus 33 Seat": {
                "Bukittinggi-Payakumbuh": 1300000,
                "Padang-Bukittinggi": 2700000,
                "Padang-Pariaman": 1200000,
                "Padang-Payakumbuh": 3000000,
                "Batusangkar-Padang": 2800000
            },
            "Medium Bus 31 Seat": {
                "Bukittinggi-Payakumbuh": 1200000,
                "Padang-Bukittinggi": 2400000,
                "Padang-Pariaman": 1100000,
                "Padang-Payakumbuh": 2800000,
                "Batusangkar-Padang": 2400000
            },
            "Medium Bus 29 Seat": {
                "Bukittinggi-Payakumbuh": 1100000,
                "Padang-Bukittinggi": 2300000,
                "Padang-Pariaman": 1000000,
                "Padang-Payakumbuh": 2500000,
                "Batusangkar-Padang": 2300000
            },
            "Mini Bus 14 Seat": {
                "Bukittinggi-Payakumbuh": 1000000,
                "Padang-Bukittinggi": 2100000,
                "Padang-Pariaman": 1100000,
                "Padang-Payakumbuh": 2350000,
                "Batusangkar-Padang": 2150000
            }
        };

        // Mapping id rute ke nama rute
        const ruteIdToNama = <?php
            $qruteNama = mysqli_query($koneksi, "SELECT id_rute, nama_rute FROM tbl_rute");
            $ruteMapping = [];
            while ($r = mysqli_fetch_assoc($qruteNama)) {
                $ruteMapping[(int)$r['id_rute']] = $r['nama_rute'];
            }
            echo json_encode($ruteMapping);
        ?>;

        // Mapping tipe bus ke id_armada
        const tipeBusToIdArmada = <?php echo json_encode($idArmadaByTipe); ?>;

        function updateHarga() {
            const tipeBus = tipeBusSelect.value;
            const ruteId = ruteSelect.value;
            const namaRute = ruteIdToNama[ruteId];

            // Set id_armada hidden field
            if (tipeBusToIdArmada[tipeBus]) {
                idArmadaInput.value = tipeBusToIdArmada[tipeBus];
            } else {
                idArmadaInput.value = '';
            }

            if (tipeBus && namaRute && hargaBusRute[tipeBus] && hargaBusRute[tipeBus][namaRute]) {
                hargaInput.value = hargaBusRute[tipeBus][namaRute];
            } else {
                hargaInput.value = "";
            }
        }

        if (tipeBusSelect) {
            tipeBusSelect.addEventListener('change', updateHarga);
        }
        if (ruteSelect) {
            ruteSelect.addEventListener('change', updateHarga);
        }

        // Hapus kode yang mencoba mengakses elemen dengan ID 'tipeBus', 'jumlahPenumpang', dll.
        // karena ID tersebut tidak ada di HTML form pesanan Anda.
    });
    </script>
</body>
</html>