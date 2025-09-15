<?php
// /admin/index.php

require_once __DIR__ . '/../includes/functions.php';

// Cek status login
if (is_logged_in()) {
    // Jika sudah login, arahkan ke dashboard
    redirect('dashboard.php');
} else {
    // Jika belum, arahkan ke halaman login
    redirect('login.php');
}