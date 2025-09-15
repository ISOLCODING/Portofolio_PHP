<?php
// /admin/includes/sidebar.php

/**
 * Fungsi ini sekarang lebih cerdas untuk menangani halaman aktif,
 * termasuk halaman form terkait (misal, project_form.php aktif saat di halaman projects.php).
 * Dibungkus dengan `if (!function_exists(...))` agar 100% aman dari error 'redeclare function'.
 */
if (!function_exists('is_active')) {
    function is_active($page_name) {
        $current_page = basename($_SERVER['PHP_SELF']);
        
        $parent_pages = [
            'project_form.php' => 'projects.php',
            'skill_form.php' => 'skills.php',
            'testimonial_form.php' => 'testimonials.php',
            'user_form.php' => 'users.php',
            'message_view.php' => 'messages.php'
        ];

        $main_page = $parent_pages[$current_page] ?? $current_page;

        // Class untuk link aktif dan tidak aktif, sesuai gambar
        return $main_page === $page_name 
            ? 'bg-slate-700 text-white' 
            : 'text-slate-400 hover:bg-slate-700/50 hover:text-white';
    }
}
?>

<!-- Sidebar dengan lebar tetap dan tidak akan pernah scroll -->
<aside class="w-64 bg-slate-800 flex flex-col h-full">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 bg-slate-900/70 shrink-0">
        <a href="dashboard.php" class="text-xl font-bold text-white tracking-wider flex items-center">
            <i class="fas fa-rocket text-cyan-400 mr-3"></i>
            <span>DEV<span class="font-light">PANEL</span></span>
        </a>
    </div>

    <!-- Navigasi Menu Utama -->
    <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
        <!-- Dashboard -->
        <a href="dashboard.php" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 <?php echo is_active('dashboard.php'); ?>">
            <i class="fas fa-home fa-fw w-6 text-slate-500"></i>
            <span class="ml-3 font-medium">Dashboard</span>
        </a>
        
        <!-- Grup Konten -->
        <p class="px-4 pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Content</p>
        <a href="projects.php" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 <?php echo is_active('projects.php'); ?>">
            <i class="fas fa-layer-group fa-fw w-6 text-slate-500"></i>
            <span class="ml-3 font-medium">Projects</span>
        </a>
        <a href="skills.php" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 <?php echo is_active('skills.php'); ?>">
            <i class="fas fa-star fa-fw w-6 text-slate-500"></i>
            <span class="ml-3 font-medium">Skills</span>
        </a>
        <a href="testimonials.php" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 <?php echo is_active('testimonials.php'); ?>">
            <i class="fas fa-comment-dots fa-fw w-6 text-slate-500"></i>
            <span class="ml-3 font-medium">Testimonials</span>
        </a>

        <!-- Grup Manajemen -->
        <p class="px-4 pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">Management</p>
        <a href="messages.php" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 <?php echo is_active('messages.php'); ?>">
            <i class="fas fa-inbox fa-fw w-6 text-slate-500"></i>
            <span class="ml-3 font-medium">Messages</span>
        </a>
        <a href="users.php" class="flex items-center px-4 py-2.5 rounded-lg transition-colors duration-200 <?php echo is_active('users.php'); ?>">
            <i class="fas fa-users-cog fa-fw w-6 text-slate-500"></i>
            <span class="ml-3 font-medium">Users</span>
        </a>
    </nav>

    <!-- Profil Pengguna di Bagian Bawah -->
    <div class="p-4 border-t border-slate-700 shrink-0">
        <div class="flex items-center">
            <img class="h-9 w-9 rounded-full object-cover" src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username'] ?? 'A'); ?>&background=1e293b&color=cbd5e1" alt="User avatar">
            <div class="ml-3">
                <p class="text-sm font-semibold text-white"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></p>
                <a href="logout.php" class="text-xs text-slate-400 hover:text-cyan-400 transition-colors">Logout</a>
            </div>
        </div>
    </div>
</aside>