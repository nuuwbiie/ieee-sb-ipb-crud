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

### Data master (Fase 5)

Agar seluruh 11 tabel terpakai di aplikasi, ditambahkan modul data master:

- **Mahasiswa** — daftar, tambah, ubah, hapus, detail (beserta riwayat
  kepengurusan). NIM 10–11 karakter dan unik; email dan nomor telepon unik;
  hapus ditolak bila masih tercatat sebagai pengurus.
- **Pengurus** — daftar, tambah, ubah, hapus, detail (termasuk nama atasan
  dan daftar bawahan). Satu mahasiswa hanya satu kali menjadi pengurus pada
  periode yang sama; tanggal selesai tidak boleh sebelum tanggal mulai;
  hapus ditolak bila masih menjadi atasan pengurus lain.
- **Jabatan** — daftar, tambah, ubah, hapus, detail. Hapus ditolak bila
  masih dipakai pengurus.
- **Divisi** dan **Periode** — daftar dan detail beserta jumlah program
  kerja dan pengurus terkait.

Semua operasi tulis memakai PDO prepared statement. Hapus memakai konfirmasi
SweetAlert2 (pop-up warning dengan tombol "Ya, Hapus!" dan "Batal"); notifikasi
sukses/gagal setelah aksi juga memakai SweetAlert2.

## Tampilan (AdminLTE 4 + SweetAlert2)

Varian ini adalah restyle dari kode asli (repo `nuuwbiie/ieee-sb-ipb-crud`):
seluruh halaman memakai komponen **AdminLTE 4** (sidebar + top navbar +
content header + card + small-box KPI) dan **SweetAlert2** untuk konfirmasi
dan notifikasi. CSS custom seminimal mungkin (hanya ukuran tombol aksi di
`assets/css/app.css`).

Semua library disimpan **lokal** di `assets/` (tanpa CDN), jadi aplikasi
jalan offline:

| Library | Versi | Lokasi |
|---|---|---|
| AdminLTE | 4.10.4 | `assets/adminlte/` (css, js, logo) |
| Bootstrap | 5.3.3 | `assets/bootstrap/` |
| Bootstrap Icons | 1.13.2 | `assets/bootstrap-icons/` (css + font woff/woff2) |
| SweetAlert2 | 11.26.26 | `assets/sweetalert2/` |

Tidak ada flow login — tidak ada elemen profil/user di mana pun. Aksi per
baris tabel tetap 3 (Detail, Edit, Hapus) dengan tombol ikon 40px.

## Struktur folder

```
ieee-sb-ipb-crud/
├── index.php            # Dashboard (halaman utama)
├── config/
│   ├── db.php           # Koneksi database + helper (escape, Rupiah, badge, flash)
│   └── db.example.php   # Template koneksi (salin menjadi db.php)
├── layout/
│   ├── header.php       # Navbar + pembuka halaman
│   └── footer.php       # Penutup halaman + script
├── program_kerja/       # index, create, edit, detail, delete
├── kegiatan/            # index, create, edit, detail, delete
├── proposal/            # index, create, edit, detail, delete
├── laporan/             # index, create, edit, detail, delete
├── mahasiswa/           # index, create, edit, detail, delete (data master)
├── pengurus/            # index, create, edit, detail, delete (data master)
├── jabatan/             # index, create, edit, detail, delete (data master)
├── divisi/              # index, detail (data master)
├── periode/             # index, detail (data master)
├── database.sql         # Skema + data awal (11 tabel)
├── assets/              # Library lokal (AdminLTE, Bootstrap, Bootstrap Icons, SweetAlert2)
│   └── css/
│       └── app.css      # Override minimal (ukuran tombol aksi)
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

Salin `config/db.example.php` menjadi `config/db.php`, lalu ubah `$host`,
`$port`, `$dbname`, `$user`, dan `$password` di `config/db.php` sesuai
PostgreSQL di komputer Anda. File yang dibagikan hanya berisi placeholder
`GANTI_PASSWORD_POSTGRES`, bukan password asli.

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
- Semua aset (AdminLTE, Bootstrap, Bootstrap Icons, SweetAlert2) sudah
  dibundel lokal di `assets/`, jadi aplikasi jalan tanpa internet dan tanpa
  CDN.
