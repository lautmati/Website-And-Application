# 🚀 COMPLETE SETUP INSTRUCTIONS - BDG Ultra 100

**Date:** May 18, 2026

---

## 📋 Table of Contents
1. Database Setup
2. Admin Account Creation
3. Testing the System
4. Admin Workflow
5. Troubleshooting

---

## Step 1️⃣ Database Setup

### Option A: Fresh Installation (Recommended)

1. **Open PHPMyAdmin**
   ```
   URL: http://localhost/phpmyadmin
   ```

2. **Import Database**
   - Click "New" → Create database "bdg_ultra"
   - Select database
   - Go to "Import" tab
   - Choose file: `database.sql`
   - Click "Go" → Wait for import complete

3. **Verify Tables**
   - Check: users, race_categories, race_13k, race_27k, etc.
   - All tables should be created successfully

### Option B: Migration (If Database Already Exists)

1. **Run Migration SQL**
   - Go to PHPMyAdmin → Select database "bdg_ultra"
   - Go to "SQL" tab
   - Open file: `database-migration-admin.sql`
   - Copy-paste content
   - Click "Go"

2. **Verify Changes**
   - Check users table has new `role` column
   - Values should be: 'user' or 'admin'

---

## Step 2️⃣ Create Admin Account

### Method A: Using Setup Wizard (BEST FOR BEGINNERS)

1. **Access Setup Page**
   ```
   http://localhost/bdg_ultra/admin-setup.php
   ```

2. **Fill the Form**
   ```
   Nama Admin:        Administrator
   Email Admin:       admin@bdgultra.com
   Nomor Telepon:     082123456789 (optional)
   Password:          Admin123!@# (min 8 char)
   Konfirmasi:        Admin123!@# (must match)
   Setup Key:         [Ask developer - usually: 1qaz!QAZ or bdgultra2026]
   ```

3. **Submit**
   - Click "Buat Admin Account"
   - Should see success message
   - Admin account created!

### Method B: Manual via PHPMyAdmin (FOR ADVANCED USERS)

1. **Generate Password Hash**
   - Create file `test-hash.php`:
   ```php
   <?php
   echo password_hash('YourPassword123!', PASSWORD_BCRYPT);
   ?>
   ```
   - Access via browser
   - Copy the hash

2. **Insert Admin to Database**
   - Go to PHPMyAdmin
   - Select database "bdg_ultra"
   - Go to "Insert" tab or open "users" table
   - Add new row:
   ```
   name:          Administrator
   email:         admin@bdgultra.com
   phone:         082123456789
   role:          admin
   auth_provider: email
   password:      [paste the hash from step 1]
   ```
   - Save/Insert

3. **Verify**
   - Go to users table
   - Should see new admin row with role='admin'

---

## Step 3️⃣ Test Admin Login

### Login Test

1. **Open Admin Login Page**
   ```
   URL: http://localhost/bdg_ultra/admin/login.php
   ```

2. **Enter Credentials**
   ```
   Email:    admin@bdgultra.com
   Password: Admin123!@# (the password you created)
   ```

3. **Expected Result**
   - Should redirect to Admin Dashboard
   - See "Admin Dashboard" heading
   - See statistics boxes
   - See "Kelola Registrasi Peserta" button

---

## Step 4️⃣ Create Test User & Registration

### Create Test User

1. **Register New User**
   ```
   URL: http://localhost/bdg_ultra/auth/register.php
   ```
   ```
   Name:     Test User
   Email:    test@example.com
   Password: password123
   ```
   - Submit → Should see success

2. **Login as Test User**
   ```
   URL: http://localhost/bdg_ultra/auth/login.php
   ```
   ```
   Email:    test@example.com
   Password: password123
   ```

3. **Register for Race**
   - Go to: `/dashboard/register-race.php`
   - Click "DAFTAR" on any category (e.g., 13K)
   - See BIB number assigned
   - Status should be "registered" (not in Entry List yet)

---

## Step 5️⃣ Test Admin Management

### Confirm Registration

1. **Login as Admin**
   ```
   URL: http://localhost/bdg_ultra/admin/login.php
   ```
   - Email: admin@bdgultra.com
   - Password: (your admin password)

2. **Go to Manage Registrations**
   - Click "Manage Registrations" or
   - URL: `/admin/manage-registrations.php`

3. **Find Test User**
   - Should see "Test User" in the table
   - Status: "⏳ Pending" (blue badge)

4. **Confirm Registration**
   - Click **"Confirm"** button (green)
   - Should see success message
   - Status changes to "✓ Confirmed" (green badge)

---

## Step 6️⃣ Verify Entry List

### Check Entry List

1. **As Admin**
   - Stay logged in as admin
   - Go to: `/pages/entry-list.php`
   - Should see "Test User" in the list
   - BIB number visible
   - Status: "✓ Confirmed"

2. **As Regular User**
   - Logout from admin
   - Login as test user: test@example.com
   - Go to: `/dashboard/my-registrations.php`
   - Should see GREEN banner: "✓ Anda Sudah Di Entry List!"
   - Status shows: "✓ In Entry List"

3. **Public View**
   - Logout from all
   - Go to: `/pages/entry-list.php` (public)
   - Should see "Test User" in the list
   - Filter by category works

---

## ✅ Testing Checklist

