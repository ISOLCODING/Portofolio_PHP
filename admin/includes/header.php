<?php
// /admin/includes/header.php

// Memuat file fungsi (yang akan otomatis memulai session)
require_once __DIR__ . '/../../includes/functions.php';

// Memuat file class Database
require_once __DIR__ . '/../../config/database.php';

// ==========================================================
// --- INISIASI KONEKSI DATABASE & KEAMANAN ---
// Ini adalah bagian yang paling penting.
// Variabel $db dibuat di sini dan akan tersedia untuk semua halaman.
// ==========================================================
$database = new Database();
$db = $database->connect();

// Jalankan fungsi pengecekan login SETELAH koneksi DB dibuat.
// Ini HARUS dilakukan SEBELUM output HTML apapun.
require_login();
// ==========================================================

?>
<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> | DEV PANEL</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">

<div class="flex h-screen">
    <?php require_once 'sidebar.php'; ?>

    <div class="flex-1 flex flex-col">
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0">
            <h1 class="text-xl font-bold text-slate-800">
                <?php echo $page_title ?? ucfirst(str_replace(['.php', '_'], ['', ' '], basename($_SERVER['PHP_SELF']))); ?>
            </h1>
            <div class="flex items-center space-x-4">
                <a href="/" target="_blank" class="p-2 rounded-full hover:bg-slate-200 transition-colors" title="View Live Site">
                    <i class="fas fa-external-link-alt text-slate-600"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            <div class="container mx-auto">
            <!-- Konten halaman akan dimulai di sini -->