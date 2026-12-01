<?php
// laporan/index.php — Daftar Laporan Pertanggungjawaban (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'laporan';
$base = '..';
$pageTitle = 'Daftar Laporan Pertanggungjawaban (LPJ)';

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

<div class="d-flex justify-content-end mb-3">
    <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Laporan Kegiatan</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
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
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_laporan'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
                            <a href="edit.php?id=<?= (int)$row['id_laporan'] ?>" class="btn btn-aksi btn-warning" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="delete.php" class="m-0" onsubmit="return konfirmasiHapus('Laporan <?= e(addslashes($row['nama_kegiatan'])) ?>', this)">
                                <input type="hidden" name="aksi_hapus" value="1">
                                <input type="hidden" name="id" value="<?= (int)$row['id_laporan'] ?>">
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
