<?php
session_start();
$activeMenu = 'laporan';
require_once("../config/koneksi.php");

// Ambil data pesanan join rute dan armada
$q = mysqli_query($koneksi, "
    SELECT p.*, r.nama_rute, a.tipe AS tipe_bus
    FROM tbl_pesanan p 
    JOIN tbl_rute r ON p.id_rute = r.id_rute 
    JOIN tbl_armada a ON p.id_armada = a.id_armada
    ORDER BY p.created_at DESC
");

// Ambil total pendapatan
$qPendapatan = mysqli_query($koneksi, "SELECT SUM(harga) as total_pendapatan FROM tbl_pesanan");
$rowPendapatan = mysqli_fetch_assoc($qPendapatan);
$totalPendapatan = $rowPendapatan['total_pendapatan'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pesanan Bus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    .laporan-card {
        max-width: 1100px;
        margin: 40px auto 0;
        background: #fff;
        padding: 50px 50px 50px 50px;
        border-radius: 12px;
        box-shadow: 0 2px 16px rgba(44,62,80,0.10);
        overflow-x: auto;
    }
    .laporan-card h2 {
        margin-bottom: 28px;
        color: #2c3e50;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 1px;
    }
    .laporan-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1rem;
        background: #fafbfc;
    }
    .laporan-table th, .laporan-table td {
        padding: 12px 14px;
        border-bottom: 1px solid rgb(142, 46, 46);
        text-align: left;
    }
    .laporan-table th {
        background: rgb(8, 82, 6);
        color: rgb(255, 255, 255);
        font-weight: 600;
    }
    .laporan-table tr:hover {
        background: #f0f6fb;
    }
    .laporan-table tr:last-child td {
        border-bottom: none;
    }
    .laporan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }
    .btn-cetak {
        display: inline-block;
        margin-bottom: 0;
        margin-left: 12px;
        padding: 8px 18px;
        background: rgb(4, 99, 15);
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.2s;
        text-decoration: none;
    }
    .btn-cetak:hover {
        background: #217dbb;
    }
    .kop-surat {
        display: none;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
    }
    .kop-logo {
        width: 70px;
        height: 70px;
        object-fit: contain;
        margin-bottom: 8px;
    }
    .kop-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #222;
        margin-bottom: 2px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .kop-alamat {
        font-size: 1rem;
        color: #444;
        margin-bottom: 0;
    }
    .kop-garis {
        border: none;
        border-top: 2.5px solid #222;
        margin: 16px 0 18px 0;
        height: 0;
    }
    .ttd-pemilik {
        display: none;
        width: 100%;
        margin-top: 60px;
    }
    .ttd-area {
        float: right;
        text-align: center;
        width: 280px;
        margin-right: 0;
    }
    .ttd-nama {
        margin-top: 80px;
        font-weight: bold;
        text-decoration: underline;
        letter-spacing: 1px;
    }
    .ttd-jabatan {
        margin-top: 0;
        font-size: 1rem;
    }
    .pendapatan-card {
        background: #f4f7fa;
        border-radius: 8px;
        padding: 18px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 18px;
        max-width: 350px;
        box-shadow: 0 1px 6px rgba(44,62,80,0.07);
    }
    .pendapatan-icon {
        background: #e8f5e9;
        color: #218838;
        border-radius: 50%;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }
    .pendapatan-info {
        flex: 1;
    }
    .total-row {
        background: #eafaf1;
        font-weight: bold;
        color: #218838;
    }
    @media print {
        body {
            background: #fff !important;
        }
        nav, .navbar, footer, .footer {
            display: none !important;
            height: 0 !important;
            visibility: hidden !important;
        }
        .btn-cetak, .laporan-header .btn-cetak {
            display: none !important;
        }
        #print-area {
            position: static !important;
            margin: 0 !important;
            box-shadow: none !important;
            padding: 0 !important;
            background: #fff !important;
        }
        .laporan-card {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            overflow: visible !important;
        }
        .laporan-table {
            width: 100% !important;
            font-size: 1rem !important;
            background: #fff !important;
            overflow: visible !important;
            display: table !important;
        }
        .laporan-table th, .laporan-table td {
            padding: 8px 8px !important;
            border: 1px solid #222 !important;
            color: #222 !important;
            background: #fff !important;
        }
        .laporan-table th {
            background: #e0e0e0 !important;
            color: #222 !important;
        }
        .laporan-header {
            margin-bottom: 18px !important;
        }
        .kop-surat {
            display: block !important;
        }
        .ttd-pemilik {
            display: block !important;
        }
        .laporan-header {
            margin-top: 18px !important;
        }
        .pendapatan-card {
            background: #fff !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            color: #222 !important;
        }
        html, body {
            width: 100% !important;
            min-width: 0 !important;
            overflow: visible !important;
        }
    }
    @media (max-width: 700px) {
        .laporan-card { padding: 16px 6px; }
        .laporan-table th, .laporan-table td { padding: 8px 6px; font-size: 0.95rem; }
        .laporan-card h2 { font-size: 1.1rem; }
        .pendapatan-card { padding: 10px 8px; gap: 8px; }
        .pendapatan-icon { width: 36px; height: 36px; font-size: 1.3rem; }
    }
    </style>
