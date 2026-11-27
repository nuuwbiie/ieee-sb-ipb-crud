<?php
// kegiatan/delete.php — Proses hapus Kegiatan (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'ID Kegiatan tidak valid.');
} else {
    try {
        $stmt = $pdo->prepare("DELETE FROM kegiatan WHERE id_kegiatan = :id");
        $stmt->execute([':id' => $id]);
        setFlash('success', 'Data kegiatan berhasil dihapus.');
    } catch (PDOException $e) {
        // Menangani Foreign Key Constraint jika masih memiliki Proposal atau Laporan
        setFlash('danger', 'Gagal menghapus kegiatan: Kegiatan ini masih memiliki data Proposal atau Laporan terkait. Hapus Proposal/Laporan terlebih dahulu.');
    }
}
header('Location: index.php');
exit;
