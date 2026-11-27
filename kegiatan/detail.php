<?php
// kegiatan/detail.php — Detail Kegiatan beserta proposal & laporannya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'kegiatan';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Kegiatan tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT k.*,
           CASE WHEN ki.id_kegiatan IS NOT NULL THEN 'Internal'
                WHEN ke.id_kegiatan IS NOT NULL THEN 'Eksternal' ELSE '-' END AS jenis,
           ki.target_internal, ki.sifat_kehadiran,
           ke.biaya_tiket, ke.mitra_kolaborasi,
           pk.nama_proker, d.nama_divisi
    FROM kegiatan k
    JOIN program_kerja pk ON k.id_proker = pk.id_proker
    JOIN divisi d ON pk.id_divisi = d.id_divisi
    LEFT JOIN kegiatan_internal ki ON ki.id_kegiatan = k.id_kegiatan
    LEFT JOIN kegiatan_eksternal ke ON ke.id_kegiatan = k.id_kegiatan
    WHERE k.id_kegiatan = :id
");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data kegiatan tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("SELECT * FROM proposal WHERE id_kegiatan = :id");
$st->execute([':id' => $idDetail]);
$detailProposal = $st->fetch();
$st = $pdo->prepare("SELECT * FROM laporan WHERE id_kegiatan = :id");
$st->execute([':id' => $idDetail]);
$detailLaporan = $st->fetch();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Detail Kegiatan</h4>
    <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
</div>

<div class="card p-4 mb-3">
    <h5 class="fw-bold mb-1"><?= e($detail['nama_kegiatan']) ?></h5>
    <p class="mb-3"><?= badgeStatus($detail['status']) ?> <span class="badge bg-<?= $detail['jenis'] === 'Internal' ? 'info text-dark' : ($detail['jenis'] === 'Eksternal' ? 'warning text-dark' : 'secondary') ?>"><?= e($detail['jenis']) ?></span></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Kegiatan</th><td><?= (int)$detail['id_kegiatan'] ?></td></tr>
            <tr><th>Program Kerja</th><td><a href="../program_kerja/detail.php?id=<?= (int)$detail['id_proker'] ?>"><?= e($detail['nama_proker']) ?></a> <small class="text-muted">(<?= e($detail['nama_divisi']) ?>)</small></td></tr>
            <tr><th>Tanggal Pelaksanaan</th><td><?= e($detail['tanggal_mulai']) ?><?= ($detail['tanggal_selesai'] && $detail['tanggal_selesai'] !== $detail['tanggal_mulai']) ? ' s.d. ' . e($detail['tanggal_selesai']) : '' ?></td></tr>
            <tr><th>Lokasi</th><td><?= e($detail['lokasi'] ?: '-') ?></td></tr>
            <tr><th>Deskripsi</th><td><?= e($detail['deskripsi'] ?: '-') ?></td></tr>
            <?php if ($detail['jenis'] === 'Internal'): ?>
            <tr><th>Target Internal</th><td><?= e($detail['target_internal'] ?: '-') ?></td></tr>
            <tr><th>Sifat Kehadiran</th><td><?= e($detail['sifat_kehadiran'] ?: '-') ?></td></tr>
            <?php elseif ($detail['jenis'] === 'Eksternal'): ?>
            <tr><th>Biaya Tiket</th><td><?= $detail['biaya_tiket'] !== null ? formatRupiah($detail['biaya_tiket']) : '-' ?></td></tr>
            <tr><th>Mitra Kolaborasi</th><td><?= e($detail['mitra_kolaborasi'] ?: '-') ?></td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="mt-3">
        <a href="edit.php?id=<?= (int)$detail['id_kegiatan'] ?>" class="btn btn-warning">Edit Kegiatan</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h6 class="fw-bold">Proposal</h6>
            <?php if ($detailProposal): ?>
                <p class="mb-1">Status: <?= badgeStatus($detailProposal['status']) ?></p>
                <p class="mb-1">Anggaran: <?= formatRupiah($detailProposal['anggaran']) ?></p>
                <p class="mb-2 text-muted small">Diajukan: <?= e($detailProposal['tanggal_pengajuan']) ?></p>
                <a href="../proposal/detail.php?id=<?= (int)$detailProposal['id_proposal'] ?>" class="btn btn-sm btn-info">Lihat Proposal</a>
            <?php else: ?>
                <p class="text-muted mb-2">Belum ada proposal untuk kegiatan ini.</p>
                <a href="../proposal/create.php" class="btn btn-sm btn-primary">Ajukan Proposal</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <h6 class="fw-bold">Laporan</h6>
            <?php if ($detailLaporan): ?>
                <p class="mb-1">Tanggal: <?= e($detailLaporan['tanggal_laporan']) ?></p>
                <p class="mb-2">Realisasi: <?= formatRupiah($detailLaporan['realisasi_anggaran']) ?></p>
                <a href="../laporan/detail.php?id=<?= (int)$detailLaporan['id_laporan'] ?>" class="btn btn-sm btn-info">Lihat Laporan</a>
            <?php elseif ($detail['status'] === 'Selesai'): ?>
                <p class="text-muted mb-2">Belum ada laporan untuk kegiatan ini.</p>
                <a href="../laporan/create.php" class="btn btn-sm btn-primary">Buat Laporan</a>
            <?php else: ?>
                <p class="text-muted mb-0">Laporan baru bisa dibuat setelah status kegiatan Selesai (saat ini: <?= e($detail['status']) ?>).</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
