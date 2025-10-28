-- Data Default untuk E-Learning SMP Yapenthom II Maumere
-- Jalankan file ini setelah database.sql

USE e_learning_smp_yapenthom;

-- Data default mata pelajaran (diperbaiki dengan kode unik per tingkat)
INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, tingkat) VALUES 
('MTK7', 'Matematika', 7),
('MTK8', 'Matematika', 8),
('MTK9', 'Matematika', 9),
('BIN7', 'Bahasa Indonesia', 7),
('BIN8', 'Bahasa Indonesia', 8),
('BIN9', 'Bahasa Indonesia', 9),
('ING7', 'Bahasa Inggris', 7),
('ING8', 'Bahasa Inggris', 8),
('ING9', 'Bahasa Inggris', 9),
('IPA7', 'Ilmu Pengetahuan Alam', 7),
('IPA8', 'Ilmu Pengetahuan Alam', 8),
('IPA9', 'Ilmu Pengetahuan Alam', 9),
('IPS7', 'Ilmu Pengetahuan Sosial', 7),
('IPS8', 'Ilmu Pengetahuan Sosial', 8),
('IPS9', 'Ilmu Pengetahuan Sosial', 9),
('PKN7', 'Pendidikan Kewarganegaraan', 7),
('PKN8', 'Pendidikan Kewarganegaraan', 8),
('PKN9', 'Pendidikan Kewarganegaraan', 9),
('PJOK7', 'Pendidikan Jasmani', 7),
('PJOK8', 'Pendidikan Jasmani', 8),
('PJOK9', 'Pendidikan Jasmani', 9),
('SENI7', 'Seni Budaya', 7),
('SENI8', 'Seni Budaya', 8),
('SENI9', 'Seni Budaya', 9),
('PRAK7', 'Prakarya', 7),
('PRAK8', 'Prakarya', 8),
('PRAK9', 'Prakarya', 9),
('AGAMA7', 'Pendidikan Agama', 7),
('AGAMA8', 'Pendidikan Agama', 8),
('AGAMA9', 'Pendidikan Agama', 9);

-- Data default kelas
INSERT INTO kelas (nama_kelas, tingkat, wali_kelas) VALUES 
('VII A', 7, NULL),
('VII B', 7, NULL),
('VII C', 7, NULL),
('VIII A', 8, NULL),
('VIII B', 8, NULL),
('VIII C', 8, NULL),
('IX A', 9, NULL),
('IX B', 9, NULL),
('IX C', 9, NULL);

-- Data default tahun ajaran
INSERT INTO tahun_ajaran (tahun_ajaran, semester, status) VALUES 
('2024/2025', 'Ganjil', 'aktif'),
('2024/2025', 'Genap', 'tidak_aktif'),
('2023/2024', 'Ganjil', 'tidak_aktif'),
('2023/2024', 'Genap', 'tidak_aktif');

-- Data default admin
INSERT INTO users (username, password, nama, email, role, status) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@yapenthom.sch.id', 'admin', 'aktif');

-- Data default guru (contoh)
INSERT INTO users (username, password, nama, email, role, status) VALUES 
('guru1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guru Matematika', 'guru1@yapenthom.sch.id', 'guru', 'aktif'),
('guru2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guru Bahasa Indonesia', 'guru2@yapenthom.sch.id', 'guru', 'aktif'),
('guru3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guru IPA', 'guru3@yapenthom.sch.id', 'guru', 'aktif');

-- Data guru
INSERT INTO guru (id_user, nip, nama_guru, jenis_kelamin, tanggal_lahir, alamat, no_telepon, bidang_studi) VALUES 
(2, '196001011980031001', 'Guru Matematika', 'L', '1960-01-01', 'Jl. Pendidikan No. 1', '081234567890', 'Matematika'),
(3, '196501151990032002', 'Guru Bahasa Indonesia', 'P', '1965-01-15', 'Jl. Pendidikan No. 2', '081234567891', 'Bahasa Indonesia'),
(4, '197003201995031003', 'Guru IPA', 'L', '1970-03-20', 'Jl. Pendidikan No. 3', '081234567892', 'Ilmu Pengetahuan Alam');

