-- LearnSphere Database Seeding
-- Data sample untuk testing dan development

-- Insert Admin
INSERT INTO admin (nama, email, password, role, tanggal_dibuat) VALUES
('Super Admin', 'admin@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', NOW()),
('Admin Support', 'support@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW());
-- Password untuk semua: password

-- Insert Kategori
INSERT INTO kategori (nama_kategori, deskripsi, icon, slug) VALUES
('Web Development', 'Pelajari pengembangan website dan aplikasi web', 'code', 'web-development'),
('Data Science', 'Analisis data, machine learning, dan AI', 'chart-line', 'data-science'),
('Mobile Development', 'Pengembangan aplikasi Android dan iOS', 'mobile-alt', 'mobile-development'),
('Design', 'UI/UX Design, Graphic Design', 'paint-brush', 'design'),
('Business', 'Manajemen, Marketing, Entrepreneurship', 'briefcase', 'business'),
('Digital Marketing', 'SEO, Social Media, Content Marketing', 'bullhorn', 'digital-marketing');

-- Insert Pengajar
INSERT INTO pengajar (nama, email, password, keahlian, rating, bio, tanggal_bergabung) VALUES
('Budi Santoso', 'budi@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 'Web Development, JavaScript, React', 4.8, 
 'Full-stack developer dengan pengalaman 10 tahun. Passionate tentang mengajar dan berbagi ilmu.', 
 '2024-01-15'),
 
('Siti Nurhaliza', 'siti@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Data Science, Python, Machine Learning', 4.9,
 'Data Scientist di perusahaan teknologi terkemuka. Spesialisasi di machine learning dan AI.',
 '2024-01-20'),
 
('Ahmad Hidayat', 'ahmad@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Mobile Development, Flutter, Kotlin', 4.7,
 'Mobile developer dengan passion untuk membuat aplikasi yang user-friendly.',
 '2024-01-25'),
 
('Dewi Lestari', 'dewi@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'UI/UX Design, Figma, Adobe XD', 4.6,
 'UI/UX Designer dengan pengalaman di berbagai startup dan perusahaan besar.',
 '2024-02-01');

-- Insert Peserta
INSERT INTO peserta (nama, email, password, tanggal_daftar, total_poin, level, streak_days) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 '2024-02-15', 150, 'Explorer', 7),
 
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '2024-02-20', 550, 'Master', 14),
 
