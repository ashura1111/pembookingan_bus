<?php
session_start();
require_once("../config/koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username === '' || $password === '') {
        header("Location: ../halaman_login.php?error=Username dan password wajib diisi");
        exit();
    }

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM tbl_pengguna WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['id_pengguna'] = $row['id_pengguna'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['level'] = $row['level'];
        if ($row['level'] === 'pemilik') {
            header("Location: ../pemilik/dashboard_pemilik.php");
        } else {
            header("Location: ../admin/dashboard.php");
        }
        exit();
    } else {
        header("Location: ../halaman_login.php?error=Username atau password salah");
        exit();
    }
} else {
    header("Location: ../halaman_login.php");
    exit();
}
