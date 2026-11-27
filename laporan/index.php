<?php
// laporan/index.php — Daftar Laporan Pertanggungjawaban (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'laporan';
$base = '..';

$sql = "
    SELECT l.*, k.nama_kegiatan, pr.anggaran AS anggaran_proposal
    FROM laporan l
    JOIN kegiatan k ON l.id_kegiatan = k.id_kegiatan
    LEFT JOIN proposal pr ON pr.id_kegiatan = k.id_kegiatan
    ORDER BY l.tanggal_laporan DESC
";
$laporanList = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Laporan Pertanggungjawaban (LPJ)</h4>
    <a href="create.php" class="btn btn-primary">+ Buat Laporan Kegiatan</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal Laporan</th>
                    <th class="text-end">Anggaran Proposal</th>
                    <th class="text-end">Realisasi Anggaran</th>
                    <th class="text-end">Selisih</th>
                    <th width="22%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($laporanList)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada data laporan.</td></tr>
            <?php else: ?>
                <?php foreach ($laporanList as $row):
                    $selisih = $row['anggaran_proposal'] !== null
                        ? ((float)$row['anggaran_proposal'] - (float)$row['realisasi_anggaran'])
                        : null;
                ?>
                <tr>
                    <td><?= (int)$row['id_laporan'] ?></td>
                    <td class="fw-semibold"><?= e($row['nama_kegiatan']) ?></td>
                    <td><?= e($row['tanggal_laporan']) ?></td>
                    <td class="text-end"><?= formatRupiah($row['anggaran_proposal']) ?></td>
                    <td class="text-end fw-semibold"><?= formatRupiah($row['realisasi_anggaran']) ?></td>
                    <td class="text-end">
                        <?php if ($selisih !== null): ?>
                            <span class="<?= $selisih >= 0 ? 'text-success' : 'text-danger fw-bold' ?>">
                                <?= formatRupiah($selisih) ?>
                            </span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="detail.php?id=<?= (int)$row['id_laporan'] ?>" class="btn btn-sm btn-info">Detail</a>
                        <a href="edit.php?id=<?= (int)$row['id_laporan'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="delete.php" class="d-inline" onsubmit="return konfirmasiHapus('Laporan <?= e(addslashes($row['nama_kegiatan'])) ?>')">
                            <input type="hidden" name="aksi_hapus" value="1">
                            <input type="hidden" name="id" value="<?= (int)$row['id_laporan'] ?>">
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
