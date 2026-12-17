<?php
// mahasiswa/detail.php — Detail Mahasiswa beserta riwayat kepengurusannya
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'mahasiswa';
$base = '..';

$nimDetail = trim($_GET['id'] ?? '');
if ($nimDetail === '') {
    setFlash('danger', 'NIM mahasiswa tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = :nim");
$stmt->execute([':nim' => $nimDetail]);
$detail = $stmt->fetch();
if (!$detail) {
    setFlash('danger', 'Data mahasiswa tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$st = $pdo->prepare("
    SELECT p.*, d.nama_divisi, j.nama_jabatan, per.tahun_mulai, per.tahun_selesai,
           ma.nama_mahasiswa AS nama_atasan
    FROM pengurus p
    JOIN divisi d ON p.id_divisi = d.id_divisi
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    JOIN periode per ON p.id_periode = per.id_periode
    LEFT JOIN pengurus pa ON p.id_atasan = pa.id_pengurus
    LEFT JOIN mahasiswa ma ON pa.nim = ma.nim
    WHERE p.nim = :nim
    ORDER BY per.tahun_mulai DESC, p.tanggal_mulai DESC
");
$st->execute([':nim' => $nimDetail]);
$riwayatPengurus = $st->fetchAll();

$pageTitle = 'Detail Mahasiswa';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>
</div>

<div class="card mb-3">
    <div class="card-body">
    <h5 class="fw-bold mb-1"><?= e($detail['nama_mahasiswa']) ?></h5>
    <p class="mb-3 text-muted">NIM <?= e($detail['nim']) ?> &nbsp;|&nbsp; <?= e($detail['program_studi']) ?> Angkatan <?= (int)$detail['angkatan'] ?></p>
    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr><th width="25%">NIM</th><td><?= e($detail['nim']) ?></td></tr>
            <tr><th>Nama Mahasiswa</th><td><?= e($detail['nama_mahasiswa']) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($detail['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') ?></td></tr>
            <tr><th>Angkatan</th><td><?= (int)$detail['angkatan'] ?></td></tr>
            <tr><th>Program Studi</th><td><?= e($detail['program_studi']) ?></td></tr>
            <tr><th>Fakultas</th><td><?= e($detail['fakultas']) ?></td></tr>
            <tr><th>Email</th><td><?= e($detail['email']) ?></td></tr>
            <tr><th>Nomor Telepon</th><td><?= e($detail['no_telepon'] ?: '-') ?></td></tr>
        </tbody>
    </table>
    </div>
    <div class="card-footer">
        <a href="edit.php?id=<?= urlencode($detail['nim']) ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit Mahasiswa</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Kepengurusan (<?= count($riwayatPengurus) ?>)</h3>
    </div>
    <?php if (empty($riwayatPengurus)): ?>
        <div class="card-body">
            <p class="text-muted mb-0">Mahasiswa ini belum tercatat sebagai pengurus.</p>
        </div>
    <?php else: ?>
    <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Divisi</th>
                    <th>Jabatan</th>
                    <th>Atasan</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                    <th width="12%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayatPengurus as $pg): ?>
                <tr>
                    <td><?= e($pg['tahun_mulai'] . '/' . $pg['tahun_selesai']) ?></td>
                    <td><?= e($pg['nama_divisi']) ?></td>
                    <td><?= e($pg['nama_jabatan']) ?></td>
                    <td><?= e($pg['nama_atasan'] ?: '-') ?></td>
                    <td><?= e($pg['tanggal_mulai']) ?></td>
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
