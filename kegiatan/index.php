<?php
// kegiatan/index.php — Daftar Kegiatan (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'kegiatan';
$base = '..';

$sql = "
    SELECT k.*, pk.nama_proker, d.nama_divisi,
           CASE WHEN ki.id_kegiatan IS NOT NULL THEN 'Internal'
                WHEN ke.id_kegiatan IS NOT NULL THEN 'Eksternal' ELSE '-' END AS jenis
    FROM kegiatan k
    JOIN program_kerja pk ON k.id_proker = pk.id_proker
    JOIN divisi d ON pk.id_divisi = d.id_divisi
    LEFT JOIN kegiatan_internal ki ON ki.id_kegiatan = k.id_kegiatan
    LEFT JOIN kegiatan_eksternal ke ON ke.id_kegiatan = k.id_kegiatan
    ORDER BY k.tanggal_mulai ASC, k.id_kegiatan ASC
";
$kegiatanList = $pdo->query($sql)->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Kegiatan</h4>
    <a href="create.php" class="btn btn-primary">+ Tambah Kegiatan</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Nama Kegiatan</th>
                    <th>Jenis</th>
                    <th>Program Kerja (Divisi)</th>
                    <th>Tanggal Pelaksanaan</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th width="22%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($kegiatanList)): ?>
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data kegiatan.</td></tr>
            <?php else: ?>
                <?php foreach ($kegiatanList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_kegiatan'] ?></td>
                    <td class="fw-semibold"><?= e($row['nama_kegiatan']) ?></td>
                    <td><span class="badge bg-<?= $row['jenis'] === 'Internal' ? 'info text-dark' : ($row['jenis'] === 'Eksternal' ? 'warning text-dark' : 'secondary') ?>"><?= e($row['jenis']) ?></span></td>
                    <td><?= e($row['nama_proker']) ?> <br><small class="text-muted">(<?= e($row['nama_divisi']) ?>)</small></td>
                    <td>
                        <?= e($row['tanggal_mulai']) ?>
                        <?= ($row['tanggal_selesai'] && $row['tanggal_selesai'] !== $row['tanggal_mulai']) ? ' s.d. ' . e($row['tanggal_selesai']) : '' ?>
                    </td>
                    <td><?= e($row['lokasi'] ?: '-') ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td class="text-center">
                        <a href="detail.php?id=<?= (int)$row['id_kegiatan'] ?>" class="btn btn-sm btn-info">Detail</a>
                        <a href="edit.php?id=<?= (int)$row['id_kegiatan'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="delete.php" class="d-inline" onsubmit="return konfirmasiHapus('<?= e(addslashes($row['nama_kegiatan'])) ?>')">
                            <input type="hidden" name="aksi_hapus" value="1">
                            <input type="hidden" name="id" value="<?= (int)$row['id_kegiatan'] ?>">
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
