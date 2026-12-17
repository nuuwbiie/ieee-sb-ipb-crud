<?php
// periode/detail.php — Detail Periode beserta program kerja dan pengurusnya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'periode';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Periode tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM periode WHERE id_periode = :id");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data periode tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("
    SELECT pk.*, d.nama_divisi
    FROM program_kerja pk
    JOIN divisi d ON pk.id_divisi = d.id_divisi
    WHERE pk.id_periode = :id
    ORDER BY pk.id_proker ASC
");
$st->execute([':id' => $idDetail]);
$daftarProker = $st->fetchAll();

$st = $pdo->prepare("
    SELECT p.*, m.nama_mahasiswa, d.nama_divisi, j.nama_jabatan
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN divisi d ON p.id_divisi = d.id_divisi
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    WHERE p.id_periode = :id
    ORDER BY j.tingkatan ASC, m.nama_mahasiswa ASC
");
$st->execute([':id' => $idDetail]);
$daftarPengurus = $st->fetchAll();

$pageTitle = 'Detail Periode';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1">Periode <?= e($detail['tahun_mulai'] . '/' . $detail['tahun_selesai']) ?></h5>
    <p class="mb-3"><?= badgeStatus($detail['status']) ?></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Periode</th><td><?= (int)$detail['id_periode'] ?></td></tr>
            <tr><th>Tahun Mulai</th><td><?= (int)$detail['tahun_mulai'] ?></td></tr>
            <tr><th>Tahun Selesai</th><td><?= (int)$detail['tahun_selesai'] ?></td></tr>
            <tr><th>Jumlah Anggota</th><td><?= (int)$detail['jumlah_anggota'] ?></td></tr>
            <tr><th>Status</th><td><?= badgeStatus($detail['status']) ?></td></tr>
            <tr><th>Jumlah Program Kerja</th><td><?= count($daftarProker) ?></td></tr>
            <tr><th>Jumlah Pengurus</th><td><?= count($daftarPengurus) ?></td></tr>
        </tbody>
    </table>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title">Program Kerja Periode Ini (<?= count($daftarProker) ?>)</h3>
    </div>
    <?php if (empty($daftarProker)): ?>
        <div class="card-body"><p class="text-muted mb-0">Belum ada program kerja pada periode ini.</p></div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama Program Kerja</th><th>Divisi</th><th>Status</th><th width="12%" class="text-center">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftarProker as $pk): ?>
                <tr>
                    <td class="fw-semibold"><?= e($pk['nama_proker']) ?></td>
                    <td><?= e($pk['nama_divisi']) ?></td>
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
        <h3 class="card-title">Pengurus Periode Ini (<?= count($daftarPengurus) ?>)</h3>
    </div>
    <?php if (empty($daftarPengurus)): ?>
        <div class="card-body"><p class="text-muted mb-0">Belum ada pengurus pada periode ini.</p></div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nama Mahasiswa</th><th>Divisi</th><th>Jabatan</th><th>Status</th><th width="12%" class="text-center">Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftarPengurus as $pg): ?>
                <tr>
                    <td class="fw-semibold"><?= e($pg['nama_mahasiswa']) ?></td>
                    <td><?= e($pg['nama_divisi']) ?></td>
                    <td><?= e($pg['nama_jabatan']) ?></td>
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
