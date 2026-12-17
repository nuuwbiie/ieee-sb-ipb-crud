<?php
// jabatan/delete.php — Proses hapus Jabatan (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'ID Jabatan tidak valid.');
} else {
    // Tolak bila jabatan masih dipakai data pengurus
    $cek = $pdo->prepare("SELECT COUNT(*) FROM pengurus WHERE id_jabatan = :id");
    $cek->execute([':id' => $id]);
    if ((int)$cek->fetchColumn() > 0) {
        setFlash('danger', 'Gagal menghapus jabatan: Jabatan ini masih dipakai oleh data pengurus.');
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM jabatan WHERE id_jabatan = :id");
            $stmt->execute([':id' => $id]);
            setFlash('success', 'Jabatan berhasil dihapus.');
        } catch (PDOException $e) {
            setFlash('danger', 'Gagal menghapus jabatan: Masih terdapat data yang terhubung dengan jabatan ini.');
        }
    }
}
header('Location: index.php');
exit;
