<?php
// periode/index.php — Daftar Periode Kepengurusan (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'periode';
$base = '..';
$pageTitle = 'Daftar Periode';

$periodeList = $pdo->query("
    SELECT per.*,
           (SELECT COUNT(*) FROM program_kerja pk WHERE pk.id_periode = per.id_periode) AS jumlah_proker,
           (SELECT COUNT(*) FROM pengurus p WHERE p.id_periode = per.id_periode) AS jumlah_pengurus
    FROM periode per
    ORDER BY per.tahun_mulai DESC
")->fetchAll();

require_once __DIR__ . '/../layout/header.php';
?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Periode</th>
                    <th>Tahun Mulai</th>
                    <th>Tahun Selesai</th>
                    <th>Jumlah Anggota</th>
                    <th>Status</th>
                    <th>Program Kerja</th>
                    <th>Pengurus</th>
                    <th width="12%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($periodeList)): ?>
                <tr><td colspan="9" class="text-center text-muted">Tidak ada data periode.</td></tr>
            <?php else: ?>
                <?php foreach ($periodeList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_periode'] ?></td>
                    <td class="fw-semibold"><?= e($row['tahun_mulai'] . '/' . $row['tahun_selesai']) ?></td>
                    <td><?= (int)$row['tahun_mulai'] ?></td>
                    <td><?= (int)$row['tahun_selesai'] ?></td>
                    <td><?= (int)$row['jumlah_anggota'] ?></td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td><?= (int)$row['jumlah_proker'] ?></td>
                    <td><?= (int)$row['jumlah_pengurus'] ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_periode'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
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
