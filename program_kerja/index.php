<?php
// program_kerja/index.php — Daftar Program Kerja (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proker';
$base = '..';
$pageTitle = 'Daftar Program Kerja';

$sql = "
    SELECT pk.*, d.nama_divisi, p.tahun_mulai, p.tahun_selesai
    FROM program_kerja pk
    JOIN divisi d ON pk.id_divisi = d.id_divisi
    JOIN periode p ON pk.id_periode = p.id_periode
    ORDER BY pk.id_proker ASC
";
$prokerList = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Program Kerja</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Program Kerja</th>
                    <th>Divisi</th>
                    <th>Periode</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th width="22%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($prokerList)): ?>
                <tr><td colspan="7" class="text-center text-muted">Tidak ada data program kerja.</td></tr>
            <?php else: ?>
                <?php foreach ($prokerList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_proker'] ?></td>
                    <td class="fw-semibold"><?= e($row['nama_proker']) ?></td>
                    <td><?= e($row['nama_divisi']) ?></td>
                    <td><?= e($row['tahun_mulai'] . '/' . $row['tahun_selesai']) ?></td>
                    <td><?= e($row['deskripsi'] ?: '-') ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_proker'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= (int)$row['id_proker'] ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="delete.php" class="m-0" onsubmit="return konfirmasiHapus('<?= e(addslashes($row['nama_proker'])) ?>', this)">
                                <input type="hidden" name="aksi_hapus" value="1">
                                <input type="hidden" name="id" value="<?= (int)$row['id_proker'] ?>">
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
