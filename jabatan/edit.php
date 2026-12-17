<?php
// jabatan/edit.php — Form ubah Jabatan (Update)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'jabatan';
$base = '..';

$errors = [];

// ---- DATA FORM: diambil dari database ----
$idEdit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idEdit) {
    setFlash('danger', 'ID Jabatan tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM jabatan WHERE id_jabatan = :id");
$stmt->execute([':id' => $idEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data jabatan tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama_jabatan'] = trim($_POST['nama_jabatan'] ?? '');
    $data['tingkatan']    = trim($_POST['tingkatan'] ?? '');

    // Validasi Server-Side sesuai constraint DDL
    if ($data['nama_jabatan'] === '') $errors[] = "Nama jabatan wajib diisi.";
    if (mb_strlen($data['nama_jabatan']) > 50) $errors[] = "Nama jabatan maksimal 50 karakter.";
    if (!ctype_digit((string)$data['tingkatan']) || (int)$data['tingkatan'] < 1) {
        $errors[] = "Tingkatan wajib berupa angka positif (1 = tertinggi).";
    }

    if (empty($errors)) {
        $upd = $pdo->prepare("
            UPDATE jabatan
            SET nama_jabatan = :nama_jabatan,
                tingkatan    = :tingkatan
            WHERE id_jabatan = :id
        ");
        $upd->execute([
            ':nama_jabatan' => $data['nama_jabatan'],
            ':tingkatan'    => (int)$data['tingkatan'],
            ':id'           => $idEdit,
        ]);
        setFlash('success', 'Data jabatan berhasil diperbarui.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Edit Jabatan';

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
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Jabatan <span class="text-danger">*</span></label>
                <input type="text" name="nama_jabatan" class="form-control" maxlength="50" value="<?= e($data['nama_jabatan']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tingkatan <span class="text-danger">*</span></label>
                <input type="number" name="tingkatan" class="form-control" min="1" value="<?= e($data['tingkatan']) ?>" required>
                <div class="form-text">Angka 1 adalah tingkatan tertinggi.</div>
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
