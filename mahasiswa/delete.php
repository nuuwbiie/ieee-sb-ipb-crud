<?php
// mahasiswa/delete.php — Proses hapus Mahasiswa (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$nim = trim($_POST['id'] ?? '');
if ($nim === '') {
    setFlash('danger', 'NIM mahasiswa tidak valid.');
} else {
    // Tolak bila mahasiswa masih dirujuk data pengurus
    $cek = $pdo->prepare("SELECT COUNT(*) FROM pengurus WHERE nim = :nim");
    $cek->execute([':nim' => $nim]);
    if ((int)$cek->fetchColumn() > 0) {
        setFlash('danger', 'Gagal menghapus mahasiswa: Mahasiswa ini masih tercatat sebagai pengurus. Hapus data kepengurusannya terlebih dahulu.');
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM mahasiswa WHERE nim = :nim");
            $stmt->execute([':nim' => $nim]);
            setFlash('success', 'Mahasiswa berhasil dihapus.');
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus mahasiswa: Masih terdapat data yang terhubung dengan mahasiswa ini.');
        }
    }
}
header('Location: index.php');
exit;
