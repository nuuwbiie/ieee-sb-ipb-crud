<?php
// proposal/detail.php — Detail Proposal
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proposal';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Proposal tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT pr.*, k.nama_kegiatan, k.status AS status_kegiatan, k.id_proker,
           pk.nama_proker,
           CASE WHEN ki.id_kegiatan IS NOT NULL THEN 'Internal'
                WHEN ke.id_kegiatan IS NOT NULL THEN 'Eksternal' ELSE '-' END AS jenis_kegiatan
    FROM proposal pr
    JOIN kegiatan k ON pr.id_kegiatan = k.id_kegiatan
    JOIN program_kerja pk ON k.id_proker = pk.id_proker
    LEFT JOIN kegiatan_internal ki ON ki.id_kegiatan = k.id_kegiatan
    LEFT JOIN kegiatan_eksternal ke ON ke.id_kegiatan = k.id_kegiatan
    WHERE pr.id_proposal = :id
");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data proposal tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$pageTitle = 'Detail Proposal';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1">Proposal: <?= e($detail['nama_kegiatan']) ?></h5>
    <p class="mb-3"><?= badgeStatus($detail['status']) ?> <span class="text-muted">Program Kerja: <a href="../program_kerja/detail.php?id=<?= (int)$detail['id_proker'] ?>"><?= e($detail['nama_proker']) ?></a></span></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Proposal</th><td><?= (int)$detail['id_proposal'] ?></td></tr>
            <tr><th>Kegiatan</th><td><a href="../kegiatan/detail.php?id=<?= (int)$detail['id_kegiatan'] ?>"><?= e($detail['nama_kegiatan']) ?></a> <span class="badge bg-<?= $detail['jenis_kegiatan'] === 'Internal' ? 'info text-dark' : ($detail['jenis_kegiatan'] === 'Eksternal' ? 'warning text-dark' : 'secondary') ?>"><?= e($detail['jenis_kegiatan']) ?></span> <small class="text-muted">(Status kegiatan: <?= e($detail['status_kegiatan']) ?>)</small></td></tr>
            <tr><th>Tanggal Pengajuan</th><td><?= e($detail['tanggal_pengajuan']) ?></td></tr>
            <tr><th>Tanggal Persetujuan</th><td><?= e($detail['tanggal_persetujuan'] ?: '-') ?></td></tr>
            <tr><th>Anggaran</th><td class="fw-semibold"><?= formatRupiah($detail['anggaran']) ?></td></tr>
            <tr><th>Catatan / Rincian Anggaran</th><td><?= e($detail['catatan'] ?: '-') ?></td></tr>
        </tbody>
    </table>
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?= (int)$detail['id_proposal'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Proposal</a>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
