<?php
// layout/header.php — AdminLTE 4: doctype, top navbar, sidebar, pembuka content.
// Dipakai semua halaman. Variabel yang diset sebelum include:
//   $activeMenu   : 'dashboard' | 'proker' | 'kegiatan' | 'proposal' | 'laporan'
//                   | 'mahasiswa' | 'pengurus' | 'jabatan' | 'divisi' | 'periode'
//   $base         : '.' untuk halaman root, '..' untuk halaman di subfolder
//   $pageTitle    : judul halaman (opsional; default = nama menu aktif)
//   $pageSubtitle : subjudul kecil di bawah judul (opsional)
$base = $base ?? '.';
$activeMenu = $activeMenu ?? 'dashboard';
$menuTitles = [
    'dashboard' => 'Dashboard',
    'proker'    => 'Program Kerja',
    'kegiatan'  => 'Kegiatan',
    'proposal'  => 'Proposal',
    'laporan'   => 'Laporan',
    'mahasiswa' => 'Mahasiswa',
    'pengurus'  => 'Pengurus',
    'jabatan'   => 'Jabatan',
    'divisi'    => 'Divisi',
    'periode'   => 'Periode',
];
$menuUrls = [
    'dashboard' => 'index.php',
    'proker'    => 'program_kerja/',
    'kegiatan'  => 'kegiatan/',
    'proposal'  => 'proposal/',
    'laporan'   => 'laporan/',
    'mahasiswa' => 'mahasiswa/',
    'pengurus'  => 'pengurus/',
    'jabatan'   => 'jabatan/',
    'divisi'    => 'divisi/',
    'periode'   => 'periode/',
];
$menuTitle = $menuTitles[$activeMenu] ?? 'Dashboard';
$pageTitle = $pageTitle ?? $menuTitle;

// Hitung badge menu sidebar (jumlah data per entitas). $pdo sudah tersedia
// karena tiap halaman me-require config/db.php sebelum include header ini.
$countProker = $countKegiatan = $countProposal = $countLaporan = 0;
$countMahasiswa = $countPengurus = $countJabatan = $countDivisi = $countPeriode = 0;
try {
    $countProker   = (int) $pdo->query("SELECT COUNT(*) FROM program_kerja")->fetchColumn();
    $countKegiatan = (int) $pdo->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn();
    $countProposal = (int) $pdo->query("SELECT COUNT(*) FROM proposal")->fetchColumn();
    $countLaporan  = (int) $pdo->query("SELECT COUNT(*) FROM laporan")->fetchColumn();
    $countMahasiswa = (int) $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
    $countPengurus  = (int) $pdo->query("SELECT COUNT(*) FROM pengurus")->fetchColumn();
    $countJabatan   = (int) $pdo->query("SELECT COUNT(*) FROM jabatan")->fetchColumn();
    $countDivisi    = (int) $pdo->query("SELECT COUNT(*) FROM divisi")->fetchColumn();
    $countPeriode   = (int) $pdo->query("SELECT COUNT(*) FROM periode")->fetchColumn();
} catch (Throwable $e) {
    // Biarkan badge 0 bila tabel belum ada / database belum dibuat.
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — Sistem Manajemen Proker &amp; Kegiatan | IEEE SB IPB</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/adminlte/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= $base ?>/assets/css/app.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <!--begin::Top Navbar-->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-semibold">Sistem Manajemen Proker &amp; Kegiatan</span>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <button type="button" class="nav-link" id="theme-toggle" aria-label="Ganti tema" title="Ganti tema">
                        <i class="bi bi-moon-fill theme-icon-moon"></i>
                        <i class="bi bi-sun-fill theme-icon-sun"></i>
                    </button>
                </li>
                <li class="nav-item d-none d-md-flex align-items-center">
                    <img src="<?= $base ?>/assets/img/logo-ieee-sb-ipb-hitam.svg" alt="IEEE Student Branch IPB University" class="navbar-logo navbar-logo-hitam">
                    <img src="<?= $base ?>/assets/img/logo-ieee-sb-ipb-putih.svg" alt="IEEE Student Branch IPB University" class="navbar-logo navbar-logo-putih">
                </li>
            </ul>
        </div>
    </nav>
    <!--end::Top Navbar-->
    <!--begin::Sidebar-->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= $base ?>/index.php" class="brand-link">
                <img src="<?= $base ?>/assets/img/logo-ieee-sb-ipb-putih.svg" alt="IPB University IEEE Student Branch" class="brand-logo-putih">
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Navigasi utama">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                    <li class="nav-header">MENU UTAMA</li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/index.php" class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-header">PROSES BISNIS</li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/program_kerja/" class="nav-link <?= $activeMenu === 'proker' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-kanban"></i>
                            <p>Program Kerja <span class="nav-badge badge text-bg-primary"><?= $countProker ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/kegiatan/" class="nav-link <?= $activeMenu === 'kegiatan' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-calendar-event"></i>
                            <p>Kegiatan <span class="nav-badge badge text-bg-primary"><?= $countKegiatan ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/proposal/" class="nav-link <?= $activeMenu === 'proposal' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-file-earmark-text"></i>
                            <p>Proposal <span class="nav-badge badge text-bg-primary"><?= $countProposal ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/laporan/" class="nav-link <?= $activeMenu === 'laporan' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-file-text"></i>
                            <p>Laporan <span class="nav-badge badge text-bg-primary"><?= $countLaporan ?></span></p>
                        </a>
                    </li>
                    <li class="nav-header">DATA MASTER</li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/mahasiswa/" class="nav-link <?= $activeMenu === 'mahasiswa' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Mahasiswa <span class="nav-badge badge text-bg-primary"><?= $countMahasiswa ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/pengurus/" class="nav-link <?= $activeMenu === 'pengurus' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>Pengurus <span class="nav-badge badge text-bg-primary"><?= $countPengurus ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/jabatan/" class="nav-link <?= $activeMenu === 'jabatan' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-diagram-3"></i>
                            <p>Jabatan <span class="nav-badge badge text-bg-primary"><?= $countJabatan ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/divisi/" class="nav-link <?= $activeMenu === 'divisi' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-building"></i>
                            <p>Divisi <span class="nav-badge badge text-bg-primary"><?= $countDivisi ?></span></p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= $base ?>/periode/" class="nav-link <?= $activeMenu === 'periode' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-calendar-range"></i>
                            <p>Periode <span class="nav-badge badge text-bg-primary"><?= $countPeriode ?></span></p>
                        </a>
                    </li>
                </ul>
                <div class="sidebar-info px-3 py-2 mt-3 border-top">
                    <small class="text-muted d-block">Kelompok 6 — Paralel P1</small>
                    <small class="text-muted d-block">Basis Data • Fase 4</small>
                </div>
            </nav>
        </div>
    </aside>
    <!--end::Sidebar-->
    <!--begin::App Main-->
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0"><?= e($pageTitle) ?></h3>
                        <?php if (!empty($pageSubtitle)): ?>
                            <small class="text-muted"><?= $pageSubtitle ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="<?= $base ?>/index.php">Beranda</a></li>
                            <?php if ($pageTitle !== $menuTitle): ?>
                                <li class="breadcrumb-item"><a href="<?= $base ?>/<?= $menuUrls[$activeMenu] ?>"><?= e($menuTitle) ?></a></li>
                            <?php endif; ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= e($pageTitle) ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
<?php showFlash(); ?>
