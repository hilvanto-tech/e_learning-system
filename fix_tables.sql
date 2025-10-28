-- Remove columns from siswa table
ALTER TABLE siswa 
DROP COLUMN file_tugas,
DROP COLUMN jawaban_tugas,
DROP COLUMN tanggal_submit_tugas,
DROP COLUMN status_tugas,
DROP COLUMN nilai_tugas,
DROP COLUMN feedback_tugas,
DROP COLUMN id_tugas_aktif;

-- Add columns to tugas table for storing student answers
ALTER TABLE tugas 
ADD COLUMN jawaban_siswa TEXT NULL,
ADD COLUMN file_jawaban_siswa VARCHAR(255) NULL,
ADD COLUMN id_siswa_submit INT NULL,
ADD COLUMN tanggal_submit DATETIME NULL,
ADD COLUMN status_submit VARCHAR(50) DEFAULT 'belum_submit',
ADD COLUMN nilai_siswa DECIMAL(5,2) NULL,
ADD COLUMN feedback_siswa TEXT NULL;