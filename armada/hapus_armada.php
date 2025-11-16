<?php
require_once("../config/koneksi.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Hapus gambar jika ada
    $q = mysqli_query($koneksi, "SELECT gambar FROM tbl_armada WHERE id_armada=$id");
    $data = mysqli_fetch_assoc($q);
    if ($data) {
        if ($data['gambar'] && file_exists("../img/" . $data['gambar'])) {
            unlink("../img/" . $data['gambar']);
        }
        mysqli_query($koneksi, "DELETE FROM tbl_armada WHERE id_armada=$id");
    }
}
header("Location: daftar_armada.php");
exit();
