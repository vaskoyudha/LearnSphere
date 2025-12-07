-- =============================================
-- LearnSphere Database Schema
-- Platform LMS dengan Gamifikasi
-- =============================================

-- Disable foreign key checks untuk menghindari error saat drop/create table
SET FOREIGN_KEY_CHECKS=0;

-- Drop existing tables jika ada (urutan terbalik dari dependencies)
DROP TABLE IF EXISTS history_login;
DROP TABLE IF EXISTS pengaturan_sistem;
DROP TABLE IF EXISTS notifikasi;
DROP TABLE IF EXISTS sertifikat;
DROP TABLE IF EXISTS review_kursus;
DROP TABLE IF EXISTS balasan_forum;
DROP TABLE IF EXISTS forum_diskusi;
DROP TABLE IF EXISTS jawaban_peserta;
DROP TABLE IF EXISTS attempt_kuis;
DROP TABLE IF EXISTS pilihan_jawaban;
DROP TABLE IF EXISTS soal_kuis;
DROP TABLE IF EXISTS kuis;
DROP TABLE IF EXISTS pencapaian_badge;
DROP TABLE IF EXISTS badge;
DROP TABLE IF EXISTS progress_modul;
DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS pendaftaran;
DROP TABLE IF EXISTS modul;
DROP TABLE IF EXISTS kursus;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS peserta;
DROP TABLE IF EXISTS pengajar;
DROP TABLE IF EXISTS admin;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telepon VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    foto_profil VARCHAR(255),
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pengajar
CREATE TABLE IF NOT EXISTS pengajar (
    id_pengajar INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telepon VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    keahlian TEXT,
    rating DECIMAL(3,2) DEFAULT 0.00,
    foto_profil VARCHAR(255),
    bio TEXT,
    saldo DECIMAL(12,2) DEFAULT 0.00,
    status_verifikasi ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    tanggal_bergabung DATE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Peserta
CREATE TABLE IF NOT EXISTS peserta (
    id_peserta INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telepon VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    foto_profil VARCHAR(255),
    tanggal_daftar DATE,
    total_poin INT DEFAULT 0,
    level ENUM('Newbie', 'Explorer', 'Master', 'Legend') DEFAULT 'Newbie',
    streak_days INT DEFAULT 0,
    last_login_date DATE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    icon VARCHAR(50),
    slug VARCHAR(100) UNIQUE,
    urutan INT DEFAULT 0,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Kursus
CREATE TABLE IF NOT EXISTS kursus (
    id_kursus INT PRIMARY KEY AUTO_INCREMENT,
    nama_kursus VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    id_kategori INT,
    id_pengajar INT,
    gambar_thumbnail VARCHAR(255),
    harga DECIMAL(10,2) DEFAULT 0.00,
    tingkat_kesulitan ENUM('Pemula', 'Menengah', 'Lanjutan') DEFAULT 'Pemula',
    poin_kursus INT DEFAULT 0,
    durasi_menit INT DEFAULT 0,
    jumlah_peserta INT DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0.00,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL,
    FOREIGN KEY (id_pengajar) REFERENCES pengajar(id_pengajar) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Modul
CREATE TABLE IF NOT EXISTS modul (
    id_modul INT PRIMARY KEY AUTO_INCREMENT,
    nama_modul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    id_kursus INT NOT NULL,
    urutan INT DEFAULT 0,
    poin_modul INT DEFAULT 0,
    durasi_menit INT DEFAULT 0,
    tipe_konten ENUM('video', 'article', 'quiz', 'project', 'exercise') DEFAULT 'video',
    konten_url VARCHAR(255),
    is_free BOOLEAN DEFAULT FALSE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kursus) REFERENCES kursus(id_kursus) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pendaftaran (Enrollments)
CREATE TABLE IF NOT EXISTS pendaftaran (
    id_pendaftaran INT PRIMARY KEY AUTO_INCREMENT,
    id_peserta INT NOT NULL,
    id_kursus INT NOT NULL,
    tanggal_daftar DATE,
    status_verifikasi ENUM('pending', 'verified', 'expired') DEFAULT 'pending',
    progress_belajar INT DEFAULT 0,
    poin_terkumpul INT DEFAULT 0,
    tanggal_selesai DATE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE,
    FOREIGN KEY (id_kursus) REFERENCES kursus(id_kursus) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (id_peserta, id_kursus)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
    id_pendaftaran INT NOT NULL,
    jumlah_pembayaran DECIMAL(10,2) NOT NULL,
    metode_pembayaran ENUM('transfer_bank', 'e-wallet', 'credit_card', 'free') DEFAULT 'transfer_bank',
    status_pembayaran ENUM('pending', 'verified', 'failed', 'expired') DEFAULT 'pending',
    bukti_pembayaran VARCHAR(255),
    tanggal_pembayaran DATE,
    tanggal_verifikasi DATE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Progress Modul
CREATE TABLE IF NOT EXISTS progress_modul (
    id_progress INT PRIMARY KEY AUTO_INCREMENT,
    id_pendaftaran INT NOT NULL,
    id_modul INT NOT NULL,
    status_selesai BOOLEAN DEFAULT FALSE,
    poin_diperoleh INT DEFAULT 0,
    waktu_selesai TIMESTAMP NULL,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran) ON DELETE CASCADE,
    FOREIGN KEY (id_modul) REFERENCES modul(id_modul) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (id_pendaftaran, id_modul)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Badge
CREATE TABLE IF NOT EXISTS badge (
    id_badge INT PRIMARY KEY AUTO_INCREMENT,
    nama_badge VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    icon VARCHAR(50),
    tingkat ENUM('bronze', 'silver', 'gold', 'platinum') DEFAULT 'bronze',
    poin_minimum INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pencapaian Badge
CREATE TABLE IF NOT EXISTS pencapaian_badge (
    id_pencapaian INT PRIMARY KEY AUTO_INCREMENT,
    id_peserta INT NOT NULL,
    id_badge INT NOT NULL,
    tanggal_diperoleh TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE,
    FOREIGN KEY (id_badge) REFERENCES badge(id_badge) ON DELETE CASCADE,
    UNIQUE KEY unique_achievement (id_peserta, id_badge)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Kuis
CREATE TABLE IF NOT EXISTS kuis (
    id_kuis INT PRIMARY KEY AUTO_INCREMENT,
    id_modul INT NOT NULL,
    judul_kuis VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    durasi_menit INT DEFAULT 30,
    passing_score INT DEFAULT 70,
    jumlah_soal INT DEFAULT 10,
    acak_soal BOOLEAN DEFAULT TRUE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_modul) REFERENCES modul(id_modul) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Soal Kuis
CREATE TABLE IF NOT EXISTS soal_kuis (
    id_soal INT PRIMARY KEY AUTO_INCREMENT,
    id_kuis INT NOT NULL,
    pertanyaan TEXT NOT NULL,
    tipe_soal ENUM('multiple_choice', 'true_false', 'essay') DEFAULT 'multiple_choice',
    poin_soal INT DEFAULT 10,
    urutan INT DEFAULT 0,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kuis) REFERENCES kuis(id_kuis) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pilihan Jawaban
CREATE TABLE IF NOT EXISTS pilihan_jawaban (
    id_pilihan INT PRIMARY KEY AUTO_INCREMENT,
    id_soal INT NOT NULL,
    teks_pilihan TEXT NOT NULL,
    is_benar BOOLEAN DEFAULT FALSE,
    urutan INT DEFAULT 0,
    FOREIGN KEY (id_soal) REFERENCES soal_kuis(id_soal) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Attempt Kuis
CREATE TABLE IF NOT EXISTS attempt_kuis (
    id_attempt INT PRIMARY KEY AUTO_INCREMENT,
    id_kuis INT NOT NULL,
    id_peserta INT NOT NULL,
    id_pendaftaran INT NOT NULL,
    nilai INT DEFAULT 0,
    jumlah_benar INT DEFAULT 0,
    jumlah_salah INT DEFAULT 0,
    status ENUM('in_progress', 'completed') DEFAULT 'in_progress',
    waktu_mulai TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    waktu_selesai TIMESTAMP NULL,
    FOREIGN KEY (id_kuis) REFERENCES kuis(id_kuis) ON DELETE CASCADE,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Jawaban Peserta
CREATE TABLE IF NOT EXISTS jawaban_peserta (
    id_jawaban INT PRIMARY KEY AUTO_INCREMENT,
    id_attempt INT NOT NULL,
    id_soal INT NOT NULL,
    id_pilihan INT,
    jawaban_essay TEXT,
    is_benar BOOLEAN DEFAULT FALSE,
    poin_diperoleh INT DEFAULT 0,
    tanggal_dijawab TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_attempt) REFERENCES attempt_kuis(id_attempt) ON DELETE CASCADE,
    FOREIGN KEY (id_soal) REFERENCES soal_kuis(id_soal) ON DELETE CASCADE,
    FOREIGN KEY (id_pilihan) REFERENCES pilihan_jawaban(id_pilihan) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Forum Diskusi
CREATE TABLE IF NOT EXISTS forum_diskusi (
    id_forum INT PRIMARY KEY AUTO_INCREMENT,
    id_kursus INT NOT NULL,
    id_peserta INT NOT NULL,
    judul_topik VARCHAR(200) NOT NULL,
    isi_topik TEXT NOT NULL,
    is_pinned BOOLEAN DEFAULT FALSE,
    jumlah_balasan INT DEFAULT 0,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kursus) REFERENCES kursus(id_kursus) ON DELETE CASCADE,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Balasan Forum
CREATE TABLE IF NOT EXISTS balasan_forum (
    id_balasan INT PRIMARY KEY AUTO_INCREMENT,
    id_forum INT NOT NULL,
    id_peserta INT,
    id_pengajar INT,
    isi_balasan TEXT NOT NULL,
    is_accepted BOOLEAN DEFAULT FALSE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_forum) REFERENCES forum_diskusi(id_forum) ON DELETE CASCADE,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE,
    FOREIGN KEY (id_pengajar) REFERENCES pengajar(id_pengajar) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Review Kursus
CREATE TABLE IF NOT EXISTS review_kursus (
    id_review INT PRIMARY KEY AUTO_INCREMENT,
    id_kursus INT NOT NULL,
    id_peserta INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    komentar TEXT,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kursus) REFERENCES kursus(id_kursus) ON DELETE CASCADE,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE,
    UNIQUE KEY unique_review (id_kursus, id_peserta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Sertifikat
CREATE TABLE IF NOT EXISTS sertifikat (
    id_sertifikat INT PRIMARY KEY AUTO_INCREMENT,
    id_pendaftaran INT NOT NULL,
    nomor_sertifikat VARCHAR(50) UNIQUE NOT NULL,
    tanggal_terbit DATE,
    file_sertifikat VARCHAR(255),
    status ENUM('pending', 'issued', 'revoked') DEFAULT 'pending',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id_pendaftaran) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Notifikasi
CREATE TABLE IF NOT EXISTS notifikasi (
    id_notifikasi INT PRIMARY KEY AUTO_INCREMENT,
    id_peserta INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    tipe ENUM('info', 'warning', 'achievement', 'course', 'forum') DEFAULT 'info',
    url_terkait VARCHAR(255),
    is_read BOOLEAN DEFAULT FALSE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_peserta) REFERENCES peserta(id_peserta) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pengaturan Sistem
CREATE TABLE IF NOT EXISTS pengaturan_sistem (
    id_pengaturan INT PRIMARY KEY AUTO_INCREMENT,
    kunci VARCHAR(100) UNIQUE NOT NULL,
    nilai TEXT,
    deskripsi TEXT,
    tanggal_diperbarui TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel History Login
CREATE TABLE IF NOT EXISTS history_login (
    id_history INT PRIMARY KEY AUTO_INCREMENT,
    user_type ENUM('admin', 'pengajar', 'peserta') NOT NULL,
    user_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- INDEXES untuk Optimasi Query
-- =============================================

-- Index untuk searching dan filtering
CREATE INDEX idx_kursus_kategori ON kursus(id_kategori);
CREATE INDEX idx_kursus_pengajar ON kursus(id_pengajar);
CREATE INDEX idx_kursus_status ON kursus(status);
CREATE INDEX idx_modul_kursus ON modul(id_kursus);
CREATE INDEX idx_pendaftaran_peserta ON pendaftaran(id_peserta);
CREATE INDEX idx_pendaftaran_kursus ON pendaftaran(id_kursus);
CREATE INDEX idx_forum_kursus ON forum_diskusi(id_kursus);
CREATE INDEX idx_notifikasi_peserta ON notifikasi(id_peserta, is_read);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS=1;
