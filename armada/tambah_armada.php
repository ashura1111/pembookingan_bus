<?php
require_once("../config/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipe = $_POST['tipe'];
    $kapasitas = $_POST['kapasitas'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $fasilitas = isset($_POST['fasilitas']) ? implode(',', $_POST['fasilitas']) : '';

    if ($gambar) {
        $upload_path = "../img/" . $gambar;
        move_uploaded_file($tmp, $upload_path);
    }

    $sql = "INSERT INTO tbl_armada (tipe, kapasitas, gambar, fasilitas) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "siss", $tipe, $kapasitas, $gambar, $fasilitas);
    mysqli_stmt_execute($stmt);

    header("Location: daftar_armada.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Armada</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include '../templates/navbar.php'; ?>
    <div class="max-w-lg mx-auto mt-10 bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6 text-center text-green-900">Tambah Armada Baru</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block mb-1">Tipe</label>
                <input type="text" name="tipe" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Kapasitas</label>
                <input type="number" name="kapasitas" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Gambar</label>
                <input type="file" name="gambar" class="w-full border p-2 rounded" accept="image/*" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Fasilitas</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <label><input type="checkbox" name="fasilitas[]" value="Full Ac" class="mr-2"> Full Ac</label>
                    <label><input type="checkbox" name="fasilitas[]" value="android tv" class="mr-2"> android tv</label>
                    <label><input type="checkbox" name="fasilitas[]" value="full audio music" class="mr-2"> full audio music</label>
                    <label><input type="checkbox" name="fasilitas[]" value="wireless karaoke" class="mr-2"> wireless karaoke</label>
                    <label><input type="checkbox" name="fasilitas[]" value="kursi bisa diatur" class="mr-2"> kursi bisa diatur</label>
                    <label><input type="checkbox" name="fasilitas[]" value="charge hp" class="mr-2"> charge hp</label>
                    <label><input type="checkbox" name="fasilitas[]" value="mineral water" class="mr-2"> mineral water</label>
                    <label><input type="checkbox" name="fasilitas[]" value="dispenser" class="mr-2"> dispenser</label>
                    <label><input type="checkbox" name="fasilitas[]" value="toilet" class="mr-2"> toilet</label>
                    <label><input type="checkbox" name="fasilitas[]" value="smoking area" class="mr-2"> smoking area</label>
                    <label><input type="checkbox" name="fasilitas[]" value="Bantal dan selimut" class="mr-2"> Bantal dan selimut</label>
                </div>
            </div>
            <button type="submit" class="bg-green-900 text-white px-4 py-2 rounded hover:bg-green-700 w-full">Simpan</button>
        </form>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
</html>
