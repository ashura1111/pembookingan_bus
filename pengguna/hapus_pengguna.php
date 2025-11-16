<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $conn = new mysqli("localhost", "root", "", "pembookingan_bus");
    if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

    $stmt = $conn->prepare("DELETE FROM tbl_pengguna WHERE id_pengguna=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: daftar_pengguna.php?msg=hapus_sukses");
        exit;
    } else {
        header("Location: daftar_pengguna.php?msg=gagal");
        exit;
    }
} else {
    header("Location: daftar_pengguna.php?msg=gagal");
    exit;
}
