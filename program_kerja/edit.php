<?php
// program_kerja/edit.php — Form ubah Program Kerja (Update)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'proker';
$base = '..';

$statusValid = ['Rencana', 'Berjalan', 'Selesai', 'Dibatalkan'];
$errors = [];

// ---- DATA FORM: diambil dari database ----
$idEdit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idEdit) {
    setFlash('danger', 'ID Program Kerja tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM program_kerja WHERE id_proker = :id");
$stmt->execute([':id' => $idEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data program kerja tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['id_divisi']   = $_POST['id_divisi'] ?? '';
    $data['id_periode']  = $_POST['id_periode'] ?? '';
    $data['nama_proker'] = trim($_POST['nama_proker'] ?? '');
    $data['deskripsi']   = trim($_POST['deskripsi'] ?? '');
    $data['target']      = trim($_POST['target'] ?? '');
    $data['status']      = $_POST['status'] ?? '';

    // Validasi Server-Side sesuai constraint DDL
    if (empty($data['id_divisi']))   $errors[] = "Divisi wajib dipilih.";
    if (empty($data['id_periode']))  $errors[] = "Periode wajib dipilih.";
    if ($data['nama_proker'] === '') $errors[] = "Nama program kerja wajib diisi.";
    if (mb_strlen($data['nama_proker']) > 150) $errors[] = "Nama program kerja maksimal 150 karakter.";
    if (!in_array($data['status'], $statusValid, true)) $errors[] = "Status tidak valid.";

    if (empty($errors)) {
        $upd = $pdo->prepare("
            UPDATE program_kerja
            SET id_divisi = :id_divisi,
                id_periode = :id_periode,
                nama_proker = :nama_proker,
                deskripsi = :deskripsi,
                target = :target,
                status = :status
            WHERE id_proker = :id
        ");
        $upd->execute([
            ':id_divisi'   => (int)$data['id_divisi'],
            ':id_periode'  => (int)$data['id_periode'],
            ':nama_proker' => $data['nama_proker'],
            ':deskripsi'   => $data['deskripsi'] !== '' ? $data['deskripsi'] : null,
            ':target'      => $data['target'] !== '' ? $data['target'] : null,
            ':status'      => $data['status'],
            ':id'          => $idEdit,
        ]);
        setFlash('success', 'Program kerja berhasil diperbarui.');
        header('Location: index.php');
        exit;
    }
}

$divisiList  = $pdo->query("SELECT id_divisi, nama_divisi FROM divisi ORDER BY nama_divisi")->fetchAll();
$periodeList = $pdo->query("SELECT id_periode, tahun_mulai, tahun_selesai, status FROM periode ORDER BY tahun_mulai DESC")->fetchAll();

$pageTitle = 'Edit Program Kerja #' . (int)$idEdit;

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
                <label class="form-label fw-semibold">Divisi Penyelenggara <span class="text-danger">*</span></label>
                <select name="id_divisi" class="form-select" required>
                    <option value="">-- Pilih Divisi --</option>
                    <?php foreach ($divisiList as $d): ?>
                        <option value="<?= (int)$d['id_divisi'] ?>" <?= $data['id_divisi'] == $d['id_divisi'] ? 'selected' : '' ?>>
                            <?= e($d['nama_divisi']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Periode Kepengurusan <span class="text-danger">*</span></label>
                <select name="id_periode" class="form-select" required>
                    <option value="">-- Pilih Periode --</option>
                    <?php foreach ($periodeList as $p): ?>
                        <option value="<?= (int)$p['id_periode'] ?>" <?= $data['id_periode'] == $p['id_periode'] ? 'selected' : '' ?>>
                            <?= e($p['tahun_mulai'] . '/' . $p['tahun_selesai'] . ' (' . $p['status'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Program Kerja <span class="text-danger">*</span></label>
                <input type="text" name="nama_proker" class="form-control" maxlength="150" value="<?= e($data['nama_proker']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <?php foreach ($statusValid as $st): ?>
                        <option value="<?= e($st) ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= e($data['deskripsi']) ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Target / Indikator Keberhasilan</label>
                <textarea name="target" class="form-control" rows="2"><?= e($data['target']) ?></textarea>
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
