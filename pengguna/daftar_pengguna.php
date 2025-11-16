<?php
$activeMenu = 'pengguna';
include '../templates/navbar.php';

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "pembookingan_bus";
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Notifikasi
$notif = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'tambah_sukses') $notif = '<div class="notif success">Pengguna berhasil ditambahkan.</div>';
    if ($_GET['msg'] == 'edit_sukses') $notif = '<div class="notif success">Pengguna berhasil diubah.</div>';
    if ($_GET['msg'] == 'hapus_sukses') $notif = '<div class="notif success">Pengguna berhasil dihapus.</div>';
    if ($_GET['msg'] == 'gagal') $notif = '<div class="notif error">Terjadi kesalahan.</div>';
}

// Query data pengguna
$sql = "SELECT id_pengguna, nama, username, no_hp, level FROM tbl_pengguna ORDER BY id_pengguna ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna</title>
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f8; margin: 0; }
        html, body {
            height: 100%;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            max-width: 1000px;
            margin: 20px auto;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(44,62,80,0.08);
            padding: 36px 32px 28px 32px;
            flex: 1 0 auto;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 18px;
            font-size: 1.6rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            background:rgb(17, 110, 53);
            color: #fff;
            padding: 9px 22px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 22px;
            font-size: 1rem;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(52,152,219,0.08);
            transition: background 0.2s, box-shadow 0.2s;
            gap: 8px;
        }
        .btn-tambah:hover { background:rgb(17, 118, 29); box-shadow: 0 4px 16px rgba(52,152,219,0.13);}
        .table-responsive {
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(44,62,80,0.04);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            min-width: 700px;
        }
        th, td {
            padding: 13px 16px;
            border-bottom: 1px solid #eaeaea;
            text-align: left;
            font-size: 1rem;
        }
        th {
            background: #f3f6fa;
            color: #34495e;
            font-weight: 600;
        }
        tr:last-child td { border-bottom: none; }
        tbody tr {
            transition: background 0.15s;
        }
        tbody tr:hover {
            background: #f7fbfd;
        }
        .aksi-btn {
            display: flex;
            gap: 8px;
        }
        .btn-edit,
        .btn-hapus {
            min-width: 90px;
            text-align: center;
            justify-content: center;
            height: 36px;
            background: #f1c40f;
            color: #fff;
            padding: 0 0;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.97rem;
            border: none;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }
        .btn-edit {
            background: #f1c40f;
        }
        .btn-edit:hover { background: #d4ac0d; }
        .btn-hapus {
            background: #e74c3c;
        }
        .btn-hapus:hover { background: #c0392b; }
        .notif {
            padding: 12px 18px;
            border-radius: 5px;
            margin-bottom: 22px;
            font-size: 1rem;
            font-weight: 500;
            box-shadow: 0 1px 4px rgba(44,62,80,0.04);
        }
        .notif.success { background: #eafaf1; color: #229954; border-left: 5px solid #229954;}
        .notif.error { background: #fbeaea; color: #c0392b; border-left: 5px solid #c0392b;}
        @media (max-width: 700px) {
            .container { padding: 18px 4vw; }
            table { min-width: 500px; }
            th, td { padding: 10px 8px; font-size: 0.97rem; }
            .btn-tambah { padding: 8px 12px; font-size: 0.97rem; }
        }
        @media (max-width: 480px) {
            .container { padding: 8px 2vw; }
            h2 { font-size: 1.1rem; }
        }
        footer, .footer {
            padding: 10px 0 6px 0 !important;
            font-size: 0.97rem !important;
        }
        /* Jika ada .footer di footer.php, ini akan membuatnya lebih ramping */
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user"></i> Daftar Pengguna</h2>
        <?php echo $notif; ?>
        <a href="tambah_pengguna.php" class="btn-tambah"><i class="fas fa-plus"></i> Tambah Pengguna</a>
        <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Username</th>
                    <th>No HP</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    $no = 1;
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
                        echo "<td>" . htmlspecialchars(ucfirst($row['level'])) . "</td>";
                        echo "<td class='aksi-btn'>";
                        echo "<a href='edit_pengguna.php?id=" . $row['id_pengguna'] . "' class='btn-edit'><i class='fas fa-edit'></i> Edit</a>";
                        echo "<form method='POST' action='hapus_pengguna.php' style='display:inline;' onsubmit=\"return confirm('Yakin ingin menghapus pengguna ini?');\">";
                        echo "<input type='hidden' name='id' value='" . $row['id_pengguna'] . "'>";
                        echo "<button type='submit' class='btn-hapus'><i class='fas fa-trash'></i> Hapus</button>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Tidak ada data pengguna.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
            
        </table>
        </div>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>
</html>

