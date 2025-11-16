<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --accent-color: #e74c3c;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
    }
    .navbar {
        background-color: var(--primary-color);
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-right: 32px;
    }
    .logo img {
        height: 48px;
        width: auto;
        object-fit: contain;
        margin-right: 12px;
    }
    .logo h1 {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
    }
    .nav-links {
        display: flex;
        gap: 1.2rem;
        justify-content: center;
        flex: 1;
    }
    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        margin-left: auto;
    }
    .nav-links a {
        color: var(--light-color);
        text-decoration: none;
        font-weight: 500;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 0.3rem 0.7rem;
        transition: color 0.2s;
        position: relative;
        font-size: 0.98rem;
    }
    .nav-links a i {
        font-size: 1.1rem;
        margin-bottom: 0.2rem;
    }
    .nav-links a:hover,
    .nav-links a.active {
        color: var(--secondary-color);
    }
    .nav-links a.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 50%;
        height: 2px;
        background-color: var(--secondary-color);
    }
    .notification-badge {
        position: absolute;
        top: -5px;
        right: -8px;
        background-color: var(--accent-color);
        color: white;
        border-radius: 50%;
        width: 16px;
        height: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
    }
    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .user-profile .dropdown {
        position: relative;
    }
    .user-profile .dropdown-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: white;
        min-width: 140px;
        box-shadow: 0px 8px 16px rgba(0,0,0,0.08);
        z-index: 1;
        border-radius: 5px;
        overflow: hidden;
    }
    .user-profile .dropdown-content a {
        color: var(--dark-color);
        padding: 10px 14px;
        text-decoration: none;
        display: block;
        font-size: 0.97rem;
        transition: background 0.2s;
    }
    .user-profile .dropdown-content a:hover {
        background-color: #f1f1f1;
    }
    .user-profile .dropdown:hover .dropdown-content {
        display: block;
    }
    .mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
    }
    .nav-links .dropdown {
        position: relative;
    }
    .nav-links .dropdown-content {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: white;
        min-width: 180px;
        box-shadow: 0px 8px 16px rgba(0,0,0,0.08);
        z-index: 10;
        border-radius: 5px;
        overflow: hidden;
    }
    .nav-links .dropdown-content a {
        color: var(--dark-color);
        padding: 10px 14px;
        text-decoration: none;
        display: block;
        font-size: 0.97rem;
        transition: background 0.2s;
    }
    .nav-links .dropdown-content a:hover,
    .nav-links .dropdown-content a.active {
        background-color: #f1f1f1;
        color: var(--secondary-color);
    }
    .nav-links .dropdown:hover .dropdown-content {
        display: block;
    }
    @media (max-width: 768px) {
        .nav-links {
            position: fixed;
            top: 70px;
            left: -100%;
            width: 70%;
            height: calc(100vh - 70px);
            background-color: var(--primary-color);
            flex-direction: column;
            padding: 2rem;
            transition: all 0.3s ease;
        }
        .nav-links.active {
            left: 0;
        }
        .mobile-menu-btn {
            display: block;
        }
        .user-profile {
            display: none;
        }
        .nav-links .dropdown-content {
            position: static;
            box-shadow: none;
            background: var(--primary-color);
            min-width: 100%;
        }
        .nav-links .dropdown-content a {
            color: var(--light-color);
        }
    }
