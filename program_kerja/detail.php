<?php
// program_kerja/detail.php — Detail Program Kerja beserta daftar kegiatannya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proker';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Program Kerja tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT pk.*, d.nama_divisi, p.tahun_mulai, p.tahun_selesai
    FROM program_kerja pk
    JOIN divisi d ON pk.id_divisi = d.id_divisi
    JOIN periode p ON pk.id_periode = p.id_periode
    WHERE pk.id_proker = :id
");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data program kerja tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("
    SELECT k.*,
           CASE WHEN ki.id_kegiatan IS NOT NULL THEN 'Internal'
                WHEN ke.id_kegiatan IS NOT NULL THEN 'Eksternal' ELSE '-' END AS jenis
    FROM kegiatan k
    LEFT JOIN kegiatan_internal ki ON ki.id_kegiatan = k.id_kegiatan
    LEFT JOIN kegiatan_eksternal ke ON ke.id_kegiatan = k.id_kegiatan
    WHERE k.id_proker = :id
    ORDER BY k.tanggal_mulai ASC, k.id_kegiatan ASC
");
$st->execute([':id' => $idDetail]);
$detailKegiatan = $st->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Detail Program Kerja</h4>
    <a href="index.php" class="btn btn-secondary">Kembali ke Daftar</a>
</div>

<div class="card p-4 mb-3">
    <h5 class="fw-bold mb-1"><?= e($detail['nama_proker']) ?></h5>
    <p class="mb-3"><?= badgeStatus($detail['status']) ?> <span class="text-muted"><?= e($detail['nama_divisi']) ?> &nbsp;|&nbsp; Periode <?= e($detail['tahun_mulai'] . '/' . $detail['tahun_selesai']) ?></span></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Program Kerja</th><td><?= (int)$detail['id_proker'] ?></td></tr>
            <tr><th>Divisi</th><td><?= e($detail['nama_divisi']) ?></td></tr>
            <tr><th>Periode</th><td><?= e($detail['tahun_mulai'] . '/' . $detail['tahun_selesai']) ?></td></tr>
            <tr><th>Deskripsi</th><td><?= e($detail['deskripsi'] ?: '-') ?></td></tr>
            <tr><th>Target / Indikator</th><td><?= e($detail['target'] ?: '-') ?></td></tr>
        </tbody>
    </table>
    <div class="mt-3">
        <a href="edit.php?id=<?= (int)$detail['id_proker'] ?>" class="btn btn-warning">Edit Program Kerja</a>
        <a href="../kegiatan/create.php" class="btn btn-primary">+ Tambah Kegiatan di Proker Ini</a>
    </div>
</div>

<div class="card p-3">
    <h6 class="fw-bold mb-3">Kegiatan dalam Program Kerja Ini (<?= count($detailKegiatan) ?>)</h6>
    <?php if (empty($detailKegiatan)): ?>
        <p class="text-muted mb-0">Belum ada kegiatan di program kerja ini.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Kegiatan</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th width="18%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detailKegiatan as $kg): ?>
                <tr>
                    <td><?= (int)$kg['id_kegiatan'] ?></td>
                    <td class="fw-semibold"><?= e($kg['nama_kegiatan']) ?></td>
                    <td><span class="badge bg-<?= $kg['jenis'] === 'Internal' ? 'info text-dark' : ($kg['jenis'] === 'Eksternal' ? 'warning text-dark' : 'secondary') ?>"><?= e($kg['jenis']) ?></span></td>
                    <td><?= e($kg['tanggal_mulai']) ?></td>
                    <td><?= badgeStatus($kg['status']) ?></td>
                    <td class="text-center">
                        <a href="../kegiatan/detail.php?id=<?= (int)$kg['id_kegiatan'] ?>" class="btn btn-sm btn-info">Detail</a>
                        <a href="../kegiatan/edit.php?id=<?= (int)$kg['id_kegiatan'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
