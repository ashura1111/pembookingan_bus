<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - PT SITOERAH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .header-with-bg {
            background: url('img/rumahgadangg.jpg') center/cover no-repeat;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.45);
        }
        .header-content {
            position: relative;
            z-index: 2;
        }
        /* Hapus nav-container background dan border radius agar header menyatu */
        .nav-container {
            /* background-color: rgba(255, 255, 255, 0.97); */
            /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); */
            /* border-bottom-left-radius: 1rem; */
            /* border-bottom-right-radius: 1rem; */
        }
        .about-card {
            background: linear-gradient(135deg, #f8fafc 70%, #e0f2fe 100%);
        }
    </style>
</head>
<body class="font-sans bg-gray-50">
    <!-- Header dengan background gambar -->
    <header class="header-with-bg">
        <div class="header-overlay"></div>
        <div class="nav-container">
            <nav class="container mx-auto px-6 py-4 header-content">
                <div class="flex justify-between items-center">
                    <div class="text-2xl font-bold flex items-center space-x-4">
                        <img src="img/logositoerah.png" alt="Logo Sitoerah" class="h-20 w-auto object-contain">
                        <span>
                            <span class="text-green-900">PT</span> <span class="text-white">SITOERAH</span>
                        </span>
                    </div>
                    <div class="hidden md:flex space-x-8">
                        <a href="index.php" class="text-gray-100 hover:text-green-300 font-medium transition">Beranda</a>
                        <a href="tentang_kami.php" class="text-green-200 font-semibold border-b-2 border-green-200">Tentang Kami</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="halaman_login.php" class="text-gray-100 hover:text-green-300 transition" title="Login">
                            <i class="fas fa-user-circle text-2xl"></i>
                        </a>
                        <button class="md:hidden text-gray-100">
                            <i class="fas fa-bars text-2xl"></i>
                        </button>
                    </div>
                </div>
            </nav>
        </div>
        <div class="container mx-auto px-6 py-16 text-center header-content flex-grow flex items-center justify-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4 text-white drop-shadow-lg">PT SITOERAH</h1>
                <p class="text-lg md:text-xl text-white mb-6 max-w-2xl mx-auto drop-shadow">Perjalanan Nyaman dengan Armada Terbaik</p>
                <a href="index.php" class="inline-block bg-green-700 hover:bg-green-800 text-white font-semibold px-6 py-2 rounded-lg shadow transition">Kembali ke Beranda</a>
            </div>
        </div>
    </header>
    <main>
        <div class="container mx-auto px-6 py-16">
            <h2 class="text-3xl font-bold text-center mb-8 text-green-900">Tentang Kami</h2>
            <div class="max-w-2xl mx-auto about-card rounded-xl shadow-lg p-8 text-gray-800">
                <p class="text-justify text-lg leading-relaxed mb-6">
                    PT Sitoerah adalah perusahaan bus pariwisata yang berkomitmen memberikan layanan transportasi wisata yang aman, nyaman, dan terpercaya. Dengan armada bus yang terawat dan fasilitas lengkap, kami siap mengantar perjalanan wisata Anda ke berbagai destinasi dengan pengalaman yang menyenangkan. Didukung oleh tim profesional dan sopir berpengalaman, PT Sitoerah hadir sebagai solusi terbaik untuk kebutuhan perjalanan wisata Anda, baik untuk perorangan, rombongan, sekolah, instansi, maupun perusahaan.
                </p>
                <div class="flex flex-col md:flex-row gap-6 mt-6">
                    <div class="flex-1 flex flex-col items-center">
                        <i class="fas fa-bus text-green-700 text-3xl mb-2"></i>
                        <span class="font-semibold text-green-800">Armada Terawat</span>
                        <span class="text-gray-600 text-sm text-center">Bus selalu dalam kondisi prima dan bersih.</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center">
                        <i class="fas fa-user-tie text-green-700 text-3xl mb-2"></i>
                        <span class="font-semibold text-green-800">Sopir Berpengalaman</span>
                        <span class="text-gray-600 text-sm text-center">Didukung sopir profesional & ramah.</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center">
                        <i class="fas fa-star text-yellow-500 text-3xl mb-2"></i>
                        <span class="font-semibold text-green-800">Layanan Terpercaya</span>
                        <span class="text-gray-600 text-sm text-center">Dipercaya banyak pelanggan & instansi.</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'templates/footer.php'; ?>
</body>
</html>