<?php
// jabatan/index.php — Daftar Jabatan (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'jabatan';
$base = '..';
$pageTitle = 'Daftar Jabatan';

$jabatanList = $pdo->query("
    SELECT j.*,
           (SELECT COUNT(*) FROM pengurus p WHERE p.id_jabatan = j.id_jabatan) AS jumlah_pengurus
    FROM jabatan j
    ORDER BY j.tingkatan ASC, j.nama_jabatan ASC
")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Jabatan</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Jabatan</th>
                    <th>Tingkatan</th>
                    <th>Jumlah Pengurus</th>
                    <th width="22%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($jabatanList)): ?>
                <tr><td colspan="5" class="text-center text-muted">Tidak ada data jabatan.</td></tr>
            <?php else: ?>
                <?php foreach ($jabatanList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_jabatan'] ?></td>
                    <td class="fw-semibold"><?= e($row['nama_jabatan']) ?></td>
                    <td><?= (int)$row['tingkatan'] ?></td>
                    <td><?= (int)$row['jumlah_pengurus'] ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_jabatan'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= (int)$row['id_jabatan'] ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="delete.php" class="m-0" onsubmit="return konfirmasiHapus('<?= e(addslashes($row['nama_jabatan'])) ?>', this)">
                                <input type="hidden" name="aksi_hapus" value="1">
                                <input type="hidden" name="id" value="<?= (int)$row['id_jabatan'] ?>">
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
