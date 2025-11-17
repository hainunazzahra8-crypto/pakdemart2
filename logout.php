<?php
session_start(); // Mulai session

// Hapus semua data session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: login.php"); // Ganti dengan halaman login kamu
exit();
?>
