<?php
// 1. Panggil file autentikasi (di dalamnya sudah ada session_start())
require_once 'config/auth.php';

// 2. Kosongkan semua data di dalam variabel $_SESSION lalu hancurkan sesi di server
session_unset();
session_destroy();

// 3. Kembalikan pengguna ke halaman login dan hentikan skrip
header("Location: login.php");
exit;