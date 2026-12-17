<?php
// db.example.php — template koneksi. Salin file ini menjadi db.php,
// lalu ganti placeholder password dengan password PostgreSQL lokal Anda.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
// Sesuaikan kredensial PostgreSQL lokal masing-masing anggota
$host     = 'localhost';
$port     = '5432';
$dbname   = 'db_ieee_sb_ipb';
$user     = 'postgres';
$password = 'GANTI_PASSWORD_POSTGRES'; // <-- GANTI dengan password user postgres di komputer Anda
 
$dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
 
try {
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die("Koneksi ke database PostgreSQL gagal: " . htmlspecialchars($e->getMessage()));
}
 
// Helper untuk escape output HTML (mencegah XSS)
function e($str): string {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}
 
// Helper format mata uang Rupiah
function formatRupiah($angka): string {
    if ($angka === null || $angka === '') {
        return '-';
    }
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
 
// Helper badge status Bootstrap
function badgeStatus(string $status): string {
    $map = [
        'Rencana'    => 'secondary',
        'Berjalan'   => 'primary',
        'Selesai'    => 'success',
        'Dibatalkan' => 'danger',
        'Diajukan'   => 'info text-dark',
        'Direvisi'   => 'warning text-dark',
        'Disetujui'  => 'success',
        'Ditolak'    => 'danger',
        'Aktif'      => 'success',
        'Nonaktif'   => 'secondary',
        'Persiapan'  => 'warning text-dark',
    ];
    $warna = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $warna . '">' . e($status) . '</span>';
}
 
// Helper Flash Message untuk notifikasi sukses/gagal antar-halaman
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
 
function showFlash(): void {
    // Pesan disimpan sebagai variabel JS; footer.php menampilkannya via SweetAlert2.
    if (!empty($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $msg  = $_SESSION['flash']['message'];
        $icon = ($type === 'success') ? 'success' : 'error';
        echo '<script>window.__flash = ' . json_encode(['icon' => $icon, 'text' => $msg], JSON_UNESCAPED_UNICODE) . ';</script>';
        unset($_SESSION['flash']);
    }
}
