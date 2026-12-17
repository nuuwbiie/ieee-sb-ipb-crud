<?php
// mahasiswa/edit.php — Form ubah Mahasiswa (Update). NIM adalah PK sehingga read-only.
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'mahasiswa';
$base = '..';

$errors = [];

// ---- DATA FORM: diambil dari database ----
$nimEdit = trim($_GET['id'] ?? '');
if ($nimEdit === '') {
    setFlash('danger', 'NIM mahasiswa tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim = :nim");
$stmt->execute([':nim' => $nimEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data mahasiswa tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama_mahasiswa'] = trim($_POST['nama_mahasiswa'] ?? '');
    $data['jenis_kelamin']  = $_POST['jenis_kelamin'] ?? '';
    $data['angkatan']       = trim($_POST['angkatan'] ?? '');
    $data['program_studi']  = trim($_POST['program_studi'] ?? '');
    $data['fakultas']       = trim($_POST['fakultas'] ?? '');
    $data['email']          = trim($_POST['email'] ?? '');
    $data['no_telepon']     = trim($_POST['no_telepon'] ?? '');

    // Validasi Server-Side sesuai constraint DDL
    if ($data['nama_mahasiswa'] === '') $errors[] = "Nama mahasiswa wajib diisi.";
    if (mb_strlen($data['nama_mahasiswa']) > 100) $errors[] = "Nama mahasiswa maksimal 100 karakter.";
    if (!in_array($data['jenis_kelamin'], ['L', 'P'], true)) $errors[] = "Jenis kelamin wajib dipilih (L/P).";
    if (!ctype_digit((string)$data['angkatan']) || (int)$data['angkatan'] < 1) {
        $errors[] = "Angkatan wajib berupa angka positif.";
    }
    if ($data['program_studi'] === '') $errors[] = "Program studi wajib diisi.";
    if (mb_strlen($data['program_studi']) > 100) $errors[] = "Program studi maksimal 100 karakter.";
    if ($data['fakultas'] === '') $errors[] = "Fakultas wajib diisi.";
    if (mb_strlen($data['fakultas']) > 100) $errors[] = "Fakultas maksimal 100 karakter.";
    if ($data['email'] === '') {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } elseif (mb_strlen($data['email']) > 100) {
        $errors[] = "Email maksimal 100 karakter.";
    }
    if (mb_strlen($data['no_telepon']) > 15) $errors[] = "Nomor telepon maksimal 15 karakter.";

    // Cek keunikan email dan nomor telepon (selain data ini sendiri)
    if (empty($errors)) {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM mahasiswa WHERE email = :email AND nim <> :nim");
        $cek->execute([':email' => $data['email'], ':nim' => $nimEdit]);
        if ((int)$cek->fetchColumn() > 0) $errors[] = "Email {$data['email']} sudah dipakai mahasiswa lain.";

        if ($data['no_telepon'] !== '') {
            $cek = $pdo->prepare("SELECT COUNT(*) FROM mahasiswa WHERE no_telepon = :no_telepon AND nim <> :nim");
            $cek->execute([':no_telepon' => $data['no_telepon'], ':nim' => $nimEdit]);
            if ((int)$cek->fetchColumn() > 0) $errors[] = "Nomor telepon {$data['no_telepon']} sudah dipakai mahasiswa lain.";
        }
    }

    if (empty($errors)) {
        try {
            $upd = $pdo->prepare("
                UPDATE mahasiswa
                SET nama_mahasiswa = :nama_mahasiswa,
                    jenis_kelamin  = :jenis_kelamin,
                    angkatan       = :angkatan,
                    program_studi  = :program_studi,
                    fakultas       = :fakultas,
                    email          = :email,
                    no_telepon     = :no_telepon
                WHERE nim = :nim
            ");
            $upd->execute([
                ':nama_mahasiswa' => $data['nama_mahasiswa'],
                ':jenis_kelamin'  => $data['jenis_kelamin'],
                ':angkatan'       => (int)$data['angkatan'],
                ':program_studi'  => $data['program_studi'],
                ':fakultas'       => $data['fakultas'],
                ':email'          => $data['email'],
                ':no_telepon'     => $data['no_telepon'] !== '' ? $data['no_telepon'] : null,
                ':nim'            => $nimEdit,
            ]);
            setFlash('success', 'Data mahasiswa berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = "Gagal memperbarui mahasiswa: Email atau nomor telepon sudah terdaftar.";
        }
    }
}

$pageTitle = 'Edit Mahasiswa';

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
            <div class="col-md-4">
                <label class="form-label fw-semibold">NIM</label>
                <input type="text" class="form-control" value="<?= e($data['nim']) ?>" readonly>
                <div class="form-text">NIM adalah primary key, tidak dapat diubah.</div>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Mahasiswa <span class="text-danger">*</span></label>
                <input type="text" name="nama_mahasiswa" class="form-control" maxlength="100" value="<?= e($data['nama_mahasiswa']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" <?= $data['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $data['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Angkatan <span class="text-danger">*</span></label>
                <input type="number" name="angkatan" class="form-control" min="1" value="<?= e($data['angkatan']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="text" name="no_telepon" class="form-control" maxlength="15" value="<?= e($data['no_telepon'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                <input type="text" name="program_studi" class="form-control" maxlength="100" value="<?= e($data['program_studi']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Fakultas <span class="text-danger">*</span></label>
                <input type="text" name="fakultas" class="form-control" maxlength="100" value="<?= e($data['fakultas']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" maxlength="100" value="<?= e($data['email']) ?>" required>
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
