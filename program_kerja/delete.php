<?php
// program_kerja/delete.php — Proses hapus Program Kerja (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'ID Program Kerja tidak valid.');
} else {
    try {
        $stmt = $pdo->prepare("DELETE FROM program_kerja WHERE id_proker = :id");
        $stmt->execute([':id' => $id]);
        setFlash('success', 'Program kerja berhasil dihapus.');
    } catch (PDOException $e) {
        // Menangani Foreign Key Constraint jika masih memiliki data di tabel kegiatan
        setFlash('danger', 'Gagal menghapus program kerja: Masih terdapat data Kegiatan yang terhubung dengan program kerja ini.');
    }
}
header('Location: index.php');
exit;
