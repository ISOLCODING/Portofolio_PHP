<?php
// /admin/register.php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

// --- SEKURITI PENTING: MENCEGAH REGISTRASI BERLEBIHAN ---
// Logika ini sangat penting untuk mencegah siapa pun membuat akun admin.
// Sebaiknya diaktifkan setelah Anda berhasil membuat satu akun.
/*
$database = new Database();
$db = $database->connect();
$user_count = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($user_count > 0) {
    // Jika sudah ada admin, hentikan eksekusi dan tampilkan pesan.
    die("Registrasi admin baru telah dinonaktifkan demi keamanan. Hapus file ini dari server Anda.");
}
*/

$errors = [];
$input_username = '';
$input_email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->connect();

    // 1. Sanitasi Input
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // Simpan input untuk diisi kembali jika ada error
    $input_username = $username;
    $input_email = $email;

    // 2. Validasi
    if (empty($username)) $errors[] = 'Username wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Password minimal harus 8 karakter.';
    if ($password !== $password_confirm) $errors[] = 'Konfirmasi password tidak cocok.';

    // 3. Cek Duplikasi (hanya jika validasi dasar lolos)
    if (empty($errors)) {
        try {
            $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $errors[] = 'Username atau Email sudah terdaftar.';
            }
        } catch (PDOException $e) {
            $errors[] = "Terjadi kesalahan pada database.";
        }
    }

    // 4. Proses Registrasi (jika tidak ada error sama sekali)
    if (empty($errors)) {
        // Hash password dengan algoritma terkuat
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // **PERBAIKAN KUNCI:** Query INSERT yang benar tanpa kolom 'role'
        $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$username, $email, $hashed_password])) {
            set_flash_message('Akun admin berhasil dibuat!', 'success', 'Registrasi Sukses');
            redirect('login.php');
        } else {
            $errors[] = 'Gagal menyimpan data pengguna. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Admin | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen py-12">
    <div class="w-full max-w-lg p-8 md:p-10 space-y-6 bg-white rounded-2xl shadow-xl">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-gray-800">Buat Akun Admin Utama</h2>
            <p class="mt-2 text-sm text-gray-500">Akun ini akan memiliki akses penuh ke panel manajemen konten.</p>
        </div>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded-md" role="alert">
                <p class="font-bold">Terjadi Kesalahan</p>
                <ul class="mt-1 list-disc list-inside text-sm">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="register.php" class="space-y-6">
            <!-- Input Username dengan Ikon -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-user text-gray-400"></i>
                </div>
                <input class="w-full pl-10 p-3 text-gray-800 bg-slate-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="username" type="text" name="username" placeholder="Username" value="<?php echo htmlspecialchars($input_username); ?>" required>
            </div>
            <!-- Input Email dengan Ikon -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input class="w-full pl-10 p-3 text-gray-800 bg-slate-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="email" type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($input_email); ?>" required>
            </div>
            <!-- Input Password dengan Ikon dan Tombol Show/Hide -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input class="w-full pl-10 p-3 text-gray-800 bg-slate-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="password" type="password" name="password" placeholder="Password (min. 8 karakter)" required>
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700" onclick="togglePassword('password')">
                    <i class="fas fa-eye" id="toggle-icon-password"></i>
                </button>
            </div>
            <!-- Input Konfirmasi Password -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-check-circle text-gray-400"></i>
                </div>
                <input class="w-full pl-10 p-3 text-gray-800 bg-slate-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" id="password_confirm" type="password" name="password_confirm" placeholder="Konfirmasi Password" required>
                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700" onclick="togglePassword('password_confirm')">
                    <i class="fas fa-eye" id="toggle-icon-password_confirm"></i>
                </button>
            </div>

            <div>
                <button class="w-full py-3 font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:shadow-outline transition-transform transform hover:scale-105" type="submit">
                    <i class="fas fa-user-plus mr-2"></i> Buat Akun
                </button>
            </div>
        </form>
        <div class="text-center pt-4 border-t border-slate-200">
            <p class="text-sm text-gray-600">
                Sudah punya akun? 
                <a href="login.php" class="font-bold text-indigo-600 hover:underline">Login di sini</a>
            </p>
        </div>
    </div>

    <script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById('toggle-icon-' + fieldId);
        
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    </script>
</body>
</html>