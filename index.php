<?php
// index.php — Dashboard Siklus Program Kerja & Kegiatan (halaman utama)
require_once __DIR__ . '/config/db.php';
$activeMenu = 'dashboard';
$base = '.';
$pageTitle = 'Dashboard';
$pageSubtitle = 'Siklus Program Kerja &amp; Kegiatan — Alur: Program Kerja &rarr; Kegiatan &rarr; Proposal &rarr; Laporan';

// Statistik ringkasan proses bisnis
$totalProker   = $pdo->query("SELECT COUNT(*) FROM program_kerja")->fetchColumn();
$totalKegiatan = $pdo->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn();
$totalAnggaran = $pdo->query("SELECT COALESCE(SUM(anggaran), 0) FROM proposal WHERE status = 'Disetujui'")->fetchColumn();
$totalRealisasi= $pdo->query("SELECT COALESCE(SUM(realisasi_anggaran), 0) FROM laporan")->fetchColumn();

// Query monitoring siklus lengkap (Program Kerja -> Kegiatan -> Proposal -> Laporan)
$sqlRekap = "
    SELECT
        d.nama_divisi,
        pk.id_proker,
        pk.nama_proker,
        k.id_kegiatan,
        k.nama_kegiatan,
        k.tanggal_mulai,
        k.status AS status_kegiatan,
        pr.status AS status_proposal,
        pr.anggaran,
        l.realisasi_anggaran
    FROM program_kerja pk
    JOIN divisi d ON pk.id_divisi = d.id_divisi
    LEFT JOIN kegiatan k ON k.id_proker = pk.id_proker
    LEFT JOIN proposal pr ON pr.id_kegiatan = k.id_kegiatan
    LEFT JOIN laporan l ON l.id_kegiatan = k.id_kegiatan
    ORDER BY pk.id_proker ASC, k.tanggal_mulai ASC
";
$rekapList = $pdo->query($sqlRekap)->fetchAll();

require_once __DIR__ . '/layout/header.php';
?>

<!-- Kartu Ringkasan KPI (AdminLTE small-box) -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= (int)$totalProker ?></h3>
                <p>Total Program Kerja</p>
            </div>
            <i class="bi bi-kanban small-box-icon"></i>
            <a href="program_kerja/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Proker <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3><?= (int)$totalKegiatan ?></h3>
                <p>Total Kegiatan</p>
            </div>
            <i class="bi bi-calendar-event small-box-icon"></i>
            <a href="kegiatan/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Kegiatan <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3 class="fs-4 pt-2"><?= formatRupiah($totalAnggaran) ?></h3>
                <p>Anggaran Disetujui</p>
            </div>
            <i class="bi bi-file-earmark-text small-box-icon"></i>
            <a href="proposal/" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Proposal <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3 class="fs-4 pt-2"><?= formatRupiah($totalRealisasi) ?></h3>
                <p>Total Realisasi Laporan</p>
            </div>
            <i class="bi bi-file-text small-box-icon"></i>
            <a href="laporan/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                Kelola Laporan <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>

<!-- Tabel Monitoring Terpadu -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Monitoring Keterkaitan Proker &rarr; Kegiatan &rarr; Proposal &rarr; Laporan</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Divisi</th>
                        <th>Program Kerja</th>
                        <th>Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Status Kegiatan</th>
                        <th>Status Proposal</th>
                        <th class="text-end">Anggaran Proposal</th>
                        <th class="text-end">Realisasi Laporan</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($rekapList)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php foreach ($rekapList as $row): ?>
                    <tr>
                        <td><?= e($row['nama_divisi']) ?></td>
                        <td class="fw-semibold"><a href="program_kerja/detail.php?id=<?= (int)$row['id_proker'] ?>"><?= e($row['nama_proker']) ?></a></td>
                        <td><?= $row['nama_kegiatan'] ? '<a href="kegiatan/detail.php?id=' . (int)$row['id_kegiatan'] . '">' . e($row['nama_kegiatan']) . '</a>' : '<span class="text-muted fst-italic">Belum ada kegiatan</span>' ?></td>
                        <td class="text-nowrap"><?= $row['tanggal_mulai'] ? e($row['tanggal_mulai']) : '-' ?></td>
                        <td><?= $row['status_kegiatan'] ? badgeStatus($row['status_kegiatan']) : '-' ?></td>
                        <td><?= $row['status_proposal'] ? badgeStatus($row['status_proposal']) : '<span class="text-muted">Belum diajukan</span>' ?></td>
                        <td class="text-end text-nowrap"><?= formatRupiah($row['anggaran']) ?></td>
                        <td class="text-end text-nowrap"><?= formatRupiah($row['realisasi_anggaran']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
