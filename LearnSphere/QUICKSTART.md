# LearnSphere - Quick Start Guide

## 🚀 Setup XAMPP & Database

### 1. Start XAMPP Services
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### 2. Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create database
3. Database name: `learnsphere_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### 3. Import Database Schema
Copy the complete SQL schema from `implementation_plan.md` (lines 138-546) and execute in phpMyAdmin's SQL tab.

This will create all 20+ tables including:
- `peserta`, `pengajar`, `admin`
- `kursus`, `modul`, `kategori`
- `pendaftaran`, `transaksi`
- `badge`, `pencapaian_badge`
- `forum_diskusi`, `balasan_forum`
- `sertifikat`
- And more...

### 4. Insert Sample Admin Account
```sql
INSERT INTO admin (nama, email, password, role) 
VALUES ('Admin LearnSphere', 'admin@learnsphere.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');
-- Password: password
```

### 5. Access Website
Navigate to: `http://localhost/LearnSphere/public`

## 🎨 Available Pages

### Public Pages
- **Landing Page**: `/`
- **Login**: `/login`
- **Register**: `/register`
- **Courses**: `/courses`

### Admin Panel
- **Dashboard**: `/admin/dashboard`
- **User Management**: `/admin/users`
- Login with: `admin@learnsphere.com` / `password`

## 📊 What's Working Now

✅ **Foundation (Phase 1-2)**
- Complete MVC architecture
- Authentication for 3 user types
- Beautiful colorful design system

✅ **Admin Panel (Phase 3 - Partial)**
- Dashboard with statistics
- User management (view & delete)
- Responsive sidebar & topbar

## 🎯 Next Development Steps

Continue with:
- [ ] Category management CRUD
- [ ] Course management CRUD
- [ ] Badge system CRUD
- [ ] Student dashboard
- [ ] Instructor dashboard
- [ ] Enrollment system
- [ ] Quiz functionality
- [ ] Forum system
- [ ] Certificate generation

## 🎨 Design Highlights

**Color Palette**
- Primary: Vibrant Indigo (#6366f1)
- Secondary: Hot Pink (#ec4899)
- Accent: Amber (#f59e0b)
- Success: Emerald (#10b981)

**Features**
- Animated hero section with floating cards
- Gradient buttons and text
- Modern card designs with hover effects
- Responsive layout
- Clean admin interface

## 📝 File Count: 43 Files Created

All organized in proper MVC structure ready for deployment!
