<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Rute</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            display: none;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>

<body class="bg-gray-100">
    <?php include '../templates/navbar.php'; ?>
    <div class="container mx-auto px-4 py-8 flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-lg shadow-lg p-8 max-w-2xl w-full">
            <div class="flex items-center mb-6">
                <i class="fas fa-route text-green-900 mr-3 text-2xl"></i>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Data Rute Baru</h1>
            </div>
            <form id="ruteForm" class="space-y-6" method="POST" enctype="multipart/form-data">
                <!-- Nama Rute -->
                <div>
                    <label for="nama_rute" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Rute <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_rute" name="nama_rute" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                           placeholder="Contoh: Jakarta - Bandung">
                </div>

                <!-- Gambar Rute -->
                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">
                        Gambar Rute <span class="text-xs text-gray-500">(format: jpg, png, maks. 2MB)</span>
                    </label>
                    <div class="flex items-center">
                        <label class="cursor-pointer bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-md border border-gray-300 text-sm font-medium text-gray-700 transition-colors">
                            <i class="fas fa-image mr-2 text-green-900"></i>
                            Pilih Gambar
                            <input type="file" id="gambar" name="gambar" accept="image/*" class="hidden">
                        </label>
                        <span class="ml-3 text-sm text-gray-500" id="file-name">Belum ada gambar dipilih</span>
                    </div>
                    <div class="mt-2">
                        <img id="preview" class="preview-image border border-gray-200 shadow" alt="Preview gambar rute yang dipilih">
                    </div>
                </div>

                <!-- Jarak -->
                <div>
                    <label for="jarak_km" class="block text-sm font-medium text-gray-700 mb-1">
                        Jarak (km) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="jarak_km" name="jarak_km" step="0.01" min="0" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                           placeholder="Contoh: 150.5">
                </div>

                <!-- Waktu Tempuh -->
                <div>
                    <label for="waktu_tempuh" class="block text-sm font-medium text-gray-700 mb-1">
                        Waktu Tempuh <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="waktu_tempuh" name="waktu_tempuh" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                           placeholder="Contoh: 2 jam 30 menit">
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="resetForm()" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-900 rounded-md text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Preview gambar saat dipilih
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            const fileName = document.getElementById('file-name');
            
            if (file) {
                // Validasi ukuran file (maks 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB');
                    this.value = '';
                    return;
                }
                
                // Validasi tipe file
                if (!file.type.match('image.*')) {
                    alert('File yang dipilih bukan gambar!');
                    this.value = '';
                    return;
                }
                
                fileName.textContent = file.name;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                fileName.textContent = 'Belum ada gambar dipilih';
                preview.style.display = 'none';
            }
        });

        // Reset form
        function resetForm() {
            document.getElementById('ruteForm').reset();
            document.getElementById('preview').style.display = 'none';
            document.getElementById('file-name').textContent = 'Belum ada gambar dipilih';
        }
    </script>

    <?php
    require_once("../config/koneksi.php");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama_rute = $_POST['nama_rute'];
        $jarak_km = $_POST['jarak_km'];
        $waktu_tempuh = $_POST['waktu_tempuh'];
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        // Upload gambar jika ada
        if ($gambar) {
            $upload_path = "../img/" . basename($gambar);
            move_uploaded_file($tmp, $upload_path);
        }

        $sql = "INSERT INTO tbl_rute (nama_rute, gambar, jarak_km, waktu_tempuh) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ssis", $nama_rute, $gambar, $jarak_km, $waktu_tempuh);
        mysqli_stmt_execute($stmt);

        // Redirect agar tidak terjadi resubmit saat refresh
        header("Location: daftar_rute.php");
        exit();
    }
    ?>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
</html>
</html>
