<?php
require_once("../config/koneksi.php");

$pesanan_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($pesanan_id === 0) {
    header("Location: ../index.php");
    exit();
}

// Ambil data pesanan
$sql = "SELECT p.*, a.tipe, a.kapasitas, a.fasilitas, r.nama_rute 
        FROM tbl_pesanan p 
        JOIN tbl_armada a ON p.id_armada = a.id_armada 
        JOIN tbl_rute r ON p.id_rute = r.id_rute 
        WHERE p.id_pesanan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $pesanan_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pesanan = mysqli_fetch_assoc($result);

if (!$pesanan) {
    header("Location: ../index.php");
    exit();
}

// Generate nomor tiket
$nomor_tiket = "ST" . str_pad($pesanan['id_pesanan'], 6, "0", STR_PAD_LEFT);

// Set headers untuk HTML yang akan didownload sebagai tiket
$filename = 'Tiket_Sewa_Bus_' . $nomor_tiket . '_' . date('Ymd') . '.html';
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Sewa Bus - <?php echo $nomor_tiket; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: #f8f9fa;
            padding: 15px;
            color: #1f2937;
            line-height: 1.4;
        }
        
        .ticket-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 2px solid #14532d;
        }
        
        .ticket-header {
            background: linear-gradient(135deg, #14532d 0%, #16a34a 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .company-logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        
        .company-subtitle {
            font-size: 14px;
            margin-bottom: 12px;
            opacity: 0.9;
        }
        
        .ticket-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .ticket-number {
            font-size: 12px;
            font-weight: bold;
            background: rgba(255,255,255,0.25);
            padding: 4px 12px;
            border-radius: 15px;
            display: inline-block;
        }
        
        .ticket-body {
            padding: 20px;
        }
        
        .section {
            margin-bottom: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            border-left: 3px solid #14532d;
        }
        
        .section-title {
            color: #14532d;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .section-title .icon {
            width: 24px;
            height: 24px;
            background: #14532d;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }
        
        .info-item {
            background: white;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        
        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .info-value {
            color: #14532d;
            font-weight: bold;
            font-size: 13px;
        }
        
        .combined-section {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border: 2px solid #16a34a;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .facilities-part {
            margin-bottom: 15px;
        }
        
        .facilities-title {
            color: #14532d;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 6px;
        }
        
        .facility-item {
            background: rgba(255,255,255,0.8);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            text-align: center;
            font-weight: 500;
            color: #14532d;
            border: 1px solid rgba(22,163,74,0.3);
        }
        
        .facility-item::before {
            content: '✓ ';
            color: #16a34a;
            font-weight: bold;
            margin-right: 3px;
        }
        
        .price-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #16a34a, transparent);
            margin: 15px 0;
        }
        
        .price-part {
            text-align: center;
        }
        
        .price-icon {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .price-label {
            font-size: 14px;
            color: #14532d;
            margin-bottom: 5px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .price-amount {
            font-size: 24px;
            font-weight: 900;
            color: #14532d;
            margin-bottom: 5px;
        }
        
        .price-note {
            font-size: 11px;
            color: #059669;
            font-style: italic;
        }
        
        .footer-info {
            background: #f1f5f9;
            padding: 15px;
            border-top: 2px solid #14532d;
            text-align: center;
            font-size: 11px;
            line-height: 1.4;
            color: #475569;
        }
        
        .footer-brand {
            font-size: 14px;
            font-weight: bold;
            color: #14532d;
            margin-bottom: 8px;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin: 12px 0;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-size: 10px;
        }
        
        .print-date {
            margin-top: 12px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-style: italic;
            color: #64748b;
            font-size: 10px;
        }
        
        @media print {
            body { 
                background: white; 
                padding: 0; 
            }
            .no-print { 
                display: none; 
            }
        }
    </style>
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
    </script>
</head>
<body>
    <div class="ticket-container">
        <!-- Header -->
        <div class="ticket-header">
            <div class="company-logo">🚌 PT SITOERAH</div>
            <div class="company-subtitle">Bus Pariwisata Premium Indonesia</div>
            <div class="ticket-title">TIKET SEWA BUS</div>
            <div class="ticket-number">No. <?php echo $nomor_tiket; ?></div>
        </div>
        
        <!-- Body -->
        <div class="ticket-body">
            <!-- Detail Perjalanan -->
            <div class="section">
                <div class="section-title">
                    <div class="icon">🛣️</div>
                    <span>Detail Perjalanan</span>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Tipe Bus</div>
                        <div class="info-value"><?php echo htmlspecialchars($pesanan['tipe']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Kapasitas</div>
                        <div class="info-value"><?php echo htmlspecialchars($pesanan['kapasitas']); ?> Seat</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Rute</div>
                        <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_rute']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal</div>
                        <div class="info-value"><?php echo date('d/m/Y', strtotime($pesanan['tanggal_berangkat'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Lama Sewa</div>
                        <div class="info-value"><?php echo htmlspecialchars($pesanan['lama_sewa']); ?> Hari</div>
                    </div>
                </div>
            </div>
            
            <!-- Detail Pemesan -->
            <div class="section">
                <div class="section-title">
                    <div class="icon">👤</div>
                    <span>Detail Pemesan</span>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nama</div>
                        <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Telepon</div>
                        <div class="info-value"><?php echo htmlspecialchars($pesanan['no_telp']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Booking</div>
                        <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($pesanan['created_at'] ?? 'now')); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Combined Fasilitas & Total Biaya -->
            <div class="combined-section">
                <!-- Fasilitas Part -->
                <?php if (!empty($pesanan['fasilitas'])): ?>
                <div class="facilities-part">
                    <div class="facilities-title">⭐ Fasilitas Bus</div>
                    <div class="facilities-grid">
                        <?php 
                        $fasilitas = explode(',', $pesanan['fasilitas']);
                        foreach ($fasilitas as $f): 
                        ?>
                        <div class="facility-item"><?php echo htmlspecialchars(trim($f)); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="price-divider"></div>
                <?php endif; ?>
                
                <!-- Price Part -->
                <div class="price-part">
                    <div class="price-icon">💰</div>
                    <div class="price-label">Total Biaya</div>
                    <div class="price-amount">Rp <?php echo number_format($pesanan['harga'], 0, ',', '.'); ?>,-</div>
                    <div class="price-note">*Termasuk biaya operasional</div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer-info">
            <div class="footer-brand">PT SITOERAH - Bus Pariwisata Premium</div>
            <div class="contact-info">
                <div class="contact-item">
                    <span>📍</span>
                    <span>Bukittinggi</span>
                </div>
                <div class="contact-item">
                    <span>📞</span>
                    <span>(0752) 123-456</span>
                </div>
                <div class="contact-item">
                    <span>📱</span>
                    <span>0812-3456-7890</span>
                </div>
                <div class="contact-item">
                    <span>🌐</span>
                    <span>sitoerah.com</span>
                </div>
            </div>
            <div class="print-date">
                Dicetak: <?php echo date('d/m/Y H:i'); ?> WIB<br>
                <small>Terima kasih memilih PT SITOERAH</small>
            </div>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="background: #14532d; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; margin-right: 10px;">
            🖨️ Print
        </button>
        <button onclick="window.close()" style="background: #64748b; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
            ❌ Tutup
        </button>
    </div>
</body>
</html>