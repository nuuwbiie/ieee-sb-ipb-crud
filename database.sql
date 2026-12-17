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
 
-- Tabel 8: KEGIATAN_INTERNAL (subclass ISA dari KEGIATAN)
CREATE TABLE kegiatan_internal (
    id_kegiatan INT PRIMARY KEY REFERENCES kegiatan(id_kegiatan)
        ON DELETE CASCADE,
    target_internal VARCHAR(100),
    sifat_kehadiran VARCHAR(50)
);
 
-- Tabel 9: KEGIATAN_EKSTERNAL (subclass ISA dari KEGIATAN)
CREATE TABLE kegiatan_eksternal (
    id_kegiatan INT PRIMARY KEY REFERENCES kegiatan(id_kegiatan)
        ON DELETE CASCADE,
    biaya_tiket NUMERIC(12, 2) CHECK (biaya_tiket >= 0),
    mitra_kolaborasi VARCHAR(150)
);
 
-- Tabel 10: PROPOSAL (entitas kuat ber-PK mandiri, partisipasi total pada kegiatan)
CREATE TABLE proposal (
    id_proposal SERIAL PRIMARY KEY,
    id_kegiatan INT NOT NULL UNIQUE REFERENCES kegiatan(id_kegiatan),
    tanggal_pengajuan DATE NOT NULL,
    tanggal_persetujuan DATE,
    status VARCHAR(20) NOT NULL
        CHECK (status IN ('Diajukan', 'Direvisi', 'Disetujui', 'Ditolak')),
    anggaran NUMERIC(15, 2) NOT NULL CHECK (anggaran >= 0),
    catatan TEXT,
    CHECK (tanggal_persetujuan IS NULL OR tanggal_persetujuan >= tanggal_pengajuan)
);
 
-- Tabel 11: LAPORAN (entitas kuat ber-PK mandiri, partisipasi total pada kegiatan)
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
    'Peserta memahami topik seminar dan dapat menerapkannya dalam kegiatan akademik maupun organisasi.', 'Selesai'),
(2, 5, 'On Boarding',
    'Program pengenalan anggota baru IEEE SB IPB.',
    'Anggota baru mengenal struktur, divisi, budaya kerja, dan agenda IEEE SB IPB.', 'Selesai'),
(2, 5, 'Farewell Party',
    'Acara perpisahan anggota IEEE SB IPB.',
    'Pengurus dan anggota yang mengakhiri masa kepengurusan mendapat apresiasi dan kesempatan berbagi pengalaman.', 'Selesai'),
(3, 5, 'EPIC (Engaging Partnership IEEE Collaboration)',
    'Program kolaborasi kemitraan IEEE SB IPB dengan pihak eksternal.',
    'Terbangun jejaring kolaborasi dan peluang program bersama dengan mitra eksternal.', 'Selesai'),
(3, 5, 'CompvIEEEx (Company Visit IEEE)',
    'Kunjungan perusahaan (company visit) IEEE SB IPB.',
    'Peserta memperoleh gambaran dunia industri, proses bisnis, dan peluang karier dari perusahaan yang dikunjungi.', 'Selesai'),
(4, 5, 'Website IEEE SB IPB',
    'Website resmi IEEE Student Branch IPB University.',
    'Website resmi terpublikasi sebagai media profil, informasi kegiatan, dan publikasi IEEE SB IPB.', 'Berjalan');
 
INSERT INTO kegiatan (id_proker, nama_kegiatan, tanggal_mulai, tanggal_selesai,
    lokasi, deskripsi, status) VALUES
(2, 'On Boarding', '2026-02-14', '2026-02-14',
    'RK. Pinus', 'Pengenalan organisasi, divisi, dan agenda kerja kepada anggota baru IEEE SB IPB.', 'Selesai'),
(1, 'SIEEEminar 1', '2026-05-02', '2026-05-02',
    'RK. CCR 1.05', 'Seminar edukasi divisi Education untuk menambah wawasan peserta mengenai topik yang dibahas narasumber.', 'Selesai'),
(3, 'Farewell Party', '2026-04-26', '2026-04-26',
    'Lapangan CCR', 'Acara apresiasi dan perpisahan bagi pengurus serta anggota yang mengakhiri masa kepengurusan.', 'Selesai'),
(4, 'EPIC (Engaging Partnership IEEE Collaboration)', '2026-05-24', '2026-05-24',
    'Zoom Meeting', 'Forum kolaborasi daring untuk memperkenalkan program dan membuka peluang kerja sama dengan mitra eksternal.', 'Selesai'),
