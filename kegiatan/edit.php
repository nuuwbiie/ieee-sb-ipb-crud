<?php
// kegiatan/edit.php — Form ubah Kegiatan (Update)
// Aturan: status hanya bisa diubah dari Rencana bila proposal kegiatan ini
// sudah Disetujui; jenis Internal/Eksternal boleh diganti.
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'kegiatan';
$base = '..';

$statusValid = ['Rencana', 'Berjalan', 'Selesai', 'Dibatalkan'];
$jenisValid = ['Internal', 'Eksternal'];
$errors = [];

// ---- DATA FORM: diambil dari database (beserta subclass ISA & status proposal) ----
$idEdit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idEdit) {
    setFlash('danger', 'ID Kegiatan tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("
    SELECT k.*,
           CASE WHEN ki.id_kegiatan IS NOT NULL THEN 'Internal'
                WHEN ke.id_kegiatan IS NOT NULL THEN 'Eksternal' ELSE 'Internal' END AS jenis,
           ki.target_internal, ki.sifat_kehadiran,
           ke.biaya_tiket, ke.mitra_kolaborasi,
           pr.status AS status_proposal
    FROM kegiatan k
    LEFT JOIN kegiatan_internal ki ON ki.id_kegiatan = k.id_kegiatan
    LEFT JOIN kegiatan_eksternal ke ON ke.id_kegiatan = k.id_kegiatan
    LEFT JOIN proposal pr ON pr.id_kegiatan = k.id_kegiatan
    WHERE k.id_kegiatan = :id
");
$stmt->execute([':id' => $idEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data kegiatan tidak ditemukan.');
    header('Location: index.php');
    exit;
}
$proposalDisetujui = ($data['status_proposal'] ?? '') === 'Disetujui';

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_proker']       = $_POST['id_proker'] ?? '';
    $data['nama_kegiatan']   = trim($_POST['nama_kegiatan'] ?? '');
    $data['tanggal_mulai']   = $_POST['tanggal_mulai'] ?? '';
    $data['tanggal_selesai'] = $_POST['tanggal_selesai'] ?? '';
    $data['lokasi']          = trim($_POST['lokasi'] ?? '');
    $data['deskripsi']       = trim($_POST['deskripsi'] ?? '');
    $data['jenis']           = $_POST['jenis'] ?? '';
    $data['target_internal'] = trim($_POST['target_internal'] ?? '');
    $data['sifat_kehadiran'] = trim($_POST['sifat_kehadiran'] ?? '');
    $data['biaya_tiket']     = $_POST['biaya_tiket'] ?? '';
    $data['mitra_kolaborasi'] = trim($_POST['mitra_kolaborasi'] ?? '');
    // Status hanya boleh diubah dari Rencana bila proposal sudah Disetujui
    $data['status'] = $_POST['status'] ?? '';
    if ($data['status'] !== 'Rencana' && !$proposalDisetujui) {
        $errors[] = "Status kegiatan masih terkunci di Rencana — baru bisa diubah setelah proposal kegiatan ini Disetujui.";
    }

    if (empty($data['id_proker']))     $errors[] = "Program kerja induk wajib dipilih.";
    if ($data['nama_kegiatan'] === '') $errors[] = "Nama kegiatan wajib diisi.";
    if ($data['tanggal_mulai'] === '') $errors[] = "Tanggal mulai wajib diisi.";
    // Validasi sesuai CHECK (tanggal_selesai IS NULL OR tanggal_selesai >= tanggal_mulai)
    if ($data['tanggal_selesai'] !== '' && $data['tanggal_selesai'] < $data['tanggal_mulai']) {
        $errors[] = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
    }
    if (!in_array($data['status'], $statusValid, true)) $errors[] = "Status kegiatan tidak valid.";
    if (!in_array($data['jenis'], $jenisValid, true)) $errors[] = "Jenis kegiatan wajib dipilih (Internal/Eksternal).";
    if ($data['biaya_tiket'] !== '' && (!is_numeric($data['biaya_tiket']) || (float)$data['biaya_tiket'] < 0)) {
        $errors[] = "Biaya tiket wajib berupa angka minimal 0.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            $upd = $pdo->prepare("
                UPDATE kegiatan
                SET id_proker = :id_proker,
                    nama_kegiatan = :nama_kegiatan,
                    tanggal_mulai = :tanggal_mulai,
                    tanggal_selesai = :tanggal_selesai,
                    lokasi = :lokasi,
                    deskripsi = :deskripsi,
                    status = :status
                WHERE id_kegiatan = :id
            ");
            $upd->execute([
                ':id_proker'       => (int)$data['id_proker'],
                ':nama_kegiatan'   => $data['nama_kegiatan'],
                ':tanggal_mulai'   => $data['tanggal_mulai'],
                ':tanggal_selesai' => $data['tanggal_selesai'] !== '' ? $data['tanggal_selesai'] : null,
                ':lokasi'          => $data['lokasi'] !== '' ? $data['lokasi'] : null,
                ':deskripsi'       => $data['deskripsi'] !== '' ? $data['deskripsi'] : null,
                ':status'          => $data['status'],
                ':id'              => $idEdit,
            ]);
            // Subclass ISA: hapus baris lama di kedua tabel, lalu isi tabel sesuai jenis yang dipilih
            $pdo->prepare("DELETE FROM kegiatan_internal WHERE id_kegiatan = :id")->execute([':id' => $idEdit]);
            $pdo->prepare("DELETE FROM kegiatan_eksternal WHERE id_kegiatan = :id")->execute([':id' => $idEdit]);
            if ($data['jenis'] === 'Internal') {
                $sub = $pdo->prepare("
                    INSERT INTO kegiatan_internal (id_kegiatan, target_internal, sifat_kehadiran)
                    VALUES (:id, :target_internal, :sifat_kehadiran)
                ");
                $sub->execute([
                    ':id'              => $idEdit,
                    ':target_internal' => $data['target_internal'] !== '' ? $data['target_internal'] : null,
                    ':sifat_kehadiran' => $data['sifat_kehadiran'] !== '' ? $data['sifat_kehadiran'] : null,
                ]);
            } else {
                $sub = $pdo->prepare("
                    INSERT INTO kegiatan_eksternal (id_kegiatan, biaya_tiket, mitra_kolaborasi)
                    VALUES (:id, :biaya_tiket, :mitra_kolaborasi)
                ");
                $sub->execute([
                    ':id'               => $idEdit,
                    ':biaya_tiket'      => $data['biaya_tiket'] !== '' ? (float)$data['biaya_tiket'] : null,
                    ':mitra_kolaborasi' => $data['mitra_kolaborasi'] !== '' ? $data['mitra_kolaborasi'] : null,
                ]);
            }
            $pdo->commit();
            setFlash('success', 'Data kegiatan berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = "Gagal menyimpan kegiatan: " . $e->getMessage();
        }
    }
}

$prokerList = $pdo->query("SELECT id_proker, nama_proker FROM program_kerja ORDER BY nama_proker")->fetchAll();

// Script tambahan: tampilkan field subclass sesuai jenis yang dipilih
$extraScript = "
function toggleJenisFields() {
    var sel = document.getElementById('jenisSelect');
    if (!sel) return;
    var jenis = sel.value;
    var internalFields = document.querySelectorAll('.field-jenis-internal');
    var eksternalFields = document.querySelectorAll('.field-jenis-eksternal');
    var i;
    for (i = 0; i < internalFields.length; i++) {
        internalFields[i].style.display = jenis === 'Internal' ? '' : 'none';
    }
    for (i = 0; i < eksternalFields.length; i++) {
        eksternalFields[i].style.display = jenis === 'Eksternal' ? '' : 'none';
    }
}
var jenisSelect = document.getElementById('jenisSelect');
if (jenisSelect) {
    jenisSelect.addEventListener('change', toggleJenisFields);
    toggleJenisFields();
}
";

$pageTitle = 'Edit Kegiatan #' . (int)$idEdit;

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
                <label class="form-label fw-semibold">Program Kerja Induk <span class="text-danger">*</span></label>
                <select name="id_proker" class="form-select" required>
                    <option value="">-- Pilih Program Kerja --</option>
                    <?php foreach ($prokerList as $pk): ?>
                        <option value="<?= (int)$pk['id_proker'] ?>" <?= $data['id_proker'] == $pk['id_proker'] ? 'selected' : '' ?>>
                            <?= e($pk['nama_proker']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                <input type="text" name="nama_kegiatan" class="form-control" maxlength="150" value="<?= e($data['nama_kegiatan']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?= e($data['tanggal_mulai']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Selesai (Opsional)</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="<?= e($data['tanggal_selesai']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Kegiatan <span class="text-danger">*</span></label>
                <select name="jenis" id="jenisSelect" class="form-select" required>
                    <?php foreach ($jenisValid as $jn): ?>
                        <option value="<?= e($jn) ?>" <?= $data['jenis'] === $jn ? 'selected' : '' ?>><?= e($jn) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <?php if (!$proposalDisetujui): ?>
                    <input type="text" class="form-control bg-light" value="<?= e($data['status']) ?>" readonly>
                    <input type="hidden" name="status" value="<?= e($data['status']) ?>">
                    <div class="form-text">Terkunci — baru bisa diubah setelah proposal kegiatan ini Disetujui.</div>
                <?php else: ?>
                    <select name="status" class="form-select" required>
                        <?php foreach ($statusValid as $st): ?>
                            <option value="<?= e($st) ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Proposal sudah Disetujui, status bisa diubah.</div>
                <?php endif; ?>
            </div>
            <div class="col-md-6 field-jenis-internal">
                <label class="form-label fw-semibold">Target Internal</label>
                <input type="text" name="target_internal" class="form-control" maxlength="100" placeholder="Contoh: Anggota IEEE SB IPB" value="<?= e($data['target_internal']) ?>">
            </div>
            <div class="col-md-6 field-jenis-internal">
                <label class="form-label fw-semibold">Sifat Kehadiran</label>
                <input type="text" name="sifat_kehadiran" class="form-control" maxlength="50" placeholder="Contoh: Wajib / Sukarela" value="<?= e($data['sifat_kehadiran']) ?>">
            </div>
            <div class="col-md-6 field-jenis-eksternal">
                <label class="form-label fw-semibold">Biaya Tiket (Rp)</label>
                <input type="number" step="0.01" min="0" name="biaya_tiket" class="form-control" placeholder="Contoh: 25000" value="<?= e($data['biaya_tiket']) ?>">
            </div>
            <div class="col-md-6 field-jenis-eksternal">
                <label class="form-label fw-semibold">Mitra Kolaborasi</label>
                <input type="text" name="mitra_kolaborasi" class="form-control" maxlength="150" placeholder="Contoh: IEEE Indonesia Section" value="<?= e($data['mitra_kolaborasi']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Lokasi / Platform</label>
                <input type="text" name="lokasi" class="form-control" maxlength="100" placeholder="Contoh: RK. CCR 1.05 / Zoom Meeting" value="<?= e($data['lokasi']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Kegiatan</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= e($data['deskripsi']) ?></textarea>
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