('Ali Rahman', 'ali@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '2024-03-01', 50, 'Newbie', 3),
 
('Siti Aminah', 'aminah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '2024-03-05', 1200, 'Legend', 30);

-- Insert Kursus
INSERT INTO kursus (nama_kursus, deskripsi, id_kategori, id_pengajar, harga, tingkat_kesulitan, poin_kursus, durasi_menit, status, tanggal_dibuat) VALUES
('Master React JS dari Dasar hingga Mahir', 
 'Pelajari React JS dari fundamental hingga advanced concepts. Termasuk Hooks, Context API, Redux, dan project real-world.',
 1, 1, 350000, 'Menengah', 100, 1200, 'published', '2024-02-01'),
 
('Python untuk Data Science', 
 'Kursus lengkap Python untuk analisis data, visualisasi, dan machine learning menggunakan Pandas, NumPy, dan Scikit-learn.',
 2, 2, 0, 'Pemula', 80, 900, 'published', '2024-02-05'),
 
('Flutter Mobile Development', 
 'Bangun aplikasi mobile cross-platform dengan Flutter. Dari widget dasar hingga state management dan API integration.',
 3, 3, 400000, 'Menengah', 120, 1500, 'published', '2024-02-10'),
 
('UI/UX Design Fundamental', 
 'Pelajari prinsip-prinsip design, user research, wireframing, prototyping dengan Figma.',
 4, 4, 300000, 'Pemula', 70, 800, 'published', '2024-02-15'),
 
('Web Development Bootcamp', 
 'Bootcamp komprehensif HTML, CSS, JavaScript, Node.js, Express, MongoDB. Build 10+ projects!',
 1, 1, 500000, 'Pemula', 150, 2400, 'published', '2024-02-20'),
 
('Advanced Machine Learning', 
 'Deep learning, neural networks, computer vision, NLP.Gunakan TensorFlow dan PyTorch.',
 2, 2, 600000, 'Lanjutan', 200, 1800, 'published', '2024-02-25');

-- Insert Modul untuk kursus pertama (React JS)
INSERT INTO modul (nama_modul, deskripsi, id_kursus, urutan, poin_modul, durasi_menit, tipe_konten) VALUES
('Pengenalan React JS', 'Memahami apa itu React, komponen, dan JSX', 1, 1, 10, 60, 'video'),
('State dan Props', 'Belajar mengelola state dan props dalam React', 1, 2, 10, 90, 'video'),
('React Hooks', 'useState, useEffect, useContext dan custom hooks', 1, 3, 15, 120, 'video'),
('React Router', 'Navigasi dan routing dalam aplikasi React', 1, 4, 10, 75, 'video'),
('State Management dengan Redux', 'Implementasi Redux untuk state management global', 1, 5, 20, 150, 'video'),
('Final Project', 'Bangun aplikasi e-commerce lengkap dengan React', 1, 6, 35, 300, 'project');

-- Insert Badge
INSERT INTO badge (nama_badge, deskripsi, icon, tingkat, poin_minimum, is_active) VALUES
('Pemula Aktif', 'Selesaikan kursus pertama Anda', 'trophy', 'bronze', 0, 1),
('Pelajar Konsisten', 'Login 7 hari berturut-turut', 'fire', 'silver', 0, 1),
('Explorer Sejati', 'Raih 100 poin total', 'compass', 'bronze', 100, 1),
('Master Learner', 'Raih 500 poin total', 'star', 'gold', 500, 1),
('Legend', 'Raih 1000 poin total', 'crown', 'platinum', 1000, 1),
('Diskusi Aktif', 'Buat 10 topik diskusi di forum', 'comments', 'silver', 0, 1),
('Ahli Kuis', 'Perfect score di 3 kuis berturut-turut', 'check-circle', 'gold', 0, 1),
('Pembelajar Platinum', 'Selesaikan 10 kursus', 'graduation-cap', 'platinum', 0, 1);

-- Insert Notifikasi untuk peserta
INSERT INTO notifikasi (id_peserta, judul, pesan, tipe, is_read, tanggal_dibuat) VALUES
(1, 'Selamat Datang!', 'Terima kasih telah bergabung dengan LearnSphere. Mulai perjalanan belajar Anda sekarang!', 'info', 0, NOW()),
(2, 'Badge Baru!', 'Selamat! Anda mendapatkan badge "Master Learner"', 'achievement', 0, NOW());

-- Insert example pendaftaran (enrollments)
INSERT INTO pendaftaran (id_peserta, id_kursus, tanggal_daftar, status_verifikasi, progress_belajar, poin_terkumpul) VALUES
(1, 1, '2024-03-01', 'verified', 35, 35),
(1, 2, '2024-03-05', 'verified', 60, 48),
(2, 3, '2024-03-02', 'verified', 80, 96),
(2, 4, '2024-03-03', 'verified', 100, 70),
(3, 2, '2024-03-10', 'pending', 0, 0);

-- Insert transaksi
INSERT INTO transaksi (id_pendaftaran, jumlah_pembayaran, metode_pembayaran, status_pembayaran, tanggal_pembayaran) VALUES
(1, 350000, 'transfer_bank', 'verified', '2024-03-01'),
(3, 400000, 'e-wallet', 'verified', '2024-03-02'),
(4, 300000, 'transfer_bank', 'verified', '2024-03-03'),
(5, 0, 'free', 'verified', '2024-03-10');

-- Notes:
-- Password untuk semua akun: password
-- Admin: admin@learnsphere.com / password
-- Pengajar: budi@learnsphere.com / password (dan lainnya)
-- Peserta: john@example.com / password (dan lainnya)
