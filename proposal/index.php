<?php
// proposal/index.php — Daftar Proposal Anggaran Kegiatan (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proposal';
$base = '..';
$pageTitle = 'Daftar Proposal Anggaran Kegiatan';

$sql = "
    SELECT pr.*, k.nama_kegiatan, pk.nama_proker
    FROM proposal pr
    JOIN kegiatan k ON pr.id_kegiatan = k.id_kegiatan
    JOIN program_kerja pk ON k.id_proker = pk.id_proker
    ORDER BY pr.tanggal_pengajuan DESC
";
$proposalList = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Ajukan Proposal</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Kegiatan</th>
                    <th>Tgl Pengajuan</th>
                    <th>Tgl Persetujuan</th>
                    <th class="text-end">Anggaran</th>
                    <th>Status</th>
                    <th width="22%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($proposalList)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada data proposal.</td></tr>
            <?php else: ?>
                <?php foreach ($proposalList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_proposal'] ?></td>
                    <td>
                        <span class="fw-semibold"><?= e($row['nama_kegiatan']) ?></span><br>
                        <small class="text-muted">Proker: <?= e($row['nama_proker']) ?></small>
                    </td>
                    <td><?= e($row['tanggal_pengajuan']) ?></td>
                    <td><?= e($row['tanggal_persetujuan'] ?: '-') ?></td>
                    <td class="text-end fw-semibold"><?= formatRupiah($row['anggaran']) ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_proposal'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= (int)$row['id_proposal'] ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="delete.php" class="m-0" onsubmit="return konfirmasiHapus('Proposal <?= e(addslashes($row['nama_kegiatan'])) ?>', this)">
                                <input type="hidden" name="aksi_hapus" value="1">
                                <input type="hidden" name="id" value="<?= (int)$row['id_proposal'] ?>">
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
