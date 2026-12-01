<?php
// kegiatan/create.php — Form tambah Kegiatan (Create)
// Aturan: kegiatan baru selalu berstatus Rencana; jenis Internal/Eksternal
// wajib dipilih beserta field subclass-nya (ISA).
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'kegiatan';
$base = '..';

$statusValid = ['Rencana', 'Berjalan', 'Selesai', 'Dibatalkan'];
$jenisValid = ['Internal', 'Eksternal'];
$errors = [];
$data = [
    'id_proker' => '', 'nama_kegiatan' => '', 'tanggal_mulai' => '',
    'tanggal_selesai' => '', 'lokasi' => '', 'deskripsi' => '', 'status' => 'Rencana',
    'jenis' => 'Internal', 'target_internal' => '', 'sifat_kehadiran' => '',
    'biaya_tiket' => '', 'mitra_kolaborasi' => ''
];

// ---- SIMPAN (tambah) ----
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
    // Kegiatan baru selalu Rencana, apa pun yang dikirim form
    $data['status'] = 'Rencana';

    if (empty($data['id_proker']))     $errors[] = "Program kerja induk wajib dipilih.";
    if ($data['nama_kegiatan'] === '') $errors[] = "Nama kegiatan wajib diisi.";
    if ($data['tanggal_mulai'] === '') $errors[] = "Tanggal mulai wajib diisi.";
    // Validasi sesuai CHECK (tanggal_selesai IS NULL OR tanggal_selesai >= tanggal_mulai)
    if ($data['tanggal_selesai'] !== '' && $data['tanggal_selesai'] < $data['tanggal_mulai']) {
        $errors[] = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
    }
    if (!in_array($data['jenis'], $jenisValid, true)) $errors[] = "Jenis kegiatan wajib dipilih (Internal/Eksternal).";
    if ($data['biaya_tiket'] !== '' && (!is_numeric($data['biaya_tiket']) || (float)$data['biaya_tiket'] < 0)) {
        $errors[] = "Biaya tiket wajib berupa angka minimal 0.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("
                INSERT INTO kegiatan (id_proker, nama_kegiatan, tanggal_mulai, tanggal_selesai, lokasi, deskripsi, status)
                VALUES (:id_proker, :nama_kegiatan, :tanggal_mulai, :tanggal_selesai, :lokasi, :deskripsi, :status)
            ");
            $stmt->execute([
                ':id_proker'       => (int)$data['id_proker'],
                ':nama_kegiatan'   => $data['nama_kegiatan'],
                ':tanggal_mulai'   => $data['tanggal_mulai'],
                ':tanggal_selesai' => $data['tanggal_selesai'] !== '' ? $data['tanggal_selesai'] : null,
                ':lokasi'          => $data['lokasi'] !== '' ? $data['lokasi'] : null,
                ':deskripsi'       => $data['deskripsi'] !== '' ? $data['deskripsi'] : null,
                ':status'          => $data['status'],
            ]);
            $idKegiatan = (int)$pdo->lastInsertId();
            // Subclass ISA: isi tabel sesuai jenis yang dipilih
            if ($data['jenis'] === 'Internal') {
                $sub = $pdo->prepare("
                    INSERT INTO kegiatan_internal (id_kegiatan, target_internal, sifat_kehadiran)
                    VALUES (:id, :target_internal, :sifat_kehadiran)
                ");
                $sub->execute([
                    ':id'              => $idKegiatan,
                    ':target_internal' => $data['target_internal'] !== '' ? $data['target_internal'] : null,
                    ':sifat_kehadiran' => $data['sifat_kehadiran'] !== '' ? $data['sifat_kehadiran'] : null,
                ]);
            } else {
                $sub = $pdo->prepare("
                    INSERT INTO kegiatan_eksternal (id_kegiatan, biaya_tiket, mitra_kolaborasi)
                    VALUES (:id, :biaya_tiket, :mitra_kolaborasi)
                ");
                $sub->execute([
                    ':id'               => $idKegiatan,
                    ':biaya_tiket'      => $data['biaya_tiket'] !== '' ? (float)$data['biaya_tiket'] : null,
                    ':mitra_kolaborasi' => $data['mitra_kolaborasi'] !== '' ? $data['mitra_kolaborasi'] : null,
                ]);
            }
            $pdo->commit();
            setFlash('success', 'Kegiatan berhasil ditambahkan.');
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

$pageTitle = 'Tambah Kegiatan Baru';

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
                <input type="text" class="form-control bg-light" value="Rencana" readonly>
                <input type="hidden" name="status" value="Rencana">
                <div class="form-text">Kegiatan baru selalu berstatus Rencana.</div>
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
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Kegiatan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
