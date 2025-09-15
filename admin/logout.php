<?php
// /admin/logout.php

require_once __DIR__ . '/../includes/functions.php';

// Hancurkan semua data sesi
session_destroy();

// Arahkan kembali ke halaman login
redirect('login.php');