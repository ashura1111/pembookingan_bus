<?php
require_once("../config/koneksi.php");

if (!isset($_GET['id_rute'])) {
    header("Location: daftar_rute.php");
    exit();
}
$id_rute = intval($_GET['id_rute']);

// Hapus gambar jika ada
$q = mysqli_query($koneksi, "SELECT gambar FROM tbl_rute WHERE id_rute=$id_rute");
$data = mysqli_fetch_assoc($q);
if ($data && !empty($data['gambar'])) {
    $gambar_path = "../img/" . $data['gambar'];
    if (file_exists($gambar_path)) {
        unlink($gambar_path);
    }
}

// Hapus data rute
mysqli_query($koneksi, "DELETE FROM tbl_rute WHERE id_rute=$id_rute");

header("Location: daftar_rute.php");
exit();
