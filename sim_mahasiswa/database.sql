-- =========================================================
-- Database: sim_mahasiswa
-- Sistem Informasi Akademik Mahasiswa
-- =========================================================

CREATE DATABASE IF NOT EXISTS sim_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sim_mahasiswa;

-- ---------------------------------------------------------
-- Tabel mahasiswa (data utama)
-- ---------------------------------------------------------
CREATE TABLE mahasiswa (
    nim VARCHAR(15) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L','P') NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    angkatan VARCHAR(4) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel mata_kuliah (data pendukung)
-- ---------------------------------------------------------
CREATE TABLE mata_kuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    kuota INT NOT NULL,
    dosen_pengampu VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel users (login & hak akses)
-- role: admin (petugas akademik) / mahasiswa (pengguna biasa)
-- ---------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','mahasiswa') NOT NULL,
    nim VARCHAR(15) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabel krs (transaksi + penyelesaian transaksi)
-- status aktif  = transaksi berjalan (baru ambil matkul)
-- status selesai = sudah dinilai (penyelesaian transaksi)
-- ---------------------------------------------------------
CREATE TABLE krs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(15) NOT NULL,
    kode_mk VARCHAR(10) NOT NULL,
    semester VARCHAR(30) NOT NULL,
    tanggal_ambil DATE NOT NULL,
    status ENUM('aktif','selesai') NOT NULL DEFAULT 'aktif',
    nilai VARCHAR(2) NULL,
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON DELETE CASCADE,
    FOREIGN KEY (kode_mk) REFERENCES mata_kuliah(kode_mk) ON DELETE CASCADE,
    UNIQUE KEY unik_ambil (nim, kode_mk, semester)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Data awal (seed)
-- ---------------------------------------------------------

-- Mahasiswa
INSERT INTO mahasiswa (nim, nama, jenis_kelamin, prodi, angkatan, alamat, no_hp) VALUES
('2310010001', 'Ahmad Fauzi', 'L', 'Teknik Informatika', '2023', 'Jl. Merdeka No. 1, Padang', '081234567801'),
('2310010002', 'Siti Nurhaliza', 'P', 'Sistem Informasi', '2023', 'Jl. Sudirman No. 5, Padang', '081234567802'),
('2310010003', 'Budi Santoso', 'L', 'Teknik Informatika', '2022', 'Jl. Diponegoro No. 3, Padang', '081234567803');

-- Mata kuliah
INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, kuota, dosen_pengampu) VALUES
('MK001', 'Basis Data', 3, 40, 'Dr. Rina Marlina, M.Kom'),
('MK002', 'Pemrograman Web', 3, 35, 'Andi Saputra, S.Kom., M.T.'),
('MK003', 'Struktur Data', 3, 40, 'Dr. Hendra Wijaya'),
('MK004', 'Jaringan Komputer', 2, 30, 'Fitriani, S.T., M.T.');

-- Users
-- Mahasiswa login pakai NAMA (bukan NIM). NIM tetap tersimpan di kolom nim
-- untuk menghubungkan akun ke data mahasiswa & KRS miliknya.
-- Admin bisa membuat/reset akun mahasiswa lain lewat menu "Data Mahasiswa" -> ikon kunci.
-- password admin        : admin123
-- password Ahmad Fauzi  : mhs123  (NIM 2310010001)
-- password Siti Nurhaliza : siti123 (NIM 2310010002)
-- password Budi Santoso   : budi123 (NIM 2310010003)
INSERT INTO users (username, password, role, nim) VALUES
('admin', '$2b$10$EHfhPBxy5jyA51FmAtUGmed9T5HFMlGtHc8Yyhn.WPR4oiXT8QTGi', 'admin', NULL),
('Ahmad Fauzi', '$2b$10$yhIywGCXO5eoM3Vle7ztTO0lr0qoTZmNZwh2w.X638mCTqVfrBVXi', 'mahasiswa', '2310010001'),
('Siti Nurhaliza', '$2b$10$wGwSlhNhhX0Q1QLRv6x3/.Xw/S46yaFs7g.M1xHuwJFWc1QtGvdgq', 'mahasiswa', '2310010002'),
('Budi Santoso', '$2b$10$i.ywFiu.zSQoPVfxuBJLQOZUrdqIG/R6neuClWzq3SekPXKeqBBZ.', 'mahasiswa', '2310010003');
