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

$pageTitle = 'Detail Program Kerja';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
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
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?= (int)$detail['id_proker'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Program Kerja</a>
        <a href="../kegiatan/create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kegiatan di Proker Ini</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Kegiatan dalam Program Kerja Ini (<?= count($detailKegiatan) ?>)</h3>
    </div>
    <?php if (empty($detailKegiatan)): ?>
        <div class="card-body">
            <p class="text-muted mb-0">Belum ada kegiatan di program kerja ini.</p>
        </div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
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
                    <td>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="../kegiatan/detail.php?id=<?= (int)$kg['id_kegiatan'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="../kegiatan/edit.php?id=<?= (int)$kg['id_kegiatan'] ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
