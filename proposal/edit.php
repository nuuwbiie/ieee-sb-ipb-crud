<?php
// proposal/edit.php — Form ubah Proposal (Update)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proposal';
$base = '..';

$statusValid = ['Diajukan', 'Direvisi', 'Disetujui', 'Ditolak'];
$errors = [];

// ---- DATA FORM: diambil dari database ----
$idEdit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idEdit) {
    setFlash('danger', 'ID Proposal tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT pr.*, k.nama_kegiatan
    FROM proposal pr
    JOIN kegiatan k ON pr.id_kegiatan = k.id_kegiatan
    WHERE pr.id_proposal = :id
");
$stmt->execute([':id' => $idEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data proposal tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$namaKegiatanEdit = $data['nama_kegiatan'];

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['tanggal_pengajuan']   = $_POST['tanggal_pengajuan'] ?? '';
    $data['tanggal_persetujuan'] = $_POST['tanggal_persetujuan'] ?? '';
    $data['status']              = $_POST['status'] ?? '';
    $data['anggaran']            = $_POST['anggaran'] ?? '';
    $data['catatan']             = trim($_POST['catatan'] ?? '');

    if ($data['tanggal_pengajuan'] === '') $errors[] = "Tanggal pengajuan wajib diisi.";
    if ($data['tanggal_pengajuan'] !== '' && $data['tanggal_persetujuan'] !== ''
        && $data['tanggal_persetujuan'] < $data['tanggal_pengajuan']) {
        $errors[] = "Tanggal persetujuan tidak boleh lebih awal dari tanggal pengajuan.";
    }
    if (!is_numeric($data['anggaran']) || (float)$data['anggaran'] < 0) {
        $errors[] = "Anggaran wajib berupa angka minimal 0.";
    }
    if (!in_array($data['status'], $statusValid, true)) $errors[] = "Status proposal tidak valid.";

    if (empty($errors)) {
      try {
        $upd = $pdo->prepare("
            UPDATE proposal
            SET tanggal_pengajuan = :tanggal_pengajuan,
                tanggal_persetujuan = :tanggal_persetujuan,
                status = :status,
                anggaran = :anggaran,
                catatan = :catatan
            WHERE id_proposal = :id
        ");
        $upd->execute([
            ':tanggal_pengajuan'   => $data['tanggal_pengajuan'],
            ':tanggal_persetujuan' => $data['tanggal_persetujuan'] !== '' ? $data['tanggal_persetujuan'] : null,
            ':status'              => $data['status'],
            ':anggaran'            => (float)$data['anggaran'],
            ':catatan'             => $data['catatan'] !== '' ? $data['catatan'] : null,
            ':id'                  => $idEdit,
        ]);
        setFlash('success', 'Data proposal berhasil diperbarui.');
        header('Location: index.php');
        exit;
      } catch (PDOException $e) {
        $errors[] = ($e->getCode() === '23514')
            ? "Tanggal persetujuan tidak boleh lebih awal dari tanggal pengajuan."
            : "Gagal memperbarui proposal.";
      }
    }
}

$pageTitle = 'Edit Proposal #' . (int)$idEdit;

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
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kegiatan Terkait</label>
                <input type="text" class="form-control bg-light" value="<?= e($namaKegiatanEdit) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nominal Anggaran (Rp) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="anggaran" class="form-control" placeholder="Contoh: 2500000" value="<?= e($data['anggaran']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Pengajuan <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" class="form-control" value="<?= e($data['tanggal_pengajuan']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Persetujuan (Opsional)</label>
                <input type="date" id="tanggal_persetujuan" name="tanggal_persetujuan" class="form-control" value="<?= e($data['tanggal_persetujuan']) ?>" min="<?= e($data['tanggal_pengajuan']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status Proposal <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <?php foreach ($statusValid as $st): ?>
                        <option value="<?= e($st) ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Catatan / Rincian Anggaran</label>
                <textarea name="catatan" class="form-control" rows="3"><?= e($data['catatan']) ?></textarea>
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
document.getElementById('tanggal_pengajuan').addEventListener('change', function () {
    document.getElementById('tanggal_persetujuan').min = this.value;
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
