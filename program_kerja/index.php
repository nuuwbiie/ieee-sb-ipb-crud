<?php
// program_kerja/index.php — Daftar Program Kerja (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proker';
$base = '..';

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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Program Kerja</h4>
    <a href="create.php" class="btn btn-primary">+ Tambah Program Kerja</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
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
                    <td class="text-center">
                        <a href="detail.php?id=<?= (int)$row['id_proker'] ?>" class="btn btn-sm btn-info">Detail</a>
                        <a href="edit.php?id=<?= (int)$row['id_proker'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="delete.php" class="d-inline" onsubmit="return konfirmasiHapus('<?= e(addslashes($row['nama_proker'])) ?>')">
                            <input type="hidden" name="aksi_hapus" value="1">
                            <input type="hidden" name="id" value="<?= (int)$row['id_proker'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