</style>
<nav class="navbar">
    <div class="logo">
        <img src="../img/logositoerah.png" alt="Logo Sitoerah">
        <h1>Admin PT Sitoerah</h1>
    </div>
    <div class="nav-links" id="navLinks">
        <?php
        // Menu sesuai level login
        if (isset($_SESSION['level']) && $_SESSION['level'] === 'pemilik') {
            $isLaporan = isset($activeMenu) && ($activeMenu == 'laporan' || $activeMenu == 'laporan_pelanggan');
            if ($isLaporan) {
                // Hanya tampilkan Dashboard dan Laporan di halaman laporan
        ?>
            <a href="../pemilik/dashboard_pemilik.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <div class="dropdown" style="position: relative;">
                <a href="#" class="active" style="display: flex;align-items: center;gap: 5px;">
                    <i class="fas fa-chart-line"></i>
                    <span>Laporan</span>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="dropdown-content" style="left:0;right:auto;min-width:180px;">
                    <a href="../laporan/laporan_pesanan.php" class="<?php echo ($activeMenu == 'laporan') ? 'active' : ''; ?>">
                        <i class="fas fa-file-alt"></i> Laporan Pesanan
                    </a>
                    <a href="../laporan/laporan_pelanggan.php" class="<?php echo ($activeMenu == 'laporan_pelanggan') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Laporan Pelanggan
                    </a>
                </div>
            </div>
        <?php
            } else {
                // Tampilkan menu lain untuk pemilik di halaman selain laporan (jika ada)
        ?>
            <a href="../pemilik/dashboard_pemilik.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <div class="dropdown" style="position: relative;">
                <a href="#" class="<?php echo ($activeMenu == 'laporan' || $activeMenu == 'laporan_pelanggan') ? 'active' : ''; ?>" style="display: flex;align-items: center;gap: 5px;">
                    <i class="fas fa-chart-line"></i>
                    <span>Laporan</span>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="dropdown-content" style="left:0;right:auto;min-width:180px;">
                    <a href="../laporan/laporan_pesanan.php" class="<?php echo ($activeMenu == 'laporan') ? 'active' : ''; ?>">
                        <i class="fas fa-file-alt"></i> Laporan Pesanan
                    </a>
                    <a href="../laporan/laporan_pelanggan.php" class="<?php echo ($activeMenu == 'laporan_pelanggan') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Laporan Pelanggan
                    </a>
                </div>
            </div>
            <!-- Tambahkan menu lain khusus pemilik di sini jika diperlukan -->
        <?php
            }
        } else {
            // ...existing code untuk admin/non-pemilik...
        ?>
            <a href="../admin/dashboard.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="../armada/daftar_armada.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'armada') ? 'active' : ''; ?>">
                <i class="fas fa-bus"></i>
                <span>Armada</span>
            </a>
            <a href="../rute/daftar_rute.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'rute') ? 'active' : ''; ?>">
                <i class="fas fa-map-marked-alt"></i>
                <span>Rute</span>
            </a>
            <div class="dropdown" style="position: relative;">
                <a href="#" class="<?php echo (isset($activeMenu) && ($activeMenu == 'laporan' || $activeMenu == 'laporan_pelanggan')) ? 'active' : ''; ?>" style="display: flex;align-items: center;gap: 5px;">
                    <i class="fas fa-chart-line"></i>
                    <span>Laporan</span>
                    <i class="fas fa-caret-down"></i>
                </a>
                <div class="dropdown-content" style="left:0;right:auto;min-width:180px;">
                    <a href="../laporan/laporan_pesanan.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'laporan') ? 'active' : ''; ?>">
                        <i class="fas fa-file-alt"></i> Laporan Pesanan
                    </a>
                    <a href="../laporan/laporan_pelanggan.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'laporan_pelanggan') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> Laporan Pelanggan
                    </a>
                </div>
            </div>
            <a href="../pengguna/daftar_pengguna.php" class="<?php echo (isset($activeMenu) && $activeMenu == 'pengguna') ? 'active' : ''; ?>">
                <i class="fas fa-user"></i>
                <span>Pengguna</span>
            </a>
        <?php
        }
        ?>
    </div>
    <div class="user-profile">
        <div class="dropdown">
            <span>
                <?php
                if (isset($_SESSION['level']) && $_SESSION['level'] === 'pemilik') {
                    echo 'Pemilik';
                } else {
                    echo 'Admin';
                }
                ?>
            </span>
            <i class="fas fa-caret-down"></i>
            <div class="dropdown-content">
                <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Keluar</a>
            </div>
        </div>
    </div>
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>
</nav>
<script>
    // Simple mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        var mobileMenuBtn = document.getElementById('mobileMenuBtn');
        var navLinks = document.getElementById('navLinks');
        if(mobileMenuBtn && navLinks) {
            mobileMenuBtn.addEventListener('click', function() {
                navLinks.classList.toggle('active');
            });
        }
        // Close menu when clicking on a link (mobile)
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });
    });
</script>
</script>
