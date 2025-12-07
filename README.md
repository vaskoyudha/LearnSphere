# LearnSphere LMS Platform

🌐 **Your Universe of Knowledge** - Platform pembelajaran online dengan sistem gamifikasi dan sertifikat digital.

## 📋 Fitur Utama

### Untuk Peserta (Students)
- ✅ Registrasi & login dengan sistem gamifikasi
- 📚 Browse & enroll kursus berkualitas
- 🎮 Kumpulkan poin & naik level (Newbie → Explorer → Master → Legend)
- 🏆 Raih badge berdasarkan pencapaian
- 📜 Dapatkan sertifikat digital dengan QR code
- 💬 Ikuti forum diskusi interaktif
- 📊 Tracking progress belajar real-time

### Untuk Pengajar (Instructors)
- ➕ Buat & kelola kursus sendiri
- 📝 Upload modul (video, teks, file, kuis)
- 👥 Monitor progress siswa
- ⭐ Rating & review dari siswa
- 💬 Moderasi forum diskusi kursus

### Untuk Admin
- 🎛️ Dashboard analytics lengkap
- 👤 Kelola semua user (peserta & pengajar)
- 📚 Kelola semua kursus & kategori
- 💰 Verifikasi transaksi pembayaran
- 🏅 Kelola sistem badge
- 📊 Generate laporan

## 🎨 Teknologi

- **Backend**: PHP 8.x (OOP, PDO)
- **Database**: MySQL 8.0
- **Frontend**: HTML5, CSS3 (Colorful Light Mode Design)
- **Icons**: Font Awesome 6
- **Fonts**: Inter & Plus Jakarta Sans

## 🚀 Instalasi

### Prerequisites
- XAMPP (PHP 8.x + MySQL)
- Composer
- Web browser modern

### Langkah Instalasi

1. **Clone/Download Project**
   ```bash
   # Letakkan di: C:\xampp\htdocs\LearnSphere
   ```

2. **Start XAMPP**
   - Jalankan Apache dan MySQL

3. **Buat Database**
   - Buka phpMyAdmin: http://localhost/phpmyadmin
   - Import schema SQL dari `implementation_plan.md`
   - Nama database: `learnsphere_db`

4. **Install Dependencies**
   ```bash
   cd C:\xampp\htdocs\LearnSphere
   composer install
   ```

5. **Konfigurasi**
   - Edit `app/config/database.php` jika perlu:
     ```php
     private $host = 'localhost';
     private $username = 'root';
     private $password = '';
     private $database = 'learnsphere_db';
     ```

6. **Akses Website**
   ```
   http://localhost/LearnSphere/public
   ```

## 📁 Struktur Project

```
LearnSphere/
├── public/              # Document root
│   ├── index.php       # Front controller
│   ├── .htaccess       # URL rewriting
│   └── assets/
│       ├── css/        # Stylesheets
│       ├── js/         # JavaScript
│       └── uploads/    # User uploads
├── app/
│   ├── config/         # Configuration
│   ├── core/           # Core classes (Router, Auth, etc)
│   ├── models/         # Database models
│   ├── controllers/    # Controllers
│   ├── views/          # View templates
│   └── helpers/        # Helper functions
├── vendor/             # Composer dependencies
└── composer.json       # Composer config
```

## 🎮 Sistem Gamifikasi

### Level Sistem
- **Newbie**: 0-99 poin
- **Explorer**: 100-499 poin
- **Master**: 500-999 poin
- **Legend**: 1000+ poin

### Cara Mendapat Poin
- ✅ Menyelesaikan modul: 10 poin/modul
- 🎯 Lulus kuis: Sesuai skor
- 🎓 Menyelesaikan kursus: 100 poin
- 💬 Aktif di forum: Bonus poin
- 🔥 Login berturut-turut: Streak bonus

### Badge yang Tersedia
- 🥉 **Pemula Aktif**: Selesaikan 1 kursus
- 🥈 **Pelajar Konsisten**: Login 7 hari berturut-turut
- 🥇 **Master Kategori**: Selesaikan 5 kursus dalam 1 kategori
- 💬 **Diskusi Aktif**: Buat 10 topik diskusi
- 🎯 **Ahli Kuis**: Perfect score di 3 kuis
- 💎 **Pembelajar Platinum**: Capai 1000 poin total

## 📜 Sistem Sertifikat

- Diterbitkan otomatis setelah menyelesaikan kursus
- Format nomor: `CERT-YYYY-XXXX`
- Dilengkapi QR code untuk verifikasi
- Dapat didownload dalam format PDF
- Verifikasi publik tersedia

## 🎨 Color Palette

- **Primary**: #6366f1 (Indigo)
- **Secondary**: #ec4899 (Pink)
- **Accent**: #f59e0b (Amber)
- **Success**: #10b981 (Emerald)
- **Warning**: #f59e0b (Amber)
- **Error**: #ef4444 (Red)

 ## 🔐 Default Login (setelah database terisi)

- **Admin**: admin@learnsphere.com / password
- **Pengajar**: pengajar@learnsphere.com / password
- **Peserta**: peserta@learnsphere.com / password

## 📝 Catatan Pengembangan

### Fase Saat Ini: ✅ Foundation Complete
- [x] Core MVC Architecture
- [x] Authentication System (3 roles)
- [x] Colorful Design System
- [x] Landing Page
- [x] Login/Register Pages

### Yang Perlu Dikerjakan Selanjutnya:
- [ ] Dashboard untuk setiap role
- [ ] CRUD Kursus & Modul
- [ ] Sistem Enrollment & Payment
- [ ] Quiz System
- [ ] Forum Diskusi
- [ ] Badge & Points Automation
- [ ] Certificate Generation
- [ ] Admin Reports

## 👨‍💻 Developer

Created with ❤️ for education

## 📄 License

Educational Project - Free to use for learning purposes
