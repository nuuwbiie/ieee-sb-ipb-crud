<?php
// laporan/create.php — Form buat Laporan Pertanggungjawaban (Create)
// Aturan: laporan hanya bisa dibuat untuk kegiatan yang sudah Selesai.
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'laporan';
$base = '..';

$errors = [];
$data = [
    'id_kegiatan' => '', 'tanggal_laporan' => date('Y-m-d'),
    'realisasi_anggaran' => '', 'ringkasan' => '', 'hasil_kegiatan' => '', 'evaluasi' => ''
];

// ---- SIMPAN (tambah) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_kegiatan']        = $_POST['id_kegiatan'] ?? '';
    $data['tanggal_laporan']    = $_POST['tanggal_laporan'] ?? '';
    $data['realisasi_anggaran'] = $_POST['realisasi_anggaran'] ?? '';
    $data['ringkasan']          = trim($_POST['ringkasan'] ?? '');
    $data['hasil_kegiatan']     = trim($_POST['hasil_kegiatan'] ?? '');
    $data['evaluasi']           = trim($_POST['evaluasi'] ?? '');

    if (empty($data['id_kegiatan'])) $errors[] = "Kegiatan wajib dipilih.";
    if (!empty($data['id_kegiatan'])) {
        // Laporan hanya boleh dibuat bila kegiatan sudah Selesai
        $cek = $pdo->prepare("SELECT status FROM kegiatan WHERE id_kegiatan = :id");
        $cek->execute([':id' => (int)$data['id_kegiatan']]);
        $statusKegiatan = $cek->fetchColumn();
        if ($statusKegiatan !== 'Selesai') {
            $errors[] = "Laporan hanya bisa dibuat untuk kegiatan yang sudah Selesai (status kegiatan saat ini: " . ($statusKegiatan ?: 'tidak ditemukan') . ").";
        }
    }
    if ($data['tanggal_laporan'] === '') $errors[] = "Tanggal laporan wajib diisi.";
    if (!is_numeric($data['realisasi_anggaran']) || (float)$data['realisasi_anggaran'] < 0) {
        $errors[] = "Realisasi anggaran wajib berupa angka minimal 0.";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO laporan (id_kegiatan, tanggal_laporan, ringkasan, realisasi_anggaran, hasil_kegiatan, evaluasi)
                VALUES (:id_kegiatan, :tanggal_laporan, :ringkasan, :realisasi_anggaran, :hasil_kegiatan, :evaluasi)
            ");
            $stmt->execute([
                ':id_kegiatan'        => (int)$data['id_kegiatan'],
                ':tanggal_laporan'    => $data['tanggal_laporan'],
                ':ringkasan'          => $data['ringkasan'] !== '' ? $data['ringkasan'] : null,
                ':realisasi_anggaran' => (float)$data['realisasi_anggaran'],
                ':hasil_kegiatan'     => $data['hasil_kegiatan'] !== '' ? $data['hasil_kegiatan'] : null,
                ':evaluasi'           => $data['evaluasi'] !== '' ? $data['evaluasi'] : null,
            ]);
            setFlash('success', 'Laporan pertanggungjawaban berhasil disimpan.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = "Gagal menyimpan laporan: Kegiatan ini sudah memiliki laporan (aturan 1:1).";
        }
    }
}

// Hanya tampilkan kegiatan yang sudah Selesai dan BELUM memiliki laporan (aturan relasi 1:1 UNIQUE FK)
$kegiatanTersedia = $pdo->query("
    SELECT k.id_kegiatan, k.nama_kegiatan, k.status
    FROM kegiatan k
    LEFT JOIN laporan l ON l.id_kegiatan = k.id_kegiatan
    WHERE l.id_laporan IS NULL AND k.status = 'Selesai'
    ORDER BY k.nama_kegiatan
")->fetchAll();

$pageTitle = 'Buat Laporan Pertanggungjawaban';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex justify-content-end mb-3">
    <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card">
    <?php if (empty($kegiatanTersedia)): ?>
        <div class="card-body">
            <div class="alert alert-info mb-0">
                Tidak ada kegiatan yang sudah Selesai dan belum memiliki laporan.
                Laporan baru bisa dibuat setelah ada kegiatan berstatus Selesai — silakan <a href="../kegiatan/">cek daftar kegiatan</a> terlebih dahulu.
            </div>
        </div>
    <?php else: ?>
    <form method="POST" action="">
        <div class="card-body">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Pilih Kegiatan <span class="text-danger">*</span></label>
                <select name="id_kegiatan" class="form-select" required>
                    <option value="">-- Pilih Kegiatan (Selesai &amp; Belum Berlaporan) --</option>
                    <?php foreach ($kegiatanTersedia as $k): ?>
                        <option value="<?= (int)$k['id_kegiatan'] ?>" <?= $data['id_kegiatan'] == $k['id_kegiatan'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kegiatan']) ?> (Status: <?= e($k['status']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Laporan <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_laporan" class="form-control" value="<?= e($data['tanggal_laporan']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Realisasi Anggaran (Rp) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="realisasi_anggaran" class="form-control" placeholder="Contoh: 2350000" value="<?= e($data['realisasi_anggaran']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Ringkasan Pelaksanaan</label>
                <textarea name="ringkasan" class="form-control" rows="2"><?= e($data['ringkasan']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Hasil Kegiatan / Capaian Peserta</label>
                <textarea name="hasil_kegiatan" class="form-control" rows="3"><?= e($data['hasil_kegiatan']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Evaluasi & Kendala</label>
                <textarea name="evaluasi" class="form-control" rows="3"><?= e($data['evaluasi']) ?></textarea>
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Laporan</button>
        </div>
    </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
