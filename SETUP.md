# BDG Ultra 100 - SETUP GUIDE

## 🚀 Quick Start

Ikuti panduan ini untuk setup dan menjalankan website BDG Ultra 100 di server lokal Anda.

---

## ✅ Prerequisites

Pastikan Anda sudah install:
- **XAMPP** (Apache + MySQL + PHP) atau server web lainnya
- **PHP 7.4 atau lebih tinggi**
- **MySQL 5.7 atau lebih tinggi**
- **Web Browser** (Chrome, Firefox, Safari, Edge)

---

## 📋 Step-by-Step Setup

### Step 1: Persiapkan Folder Project
```bash
# Arahkan ke folder htdocs XAMPP
cd C:\xampp\htdocs

# Atau jika menggunakan folder lain, pastikan folder sudah ada dengan nama bdg_ultra
```

### Step 2: Copy File Project
1. Copy semua file dari project ke folder: `C:\xampp\htdocs\bdg_ultra\`
2. Pastikan struktur folder sesuai

### Step 3: Setup Database

#### Method 1: Menggunakan PHPMyAdmin (Recommended)
```
1. Buka XAMPP Control Panel
2. Klik tombol "Start" untuk MySQL
3. Buka browser dan akses: http://localhost/phpmyadmin
4. Login dengan username: root (password kosong)
5. Klik menu "Databases" atau "New"
6. Buat database baru dengan nama: bdg_ultra
7. Pilih database bdg_ultra yang sudah dibuat
8. Klik tab "Import"
9. Pilih file: database.sql dari project
10. Klik tombol "Go/Import"
```

#### Method 2: Menggunakan Command Line
```bash
# Buka Command Prompt
# Arahkan ke folder mysql
cd C:\xampp\mysql\bin

# Buat database
mysql -u root -p
# Ketik password (jika ada), tekan Enter

# Di MySQL prompt, ketik:
CREATE DATABASE bdg_ultra;
USE bdg_ultra;
SOURCE C:/xampp/htdocs/bdg_ultra/database.sql;
EXIT;
```

### Step 4: Update Konfigurasi Database (Jika Diperlukan)

Edit file: `config/database.php`

```php
define('DB_HOST', 'localhost');    // Host MySQL
define('DB_USER', 'root');         // Username MySQL
define('DB_PASS', '');             // Password MySQL (kosong untuk default)
define('DB_NAME', 'bdg_ultra');    // Nama database
```

**Catatan**: Jika Anda menggunakan password MySQL, masukkan di `DB_PASS`

### Step 5: Start Server

#### Cara 1: Menggunakan XAMPP Control Panel
1. Buka XAMPP Control Panel
2. Klik "Start" untuk Apache
3. Klik "Start" untuk MySQL

#### Cara 2: Menggunakan Command Line (Windows)
```bash
# Start Apache dan MySQL service
net start Apache2.4
net start MySQL80
```

### Step 6: Akses Website

Buka browser Anda dan akses:
```
http://localhost/bdg_ultra/
```

✅ Website siap digunakan!

---

## 🎯 Testing Website

### Test Account (Email/Password)
```
Email: test@example.com
Password: password123

(Anda dapat membuat akun baru melalui halaman Register)
```

### Main Features to Test
1. ✅ **Homepage** - Lihat informasi event
2. ✅ **Register** - Buat akun baru
3. ✅ **Login** - Login dengan email/password
4. ✅ **Categories** - Lihat semua kategori race
5. ✅ **Register Race** - Daftar ke kategori pilihan
6. ✅ **Dashboard** - Lihat registrasi Anda
7. ✅ **Edit Profile** - Update data profil
8. ✅ **Change Password** - Ubah password
9. ✅ **Admin Dashboard** - Lihat statistik (akses: `/admin/dashboard.php`)

---

## 📁 File Structure Explanation

```
bdg_ultra/
│
├── 📄 index.php                 # Homepage utama
├── 📄 database.sql              # Database schema
├── 📄 README.md                 # Dokumentasi project
├── 📄 SETUP.md                  # File ini
├── 📄 .htaccess                 # URL rewriting config
│
├── 📂 config/                   # Konfigurasi project
│   ├── database.php             # Database connection
│   └── session.php              # Session management
│
├── 📂 assets/                   # Static files
│   ├── css/                     # CSS files
│   ├── js/                      # JavaScript files
│   └── images/                  # Image files
│
├── 📂 includes/                 # Reusable components
│   ├── header.php               # HTML header
│   ├── navbar.php               # Navigation bar
│   └── footer.php               # Footer
│
├── 📂 auth/                     # Authentication
│   ├── login.php                # Login page
│   ├── register.php             # Registration page
│   ├── logout.php               # Logout function
│   └── social-login.php         # Social login handler
│
├── 📂 pages/                    # Static pages
│   ├── categories.php           # All categories
│   ├── category-detail.php      # Category details
│   ├── rules.php                # Rules & regulations
│   ├── contact.php              # Contact page
│   └── submit-contact.php       # Contact form handler
│
├── 📂 dashboard/                # User dashboard
│   ├── my-registrations.php     # View registrations
│   ├── register-race.php        # Register for race
│   ├── cancel-registration.php  # Cancel registration
│   ├── edit-profile.php         # Edit profile
│   └── change-password.php      # Change password
│
└── 📂 admin/                    # Admin panel
    ├── dashboard.php            # Admin dashboard
    ├── export-users.php         # Export users CSV
    ├── export-registrations.php # Export registrations CSV
    └── export-categories.php    # Export categories CSV
