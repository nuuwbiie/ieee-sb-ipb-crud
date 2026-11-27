-- DBMS: PostgreSQL
-- Kelompok 6 (Paralel Praktikum P1)
-- ==========================================================================
 
CREATE DATABASE db_ieee_sb_ipb;
\c db_ieee_sb_ipb
 
DROP TABLE IF EXISTS laporan, proposal, kegiatan_internal, kegiatan_eksternal,
    kegiatan, program_kerja, pengurus, jabatan, divisi, periode, mahasiswa CASCADE;
 
-- Tabel 1: MAHASISWA
CREATE TABLE mahasiswa (
    nim VARCHAR(15) PRIMARY KEY,
    nama_mahasiswa VARCHAR(100) NOT NULL,
    jenis_kelamin CHAR(1) NOT NULL CHECK (jenis_kelamin IN ('L', 'P')),
    angkatan SMALLINT NOT NULL,
    program_studi VARCHAR(100) NOT NULL,
    fakultas VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    no_telepon VARCHAR(15) UNIQUE,
    CHECK (LENGTH(nim) BETWEEN 10 AND 11)
);
 
-- Tabel 2: PERIODE
CREATE TABLE periode (
    id_periode SERIAL PRIMARY KEY,
    tahun_mulai SMALLINT NOT NULL,
    tahun_selesai SMALLINT NOT NULL,
    jumlah_anggota INT NOT NULL CHECK (jumlah_anggota >= 0),
    status VARCHAR(20) NOT NULL
        CHECK (status IN ('Persiapan', 'Aktif', 'Selesai')),
    CHECK (tahun_selesai >= tahun_mulai)
);
 
-- Tabel 3: DIVISI
CREATE TABLE divisi (
    id_divisi SERIAL PRIMARY KEY,
    nama_divisi VARCHAR(100) NOT NULL,
    sub_divisi VARCHAR(100),
    bidang_vp VARCHAR(50),
    deskripsi TEXT
);
 
-- Tabel 4: JABATAN
CREATE TABLE jabatan (
    id_jabatan SERIAL PRIMARY KEY,
    nama_jabatan VARCHAR(50) NOT NULL,
    tingkatan SMALLINT NOT NULL
);
 
-- Tabel 5: PENGURUS
CREATE TABLE pengurus (
    id_pengurus SERIAL PRIMARY KEY,
    nim VARCHAR(15) NOT NULL REFERENCES mahasiswa(nim),
    id_periode INT NOT NULL REFERENCES periode(id_periode),
    id_divisi INT NOT NULL REFERENCES divisi(id_divisi),
    id_jabatan INT NOT NULL REFERENCES jabatan(id_jabatan),
    id_atasan INT REFERENCES pengurus(id_pengurus),
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE,
    status VARCHAR(20) NOT NULL,
    CHECK (tanggal_selesai IS NULL OR tanggal_selesai >= tanggal_mulai),
    UNIQUE (nim, id_periode)
);
 
-- Tabel 6: PROGRAM_KERJA
CREATE TABLE program_kerja (
    id_proker SERIAL PRIMARY KEY,
    id_divisi INT NOT NULL REFERENCES divisi(id_divisi),
    id_periode INT NOT NULL REFERENCES periode(id_periode),
    nama_proker VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    target TEXT,
    status VARCHAR(20) NOT NULL
        CHECK (status IN ('Rencana', 'Berjalan', 'Selesai', 'Dibatalkan'))
);
 
-- Tabel 7: KEGIATAN
CREATE TABLE kegiatan (
    id_kegiatan SERIAL PRIMARY KEY,
    id_proker INT NOT NULL REFERENCES program_kerja(id_proker),
    nama_kegiatan VARCHAR(150) NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE,
    lokasi VARCHAR(100),
    deskripsi TEXT,
    status VARCHAR(20) NOT NULL
        CHECK (status IN ('Rencana', 'Berjalan', 'Selesai', 'Dibatalkan')),
    CHECK (tanggal_selesai IS NULL OR tanggal_selesai >= tanggal_mulai)
);
 
-- Tabel 8: KEGIATAN_INTERNAL
CREATE TABLE kegiatan_internal (
    id_kegiatan INT PRIMARY KEY REFERENCES kegiatan(id_kegiatan)
        ON DELETE CASCADE,
    target_internal VARCHAR(100),
    sifat_kehadiran VARCHAR(50)
);
 
