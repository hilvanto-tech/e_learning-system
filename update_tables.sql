-- Update siswa table for assignment submissions
ALTER TABLE siswa 
ADD COLUMN file_tugas VARCHAR(255) NULL,
ADD COLUMN jawaban_tugas TEXT NULL,
ADD COLUMN tanggal_submit_tugas DATETIME NULL,
ADD COLUMN status_tugas VARCHAR(50) DEFAULT 'belum_submit',
ADD COLUMN nilai_tugas DECIMAL(5,2) NULL,
ADD COLUMN feedback_tugas TEXT NULL,
ADD COLUMN id_tugas_aktif INT NULL;

-- Update ujian table for exam answers
ALTER TABLE ujian 
ADD COLUMN jawaban_ujian TEXT NULL,
ADD COLUMN file_jawaban_ujian VARCHAR(255) NULL,
ADD COLUMN id_siswa_ujian INT NULL,
ADD COLUMN status_ujian VARCHAR(50) DEFAULT 'belum_dikerjakan';