- [ ] Database created successfully
- [ ] Admin account created
- [ ] Admin can login
- [ ] Admin dashboard loads
- [ ] Test user can register
- [ ] Test registration shows "Pending"
- [ ] Admin can confirm registration
- [ ] Status changes to "Confirmed"
- [ ] User sees "In Entry List" in dashboard
- [ ] Entry List shows confirmed users
- [ ] Category filter works
- [ ] Public can see Entry List
- [ ] Logout works
- [ ] Session expires properly

---

## 👨‍💼 Admin Daily Workflow

### Morning: Check New Registrations
```
1. Login: /admin/login.php
2. Go to: /admin/dashboard.php
3. Check statistics
4. Note PENDING count
```

### Midday: Verify & Confirm
```
1. Go to: /admin/manage-registrations.php
2. For each new registration:
   a. Verify payment received
   b. Check qualifications met
   c. Click "Confirm" button
3. Watch CONFIRMED count increase
```

### Afternoon: Monitor
```
1. Check Entry List updated: /pages/entry-list.php
2. Verify peserta got notifications
3. Backup database regularly
```

### Before Event
```
1. Final count of confirmed peserta
2. Export registration data if needed
3. Verify all BIB numbers
4. Double-check Entry List accuracy
```

---

## 🔧 Configuration Files

### Database Connection
File: `config/database.php`
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');              // Tambah password jika ada
define('DB_NAME', 'bdg_ultra');
```

**If database credentials different:**
- Update DB_USER (jika username tidak 'root')
- Update DB_PASS (jika ada password)
- Update DB_NAME (jika nama database beda)

### Admin URLs
- Admin Setup: `http://localhost/bdg_ultra/admin-setup.php`
- Admin Login: `http://localhost/bdg_ultra/admin/login.php`
- Admin Dashboard: `http://localhost/bdg_ultra/admin/dashboard.php`
- Manage Registrations: `http://localhost/bdg_ultra/admin/manage-registrations.php`

---

## 🚨 Common Issues & Solutions

### "Admin account tidak ditemukan"
```
Solution:
1. Pastikan admin-setup.php sudah dijalankan
2. Check users table di PHPMyAdmin
3. Verify role column = 'admin'
4. Try re-setup jika perlu
```

### "Email atau password tidak valid"
```
Solution:
1. Check email yang digunakan
2. Pastikan password benar (case-sensitive)
3. Password bukan hashed, tapi plaintext
4. Try reset admin via PHPMyAdmin
```

### "Database connection failed"
```
Solution:
1. Pastikan MySQL running
2. Check DB credentials di config/database.php
3. Verify database 'bdg_ultra' exists
4. Check user 'root' permissions
```

### "Role column tidak ada"
```
Solution:
1. Run database-migration-admin.sql
2. Or manually: ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user';
3. Verify column exists di PHPMyAdmin
```

### "Setup key not working"
```
Solution:
1. Contact developer untuk setup key
2. Default keys: 1qaz!QAZ atau bdgultra2026
3. Check setup key di admin-setup.php source
4. Try: bdgultra2026
```

### "Cannot login after setup"
```
Solution:
1. Clear browser cache (Ctrl+Shift+Del)
2. Try incognito/private window
3. Check cookies enabled
4. Verify email used during setup
5. Try refresh page
```

---

## 📊 Database Check Commands

### Check Admin Exists
```sql
SELECT * FROM users WHERE role='admin';
```

### Check Test User
```sql
SELECT * FROM users WHERE email='test@example.com';
```

### Check Registrations by Status
```sql
SELECT status, COUNT(*) FROM race_13k GROUP BY status;
```

### Check Entry List
```sql
SELECT * FROM race_13k WHERE status='confirmed' ORDER BY bib_number;
```

### Count Statistics
```sql
SELECT 
    (SELECT COUNT(*) FROM users WHERE role='admin') as admins,
    (SELECT COUNT(*) FROM users WHERE role='user') as users,
    (SELECT COUNT(*) FROM race_13k WHERE status='confirmed') as confirmed_13k,
    (SELECT COUNT(*) FROM race_13k WHERE status='registered') as pending_13k;
```

---

## 📝 Important Notes

### Security
- Never share admin password
- Setup key untuk keamanan tambahan
- Use strong password (8+ char, mix case, numbers)
- Logout setelah selesai

### Backup
- Regular backup database
- Export CSV if needed
- Keep admin password aman

### Production
- Change default email jika digunakan
- Update setup key untuk keamanan
- Setup proper authentication
- Enable HTTPS
- Add email notifications

---

## 📞 Need Help?

1. **Check QUICK_REFERENCE.md** - Quick troubleshooting
2. **Check ADMIN_SETUP_GUIDE.md** - Detailed admin guide
3. **Check ENTRY_LIST_GUIDE.md** - Entry list details
4. **Contact Developer** - bdgexplorer.contact@gmail.com

---

## ✨ You're All Set!

Setelah mengikuti steps ini, sistem BDG Ultra 100 sudah siap digunakan:

✅ Admin account created  
✅ Database configured  
✅ Entry List working  
✅ Status management active  
✅ Ready for race management  

**Next step:** Start managing registrations dan confirm peserta! 🎉

---

**Created:** May 18, 2026  
**Version:** 1.0  
**Status:** Ready for Production
