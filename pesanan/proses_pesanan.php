<?php
require_once("../config/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil id_armada dari POST
    $id_armada = isset($_POST['id_armada']) ? intval($_POST['id_armada']) : 0;
    $id_rute = isset($_POST['rute']) ? intval($_POST['rute']) : 0;
    $lama_sewa = isset($_POST['lama_sewa']) ? intval($_POST['lama_sewa']) : 0;
    $tanggal_berangkat = isset($_POST['tanggal_berangkat']) ? $_POST['tanggal_berangkat'] : '';
    $nama_lengkap = isset($_POST['nama_lengkap']) ? $_POST['nama_lengkap'] : '';
    $no_telp = isset($_POST['no_telp']) ? $_POST['no_telp'] : '';
    $harga = isset($_POST['harga']) ? floatval($_POST['harga']) : null;

    // Validasi minimal field penting
    if ($id_armada === 0 || $id_rute === 0 || $lama_sewa === 0 || empty($tanggal_berangkat) || empty($nama_lengkap) || empty($no_telp)) {
        die("Error: Data pesanan tidak lengkap.");
    }

    $sql = "INSERT INTO tbl_pesanan (id_armada, id_rute, lama_sewa, tanggal_berangkat, nama_lengkap, no_telp, harga) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "iiisssd", $id_armada, $id_rute, $lama_sewa, $tanggal_berangkat, $nama_lengkap, $no_telp, $harga);
    
    if (mysqli_stmt_execute($stmt)) {
        $pesanan_id = mysqli_insert_id($koneksi);
        header("Location: konfirmasi_pesanan.php?id=" . $pesanan_id);
        exit();
    } else {
        die("Error: Gagal menyimpan pesanan.");
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-8 text-center relative">
                <h2 class="text-2xl font-bold mb-4 text-green-700">Pesanan Berhasil!</h2>
                <p class="mb-6 text-gray-700">Pesanan anda telah berhasil disimpan.<br>Terima kasih telah menggunakan layanan kami.</p>
                <a href="../index.php" class="inline-block px-6 py-2 bg-green-700 text-white rounded-lg font-semibold hover:bg-green-800 transition">Kembali ke Beranda</a>
            </div>
        </div>
    </body>
    </html>
<?php
exit();

