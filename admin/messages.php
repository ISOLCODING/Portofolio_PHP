<?php
// /admin/dashboard.php

require_once __DIR__ . '/includes/header.php';
require_login(); // Pastikan user sudah login
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->connect();

try {
    $project_count = $db->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    $message_count = $db->query("SELECT COUNT(*) FROM messages WHERE status = 'unread'")->fetchColumn();
    $skill_count = $db->query('SELECT COUNT(*) FROM skills')->fetchColumn();
    $testimonial_count = $db->query('SELECT COUNT(*) FROM testimonials')->fetchColumn();
} catch (PDOException $e) {
    die("Error fetching dashboard data: " . $e->getMessage());
}

include __DIR__ . '/includes/sidebar.php';
?>

<div class="flex-1 flex flex-col overflow-hidden">
    <header class="bg-white shadow-sm p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
        <a href="logout.php" class="text-sm text-gray-600 hover:text-red-500 transition">
            <i class="fas fa-sign-out-alt mr-1"></i>Logout
        </a>
    </header>
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        <div class="container mx-auto">
            <h2 class="text-2xl font-semibold text-gray-700 mb-6">Overview</h2>
            
            <?php display_sweetalert_flash_message(); ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat Card: Projects -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-blue-500 text-white rounded-full p-3">
                            <i class="fas fa-project-diagram fa-2x"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-800"><?php echo $project_count; ?></p>
                            <p class="text-sm text-gray-500">Total Projects</p>
                        </div>
                    </div>
                </div>
                <!-- Stat Card: Messages -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-green-500 text-white rounded-full p-3">
                            <i class="fas fa-envelope-open-text fa-2x"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-800"><?php echo $message_count; ?></p>
                            <p class="text-sm text-gray-500">Unread Messages</p>
                        </div>
                    </div>
                </div>
                <!-- Stat Card: Skills -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-yellow-500 text-white rounded-full p-3">
                            <i class="fas fa-star fa-2x"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-800"><?php echo $skill_count; ?></p>
                            <p class="text-sm text-gray-500">Total Skills</p>
                        </div>
                    </div>
                </div>
                <!-- Stat Card: Testimonials -->
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center">
                        <div class="bg-purple-500 text-white rounded-full p-3">
                            <i class="fas fa-comment-dots fa-2x"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-lg font-semibold text-gray-800"><?php echo $testimonial_count; ?></p>
                            <p class="text-sm text-gray-500">Testimonials</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>