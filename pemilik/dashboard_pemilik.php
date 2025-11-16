<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'pemilik') {
    header('Location: ../login.php');
    exit;
}
include '../templates/navbar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pemilik</title>
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background: #f4f6f8; 
            margin: 0; 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            max-width: 100vw;
            width: 100vw;
            margin: 0;
            background: #fff;
            border-radius: 0;
            box-shadow: 0 4px 24px rgba(44,62,80,0.08);
            padding: 50px 0;
            flex: 1 0 auto;
        }
        h2 {
            margin-top: 0;
            font-size: 1.7rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .welcome {
            font-size: 1.2rem;
            color: #34495e;
            margin-top: 18px;
        }
        @media (max-width: 700px) {
            .container { padding: 18px 0; }
            h2 { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-tie"></i> Dashboard Pemilik</h2>
        <div class="welcome">
            Selamat datang, <b><?php echo htmlspecialchars($_SESSION['nama'] ?? 'Pemilik'); ?></b>!<br>
            Anda login sebagai <b>Pemilik</b>.<br>
            <!-- Tambahkan konten dashboard pemilik di sini, misal statistik, info armada, dsb -->
        </div>
    </div>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
