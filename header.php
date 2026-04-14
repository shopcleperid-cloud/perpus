<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Cek apakah pengguna belum login
if (!isset($_SESSION['status_login'])) {
    header("Location: /perpus/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan - Alam & Awan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/perpus/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="/perpus/Buku/index.php" class="navbar-brand">
            <i class="fas fa-cloud-sun"></i> Perpus Alam
        </a>
        <div class="navbar-menu">
            <a href="/perpus/Buku/index.php"><i class="fas fa-book"></i> Buku</a>
            <a href="/perpus/Anggota/index.php"><i class="fas fa-users"></i> Anggota</a>
            <a href="/perpus/Peminjam/index.php"><i class="fas fa-handshake"></i> Peminjaman</a>
            <a href="/perpus/logout.php" style="color: #E53E3E; font-weight: 600;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
    <div class="container">
