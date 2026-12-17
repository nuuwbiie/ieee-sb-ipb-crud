<?php
// jabatan/create.php — Form tambah Jabatan (Create)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'jabatan';
$base = '..';

$errors = [];
$data = ['nama_jabatan' => '', 'tingkatan' => ''];

// ---- SIMPAN (tambah) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama_jabatan'] = trim($_POST['nama_jabatan'] ?? '');
    $data['tingkatan']    = trim($_POST['tingkatan'] ?? '');

    // Validasi Server-Side sesuai constraint DDL
    if ($data['nama_jabatan'] === '') $errors[] = "Nama jabatan wajib diisi.";
    if (mb_strlen($data['nama_jabatan']) > 50) $errors[] = "Nama jabatan maksimal 50 karakter.";
    if (!ctype_digit($data['tingkatan']) || (int)$data['tingkatan'] < 1) {
        $errors[] = "Tingkatan wajib berupa angka positif (1 = tertinggi).";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO jabatan (nama_jabatan, tingkatan)
            VALUES (:nama_jabatan, :tingkatan)
        ");
        $stmt->execute([
            ':nama_jabatan' => $data['nama_jabatan'],
            ':tingkatan'    => (int)$data['tingkatan'],
        ]);
        setFlash('success', 'Jabatan berhasil ditambahkan.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Tambah Jabatan Baru';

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
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Jabatan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
