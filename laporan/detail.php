<?php
// laporan/detail.php — Detail Laporan
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'laporan';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Laporan tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT l.*, k.nama_kegiatan, k.status AS status_kegiatan, k.id_proker,
           pk.nama_proker, pr.anggaran AS anggaran_proposal, pr.id_proposal
    FROM laporan l
    JOIN kegiatan k ON l.id_kegiatan = k.id_kegiatan
    JOIN program_kerja pk ON k.id_proker = pk.id_proker
    LEFT JOIN proposal pr ON pr.id_kegiatan = k.id_kegiatan
    WHERE l.id_laporan = :id
");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data laporan tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$pageTitle = 'Detail Laporan';

require_once __DIR__ . '/../layout/header.php';
?>

<?php $selisihDetail = $detail['anggaran_proposal'] !== null ? ((float)$detail['anggaran_proposal'] - (float)$detail['realisasi_anggaran']) : null; ?>
<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1">Laporan: <?= e($detail['nama_kegiatan']) ?></h5>
    <p class="mb-3 text-muted">Program Kerja: <a href="../program_kerja/detail.php?id=<?= (int)$detail['id_proker'] ?>"><?= e($detail['nama_proker']) ?></a> &nbsp;|&nbsp; Status Kegiatan: <?= badgeStatus($detail['status_kegiatan']) ?></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Laporan</th><td><?= (int)$detail['id_laporan'] ?></td></tr>
            <tr><th>Kegiatan</th><td><a href="../kegiatan/detail.php?id=<?= (int)$detail['id_kegiatan'] ?>"><?= e($detail['nama_kegiatan']) ?></a></td></tr>
            <tr><th>Tanggal Laporan</th><td><?= e($detail['tanggal_laporan']) ?></td></tr>
            <tr><th>Anggaran Proposal</th><td><?= formatRupiah($detail['anggaran_proposal']) ?></td></tr>
            <tr><th>Realisasi Anggaran</th><td class="fw-semibold"><?= formatRupiah($detail['realisasi_anggaran']) ?></td></tr>
            <tr><th>Selisih (Anggaran &minus; Realisasi)</th><td><?php if ($selisihDetail !== null): ?><span class="<?= $selisihDetail >= 0 ? 'text-success' : 'text-danger fw-bold' ?>"><?= formatRupiah($selisihDetail) ?></span><?php else: ?>-<?php endif; ?></td></tr>
            <tr><th>Ringkasan Pelaksanaan</th><td><?= e($detail['ringkasan'] ?: '-') ?></td></tr>
            <tr><th>Hasil Kegiatan / Capaian</th><td><?= e($detail['hasil_kegiatan'] ?: '-') ?></td></tr>
            <tr><th>Evaluasi &amp; Kendala</th><td><?= e($detail['evaluasi'] ?: '-') ?></td></tr>
        </tbody>
    </table>
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?= (int)$detail['id_laporan'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Laporan</a>
        <?php if ($detail['id_proposal']): ?>
        <a href="../proposal/detail.php?id=<?= (int)$detail['id_proposal'] ?>" class="btn btn-info"><i class="bi bi-eye"></i> Lihat Proposal Terkait</a>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