(5, 'CompvIEEEx (Company Visit IEEE)', '2026-08-13', '2026-08-13',
    'AstraPay', 'Kunjungan perusahaan untuk mengenal lingkungan kerja, proses bisnis, dan peluang karier di AstraPay.', 'Selesai');
 
INSERT INTO kegiatan_internal (id_kegiatan, target_internal, sifat_kehadiran) VALUES
(1, 'Anggota baru IEEE SB IPB periode 2025/2026', 'Wajib hadir luring'),
(3, 'Pengurus dan anggota IEEE SB IPB yang mengakhiri masa kepengurusan', 'Undangan internal, hadir luring');
 
INSERT INTO kegiatan_eksternal (id_kegiatan, biaya_tiket, mitra_kolaborasi) VALUES
(2, 0, 'Narasumber seminar dan peserta dari kalangan mahasiswa'),
(4, 0, 'Mitra kolaborasi eksternal IEEE'),
(5, 0, 'AstraPay');
 
INSERT INTO proposal (id_kegiatan, tanggal_pengajuan, tanggal_persetujuan,
    status, anggaran, catatan) VALUES
(1, '2026-01-15', '2026-02-01', 'Disetujui', 5000000, 'Anggaran untuk konsumsi, perlengkapan peserta, dokumentasi, dan kebutuhan operasional kegiatan.'),
(2, '2026-04-02', '2026-04-18', 'Disetujui', 3000000, 'Anggaran untuk narasumber, konsumsi, publikasi, dokumentasi, dan perlengkapan seminar.'),
(3, '2026-03-27', '2026-04-12', 'Disetujui', 1000000, 'Anggaran untuk konsumsi, dekorasi sederhana, dokumentasi, dan apresiasi peserta.'),
(4, '2026-04-24', '2026-05-10', 'Disetujui', 2000000, 'Anggaran untuk publikasi, dokumentasi, apresiasi mitra, dan kebutuhan operasional forum daring.'),
(5, '2026-07-14', '2026-07-30', 'Disetujui', 1500000, 'Anggaran untuk transportasi peserta, konsumsi, dokumentasi, dan cenderamata kunjungan.');
 
INSERT INTO laporan (id_kegiatan, tanggal_laporan, ringkasan,
    realisasi_anggaran, hasil_kegiatan, evaluasi) VALUES
(1, '2026-02-21', 'Kegiatan pengenalan anggota baru telah dilaksanakan sesuai rencana dan peserta mengikuti rangkaian acara hingga selesai.', 4800000, 'Anggota baru mengenal struktur organisasi, divisi, dan agenda IEEE SB IPB.', 'Koordinasi teknis dan ketepatan waktu sesi perlu ditingkatkan pada kegiatan berikutnya.'),
(2, '2026-05-09', 'Seminar edukasi telah terlaksana dengan penyampaian materi dan sesi diskusi bersama peserta.', 2900000, 'Peserta memperoleh wawasan baru dari materi seminar dan aktif mengikuti sesi tanya jawab.', 'Publikasi dan pengingat peserta dapat dimulai lebih awal agar kehadiran lebih optimal.'),
(3, '2026-05-03', 'Acara perpisahan telah dilaksanakan sebagai bentuk apresiasi kepada pengurus dan anggota yang mengakhiri masa kepengurusan.', 950000, 'Peserta dapat berbagi pengalaman dan mempererat hubungan antaranggota IEEE SB IPB.', 'Persiapan perlengkapan acara perlu dilakukan lebih awal agar rangkaian kegiatan berjalan lebih lancar.'),
(4, '2026-05-31', 'Forum kolaborasi daring telah dilaksanakan untuk memperkenalkan program dan membuka peluang kerja sama eksternal.', 1900000, 'Terjalin komunikasi awal dengan mitra eksternal dan diperoleh masukan untuk peluang kolaborasi berikutnya.', 'Tindak lanjut komunikasi dengan mitra perlu dijadwalkan secara berkala setelah kegiatan.'),
(5, '2026-08-20', 'Kunjungan perusahaan ke AstraPay telah dilaksanakan dan peserta mengikuti pemaparan serta diskusi mengenai dunia industri.', 1400000, 'Peserta memperoleh gambaran proses bisnis, budaya kerja, dan peluang karier di perusahaan teknologi finansial.', 'Persiapan pertanyaan dan pembagian kelompok diskusi dapat dibuat lebih terstruktur pada kunjungan berikutnya.');

-- ==========================================================================
-- SELESAI
-- ==========================================================================
