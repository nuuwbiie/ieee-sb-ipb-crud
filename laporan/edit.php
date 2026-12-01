<?php
// laporan/edit.php — Form ubah Laporan (Update)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'laporan';
$base = '..';

$errors = [];

// ---- DATA FORM: diambil dari database ----
$idEdit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idEdit) {
    setFlash('danger', 'ID Laporan tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT l.*, k.nama_kegiatan
    FROM laporan l
    JOIN kegiatan k ON l.id_kegiatan = k.id_kegiatan
    WHERE l.id_laporan = :id
");
$stmt->execute([':id' => $idEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data laporan tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$namaKegiatanEdit = $data['nama_kegiatan'];

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['tanggal_laporan']    = $_POST['tanggal_laporan'] ?? '';
    $data['realisasi_anggaran'] = $_POST['realisasi_anggaran'] ?? '';
    $data['ringkasan']          = trim($_POST['ringkasan'] ?? '');
    $data['hasil_kegiatan']     = trim($_POST['hasil_kegiatan'] ?? '');
    $data['evaluasi']           = trim($_POST['evaluasi'] ?? '');

    if ($data['tanggal_laporan'] === '') $errors[] = "Tanggal laporan wajib diisi.";
    if (!is_numeric($data['realisasi_anggaran']) || (float)$data['realisasi_anggaran'] < 0) {
        $errors[] = "Realisasi anggaran wajib berupa angka minimal 0.";
    }

    if (empty($errors)) {
        $upd = $pdo->prepare("
            UPDATE laporan
            SET tanggal_laporan = :tanggal_laporan,
                ringkasan = :ringkasan,
                realisasi_anggaran = :realisasi_anggaran,
                hasil_kegiatan = :hasil_kegiatan,
                evaluasi = :evaluasi
            WHERE id_laporan = :id
        ");
        $upd->execute([
            ':tanggal_laporan'    => $data['tanggal_laporan'],
            ':ringkasan'          => $data['ringkasan'] !== '' ? $data['ringkasan'] : null,
            ':realisasi_anggaran' => (float)$data['realisasi_anggaran'],
            ':hasil_kegiatan'     => $data['hasil_kegiatan'] !== '' ? $data['hasil_kegiatan'] : null,
            ':evaluasi'           => $data['evaluasi'] !== '' ? $data['evaluasi'] : null,
            ':id'                 => $idEdit,
        ]);
        setFlash('success', 'Laporan pertanggungjawaban berhasil diperbarui.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Edit Laporan #' . (int)$idEdit;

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
    <form method="POST" action="">
        <div class="card-body">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Kegiatan Terkait</label>
                <input type="text" class="form-control bg-light" value="<?= e($namaKegiatanEdit) ?>" readonly>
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
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
