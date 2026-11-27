<?php
// layout/header.php — bagian atas setiap halaman (doctype, navbar, pembuka container).
// Dipakai semua halaman. Variabel yang diset sebelum include:
//   $activeMenu : 'dashboard' | 'proker' | 'kegiatan' | 'proposal' | 'laporan'
//   $base       : '.' untuk halaman root, '..' untuk halaman di subfolder
$base = $base ?? '.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Proker & Kegiatan — IEEE SB IPB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-ieee { background-color: #00629B; } /* Warna resmi IEEE Blue */
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .table th { background-color: #eef3f8; color: #00436b; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-ieee mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base ?>/index.php">IEEE SB IPB — Proker & Kegiatan</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link <?= $activeMenu === 'dashboard' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>/index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu === 'proker' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>/program_kerja/">1. Program Kerja</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu === 'kegiatan' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>/kegiatan/">2. Kegiatan</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu === 'proposal' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>/proposal/">3. Proposal</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeMenu === 'laporan' ? 'active fw-semibold' : '' ?>" href="<?= $base ?>/laporan/">4. Laporan</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container pb-5">
<?php showFlash(); ?>