</head>
<body style="margin:0;padding:0;min-height:100vh;display:flex;flex-direction:column;">
    <?php
    // Tampilkan navbar sesuai role
    include '../templates/navbar.php';
    ?>
    <main style="flex:1;">
        <div class="laporan-card" id="print-area">
            <!-- Kop Surat: hanya tampil saat print -->
            <div class="kop-surat">
                <img src="../img/logositoerah.png" class="kop-logo" alt="Logo PT Sitoerah">
                <div class="kop-title">PT Sitoerah</div>
                <div class="kop-alamat">Jl. Sutan Alam Bagagarsyah, Pagaruyuang, Kab. Tanah Datar, Sumatera Barat<br>
                Telp: 0822-8000-0752&nbsp; </div>
                <hr class="kop-garis">
            </div>
            <div class="laporan-header">
                <h2 style="margin-bottom:0;">Laporan Pesanan Bus</h2>
                <button class="btn-cetak" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
            <table class="laporan-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tipe Bus</th>
                        <th>Rute</th>
                        <th>Lama Sewa (hari)</th>
                        <th>Tanggal Berangkat</th>
                        <th>Nama Pemesan</th>
                        <th>No Telepon</th>
                        <th>Tanggal Pesanan</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no=1;
                    $total = 0;
                    while($row = mysqli_fetch_assoc($q)):
                        $harga = isset($row['harga']) && $row['harga'] !== null ? $row['harga'] : 0;
                        $total += $harga;
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['tipe_bus']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_rute']); ?></td>
                        <td><?php echo htmlspecialchars($row['lama_sewa']); ?></td>
                        <td><?php echo htmlspecialchars($row['tanggal_berangkat']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['no_telp']); ?></td>
                        <td><?php echo date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php 
                                if ($harga) {
                                    echo 'Rp ' . number_format($harga, 0, ',', '.');
                                } else {
                                    echo '-';
                                }
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($no === 1): ?>
                    <tr>
                        <td colspan="9" align="center">Belum ada pesanan.</td>
                    </tr>
                    <?php endif; ?>
                    <tr class="total-row">
                        <td colspan="8" align="right">Total Pendapatan</td>
                        <td>Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
            <!-- Tanda tangan pemilik: hanya tampil saat print -->
            <div class="ttd-pemilik">
                <div class="ttd-area">
                    Tanah Datar, <?php echo date('d F Y'); ?><br>
                   Pemilik PT SITOERAH,<br><br><br><br>
                    <span class="ttd-nama">________________________</span>
                    <div class="ttd-jabatan">( Pimpinan)</div>
                </div>
                <div style="clear:both;"></div> 
            </div>
        </div>
    </main>
    <?php include '../templates/footer.php'; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</body>
</html>