<?php
// proposal/create.php — Form ajukan Proposal Kegiatan (Create)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proposal';
$base = '..';

$statusValid = ['Diajukan', 'Direvisi', 'Disetujui', 'Ditolak'];
$errors = [];
$data = [
    'id_kegiatan' => '', 'tanggal_pengajuan' => date('Y-m-d'),
    'tanggal_persetujuan' => '', 'status' => 'Diajukan', 'anggaran' => '', 'catatan' => ''
];

// ---- SIMPAN (tambah) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_kegiatan']         = $_POST['id_kegiatan'] ?? '';
    $data['tanggal_pengajuan']   = $_POST['tanggal_pengajuan'] ?? '';
    $data['tanggal_persetujuan'] = $_POST['tanggal_persetujuan'] ?? '';
    $data['status']              = $_POST['status'] ?? '';
    $data['anggaran']            = $_POST['anggaran'] ?? '';
    $data['catatan']             = trim($_POST['catatan'] ?? '');

    if (empty($data['id_kegiatan'])) $errors[] = "Kegiatan wajib dipilih.";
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
            $stmt = $pdo->prepare("
                INSERT INTO proposal (id_kegiatan, tanggal_pengajuan, tanggal_persetujuan, status, anggaran, catatan)
                VALUES (:id_kegiatan, :tanggal_pengajuan, :tanggal_persetujuan, :status, :anggaran, :catatan)
            ");
            $stmt->execute([
                ':id_kegiatan'         => (int)$data['id_kegiatan'],
                ':tanggal_pengajuan'   => $data['tanggal_pengajuan'],
                ':tanggal_persetujuan' => $data['tanggal_persetujuan'] !== '' ? $data['tanggal_persetujuan'] : null,
                ':status'              => $data['status'],
                ':anggaran'            => (float)$data['anggaran'],
                ':catatan'             => $data['catatan'] !== '' ? $data['catatan'] : null,
            ]);
            setFlash('success', 'Proposal kegiatan berhasil diajukan.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() === '23514')
                ? "Tanggal persetujuan tidak boleh lebih awal dari tanggal pengajuan."
                : "Gagal menyimpan proposal: Kegiatan ini sudah memiliki proposal (aturan 1:1).";
        }
    }
}

// Hanya tampilkan kegiatan yang BELUM memiliki proposal (menegakkan relasi 1:1 UNIQUE FK)
$kegiatanTersedia = $pdo->query("
    SELECT k.id_kegiatan, k.nama_kegiatan
    FROM kegiatan k
    LEFT JOIN proposal pr ON pr.id_kegiatan = k.id_kegiatan
    WHERE pr.id_proposal IS NULL
    ORDER BY k.nama_kegiatan
")->fetchAll();

$pageTitle = 'Ajukan Proposal Kegiatan';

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
                Seluruh kegiatan yang ada sudah memiliki proposal (aturan basis data: 1 kegiatan hanya memiliki 1 proposal).
                Silakan <a href="../kegiatan/create.php">tambah kegiatan baru</a> terlebih dahulu.
            </div>
        </div>
    <?php else: ?>
    <form method="POST" action="">
        <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Pilih Kegiatan <span class="text-danger">*</span></label>
                <select name="id_kegiatan" class="form-select" required>
                    <option value="">-- Pilih Kegiatan (Belum Berproposal) --</option>
                    <?php foreach ($kegiatanTersedia as $k): ?>
                        <option value="<?= (int)$k['id_kegiatan'] ?>" <?= $data['id_kegiatan'] == $k['id_kegiatan'] ? 'selected' : '' ?>>
                            <?= e($k['nama_kegiatan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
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
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Proposal</button>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>
document.getElementById('tanggal_pengajuan').addEventListener('change', function () {
    document.getElementById('tanggal_persetujuan').min = this.value;
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
