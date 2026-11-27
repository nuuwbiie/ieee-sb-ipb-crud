# Sistem Manajemen Program Kerja & Kegiatan — IEEE SB IPB

Aplikasi web CRUD (PHP native + PostgreSQL) untuk mengelola program kerja dan
kegiatan IEEE Student Branch IPB University.

Proyek Basis Data — Fase 4 (Presentasi & Implementasi Aplikasi CRUD),
Kelompok 6, Paralel P1.

| Anggota | NIM |
|---|---|
| Ibnu Rizqi Indra Daniswara | M0403251010 |
| Muhammad Ariq Yusuf | M0403251056 |
| Muhammad Habiburrahman | M0403251140 |

## Proses bisnis utama

Pengelolaan program kerja & kegiatan:

```
Program Kerja → Kegiatan → Proposal → Laporan
```

## Fitur CRUD

- **Program Kerja** — daftar, tambah, ubah, hapus, detail (beserta daftar kegiatannya).
- **Kegiatan** — daftar, tambah, ubah, hapus, detail.
  - Setiap kegiatan punya **jenis Internal / Eksternal** (spesialisasi ISA):
    Internal punya `target_internal` + `sifat_kehadiran`, Eksternal punya
    `biaya_tiket` + `mitra_kolaborasi`. Jenis boleh diganti saat edit.
  - Kegiatan baru **selalu berstatus Rencana**. Status baru bisa diubah
    (Berjalan / Selesai / Dibatalkan) setelah proposal kegiatan tersebut
    **Disetujui**.
- **Proposal** — ajukan, ubah, hapus, detail. Satu kegiatan hanya punya
  satu proposal (relasi 1:1).
- **Laporan (LPJ)** — buat, ubah, hapus, detail. Laporan **hanya bisa dibuat
  bila status kegiatan sudah Selesai**. Satu kegiatan hanya punya satu
  laporan (relasi 1:1). Detail laporan menampilkan selisih anggaran
  proposal vs realisasi.
- **Dashboard** — ringkasan total proker/kegiatan, total anggaran proposal
  yang disetujui, total realisasi laporan, dan tabel monitoring keterkaitan
  proker → kegiatan → proposal → laporan.

Semua operasi tulis memakai PDO prepared statement. Hapus memakai konfirmasi
JavaScript `confirm()`.

## Struktur folder

```
ieee-sb-ipb-crud/
├── index.php            # Dashboard (halaman utama)
├── config/
│   └── db.php           # Koneksi database + helper (escape, Rupiah, badge, flash)
├── layout/
│   ├── header.php       # Navbar + pembuka halaman
│   └── footer.php       # Penutup halaman + script
├── program_kerja/       # index, create, edit, detail, delete
├── kegiatan/            # index, create, edit, detail, delete
├── proposal/            # index, create, edit, detail, delete
├── laporan/             # index, create, edit, detail, delete
├── database.sql         # Skema + data awal (11 tabel)
└── README.md
```

Struktur ini mengikuti contoh "Struktur Folder Sederhana" pada petunjuk
penugasan Fase 4.

## Cara menjalankan

### 1. Buat database

```bash
psql -U postgres -f database.sql
```

Perintah ini membuat database `db_ieee_sb_ipb` beserta 11 tabel dan data awal.
(Alternatif: import `database.sql` lewat pgAdmin / DBeaver.)

### 2. Sesuaikan koneksi database

Ubah `$host`, `$port`, `$dbname`, `$user`, dan `$password` di `config/db.php`
sesuai PostgreSQL di komputer Anda.

### 3. Jalankan aplikasi

Opsi A — PHP built-in server (untuk pengembangan):

```bash
php -S localhost:8000
```

Lalu buka http://localhost:8000

Opsi B — XAMPP (Windows): salin folder ini ke `C:\xampp\htdocs\`,
pastikan ekstensi `pdo_pgsql` aktif di `php.ini`, lalu buka
http://localhost/ieee-sb-ipb-crud/

## Catatan

- Membutuhkan PHP 8.x dengan ekstensi `pdo_pgsql` dan PostgreSQL 16.
- Bootstrap 5.3 dimuat dari CDN (jsDelivr), jadi butuh koneksi internet saat
  membuka aplikasi. Untuk demo offline, unduh `bootstrap.min.css` dan
  `bootstrap.bundle.min.js` lalu sesuaikan tautan di `layout/header.php`
  dan `layout/footer.php`.