-- Data default siswa (contoh)
INSERT INTO users (username, password, nama, email, role, status) VALUES 
('siswa1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa Contoh 1', 'siswa1@yapenthom.sch.id', 'siswa', 'aktif'),
('siswa2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa Contoh 2', 'siswa2@yapenthom.sch.id', 'siswa', 'aktif'),
('siswa3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siswa Contoh 3', 'siswa3@yapenthom.sch.id', 'siswa', 'aktif');

-- Data siswa
INSERT INTO siswa (id_user, nis, nisn, nama_siswa, jenis_kelamin, tanggal_lahir, alamat, no_telepon, nama_orang_tua, no_telepon_orang_tua, id_kelas) VALUES 
(5, '2024001', '1234567890', 'Siswa Contoh 1', 'L', '2009-01-15', 'Jl. Siswa No. 1', '081234567893', 'Orang Tua Siswa 1', '081234567894', 1),
(6, '2024002', '1234567891', 'Siswa Contoh 2', 'P', '2009-02-20', 'Jl. Siswa No. 2', '081234567895', 'Orang Tua Siswa 2', '081234567896', 1),
(7, '2024003', '1234567892', 'Siswa Contoh 3', 'L', '2009-03-25', 'Jl. Siswa No. 3', '081234567897', 'Orang Tua Siswa 3', '081234567898', 2);

-- Pengumuman default
INSERT INTO pengumuman (judul, isi, tipe, created_by) VALUES 
('Selamat Datang di E-Learning SMP Yapenthom II', 'Sistem E-Learning SMP Yapenthom II Maumere telah aktif. Silakan gunakan sistem ini untuk mendukung proses belajar mengajar.', 'umum', 1),
('Jadwal Ujian Tengah Semester', 'Ujian Tengah Semester akan dilaksanakan pada tanggal 15-20 Oktober 2024. Silakan persiapkan diri dengan baik.', 'umum', 1);

-- Kalender akademik default
INSERT INTO kalender_akademik (judul, deskripsi, tanggal_mulai, tanggal_selesai, tipe, created_by) VALUES 
('Libur Hari Kemerdekaan', 'Libur dalam rangka Hari Kemerdekaan RI', '2024-08-17', '2024-08-17', 'libur', 1),
('Ujian Tengah Semester', 'Ujian Tengah Semester Ganjil', '2024-10-15', '2024-10-20', 'ujian', 1),
('Libur Semester', 'Libur Semester Ganjil', '2024-12-21', '2025-01-05', 'libur', 1);

-- Notifikasi default
INSERT INTO notifikasi (id_user, judul, pesan, jenis, status, tanggal_notifikasi) VALUES 
(1, 'Sistem E-Learning Aktif', 'Sistem E-Learning SMP Yapenthom II Maumere telah aktif dan siap digunakan.', 'info', 'dibaca', NOW()),
(2, 'Selamat Datang Guru', 'Selamat datang di sistem E-Learning. Silakan mulai mengelola materi dan tugas Anda.', 'success', 'belum_dibaca', NOW()),
(3, 'Selamat Datang Guru', 'Selamat datang di sistem E-Learning. Silakan mulai mengelola materi dan tugas Anda.', 'success', 'belum_dibaca', NOW()),
(4, 'Selamat Datang Guru', 'Selamat datang di sistem E-Learning. Silakan mulai mengelola materi dan tugas Anda.', 'success', 'belum_dibaca', NOW()),
(5, 'Selamat Datang Siswa', 'Selamat datang di sistem E-Learning. Silakan mulai belajar dan mengerjakan tugas Anda.', 'info', 'belum_dibaca', NOW()),
(6, 'Selamat Datang Siswa', 'Selamat datang di sistem E-Learning. Silakan mulai belajar dan mengerjakan tugas Anda.', 'info', 'belum_dibaca', NOW()),
(7, 'Selamat Datang Siswa', 'Selamat datang di sistem E-Learning. Silakan mulai belajar dan mengerjakan tugas Anda.', 'info', 'belum_dibaca', NOW());
