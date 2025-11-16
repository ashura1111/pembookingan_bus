<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $no_hp = $_POST['no_hp'];
    $level = $_POST['level'];

    $conn = new mysqli("localhost", "root", "", "pembookingan_bus");
    if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

    $stmt = $conn->prepare("INSERT INTO tbl_pengguna (nama, username, password, no_hp, level) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $username, $password, $no_hp, $level);

    if ($stmt->execute()) {
        header("Location: daftar_pengguna.php?msg=tambah_sukses");
        exit;
    } else {
        header("Location: daftar_pengguna.php?msg=gagal");
        exit;
    }
}
$activeMenu = 'pengguna';
include '../templates/navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <style>
        
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f8; margin: 0; }
        .container {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(44,62,80,0.08);
            padding: 32px 28px 24px 28px;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 18px;
            font-size: 1.3rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        form { display: flex; flex-direction: column; gap: 15px; }
        label { font-weight: 500; color: #34495e; }
        input, select {
            padding: 9px;
            border-radius: 5px;
            border: 1px solid #d0d7de;
            font-size: 1rem;
            background: #f8fafc;
            transition: border 0.2s;
        }
        input:focus, select:focus { border: 1.5px solidrgb(78, 97, 109); outline: none; }
        button {
            background:rgb(3, 86, 22);
            color: #fff;
            padding: 11px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            gap: 7px;
            justify-content: center;
        }
        button:hover { background:rgb(7, 98, 57); }
        a {
            text-decoration: none;
            color: #3498db;
            margin-top: 18px;
            display: inline-block;
            font-size: 0.97rem;
        }
        @media (max-width: 600px) {
            .container { padding: 14px 3vw; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-plus"></i> Tambah Pengguna</h2>
        <form method="POST">
            <label>Nama Pengguna</label>
            <input type="text" name="nama" required>
            <label>Username</label>
            <input type="text" name="username" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <label>No HP</label>
            <input type="text" name="no_hp">
            <label>Role</label>
            <select name="level" required>
                <option value="admin">Admin</option>
                <option value="pemilik">Pemilik</option>
            </select>
            <button type="submit"><i class="fas fa-save"></i> Simpan</button>
        </form>
        <a href="daftar_pengguna.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
</html>