-- Tabel 9: KEGIATAN_EKSTERNAL
CREATE TABLE kegiatan_eksternal (
    id_kegiatan INT PRIMARY KEY REFERENCES kegiatan(id_kegiatan)
        ON DELETE CASCADE,
    biaya_tiket NUMERIC(12, 2) CHECK (biaya_tiket >= 0),
    mitra_kolaborasi VARCHAR(150)
);
 
-- Tabel 10: PROPOSAL
CREATE TABLE proposal (
    id_proposal SERIAL PRIMARY KEY,
    id_kegiatan INT NOT NULL UNIQUE REFERENCES kegiatan(id_kegiatan),
    tanggal_pengajuan DATE NOT NULL,
    tanggal_persetujuan DATE,
    status VARCHAR(20) NOT NULL
        CHECK (status IN ('Diajukan', 'Direvisi', 'Disetujui', 'Ditolak')),
    anggaran NUMERIC(15, 2) NOT NULL CHECK (anggaran >= 0),
    catatan TEXT
);
 
-- Tabel 11: LAPORAN
CREATE TABLE laporan (
    id_laporan SERIAL PRIMARY KEY,
    id_kegiatan INT NOT NULL UNIQUE REFERENCES kegiatan(id_kegiatan),
    tanggal_laporan DATE NOT NULL,
    ringkasan TEXT,
    realisasi_anggaran NUMERIC(15, 2) NOT NULL
        CHECK (realisasi_anggaran >= 0),
    hasil_kegiatan TEXT,
    evaluasi TEXT
);
 
-- ==========================================================================
-- DATA CONTOH (DML)
-- ==========================================================================
 
INSERT INTO mahasiswa (nim, nama_mahasiswa, jenis_kelamin, angkatan,
    program_studi, fakultas, email, no_telepon) VALUES
('M0403251010', 'Ibnu Rizqi Indra Daniswara', 'L', 62,
    'Ilmu Komputer', 'Sekolah Sains Data, Matematika, dan Informatika',
    'ibnudaniswara@apps.ipb.ac.id', NULL),
('M0403251056', 'Muhammad Ariq Yusuf', 'L', 62,
    'Ilmu Komputer', 'Sekolah Sains Data, Matematika, dan Informatika',
    'muhammadariqyusuf@apps.ipb.ac.id', NULL),
('M0403251140', 'Muhammad Habiburrahman', 'L', 62,
    'Ilmu Komputer', 'Sekolah Sains Data, Matematika, dan Informatika',
    'itismemuhammad@apps.ipb.ac.id', NULL),
('M0403241090', 'Ahmaf Rafif Ilmany', 'L', 61,
    'Ilmu Komputer', 'Sekolah Sains Data, Matematika, dan Informatika',
    'rafilmany@apps.ipb.ac.id', NULL),
('M0403251005', 'Athena Lovelyta Jasmine', 'P', 62,
    'Ilmu Komputer', 'Sekolah Sains Data, Matematika, dan Informatika',
    'athenalovelyta@apps.ipb.ac.id', NULL);
 
INSERT INTO periode (tahun_mulai, tahun_selesai, jumlah_anggota, status) VALUES
(2021, 2022, 50, 'Selesai'),
(2022, 2023, 55, 'Selesai'),
(2023, 2024, 60, 'Selesai'),
(2024, 2025, 65, 'Selesai'),
(2025, 2026, 70, 'Aktif');
 
INSERT INTO divisi (nama_divisi, sub_divisi, bidang_vp, deskripsi) VALUES
('Education', 'Academic & Publications, Project & Competition', 'Internal',
    'Divisi yang mengelola program akademik, publikasi, dan kompetisi.'),
('Human Resource Development', 'RnR & Internal Humaniores', 'Internal',
    'Divisi yang mengelola rekrutmen, retensi, dan pengembangan anggota.'),
('External Relations', 'Partnership & Business Development', 'External',
    'Divisi yang mengelola kemitraan dan kerja sama dengan pihak eksternal.'),
('Tech & Information', 'Tech & Information', 'Internal',
    'Divisi yang mengelola teknologi informasi organisasi.'),
('Creative & Marketing', 'Creative & Marketing', 'Internal',
    'Divisi yang mengelola konten kreatif dan pemasaran organisasi.');
 
INSERT INTO jabatan (nama_jabatan, tingkatan) VALUES
('President', 1),
('Vice President', 2),
('Director', 3),
('Manager', 4),
('Officer', 5);
 
