<?php
// /admin/login.php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// Jika sudah login, langsung ke dashboard
if (is_logged_in()) {
    redirect('dashboard.php');
}

$error_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->connect();
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    try {
        $stmt = $db->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            // Verifikasi password dengan hash
            if (password_verify($password, $user['password'])) {
                // Login sukses, set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                redirect('dashboard.php');
            } else {
                $error_message = 'Kombinasi username dan password salah.';
            }
        } else {
            $error_message = 'Kombinasi username dan password salah.';
        }
    } catch (PDOException $e) {
        $error_message = 'Terjadi kesalahan pada database.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold text-center text-gray-800">Admin Panel</h1>
        
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" class="space-y-6">
            <div>
                <label for="username" class="text-sm font-bold text-gray-600 block">Username</label>
                <input class="w-full p-3 mt-1 text-gray-800 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="username" type="text" name="username" required autofocus>
            </div>
            <div>
                <label for="password" class="text-sm font-bold text-gray-600 block">Password</label>
                <input class="w-full p-3 mt-1 text-gray-800 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="password" type="password" name="password" required>
            </div>
            <div>
                <button class="w-full py-3 font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:shadow-outline transition-colors" type="submit">
                    Sign In
                </button>
            </div>
        </form>
    </div>
</body>
</html>