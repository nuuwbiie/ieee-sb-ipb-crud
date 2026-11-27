<?php
// laporan/delete.php — Proses hapus Laporan (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'ID Laporan tidak valid.');
} else {
    try {
        $stmt = $pdo->prepare("DELETE FROM laporan WHERE id_laporan = :id");
        $stmt->execute([':id' => $id]);
        setFlash('success', 'Data laporan berhasil dihapus.');
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal menghapus laporan: ' . $e->getMessage());
    }
}
header('Location: index.php');
exit;
