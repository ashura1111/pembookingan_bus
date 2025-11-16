<?php
require_once("../config/koneksi.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: daftar_armada.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipe = $_POST['tipe'];
    $kapasitas = $_POST['kapasitas'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $fasilitas = isset($_POST['fasilitas']) ? implode(',', $_POST['fasilitas']) : '';

    // Validasi input
    if (empty($tipe) || empty($kapasitas)) {
        echo "<script>alert('Tipe dan kapasitas tidak boleh kosong.');</script>";
    } else {
        if ($gambar) {
            $upload_path = "../img/" . basename($gambar);
            if (move_uploaded_file($tmp, $upload_path)) {
                $sql = "UPDATE tbl_armada SET tipe=?, kapasitas=?, gambar=?, fasilitas=? WHERE id_armada=?";
                $stmt = mysqli_prepare($koneksi, $sql);
                mysqli_stmt_bind_param($stmt, "sissi", $tipe, $kapasitas, $gambar, $fasilitas, $id);
            } else {
                echo "<script>alert('Gagal mengupload gambar.');</script>";
            }
        } else {
            $sql = "UPDATE tbl_armada SET tipe=?, kapasitas=?, fasilitas=? WHERE id_armada=?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sisi", $tipe, $kapasitas, $fasilitas, $id);
        }

        if (isset($stmt) && mysqli_stmt_execute($stmt)) {
            header("Location: daftar_armada.php");
            exit();
        } else {
            echo "<script>alert('Gagal memperbarui data.');</script>";
        }
    }
}

$q = mysqli_query($koneksi, "SELECT * FROM tbl_armada WHERE id_armada=$id");
$data = mysqli_fetch_assoc($q);
$fasilitas_terpilih = isset($data['fasilitas']) ? explode(',', $data['fasilitas']) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Armada</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <?php include '../templates/navbar.php'; ?>
    <div class="max-w-lg mx-auto mt-10 bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6 text-center text-green-700">Edit Armada</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block mb-1">Tipe</label>
                <input type="text" name="tipe" class="w-full border p-2 rounded" value="<?php echo htmlspecialchars($data['tipe']); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Kapasitas</label>
                <input type="number" name="kapasitas" class="w-full border p-2 rounded" value="<?php echo htmlspecialchars($data['kapasitas']); ?>" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Gambar</label>
                <input type="file" name="gambar" class="w-full border p-2 rounded" accept="image/*">
                <?php if ($data['gambar']): ?>
                    <img src="../img/<?php echo htmlspecialchars($data['gambar']); ?>" alt="Gambar Armada" class="mt-2 h-24">
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Fasilitas</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <?php
                    $opsi_fasilitas = [
                        "Full Ac", "android tv", "full audio music", "wireless karaoke",
                        "kursi bisa diatur", "charge hp", "mineral water", "dispenser",
                        "toilet", "smoking area", "Bantal dan selimut"
                    ];
                    foreach ($opsi_fasilitas as $fasilitas_item):
                    ?>
                    <label>
                        <input type="checkbox" name="fasilitas[]" value="<?php echo $fasilitas_item; ?>" class="mr-2"
                            <?php if (in_array($fasilitas_item, $fasilitas_terpilih)) echo 'checked'; ?>>
                        <?php echo $fasilitas_item; ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="submit" class="bg-green-900 text-white px-4 py-2 rounded hover:bg-green-700 w-full">Update</button>
        </form>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
