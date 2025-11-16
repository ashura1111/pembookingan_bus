<?php
require_once("../config/koneksi.php");

// Ambil data rute berdasarkan id
if (!isset($_GET['id_rute'])) {
    header("Location: daftar_rute.php");
    exit();
}
$id_rute = intval($_GET['id_rute']);
$q = mysqli_query($koneksi, "SELECT * FROM tbl_rute WHERE id_rute=$id_rute");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    header("Location: daftar_rute.php");
    exit();
}

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_rute = $_POST['nama_rute'];
    $jarak_km = $_POST['jarak_km'];
    $waktu_tempuh = $_POST['waktu_tempuh'];
    $gambar_lama = $data['gambar'];
    $gambar = $gambar_lama;

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        $upload_path = "../img/" . basename($gambar);
        move_uploaded_file($tmp, $upload_path);
    }

    $sql = "UPDATE tbl_rute SET nama_rute=?, gambar=?, jarak_km=?, waktu_tempuh=? WHERE id_rute=?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ssisi", $nama_rute, $gambar, $jarak_km, $waktu_tempuh, $id_rute);
    mysqli_stmt_execute($stmt);

    header("Location: daftar_rute.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Rute</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            display: block;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <?php include '../templates/navbar.php'; ?>
    <div class="flex-1 flex items-center justify-center py-8">
        <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-2xl">
            <div class="flex items-center mb-6">
                <i class="fas fa-edit text-yellow-600 mr-3 text-2xl"></i>
                <h1 class="text-2xl font-bold text-gray-800">Edit Data Rute</h1>
            </div>
            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Rute <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_rute" value="<?php echo htmlspecialchars($data['nama_rute']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" placeholder="Contoh: Jakarta - Bandung">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Rute <span class="text-xs text-gray-500">(kosongkan jika tidak ingin mengubah)</span></label>
                    <div class="flex items-center">
                        <label class="cursor-pointer bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-md border border-gray-300 text-sm font-medium text-gray-700 transition-colors">
                            <i class="fas fa-image mr-2 text-green-900"></i>
                            Pilih Gambar
                            <input type="file" name="gambar" id="gambar" accept="image/*" class="hidden">
                        </label>
                        <span class="ml-3 text-sm text-gray-500" id="file-name">Belum ada gambar dipilih</span>
                    </div>
                    <div class="mt-2 flex items-center space-x-4">
                        <?php if ($data['gambar']): ?>
                            <img id="preview" src="../img/<?php echo htmlspecialchars($data['gambar']); ?>" alt="Gambar Rute" class="preview-image border border-gray-200 shadow">
                        <?php else: ?>
                            <img id="preview" class="preview-image border border-gray-200 shadow" style="display:none;">
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jarak (km) <span class="text-red-500">*</span></label>
                    <input type="number" name="jarak_km" value="<?php echo htmlspecialchars($data['jarak_km']); ?>" step="0.01" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" placeholder="Contoh: 150.5">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Tempuh <span class="text-red-500">*</span></label>
                    <input type="text" name="waktu_tempuh" value="<?php echo htmlspecialchars($data['waktu_tempuh']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500" placeholder="Contoh: 2 jam 30 menit">
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <a href="daftar_rute.php" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-green-900 rounded-md text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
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
    </script>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
        });
    </script>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
