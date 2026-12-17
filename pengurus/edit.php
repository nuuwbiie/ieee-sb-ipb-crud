<?php
// pengurus/edit.php — Form ubah Pengurus (Update)
require_once __DIR__ . '/../config/db.php';
$activeMenu = 'pengurus';
$base = '..';

$statusValid = ['Aktif', 'Nonaktif'];
$errors = [];

// ---- DATA FORM: diambil dari database ----
$idEdit = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idEdit) {
    setFlash('danger', 'ID Pengurus tidak valid.');
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM pengurus WHERE id_pengurus = :id");
$stmt->execute([':id' => $idEdit]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('danger', 'Data pengurus tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// ---- SIMPAN (edit) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nim']             = trim($_POST['nim'] ?? '');
    $data['id_periode']      = $_POST['id_periode'] ?? '';
    $data['id_divisi']       = $_POST['id_divisi'] ?? '';
    $data['id_jabatan']      = $_POST['id_jabatan'] ?? '';
    $data['id_atasan']       = $_POST['id_atasan'] ?? '';
    $data['tanggal_mulai']   = $_POST['tanggal_mulai'] ?? '';
    $data['tanggal_selesai'] = $_POST['tanggal_selesai'] ?? '';
    $data['status']          = $_POST['status'] ?? '';

    // Validasi Server-Side sesuai constraint DDL
    if ($data['nim'] === '')        $errors[] = "Mahasiswa wajib dipilih.";
    if (empty($data['id_periode']))  $errors[] = "Periode wajib dipilih.";
    if (empty($data['id_divisi']))   $errors[] = "Divisi wajib dipilih.";
    if (empty($data['id_jabatan']))  $errors[] = "Jabatan wajib dipilih.";
    if ($data['tanggal_mulai'] === '') $errors[] = "Tanggal mulai wajib diisi.";
    if ($data['tanggal_mulai'] !== '' && $data['tanggal_selesai'] !== ''
        && $data['tanggal_selesai'] < $data['tanggal_mulai']) {
        $errors[] = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
    }
    if (!in_array($data['status'], $statusValid, true)) $errors[] = "Status pengurus tidak valid.";
    if ($data['id_atasan'] !== '' && (int)$data['id_atasan'] === $idEdit) {
        $errors[] = "Pengurus tidak dapat menjadi atasan bagi dirinya sendiri.";
    }

    // Satu mahasiswa hanya boleh satu kali menjadi pengurus pada periode yang sama
    if (empty($errors)) {
        $cek = $pdo->prepare("
            SELECT COUNT(*) FROM pengurus
            WHERE nim = :nim AND id_periode = :id_periode AND id_pengurus <> :id
        ");
        $cek->execute([':nim' => $data['nim'], ':id_periode' => (int)$data['id_periode'], ':id' => $idEdit]);
        if ((int)$cek->fetchColumn() > 0) {
            $errors[] = "Mahasiswa ini sudah tercatat sebagai pengurus pada periode tersebut.";
        }
    }

    if (empty($errors)) {
        try {
            $upd = $pdo->prepare("
                UPDATE pengurus
                SET nim             = :nim,
                    id_periode      = :id_periode,
                    id_divisi       = :id_divisi,
                    id_jabatan      = :id_jabatan,
                    id_atasan       = :id_atasan,
                    tanggal_mulai   = :tanggal_mulai,
                    tanggal_selesai = :tanggal_selesai,
                    status          = :status
                WHERE id_pengurus = :id
            ");
            $upd->execute([
                ':nim'             => $data['nim'],
                ':id_periode'      => (int)$data['id_periode'],
                ':id_divisi'       => (int)$data['id_divisi'],
                ':id_jabatan'      => (int)$data['id_jabatan'],
                ':id_atasan'       => $data['id_atasan'] !== '' ? (int)$data['id_atasan'] : null,
                ':tanggal_mulai'   => $data['tanggal_mulai'],
                ':tanggal_selesai' => $data['tanggal_selesai'] !== '' ? $data['tanggal_selesai'] : null,
                ':status'          => $data['status'],
                ':id'              => $idEdit,
            ]);
            setFlash('success', 'Data pengurus berhasil diperbarui.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() === '23514')
                ? "Tanggal selesai tidak boleh lebih awal dari tanggal mulai."
                : "Gagal memperbarui pengurus: Mahasiswa ini sudah tercatat sebagai pengurus pada periode tersebut.";
        }
    }
}

$mahasiswaList = $pdo->query("SELECT nim, nama_mahasiswa FROM mahasiswa ORDER BY nama_mahasiswa")->fetchAll();
$periodeList   = $pdo->query("SELECT id_periode, tahun_mulai, tahun_selesai, status FROM periode ORDER BY tahun_mulai DESC")->fetchAll();
$divisiList    = $pdo->query("SELECT id_divisi, nama_divisi FROM divisi ORDER BY nama_divisi")->fetchAll();
$jabatanList   = $pdo->query("SELECT id_jabatan, nama_jabatan, tingkatan FROM jabatan ORDER BY tingkatan ASC, nama_jabatan ASC")->fetchAll();
// Pilihan atasan mengecualikan pengurus ini sendiri
$stAtasan = $pdo->prepare("
    SELECT p.id_pengurus, m.nama_mahasiswa, j.nama_jabatan, d.nama_divisi
    FROM pengurus p
    JOIN mahasiswa m ON p.nim = m.nim
    JOIN jabatan j ON p.id_jabatan = j.id_jabatan
    JOIN divisi d ON p.id_divisi = d.id_divisi
    WHERE p.id_pengurus <> :id
    ORDER BY j.tingkatan ASC, m.nama_mahasiswa ASC
");
$stAtasan->execute([':id' => $idEdit]);
$atasanList = $stAtasan->fetchAll();

$pageTitle = 'Edit Pengurus';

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
                <label class="form-label fw-semibold">Mahasiswa <span class="text-danger">*</span></label>
                <select name="nim" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php foreach ($mahasiswaList as $m): ?>
                        <option value="<?= e($m['nim']) ?>" <?= $data['nim'] === $m['nim'] ? 'selected' : '' ?>>
                            <?= e($m['nama_mahasiswa'] . ' (' . $m['nim'] . ')') ?>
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
            <div class="col-md-6">
                <label class="form-label fw-semibold">Divisi <span class="text-danger">*</span></label>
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
                <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                <select name="id_jabatan" class="form-select" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <?php foreach ($jabatanList as $j): ?>
                        <option value="<?= (int)$j['id_jabatan'] ?>" <?= $data['id_jabatan'] == $j['id_jabatan'] ? 'selected' : '' ?>>
                            <?= e($j['nama_jabatan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Atasan</label>
                <select name="id_atasan" class="form-select">
                    <option value="">-- Tanpa Atasan --</option>
                    <?php foreach ($atasanList as $a): ?>
                        <option value="<?= (int)$a['id_pengurus'] ?>" <?= $data['id_atasan'] == $a['id_pengurus'] ? 'selected' : '' ?>>
                            <?= e($a['nama_mahasiswa'] . ' (' . $a['nama_jabatan'] . ' — ' . $a['nama_divisi'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <?php foreach ($statusValid as $st): ?>
                        <option value="<?= e($st) ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?= e($data['tanggal_mulai']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="<?= e($data['tanggal_selesai'] ?? '') ?>">
            </div>
        </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
