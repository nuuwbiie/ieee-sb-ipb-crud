<?php
// index.php — Dashboard Siklus Program Kerja & Kegiatan (halaman utama)
require_once __DIR__ . '/config/db.php';
$activeMenu = 'dashboard';
$base = '.';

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

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard Siklus Program Kerja & Kegiatan</h3>
        <p class="text-muted mb-0">Alur Proses Bisnis: <strong>Program Kerja &rarr; Kegiatan &rarr; Proposal &rarr; Laporan</strong></p>
    </div>
</div>

<!-- Kartu Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <small class="text-muted">Total Program Kerja</small>
            <h3 class="fw-bold mb-0"><?= (int)$totalProker ?></h3>
            <a href="program_kerja/" class="small text-decoration-none mt-1">Kelola Proker &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <small class="text-muted">Total Kegiatan</small>
            <h3 class="fw-bold mb-0"><?= (int)$totalKegiatan ?></h3>
            <a href="kegiatan/" class="small text-decoration-none mt-1">Kelola Kegiatan &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <small class="text-muted">Anggaran Proposal Disetujui</small>
            <h5 class="fw-bold mb-0 mt-1"><?= formatRupiah($totalAnggaran) ?></h5>
            <a href="proposal/" class="small text-decoration-none mt-1">Kelola Proposal &rarr;</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-success">
            <small class="text-muted">Total Realisasi Laporan</small>
            <h5 class="fw-bold mb-0 mt-1"><?= formatRupiah($totalRealisasi) ?></h5>
            <a href="laporan/" class="small text-decoration-none mt-1">Kelola Laporan &rarr;</a>
        </div>
    </div>
</div>

<!-- Tabel Monitoring Terpadu -->
<div class="card p-4">
    <h5 class="fw-bold mb-3">Monitoring Keterkaitan Proker &rarr; Kegiatan &rarr; Proposal &rarr; Laporan</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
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
                    <td><?= $row['tanggal_mulai'] ? e($row['tanggal_mulai']) : '-' ?></td>
                    <td><?= $row['status_kegiatan'] ? badgeStatus($row['status_kegiatan']) : '-' ?></td>
                    <td><?= $row['status_proposal'] ? badgeStatus($row['status_proposal']) : '<span class="text-muted">Belum diajukan</span>' ?></td>
                    <td class="text-end"><?= formatRupiah($row['anggaran']) ?></td>
                    <td class="text-end"><?= formatRupiah($row['realisasi_anggaran']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
