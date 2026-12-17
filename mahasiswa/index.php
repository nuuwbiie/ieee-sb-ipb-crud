<?php
// mahasiswa/index.php — Daftar Mahasiswa (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'mahasiswa';
$base = '..';
$pageTitle = 'Daftar Mahasiswa';

$mahasiswaList = $pdo->query("
    SELECT m.*,
           (SELECT COUNT(*) FROM pengurus p WHERE p.nim = m.nim) AS jumlah_pengurus
    FROM mahasiswa m
    ORDER BY m.nama_mahasiswa ASC
")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Mahasiswa</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Angkatan</th>
                    <th>Program Studi</th>
                    <th>Email</th>
                    <th width="18%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($mahasiswaList)): ?>
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data mahasiswa.</td></tr>
            <?php else: ?>
                <?php foreach ($mahasiswaList as $row): ?>
                <tr>
                    <td><?= e($row['nim']) ?></td>
                    <td class="fw-semibold"><?= e($row['nama_mahasiswa']) ?></td>
                    <td><?= e($row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan') ?></td>
                    <td><?= (int)$row['angkatan'] ?></td>
                    <td><?= e($row['program_studi']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= urlencode($row['nim']) ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= urlencode($row['nim']) ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="delete.php" class="m-0" onsubmit="return konfirmasiHapus('<?= e(addslashes($row['nama_mahasiswa'])) ?>', this)">
                                <input type="hidden" name="aksi_hapus" value="1">
                                <input type="hidden" name="id" value="<?= e($row['nim']) ?>">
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
