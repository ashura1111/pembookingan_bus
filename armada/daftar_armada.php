<?php $activeMenu = 'armada'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Armada Bus - PT SITOERAH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .armada-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .armada-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 8px 32px rgba(44,62,80,0.10), 0 1.5px 4px rgba(44,62,80,0.08);
        }
    </style>
</head>
<body class="w-full min-h-screen bg-gray-50 font-sans">
    <?php include '../templates/navbar.php'; ?>

    <div class="w-full px-0 py-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-10">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl md:text-4xl font-bold text-green-800">Daftar Armada PT SITOERAH</h1>
                <a href="tambah_armada.php" class="bg-green-900 text-white px-4 py-2 rounded hover:bg-green-700 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Armada
                </a>
            </div>
           
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                require_once("../config/koneksi.php");
                $q = mysqli_query($koneksi, "SELECT * FROM tbl_armada ORDER BY id_armada DESC");
                while ($row = mysqli_fetch_assoc($q)): ?>
                <div class="armada-card bg-white rounded-xl shadow-md overflow-hidden flex flex-col">
                    <img src="../img/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['tipe']); ?>" class="w-full h-56 object-cover">
                    <div class="p-6 flex-1 flex flex-col">
                        <h2 class="text-xl font-semibold mb-2 text-gray-800 flex items-center gap-2">
                            <i class="fas fa-bus text-blue-600"></i> <?php echo htmlspecialchars($row['tipe']); ?>
                        </h2>
                        <p class="text-gray-600 mb-2">Tipe: <?php echo htmlspecialchars($row['tipe']); ?></p>
                        <p class="text-gray-600 mb-2">Kapasitas: <?php echo htmlspecialchars($row['kapasitas']); ?> seat</p>
                        <?php if (!empty($row['fasilitas'])): ?>
                        <div class="mb-4">
                            <span class="font-semibold text-gray-700 text-sm">Fasilitas:</span>
                            <ul class="text-sm text-gray-500 mt-1 list-disc list-inside space-y-1">
                                <?php foreach (explode(',', $row['fasilitas']) as $fasilitas): ?>
                                    <li><?php echo htmlspecialchars(trim($fasilitas)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        <div class="flex gap-2 mt-auto">
                            <a href="edit_armada.php?id=<?php echo $row['id_armada']; ?>" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm flex items-center gap-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus_armada.php?id=<?php echo $row['id_armada']; ?>" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm flex items-center gap-1" onclick="return confirm('Yakin ingin menghapus armada ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
              
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
 <?php include '../templates/footer.php'; ?>
</html>
