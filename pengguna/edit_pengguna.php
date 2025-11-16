<?php
$activeMenu = 'pengguna';
include '../templates/navbar.php';

$conn = new mysqli("localhost", "root", "", "pembookingan_bus");
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $no_hp = $_POST['no_hp'];
    $level = $_POST['level'];

    if (!empty($_POST['password'])) {
        $password = $_POST['password'];
        $stmt = $conn->prepare("UPDATE tbl_pengguna SET nama=?, username=?, password=?, no_hp=?, level=? WHERE id_pengguna=?");
        $stmt->bind_param("sssssi", $nama, $username, $password, $no_hp, $level, $id);
    } else {
        $stmt = $conn->prepare("UPDATE tbl_pengguna SET nama=?, username=?, no_hp=?, level=? WHERE id_pengguna=?");
        $stmt->bind_param("ssssi", $nama, $username, $no_hp, $level, $id);
    }

    if ($stmt->execute()) {
        header("Location: daftar_pengguna.php?msg=edit_sukses");
        exit;
    } else {
        header("Location: daftar_pengguna.php?msg=gagal");
        exit;
    }
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = null;
if ($id > 0) {
    $res = $conn->query("SELECT * FROM tbl_pengguna WHERE id_pengguna=$id");
    $data = $res->fetch_assoc();
    if (!$data) {
        header("Location: daftar_pengguna.php?msg=gagal");
        exit;
    }
} else {
    header("Location: daftar_pengguna.php?msg=gagal");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna</title>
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
        input:focus, select:focus { border: 1.5px solid #f1c40f; outline: none; }
        button {
            background:rgb(5, 102, 34);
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
        button:hover { background:rgb(6, 112, 38); }
        a {
            text-decoration: none;
            color: #3498db;
            margin-top: 18px;
            display: inline-block;
            font-size: 0.97rem;
        }
        small { color: #888; }
        @media (max-width: 600px) {
            .container { padding: 14px 3vw; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-edit"></i> Edit Pengguna</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id_pengguna']; ?>">
            <label>Nama Pengguna</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
            <label>Password <small>(Kosongkan jika tidak diubah)</small></label>
            <input type="password" name="password">
            <label>No HP</label>
            <input type="text" name="no_hp" value="<?php echo htmlspecialchars($data['no_hp']); ?>">
            <label>Role</label>
            <select name="level" required>
                <option value="admin" <?php if($data['level']=='admin') echo 'selected'; ?>>Admin</option>
                <option value="pemilik" <?php if($data['level']=='pemilik') echo 'selected'; ?>>Pemilik</option>
            </select>
            <button type="submit"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </form>
        <a href="daftar_pengguna.php"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
