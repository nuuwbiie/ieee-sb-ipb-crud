<?php
// pengurus/detail.php — Detail Pengurus beserta relasi dan bawahannya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'pengurus';
$base = '..';

$idDetail = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDetail) {
    setFlash('danger', 'ID Pengurus tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT p.*, m.nama_mahasiswa, m.program_studi, m.angkatan, m.email,
           d.nama_divisi, j.nama_jabatan, j.tingkatan,
           per.tahun_mulai, per.tahun_selesai, per.status AS status_periode,
           ma.nama_mahasiswa AS nama_atasan, ja.nama_jabatan AS jabatan_atasan
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN divisi d ON p.id_divisi = d.id_divisi
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    JOIN periode per ON p.id_periode = per.id_periode
    LEFT JOIN pengurus pa ON p.id_atasan = pa.id_pengurus
    LEFT JOIN mahasiswa ma ON pa.nim = ma.nim
    LEFT JOIN jabatan ja ON pa.id_jabatan = ja.id_jabatan
    WHERE p.id_pengurus = :id
");
$stmt->execute([':id' => $idDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data pengurus tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("
    SELECT p.*, m.nama_mahasiswa, d.nama_divisi, j.nama_jabatan
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN divisi d ON p.id_divisi = d.id_divisi
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    WHERE p.id_atasan = :id
    ORDER BY j.tingkatan ASC, m.nama_mahasiswa ASC
");
$st->execute([':id' => $idDetail]);
$daftarBawahan = $st->fetchAll();

$pageTitle = 'Detail Pengurus';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1"><?= e($detail['nama_mahasiswa']) ?></h5>
    <p class="mb-3"><?= badgeStatus($detail['status']) ?> <span class="text-muted"><?= e($detail['nama_jabatan']) ?> — <?= e($detail['nama_divisi']) ?> &nbsp;|&nbsp; Periode <?= e($detail['tahun_mulai'] . '/' . $detail['tahun_selesai']) ?></span></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">ID Pengurus</th><td><?= (int)$detail['id_pengurus'] ?></td></tr>
            <tr><th>Mahasiswa</th><td><?= e($detail['nama_mahasiswa'] . ' (' . $detail['nim'] . ')') ?></td></tr>
            <tr><th>Program Studi / Angkatan</th><td><?= e($detail['program_studi'] . ' / ' . $detail['angkatan']) ?></td></tr>
            <tr><th>Email</th><td><?= e($detail['email']) ?></td></tr>
            <tr><th>Periode</th><td><?= e($detail['tahun_mulai'] . '/' . $detail['tahun_selesai'] . ' (' . $detail['status_periode'] . ')') ?></td></tr>
            <tr><th>Divisi</th><td><?= e($detail['nama_divisi']) ?></td></tr>
            <tr><th>Jabatan</th><td><?= e($detail['nama_jabatan'] . ' (tingkatan ' . $detail['tingkatan'] . ')') ?></td></tr>
            <tr><th>Atasan</th><td><?= e($detail['nama_atasan'] ? $detail['nama_atasan'] . ' (' . $detail['jabatan_atasan'] . ')' : '-') ?></td></tr>
            <tr><th>Tanggal Mulai</th><td><?= e($detail['tanggal_mulai']) ?></td></tr>
            <tr><th>Tanggal Selesai</th><td><?= e($detail['tanggal_selesai'] ?: '-') ?></td></tr>
            <tr><th>Status</th><td><?= badgeStatus($detail['status']) ?></td></tr>
        </tbody>
    </table>
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?= (int)$detail['id_pengurus'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Pengurus</a>
        <a href="../mahasiswa/detail.php?id=<?= urlencode($detail['nim']) ?>" class="btn btn-info"><i class="bi bi-person"></i> Detail Mahasiswa</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Bawahan Langsung (<?= count($daftarBawahan) ?>)</h3>
    </div>
    <?php if (empty($daftarBawahan)): ?>
        <div class="card-body">
            <p class="text-muted mb-0">Pengurus ini tidak memiliki bawahan langsung.</p>
        </div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Mahasiswa</th>
                    <th>Divisi</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th width="12%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarBawahan as $bw): ?>
                <tr>
                    <td class="fw-semibold"><?= e($bw['nama_mahasiswa']) ?></td>
                    <td><?= e($bw['nama_divisi']) ?></td>
                    <td><?= e($bw['nama_jabatan']) ?></td>
                    <td><?= badgeStatus($bw['status']) ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$bw['id_pengurus'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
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