INSERT INTO pengurus (nim, id_periode, id_divisi, id_jabatan, id_atasan,
    tanggal_mulai, tanggal_selesai, status) VALUES
('M0403241090', 5, 1, 3, NULL, '2026-02-14', NULL, 'Aktif'),
('M0403251005', 5, 1, 4, 1, '2026-02-14', NULL, 'Aktif'),
('M0403251010', 5, 2, 5, NULL, '2026-02-14', NULL, 'Aktif'),
('M0403251056', 5, 4, 5, NULL, '2026-02-14', NULL, 'Aktif'),
('M0403251140', 5, 2, 5, NULL, '2026-02-14', NULL, 'Aktif');
 
INSERT INTO program_kerja (id_divisi, id_periode, nama_proker, deskripsi,
    target, status) VALUES
(1, 5, 'SIEEEminar 1',
    'Seminar edukasi yang diselenggarakan oleh divisi Education.',
    NULL, 'Selesai'),
(2, 5, 'On Boarding',
    'Program pengenalan anggota baru IEEE SB IPB.',
    NULL, 'Selesai'),
(2, 5, 'Farewell Party',
    'Acara perpisahan anggota IEEE SB IPB.',
    NULL, 'Selesai'),
(3, 5, 'EPIC (Engaging Partnership IEEE Collaboration)',
    'Program kolaborasi kemitraan IEEE SB IPB dengan pihak eksternal.',
    NULL, 'Selesai'),
(3, 5, 'CompvIEEEx (Company Visit IEEE)',
    'Kunjungan perusahaan (company visit) IEEE SB IPB.',
    NULL, 'Selesai'),
(4, 5, 'Website IEEE SB IPB',
    'Website resmi IEEE Student Branch IPB University.',
    NULL, 'Berjalan');
 
INSERT INTO kegiatan (id_proker, nama_kegiatan, tanggal_mulai, tanggal_selesai,
    lokasi, deskripsi, status) VALUES
(2, 'On Boarding', '2026-02-14', '2026-02-14',
    'RK. Pinus', NULL, 'Selesai'),
(1, 'SIEEEminar 1', '2026-05-02', '2026-05-02',
    'RK. CCR 1.05', NULL, 'Selesai'),
(3, 'Farewell Party', '2026-04-26', '2026-04-26',
    'Lapangan CCR', NULL, 'Selesai'),
(4, 'EPIC (Engaging Partnership IEEE Collaboration)', '2026-05-24', '2026-05-24',
    'Zoom Meeting', NULL, 'Selesai'),
(5, 'CompvIEEEx (Company Visit IEEE)', '2026-08-13', '2026-08-13',
    'AstraPay', NULL, 'Selesai');
 
INSERT INTO kegiatan_internal (id_kegiatan, target_internal, sifat_kehadiran) VALUES
(1, NULL, NULL),
(3, NULL, NULL);
 
INSERT INTO kegiatan_eksternal (id_kegiatan, biaya_tiket, mitra_kolaborasi) VALUES
(2, NULL, NULL),
(4, NULL, NULL),
(5, NULL, 'AstraPay');
 
INSERT INTO proposal (id_kegiatan, tanggal_pengajuan, tanggal_persetujuan,
    status, anggaran, catatan) VALUES
(1, '2026-01-15', '2026-02-01', 'Disetujui', 5000000, NULL),
(2, '2026-04-02', '2026-04-18', 'Disetujui', 3000000, NULL),
(3, '2026-03-27', '2026-04-12', 'Disetujui', 1000000, NULL),
(4, '2026-04-24', '2026-05-10', 'Disetujui', 2000000, NULL),
(5, '2026-07-14', '2026-07-30', 'Disetujui', 1500000, NULL);
 
INSERT INTO laporan (id_kegiatan, tanggal_laporan, ringkasan,
    realisasi_anggaran, hasil_kegiatan, evaluasi) VALUES
(1, '2026-02-21', NULL, 4800000, NULL, NULL),
(2, '2026-05-09', NULL, 2900000, NULL, NULL),
(3, '2026-05-03', NULL, 950000, NULL, NULL),
(4, '2026-05-31', NULL, 1900000, NULL, NULL),
(5, '2026-08-20', NULL, 1400000, NULL, NULL);

-- ==========================================================================
-- SELESAI
-- ==========================================================================
