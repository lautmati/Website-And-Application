# BDG Ultra 100 - Website Documentation

## Deskripsi Project
Website pendaftaran untuk BDG Ultra 100, sebuah event trail running ultra marathon dengan 6 kategori berbeda. Website dibangun menggunakan PHP dan MySQL dengan desain responsive menggunakan Tailwind CSS.

## Fitur Utama
- ✅ Registrasi akun dengan email/password
- ✅ Login dan Logout
- ✅ 6 Kategori race (13K, 27K, 42K, 70K, 100K, 161K)
- ✅ Sistem pendaftaran race dengan nomor BIB otomatis
- ✅ Dashboard pengguna untuk melihat registrasi
- ✅ Admin dashboard dengan statistik
- ✅ Database terpisah per kategori
- ✅ Design responsif dengan Tailwind CSS

## Setup Instructions

### 1. Persiapan Database
1. Buka PHPMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru atau gunakan database yang sudah ada
3. Copy konten file `database.sql` ke PHPMyAdmin SQL Editor
4. Jalankan query untuk membuat tabel dan insert data

### 2. Update Konfigurasi Database
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Ganti dengan username MySQL Anda
define('DB_PASS', '');          // Ganti dengan password MySQL Anda (jika ada)
define('DB_NAME', 'bdg_ultra'); // Ganti dengan nama database Anda
```

### 3. Deploy Website
1. Copy semua file ke folder `htdocs` (untuk XAMPP) atau folder web server Anda
2. Pastikan struktur folder sudah benar
3. Akses melalui browser: `http://localhost/bdg_ultra/`

## Struktur Folder
```
bdg_ultra/
├── assets/
│   ├── css/          # CSS files
│   ├── js/           # JavaScript files
│   └── images/       # Gambar
├── auth/             # Authentication pages
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── config/           # Configuration files
│   ├── database.php
│   └── session.php
├── pages/            # Static pages
│   ├── categories.php
│   ├── rules.php
│   ├── contact.php
│   ├── category-detail.php
│   └── submit-contact.php
├── dashboard/        # User dashboard
│   ├── my-registrations.php
│   ├── register-race.php
│   ├── cancel-registration.php
│   ├── edit-profile.php
│   └── change-password.php
├── admin/            # Admin pages
│   └── dashboard.php
├── includes/         # Reusable components
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── index.php         # Homepage
└── database.sql      # Database schema
```

## Database Schema

### Tabel Users
```sql
- id: INT (Primary Key)
- name: VARCHAR(255)
- email: VARCHAR(255) UNIQUE
- phone: VARCHAR(20)
- auth_provider: ENUM ('google', 'bdg_explorer', 'email')
- password: VARCHAR(255)
- created_at: TIMESTAMP
```

### Tabel Race Categories
```sql
- id: INT (Primary Key)
- name: VARCHAR(255)
- distance: VARCHAR(10)
- start_time: VARCHAR(10)
- duration: VARCHAR(50)
- elevation_gain: VARCHAR(50)
- price: DECIMAL(10,2)
- quota: INT
- registered_count: INT
```

### Tabel Race Registrations
Tabel terpisah untuk setiap kategori:
- race_13k
- race_27k
- race_42k
- race_70k
- race_100k
- race_161k

Struktur setiap tabel:
```sql
- id: INT (Primary Key)
- user_id: INT (Foreign Key)
- bib_number: VARCHAR(20)
- status: ENUM ('registered', 'confirmed', 'cancelled')
- registration_date: TIMESTAMP
```

## Kategori Race

| Kategori | Distance | Harga | Quota | Start Time | Duration | Elevation |
|----------|----------|-------|-------|-----------|----------|-----------|
| Sukawana Trail Run | 13 KM | Rp 250,000 | 500 | 06:00 WIB | 4 Hours | +720 M |
| Jayagiri Trail Run | 27 KM | Rp 350,000 | 400 | 05:30 WIB | 8 Hours | +1,390 M |
| Dayang Sumbi Marathon | 42 KM | Rp 450,000 | 300 | 01:00 WIB | 14 Hours | +2,640 M |
| Sri Ajnyana Ultra Trail | 70 KM | Rp 550,000 | 200 | 05:15 WIB | 19 Hours | +3,490 M |
| Bujangga Manik Ultra Trail | 100 KM | Rp 650,000 | 150 | 05:00 WIB | 33 Hours | +6,610 M |
| Sangkuriang Ultra Trail | 161 KM | Rp 750,000 | 100 | 19:00 WIB | 45 Hours | +9,637 M |

## Fitur Keamanan
- Password hashing dengan bcrypt
- SQL Prepared Statements untuk prevent SQL injection
- Session management untuk track user login
- Input validation dan sanitization

## Teknologi yang Digunakan
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, Tailwind CSS
- **Icons**: Font Awesome
- **CDN**: Tailwind CSS CDN

## Konfigurasi Tambahan

### Untuk Production
1. Update `DB_HOST`, `DB_USER`, `DB_PASS` dengan kredensial production
2. Enable SSL/TLS untuk secure connection
3. Setup email configuration untuk contact form
4. Implement proper error handling dan logging
5. Setup backup database regular

### Untuk Development
1. Enable error display di `php.ini`
2. Setup debugging tools (XDebug)
3. Gunakan local database untuk testing

## Troubleshooting

### Database Connection Error
- Pastikan MySQL service running
- Check konfigurasi di `config/database.php`
- Verify kredensial database

### Login Tidak Bekerja
- Clear browser cache
- Check session folder permissions
- Verify PHP session settings

### Display Issues
- Clear browser cache
- Check Tailwind CSS CDN loading
- Verify browser compatibility

## Kontak & Support
Email: bdgexplorer.contact@gmail.com
Phone: +62 812-3456-7890

## License
© 2026 BDG Ultra 100. All rights reserved.
