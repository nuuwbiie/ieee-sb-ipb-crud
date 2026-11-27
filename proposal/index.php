<?php
// proposal/index.php — Daftar Proposal Anggaran Kegiatan (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proposal';
$base = '..';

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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Proposal Anggaran Kegiatan</h4>
    <a href="create.php" class="btn btn-primary">+ Ajukan Proposal</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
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
                    <td class="text-center">
                        <a href="detail.php?id=<?= (int)$row['id_proposal'] ?>" class="btn btn-sm btn-info">Detail</a>
                        <a href="edit.php?id=<?= (int)$row['id_proposal'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="delete.php" class="d-inline" onsubmit="return konfirmasiHapus('Proposal <?= e(addslashes($row['nama_kegiatan'])) ?>')">
                            <input type="hidden" name="aksi_hapus" value="1">
                            <input type="hidden" name="id" value="<?= (int)$row['id_proposal'] ?>">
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
