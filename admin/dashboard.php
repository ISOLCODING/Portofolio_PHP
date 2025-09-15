<?php
// ===============================================================
// BAGIAN 1: BLOK LOGIKA PHP (TIDAK ADA HTML DI SINI!)
// ===============================================================

// Memuat file fungsi (yang akan otomatis memulai session)
require_once __DIR__ . '/../includes/functions.php'; 

// Memuat koneksi database
require_once __DIR__ . '/../config/database.php';

// Menjalankan fungsi yang MUNGKIN akan me-redirect (mengirim header)
// Ini HARUS dilakukan SEBELUM HTML apapun dicetak.
require_login(); 

// Inisialisasi Database
$database = new Database();
$db = $database->connect();

// Mengambil data untuk halaman ini
try {
    $project_count = $db->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    $message_count = $db->query("SELECT COUNT(*) FROM messages WHERE status = 'unread'")->fetchColumn();
    $skill_count = $db->query('SELECT COUNT(*) FROM skills')->fetchColumn();
    $testimonial_count = $db->query('SELECT COUNT(*) FROM testimonials')->fetchColumn();
} catch (PDOException $e) {
    // Sebaiknya tangani error dengan lebih baik di production
    die("Error fetching dashboard data: " . $e->getMessage());
}

// ===============================================================
// BAGIAN 2: BLOK OUTPUT HTML (HANYA SETELAH SEMUA LOGIKA SELESAI)
// ===============================================================

// Memuat header, yang akan memulai output HTML dan memuat sidebar
require_once __DIR__ . '/includes/header.php';
?>

<!-- KONTEN SPESIFIK UNTUK HALAMAN DASHBOARD -->
<div class="space-y-6">
    <!-- Header Sambutan -->
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p class="mt-1 text-slate-500">Here's a snapshot of your portfolio's activity.</p>
    </div>

    <!-- Grid Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Kartu 1: Projects -->
        <div class="p-6 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-lg transform hover:scale-105 transition-transform">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-4xl font-bold"><?php echo $project_count; ?></p>
                    <p class="mt-1 font-medium text-blue-100">Total Projects</p>
                </div>
                <div class="p-3 bg-white/20 rounded-xl">
                    <i class="fas fa-layer-group fa-lg"></i>
                </div>
            </div>
        </div>
        <!-- Kartu-kartu lainnya (Messages, Skills, Testimonials) ... -->
        <div class="p-6 rounded-2xl bg-gradient-to-br from-emerald-500 to-green-600 text-white shadow-lg transform hover:scale-105 transition-transform">
             <div class="flex justify-between items-start">
                <div>
                    <p class="text-4xl font-bold"><?php echo $message_count; ?></p>
                    <p class="mt-1 font-medium text-green-100">Unread Messages</p>
                </div>
                <div class="p-3 bg-white/20 rounded-xl">
                    <i class="fas fa-inbox fa-lg"></i>
                </div>
            </div>
        </div>
        <div class="p-6 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg transform hover:scale-105 transition-transform">
             <div class="flex justify-between items-start">
                <div>
                    <p class="text-4xl font-bold"><?php echo $skill_count; ?></p>
                    <p class="mt-1 font-medium text-orange-100">Total Skills</p>
                </div>
                <div class="p-3 bg-white/20 rounded-xl">
                    <i class="fas fa-star fa-lg"></i>
                </div>
            </div>
        </div>
        <div class="p-6 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 text-white shadow-lg transform hover:scale-105 transition-transform">
             <div class="flex justify-between items-start">
                <div>
                    <p class="text-4xl font-bold"><?php echo $testimonial_count; ?></p>
                    <p class="mt-1 font-medium text-violet-100">Testimonials</p>
                </div>
                <div class="p-3 bg-white/20 rounded-xl">
                    <i class="fas fa-comment-dots fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- KONTEN BERAKHIR DI SINI -->

<?php 
// Memuat footer untuk menutup semua tag HTML
require_once __DIR__ . '/includes/footer.php'; 
?>