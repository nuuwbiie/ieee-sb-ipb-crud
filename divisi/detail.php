<?php
// divisi/detail.php — Detail Divisi beserta program kerja dan pengurusnya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'divisi';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Divisi tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM divisi WHERE id_divisi = :id");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data divisi tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("
    SELECT pk.*, per.tahun_mulai, per.tahun_selesai
    FROM program_kerja pk
    JOIN periode per ON pk.id_periode = per.id_periode
    WHERE pk.id_divisi = :id
    ORDER BY pk.id_proker ASC
");
$st->execute([':id' => $idDetail]);
$daftarProker = $st->fetchAll();

$st = $pdo->prepare("
    SELECT p.*, m.nama_mahasiswa, j.nama_jabatan, per.tahun_mulai, per.tahun_selesai
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    JOIN periode per ON p.id_periode = per.id_periode
    WHERE p.id_divisi = :id
    ORDER BY per.tahun_mulai DESC, j.tingkatan ASC, m.nama_mahasiswa ASC
");
$st->execute([':id' => $idDetail]);
$daftarPengurus = $st->fetchAll();

$pageTitle = 'Detail Divisi';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1"><?= e($detail['nama_divisi']) ?></h5>
    <p class="mb-3 text-muted"><?= e($detail['bidang_vp'] ?: '-') ?></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Divisi</th><td><?= (int)$detail['id_divisi'] ?></td></tr>
            <tr><th>Nama Divisi</th><td><?= e($detail['nama_divisi']) ?></td></tr>
            <tr><th>Sub Divisi</th><td><?= e($detail['sub_divisi'] ?: '-') ?></td></tr>
            <tr><th>Bidang VP</th><td><?= e($detail['bidang_vp'] ?: '-') ?></td></tr>
            <tr><th>Deskripsi</th><td><?= e($detail['deskripsi'] ?: '-') ?></td></tr>
            <tr><th>Jumlah Program Kerja</th><td><?= count($daftarProker) ?></td></tr>
            <tr><th>Jumlah Pengurus</th><td><?= count($daftarPengurus) ?></td></tr>
        </tbody>
    </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Program Kerja Divisi Ini (<?= count($daftarProker) ?>)</h3>
    </div>
    <?php if (empty($daftarProker)): ?>
        <div class="card-body"><p class="text-muted mb-0">Belum ada program kerja pada divisi ini.</p></div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama Program Kerja</th><th>Periode</th><th>Status</th><th width="12%" class="text-center">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftarProker as $pk): ?>
                <tr>
                    <td class="fw-semibold"><?= e($pk['nama_proker']) ?></td>
                    <td><?= e($pk['tahun_mulai'] . '/' . $pk['tahun_selesai']) ?></td>
                    <td><?= badgeStatus($pk['status']) ?></td>
                    <td><div class="d-flex justify-content-center">
                        <a href="../program_kerja/detail.php?id=<?= (int)$pk['id_proker'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Pengurus Divisi Ini (<?= count($daftarPengurus) ?>)</h3>
    </div>
    <?php if (empty($daftarPengurus)): ?>
        <div class="card-body"><p class="text-muted mb-0">Belum ada pengurus pada divisi ini.</p></div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama Mahasiswa</th><th>Jabatan</th><th>Periode</th><th>Status</th><th width="12%" class="text-center">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftarPengurus as $pg): ?>
                <tr>
                    <td class="fw-semibold"><?= e($pg['nama_mahasiswa']) ?></td>
                    <td><?= e($pg['nama_jabatan']) ?></td>
                    <td><?= e($pg['tahun_mulai'] . '/' . $pg['tahun_selesai']) ?></td>
                    <td><?= badgeStatus($pg['status']) ?></td>
                    <td><div class="d-flex justify-content-center">
                        <a href="../pengurus/detail.php?id=<?= (int)$pg['id_pengurus'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                    </div></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
