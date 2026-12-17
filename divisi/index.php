<?php
// divisi/index.php — Daftar Divisi (Read)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'divisi';
$base = '..';
$pageTitle = 'Daftar Divisi';

$divisiList = $pdo->query("
    SELECT d.*,
           (SELECT COUNT(*) FROM program_kerja pk WHERE pk.id_divisi = d.id_divisi) AS jumlah_proker,
           (SELECT COUNT(*) FROM pengurus p WHERE p.id_divisi = d.id_divisi) AS jumlah_pengurus
    FROM divisi d
    ORDER BY d.nama_divisi ASC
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
                    <th>Nama Divisi</th>
                    <th>Sub Divisi</th>
                    <th>Bidang VP</th>
                    <th>Deskripsi</th>
                    <th>Program Kerja</th>
                    <th>Pengurus</th>
                    <th width="12%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($divisiList)): ?>
                <tr><td colspan="8" class="text-center text-muted">Tidak ada data divisi.</td></tr>
            <?php else: ?>
                <?php foreach ($divisiList as $row): ?>
                <tr>
                    <td><?= (int)$row['id_divisi'] ?></td>
                    <td class="fw-semibold"><?= e($row['nama_divisi']) ?></td>
                    <td><?= e($row['sub_divisi'] ?: '-') ?></td>
                    <td><?= e($row['bidang_vp'] ?: '-') ?></td>
                    <td><?= e($row['deskripsi'] ?: '-') ?></td>
                    <td><?= (int)$row['jumlah_proker'] ?></td>
                    <td><?= (int)$row['jumlah_pengurus'] ?></td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <a href="detail.php?id=<?= (int)$row['id_divisi'] ?>" class="btn btn-aksi btn-info" title="Detail" aria-label="Detail"><i class="bi bi-eye"></i></a>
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
