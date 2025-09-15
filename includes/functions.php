<?php
// Memulai session di sini agar tersedia di semua halaman yang menyertakan file ini.
// Pastikan tidak ada output (seperti spasi atau HTML) sebelum memanggil session_start().
// WAJIB DI BARIS PALING ATAS, SEBELUM APAPUN.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// =================================================================
// --- FUNGSI KEAMANAN & AUTENTIKASI (SECURITY & AUTHENTICATION) ---
// =================================================================

/**
 * Membersihkan input dari pengguna untuk mencegah serangan XSS.
 * @param string $data Data mentah dari input pengguna.
 * @return string Data yang sudah dibersihkan.
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Mengecek apakah pengguna sudah login (untuk halaman admin).
 * @return bool True jika sudah login, false jika belum.
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Memaksa pengguna untuk login. Jika belum, akan dialihkan ke halaman login.
 * Berguna untuk melindungi halaman-halaman di panel admin.
 */
function require_login() {
    if (!is_logged_in()) {
        // Simpan URL yang diminta agar bisa kembali setelah login
        $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
        redirect('/admin/login.php');
    }
}

/**
 * Menghasilkan token CSRF untuk melindungi form dari serangan Cross-Site Request Forgery.
 * @return string Token CSRF.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi token CSRF yang dikirimkan melalui form.
 * @param string $token Token yang diterima dari form.
 * @return bool True jika valid, false jika tidak.
 */
function validate_csrf_token($token) {
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        // Token valid, hapus untuk penggunaan sekali pakai
        unset($_SESSION['csrf_token']);
        return true;
    }
    return false;
}


// =================================================================
// --- FUNGSI UTILITAS UMUM (GENERAL UTILITY FUNCTIONS) ---
// =================================================================

/**
 * Mengalihkan pengguna ke URL lain.
 * @param string $url URL tujuan.
 */
function redirect($url) {
    if (!headers_sent()) { // Pengecekan keamanan tambahan
        header("Location: " . $url);
        exit();
    }
}
/**
 * Membuat versi "slug" yang ramah URL dari sebuah string.
 * Contoh: "My Awesome Project" menjadi "my-awesome-project".
 * @param string $string Teks yang akan diubah.
 * @return string Slug yang dihasilkan.
 */
function create_slug($string) {
    $string = strtolower($string);
    // Hapus semua karakter yang bukan huruf, angka, spasi, atau tanda hubung
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    // Ganti spasi dan tanda hubung ganda dengan satu tanda hubung
    $string = preg_replace('/[\s-]+/', '-', $string);
    // Hapus tanda hubung di awal atau akhir
    $string = trim($string, '-');
    return $string;
}

/**
 * Memotong teks menjadi panjang tertentu dan menambahkan elipsis (...).
 * @param string $text Teks asli.
 * @param int $length Panjang maksimal teks.
 * @return string Teks yang sudah dipotong.
 */
function truncate_text($text, $length = 100) {
    if (mb_strlen($text) > $length) {
        $text = mb_substr($text, 0, $length);
        $text .= "...";
    }
    return $text;
}

/**
 * Memformat tanggal dari format database (YYYY-MM-DD) menjadi format yang lebih mudah dibaca.
 * @param string $date_string Tanggal dalam format Y-m-d H:i:s atau Y-m-d.
 * @param string $format Format output yang diinginkan (sesuai aturan fungsi date() PHP).
 * @return string Tanggal yang sudah diformat.
 */
function format_date($date_string, $format = 'd F Y') {
    $date = new DateTime($date_string);
    return $date->format($format);
}


// =================================================================
// --- FUNGSI FLASH MESSAGE (UNTUK NOTIFIKASI SEKALI PAKAI) ---
// =================================================================

/**
 * Mengatur flash message yang akan ditampilkan di halaman berikutnya.
 * @param string $message Pesan yang akan ditampilkan.
 * @param string $type Tipe pesan (e.g., 'success', 'error', 'info').
 */
function set_flash_message($message, $type = 'success', $title = '') {
    if (empty($title)) {
        $title = ucfirst($type) . '!'; // Otomatis: "Success!", "Error!", etc.
    }
    $_SESSION['flash_message'] = [
        'title'   => $title,
        'message' => $message,
        'type'    => $type
    ];
}

/**
 * Menampilkan flash message jika ada, lalu menghapusnya dari session.
 */
function display_sweetalert_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        
        // Konversi array PHP ke objek JSON yang aman untuk JavaScript
        $flash_json = json_encode($flash);
        
        // Cetak skrip untuk memicu SweetAlert2
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                const flashData = {$flash_json};
                Swal.fire({
                    title: flashData.title,
                    text: flashData.message,
                    icon: flashData.type,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            });
        </script>";

        // Hapus pesan setelah disiapkan untuk ditampilkan
        unset($_SESSION['flash_message']);
    }
}

// =================================================================
// --- FUNGSI PENANGANAN FILE UPLOAD (FILE UPLOAD HANDLER) ---
// =================================================================

/**
 * Menangani proses upload file dengan aman.
 * @param array $file $_FILES['input_name']
 * @param string $upload_dir Direktori tujuan upload (e.g., '../assets/images/projects/')
 * @param array $allowed_types Tipe file yang diizinkan (e.g., ['image/jpeg', 'image/png'])
 * @param int $max_size Ukuran file maksimal dalam bytes.
 * @return array ['status' => 'success'|'error', 'data' => 'filename'|'error_message']
 */
function handle_file_upload($file, $upload_dir, $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], $max_size = 5 * 1024 * 1024) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['status' => 'error', 'data' => 'File tidak dipilih atau terjadi kesalahan upload.'];
    }

    // Validasi ukuran file
    if ($file['size'] > $max_size) {
        return ['status' => 'error', 'data' => 'Ukuran file melebihi batas maksimal (5MB).'];
    }

    // Validasi tipe file
    $file_type = mime_content_type($file['tmp_name']);
    if (!in_array($file_type, $allowed_types)) {
        return ['status' => 'error', 'data' => 'Tipe file tidak diizinkan. Harap upload file gambar (JPG, PNG, GIF, WEBP).'];
    }

    // Buat nama file baru yang unik untuk menghindari penimpaan dan masalah keamanan
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = uniqid('img_', true) . '.' . $extension;
    $destination = $upload_dir . $new_filename;
    
    // Pastikan direktori tujuan ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Pindahkan file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['status' => 'success', 'data' => $new_filename];
    } else {
        return ['status' => 'error', 'data' => 'Gagal memindahkan file yang di-upload.'];
    }
}

?>