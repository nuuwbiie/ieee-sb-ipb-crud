<?php
// pengurus/delete.php — Proses hapus Pengurus (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'ID Pengurus tidak valid.');
} else {
    // Tolak bila pengurus ini masih menjadi atasan pengurus lain
    $cek = $pdo->prepare("SELECT COUNT(*) FROM pengurus WHERE id_atasan = :id");
    $cek->execute([':id' => $id]);
    if ((int)$cek->fetchColumn() > 0) {
        setFlash('danger', 'Gagal menghapus pengurus: Pengurus ini masih menjadi atasan bagi pengurus lain. Alihkan bawahannya terlebih dahulu.');
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM pengurus WHERE id_pengurus = :id");
            $stmt->execute([':id' => $id]);
            setFlash('success', 'Pengurus berhasil dihapus.');
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus pengurus: Masih terdapat data yang terhubung dengan pengurus ini.');
        }
    }
}
header('Location: index.php');
exit;
