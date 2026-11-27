<?php
// proposal/delete.php — Proses hapus Proposal (hanya via POST)
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['aksi_hapus'])) {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('danger', 'ID Proposal tidak valid.');
} else {
    try {
        $stmt = $pdo->prepare("DELETE FROM proposal WHERE id_proposal = :id");
        $stmt->execute([':id' => $id]);
        setFlash('success', 'Data proposal berhasil dihapus.');
    } catch (PDOException $e) {
        setFlash('danger', 'Gagal menghapus proposal: ' . $e->getMessage());
    }
}
header('Location: index.php');
exit;
