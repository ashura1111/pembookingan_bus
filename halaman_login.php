<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT SITOERAH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: url('img/interior.jpg') center center/cover no-repeat !important;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full">
        <div class="flex flex-col items-center mb-6">
            <i class="fas fa-bus-alt text-5xl text-green-700 mb-2"></i>
            <h1 class="text-2xl font-bold text-green-800 mb-1">PT SITOERAH </h1>
           
        </div>
        <form action="auth/login.php" method="POST">
            <?php if (isset($_GET['error'])): ?>
                <div class="mb-4 text-red-600 text-center font-semibold">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            <div class="mb-4">
                <label class="block text-gray-700 mb-1" for="username">Username</label>
                <input id="username" name="username" type="text" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan username" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-1" for="password">Password</label>
                <input id="password" name="password" type="password" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white py-3 rounded-lg font-semibold transition duration-300 flex items-center justify-center">
                <i class="fas fa-sign-in-alt mr-2"></i> Login
            </button>
        </form>
        <div class="mt-6 text-center">
            <a href="index.php" class="text-green-600 hover:underline flex items-center justify-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
