<?php
// jabatan/detail.php — Detail Jabatan beserta pengurus yang memegangnya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'jabatan';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Jabatan tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM jabatan WHERE id_jabatan = :id");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data jabatan tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("
    SELECT p.*, m.nama_mahasiswa, d.nama_divisi, per.tahun_mulai, per.tahun_selesai
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN divisi d ON p.id_divisi = d.id_divisi
    JOIN periode per ON p.id_periode = per.id_periode
    WHERE p.id_jabatan = :id
    ORDER BY per.tahun_mulai DESC, m.nama_mahasiswa ASC
");
$st->execute([':id' => $idDetail]);
$daftarPengurus = $st->fetchAll();

$pageTitle = 'Detail Jabatan';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1"><?= e($detail['nama_jabatan']) ?></h5>
    <p class="mb-3 text-muted">Tingkatan <?= (int)$detail['tingkatan'] ?></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Jabatan</th><td><?= (int)$detail['id_jabatan'] ?></td></tr>
            <tr><th>Nama Jabatan</th><td><?= e($detail['nama_jabatan']) ?></td></tr>
            <tr><th>Tingkatan</th><td><?= (int)$detail['tingkatan'] ?></td></tr>
        </tbody>
    </table>
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?= (int)$detail['id_jabatan'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Jabatan</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Pengurus dengan Jabatan Ini (<?= count($daftarPengurus) ?>)</h3>
    </div>
    <?php if (empty($daftarPengurus)): ?>
        <div class="card-body">
            <p class="text-muted mb-0">Belum ada pengurus dengan jabatan ini.</p>
        </div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <th>Divisi</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th width="12%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarPengurus as $pg): ?>
                <tr>
                    <td class="fw-semibold"><?= e($pg['nama_mahasiswa']) ?></td>
                    <td><?= e($pg['nama_divisi']) ?></td>
                    <td><?= e($pg['tahun_mulai'] . '/' . $pg['tahun_selesai']) ?></td>
                    <td><?= badgeStatus($pg['status']) ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="../pengurus/detail.php?id=<?= (int)$pg['id_pengurus'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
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
