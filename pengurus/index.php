<?php
// pengurus/index.php — Daftar Pengurus (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'pengurus';
$base = '..';
$pageTitle = 'Daftar Pengurus';

$pengurusList = $pdo->query("
    SELECT p.*, m.nama_mahasiswa, d.nama_divisi, j.nama_jabatan,
           per.tahun_mulai, per.tahun_selesai, ma.nama_mahasiswa AS nama_atasan
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN divisi d ON p.id_divisi = d.id_divisi
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    JOIN periode per ON p.id_periode = per.id_periode
    LEFT JOIN pengurus pa ON p.id_atasan = pa.id_pengurus
    LEFT JOIN mahasiswa ma ON pa.nim = ma.nim
    ORDER BY per.tahun_mulai DESC, j.tingkatan ASC, m.nama_mahasiswa ASC
")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengurus</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Mahasiswa</th>
                    <th>Divisi</th>
                    <th>Jabatan</th>
                    <th>Periode</th>
                    <th>Atasan</th>
                    <th>Status</th>
                    <th width="18%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($pengurusList)): ?>
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data pengurus.</td></tr>
            <?php else: ?>
                <?php foreach ($pengurusList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_pengurus'] ?></td>
                    <td class="fw-semibold"><?= e($row['nama_mahasiswa']) ?><br><small class="text-muted"><?= e($row['nim']) ?></small></td>
                    <td><?= e($row['nama_divisi']) ?></td>
                    <td><?= e($row['nama_jabatan']) ?></td>
                    <td><?= e($row['tahun_mulai'] . '/' . $row['tahun_selesai']) ?></td>
                    <td><?= e($row['nama_atasan'] ?: '-') ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_pengurus'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= (int)$row['id_pengurus'] ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="delete.php" class="m-0" onsubmit="return konfirmasiHapus('<?= e(addslashes($row['nama_mahasiswa'])) ?>', this)">
                                <input type="hidden" name="aksi_hapus" value="1">
                                <input type="hidden" name="id" value="<?= (int)$row['id_pengurus'] ?>">
                                <button type="submit" class="btn btn-aksi btn-danger" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