```

---

## 🔐 Security Notes

### Important for Production:
1. **Change Database Password** - Ganti password MySQL default
2. **Update Database Credentials** - Perbarui di `config/database.php`
3. **Enable HTTPS** - Setup SSL certificate
4. **Update .htaccess** - Uncomment redirect HTTPS
5. **Setup Email** - Configure mail server untuk contact form
6. **Backup Database** - Setup regular backups

### Default Admin Access:
- URL: `http://localhost/bdg_ultra/admin/dashboard.php`
- Akses saat ini tanpa password untuk demo
- Di production, implementasikan authentication untuk admin

---

## 🐛 Troubleshooting

### Problem 1: "Can't connect to database"
**Solution:**
- Pastikan MySQL service running
- Check konfigurasi di `config/database.php`
- Verify username dan password MySQL

### Problem 2: "404 Page Not Found"
**Solution:**
- Pastikan folder `bdg_ultra` berada di `htdocs`
- Check URL: `http://localhost/bdg_ultra/`
- Enable mod_rewrite di Apache

### Problem 3: "Session not working"
**Solution:**
- Check folder permissions
- Pastikan `session.save_path` writable
- Restart Apache dan MySQL

### Problem 4: "CSS/JS not loading"
**Solution:**
- Clear browser cache (Ctrl+Shift+Delete)
- Check browser console untuk errors
- Verify Tailwind CSS CDN link aktif

### Problem 5: "Password hashing error"
**Solution:**
- Pastikan PHP version >= 7.0
- Update `config/database.php` dan reload

---

## 📊 Database Tables

### Users Table
Menyimpan informasi user yang registrasi

### Race Categories Table
Menyimpan informasi 6 kategori race dengan details

### Race Registration Tables
Tabel terpisah untuk setiap kategori:
- `race_13k`
- `race_27k`
- `race_42k`
- `race_70k`
- `race_100k`
- `race_161k`

---

## 🎨 Customization

### Mengubah Warna Theme
Edit di halaman yang ingin diubah, cari Tailwind class:
```html
<!-- Ganti dari blue ke warna lain -->
<div class="bg-blue-600">  <!-- Blue -->
<div class="bg-green-600"> <!-- Green -->
<div class="bg-purple-600"><!-- Purple -->
```

### Mengubah Race Categories
Edit di `database.sql` sebelum import, atau langsung di PHPMyAdmin

### Mengubah Pricing
Edit tabel `race_categories` di PHPMyAdmin

---

## 📞 Support & Contact

Jika ada pertanyaan atau masalah:
- **Email**: bdgexplorer.contact@gmail.com
- **Phone**: +62 812-3456-7890

---

## ✨ Next Steps

Setelah setup selesai:

1. ✅ Buat akun test dan test semua fitur
2. ✅ Customize warna dan design sesuai brand
3. ✅ Setup email untuk contact form
4. ✅ Setup Google OAuth untuk social login
5. ✅ Setup domain dan hosting
6. ✅ Setup HTTPS/SSL certificate
7. ✅ Backup dan deploy ke production

---

## 📝 Version Info

- **Version**: 1.0.0
- **Created**: 2026
- **Last Updated**: 2026
- **PHP**: 7.4+
- **MySQL**: 5.7+

---

**Happy Running! 🏃‍♂️**

© 2026 BDG Ultra 100. All rights reserved.
