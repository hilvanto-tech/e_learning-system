-- Database E-Learning SMP Yapenthom II Maumere
-- Berdasarkan Data Flow Diagram (DFD)

CREATE DATABASE IF NOT EXISTS e_learning_smp_yapenthom;
USE e_learning_smp_yapenthom;

-- 1. Tabel Users (untuk semua role)
CREATE TABLE users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'guru', 'siswa') NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Tabel Guru
CREATE TABLE guru (
    id_guru INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    nip VARCHAR(20) UNIQUE,
    alamat TEXT,
    no_telp VARCHAR(15),
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 3. Tabel Siswa
CREATE TABLE siswa (
    id_siswa INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    nis VARCHAR(20) UNIQUE,
    nisn VARCHAR(20) UNIQUE,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P'),
    alamat TEXT,
    no_telp VARCHAR(15),
    nama_ortu VARCHAR(100),
    no_telp_ortu VARCHAR(15),
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 4. Tabel Tahun Ajaran
CREATE TABLE tahun_ajaran (
    id_tahun_ajaran INT PRIMARY KEY AUTO_INCREMENT,
    tahun_ajaran VARCHAR(9) NOT NULL,
    semester ENUM('Ganjil', 'Genap') NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'nonaktif',
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 5. Tabel Kelas
CREATE TABLE kelas (
    id_kelas INT PRIMARY KEY AUTO_INCREMENT,
    nama_kelas VARCHAR(20) NOT NULL,
    tingkat INT NOT NULL,
    kapasitas INT DEFAULT 30,
    wali_kelas INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (wali_kelas) REFERENCES guru(id_guru) ON DELETE SET NULL
);

-- 6. Tabel Mata Pelajaran
CREATE TABLE mata_pelajaran (
    id_mata_pelajaran INT PRIMARY KEY AUTO_INCREMENT,
    kode_mapel VARCHAR(10) NOT NULL,
    nama_mapel VARCHAR(100) NOT NULL,
    tingkat INT NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_mapel_tingkat (kode_mapel, tingkat)
);

-- 7. Tabel Pembagian Kelas
CREATE TABLE pembagian_kelas (
    id_pembagian INT PRIMARY KEY AUTO_INCREMENT,
    id_siswa INT NOT NULL,
    id_kelas INT NOT NULL,
    id_tahun_ajaran INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_ajaran) REFERENCES tahun_ajaran(id_tahun_ajaran) ON DELETE CASCADE,
    UNIQUE KEY unique_siswa_tahun (id_siswa, id_tahun_ajaran)
);

-- 8. Tabel Pengumuman
CREATE TABLE pengumuman (
    id_pengumuman INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    tipe ENUM('umum', 'guru', 'siswa') DEFAULT 'umum',
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 9. Tabel Kalender Akademik
CREATE TABLE kalender_akademik (
    id_kalender INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE,
    tipe ENUM('libur', 'ujian', 'kegiatan', 'lainnya') NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 10. Tabel Materi Ajar
CREATE TABLE materi_ajar (
    id_materi INT PRIMARY KEY AUTO_INCREMENT,
    id_guru INT NOT NULL,
    id_mata_pelajaran INT NOT NULL,
    id_kelas INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    file_materi VARCHAR(255),
    tipe_file ENUM('pdf', 'doc', 'docx', 'ppt', 'pptx', 'video', 'lainnya'),
    status ENUM('draft', 'publish') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE,
    FOREIGN KEY (id_mata_pelajaran) REFERENCES mata_pelajaran(id_mata_pelajaran) ON DELETE CASCADE,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE
);

-- 11. Tabel Tugas
CREATE TABLE tugas (
    id_tugas INT PRIMARY KEY AUTO_INCREMENT,
    id_guru INT NOT NULL,
    id_mata_pelajaran INT NOT NULL,
    id_kelas INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    file_tugas VARCHAR(255),
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_deadline DATETIME NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE,
    FOREIGN KEY (id_mata_pelajaran) REFERENCES mata_pelajaran(id_mata_pelajaran) ON DELETE CASCADE,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE
);

-- 12. Tabel Ujian
CREATE TABLE ujian (
    id_ujian INT PRIMARY KEY AUTO_INCREMENT,
    id_guru INT NOT NULL,
    id_mata_pelajaran INT NOT NULL,
    id_kelas INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    durasi INT NOT NULL, -- dalam menit
    tanggal_mulai DATETIME NOT NULL,
    tanggal_selesai DATETIME NOT NULL,
    status ENUM('draft', 'aktif', 'selesai') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE,
    FOREIGN KEY (id_mata_pelajaran) REFERENCES mata_pelajaran(id_mata_pelajaran) ON DELETE CASCADE,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE
);

-- 13. Tabel Presensi Siswa
CREATE TABLE presensi (
    id_presensi INT PRIMARY KEY AUTO_INCREMENT,
    id_siswa INT NOT NULL,
    id_mata_pelajaran INT NOT NULL,
    id_guru INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME,
    jam_keluar TIME,
    status ENUM('hadir', 'izin', 'sakit', 'alpa') DEFAULT 'hadir',
    keterangan TEXT,
    tipe ENUM('manual', 'mandiri') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    FOREIGN KEY (id_mata_pelajaran) REFERENCES mata_pelajaran(id_mata_pelajaran) ON DELETE CASCADE,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE,
    UNIQUE KEY unique_presensi (id_siswa, id_mata_pelajaran, tanggal)
);

-- 14. Tabel Penilaian Otomatis
CREATE TABLE penilaian_otomatis (
    id_penilaian INT PRIMARY KEY AUTO_INCREMENT,
    id_siswa INT NOT NULL,
    id_tugas INT,
    id_ujian INT,
    nilai DECIMAL(5,2) NOT NULL,
    status ENUM('otomatis', 'manual') DEFAULT 'otomatis',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas) ON DELETE CASCADE,
    FOREIGN KEY (id_ujian) REFERENCES ujian(id_ujian) ON DELETE CASCADE
);

-- 15. Tabel Pesan Diskusi
CREATE TABLE pesan_diskusi (
    id_pesan INT PRIMARY KEY AUTO_INCREMENT,
    id_pengirim INT NOT NULL,
    id_mata_pelajaran INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengirim) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_mata_pelajaran) REFERENCES mata_pelajaran(id_mata_pelajaran) ON DELETE CASCADE
);

-- 16. Tabel Tugas Siswa (untuk submit tugas)
CREATE TABLE tugas_siswa (
    id_tugas_siswa INT PRIMARY KEY AUTO_INCREMENT,
    id_tugas INT NOT NULL,
    id_siswa INT NOT NULL,
    file_jawaban VARCHAR(255),
    jawaban_text TEXT,
    tanggal_submit TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('belum_dinilai', 'sudah_dinilai') DEFAULT 'belum_dinilai',
    nilai DECIMAL(5,2),
    feedback TEXT,
    FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    UNIQUE KEY unique_tugas_siswa (id_tugas, id_siswa)
);

-- 17. Tabel Jawaban Ujian Siswa
CREATE TABLE jawaban_ujian (
    id_jawaban INT PRIMARY KEY AUTO_INCREMENT,
    id_ujian INT NOT NULL,
    id_siswa INT NOT NULL,
    jawaban TEXT,
    nilai DECIMAL(5,2),
    waktu_mulai TIMESTAMP,
    waktu_selesai TIMESTAMP,
    status ENUM('sedang_ujian', 'selesai', 'timeout') DEFAULT 'sedang_ujian',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_ujian) REFERENCES ujian(id_ujian) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    UNIQUE KEY unique_ujian_siswa (id_ujian, id_siswa)
);

-- Insert data awal
-- Admin default
INSERT INTO users (username, password, nama, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@smpyapenthom.sch.id', 'admin');

-- Tahun ajaran default
INSERT INTO tahun_ajaran (tahun_ajaran, semester, status, tanggal_mulai, tanggal_selesai) VALUES 
('2024/2025', 'Ganjil', 'aktif', '2024-07-15', '2024-12-20'),
('2024/2025', 'Genap', 'nonaktif', '2025-01-06', '2025-06-14');

-- Kelas default
INSERT INTO kelas (nama_kelas, tingkat, kapasitas) VALUES 
('VII A', 7, 30),
('VII B', 7, 30),
('VIII A', 8, 30),
('VIII B', 8, 30),
('IX A', 9, 30),
('IX B', 9, 30);

-- Data default tersedia di file data_default.sql
-- Jalankan file data_default.sql setelah database.sql untuk mengisi data default
