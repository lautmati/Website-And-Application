# BDG Ultra 100 - QUICK REFERENCE

## 🚀 Quick Start Commands

### Start XAMPP Services
```bash
# Windows Command Prompt
net start Apache2.4
net start MySQL80
```

### Access Website
```
Browser: http://localhost/bdg_ultra/
PHPMyAdmin: http://localhost/phpmyadmin
```

### Test Credentials
```
Email: test@example.com
Password: password123
```

---

## 📍 Important URLs

| Page | URL |
|------|-----|
| Homepage | `http://localhost/bdg_ultra/` |
| Categories | `http://localhost/bdg_ultra/pages/categories.php` |
| **Entry List** | **`http://localhost/bdg_ultra/pages/entry-list.php`** |
| Register Account | `http://localhost/bdg_ultra/auth/register.php` |
| Login | `http://localhost/bdg_ultra/auth/login.php` |
| My Dashboard | `http://localhost/bdg_ultra/dashboard/my-registrations.php` |
| Register Race | `http://localhost/bdg_ultra/dashboard/register-race.php` |
| Rules | `http://localhost/bdg_ultra/pages/rules.php` |
| Contact | `http://localhost/bdg_ultra/pages/contact.php` |
| Admin Dashboard | `http://localhost/bdg_ultra/admin/dashboard.php` |
| **Admin Login** | **`http://localhost/bdg_ultra/admin/login.php`** |
| **Admin Setup** | **`http://localhost/bdg_ultra/admin-setup.php`** |
| **Manage Registrations** | **`http://localhost/bdg_ultra/admin/manage-registrations.php`** |
| **Manage Registrations** | **`http://localhost/bdg_ultra/admin/manage-registrations.php?admin=true`** |

---

## 🔐 ADMIN ACCOUNT SETUP (NEW!)

### Initial Setup Required

**First Time Only:**
1. Go to: `http://localhost/bdg_ultra/admin-setup.php`
2. Fill form:
   - Nama Admin
   - Email Admin
   - Password (min 8 char)
   - Setup Key (dari developer)
3. Click "Buat Admin Account"
4. Admin account created!

### Admin Login
Access: `http://localhost/bdg_ultra/admin/login.php`
- Email: admin@bdgultra.com (atau email yang dibuat)
- Password: (password yang dibuat)

### Admin Features
- View all registrations
- Update status: registered → confirmed → cancelled
- Real-time statistics dashboard
- Manage participant data

---

## 📋 ENTRY LIST & REGISTRATION MANAGEMENT

### 🏆 Public Entry List
View: `http://localhost/bdg_ultra/pages/entry-list.php`

**Features:**
- Display all confirmed participants
- Filter by race category (13K, 27K, 42K, 70K, 100K, 161K)
- Shows BIB number, participant name, distance, start time
- Only participants with status="confirmed" are shown
- Public page - visible to everyone

**How It Works:**
1. Participant registers for race → Status = "registered"
2. Admin confirms payment/qualification → Status = "confirmed"
3. Participant automatically appears in Entry List
4. Participant sees notification in dashboard: "✓ In Entry List"

---

### ⚙️ Admin Management System
Access: `http://localhost/bdg_ultra/admin/manage-registrations.php?admin=true`

**What Admin Can Do:**
- View all registrations
- Update status: registered → confirmed → cancelled
- See statistics: Pending / Confirmed / Cancelled counts
- Filter by date

**Step-by-Step for Admin:**
1. Access Management page (link in Admin Dashboard)
2. Find participant in the list
3. Click "Confirm" button to mark as confirmed (will appear in Entry List)
4. Or click "Cancel" button to cancel registration

**Status Meanings:**
- ⏳ Pending (registered): Waiting for confirmation
- ✓ Confirmed: Payment & Qualification done → In Entry List
- ✕ Cancelled: Registration cancelled

---

### 📲 Participant Dashboard Updates
Access: `http://localhost/bdg_ultra/dashboard/my-registrations.php`

**New Features:**
- Green banner if participant is in Entry List (confirmed)
- Blue banner if still pending confirmation
- Status column shows: "⏳ Pending" or "✓ In Entry List"
- Link to view Entry List directly
- Participant knows exactly when they're confirmed

---

## 🔄 Registration Status Flow

```
1. Participant registers
   ↓ (Status = "registered")
   ↓
2. Admin verifies payment/qualification
   ↓ (Admin clicks "Confirm")
   ↓
3. Status changes to "confirmed"
   ↓
4. Appears in Entry List
   ↓
5. Participant sees in dashboard
   ↓
6. Public can see in Entry List page
```

---

## 🔧 Quick Admin Tasks

### Mark Participant as Confirmed
1. Go to: `/admin/manage-registrations.php?admin=true`
2. Find participant
3. Click "Confirm" button
4. Done! (participant now in Entry List)

### Check Confirmation Statistics
On Manage Registrations page, see boxes showing:
- PENDING: How many registered but not confirmed
- CONFIRMED: How many are in Entry List
- CANCELLED: How many cancelled registrations

---

## 📊 Database Status Fields

Each race table (race_13k, race_27k, etc.) has:
```sql
status ENUM('registered', 'confirmed', 'cancelled')
```

- `registered`: Initial status when user signs up
- `confirmed`: After admin approval (payment verified, qualifications met)
- `cancelled`: If registration is cancelled

---

## 💾 SQL Queries for Management

### Get all confirmed participants
```sql
SELECT * FROM race_13k WHERE status = 'confirmed' ORDER BY bib_number ASC;
```

### Get all pending (registered) participants
```sql
SELECT * FROM race_13k WHERE status = 'registered' ORDER BY registration_date DESC;
```

### Update participant to confirmed
```sql
UPDATE race_13k SET status = 'confirmed' WHERE id = 1;
```

### Count by status
```sql
SELECT 
    status,
    COUNT(*) as total
FROM race_13k
GROUP BY status;
```

---

## 🎯 Testing Entry List Feature

- [ ] Participant can register for race
- [ ] Admin can access manage-registrations page
- [ ] Admin can update status to confirmed
- [ ] Participant appears in Entry List
- [ ] Participant sees "✓ In Entry List" in dashboard
- [ ] Filter by category works in Entry List
- [ ] BIB numbers are correct
- [ ] Statistics count correctly

---

## �🔧 Quick Configuration

### Update Database Settings
File: `config/database.php`
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');              // Tambah password jika ada
define('DB_NAME', 'bdg_ultra');
```

### Enable Debug Mode (Development)
File: `config/database.php` (tambah di awal)
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

---

## 🗄️ Database Setup Quick Steps

### Option 1: PHPMyAdmin Import
1. Buka `http://localhost/phpmyadmin`
2. Klik "New" → Buat database "bdg_ultra"
3. Select database → Tab "Import"
4. Pilih file `database.sql`
5. Klik "Go"

### Option 2: Command Line
```sql
mysql -u root -p
CREATE DATABASE bdg_ultra;
USE bdg_ultra;
SOURCE database.sql;
QUIT;
```

---

## 📝 Important Files to Edit

### If Database Credentials Different
- File: `config/database.php`
- Change: `DB_USER`, `DB_PASS`, `DB_NAME`

### If Change Domain/URL
- File: `.htaccess`
- Change: `RewriteBase /bdg_ultra/`

### If Change Email Settings
- File: `pages/submit-contact.php`
- Change: Email recipient address

---

## 🎯 Testing Checklist

After setup, test:
- [ ] Homepage loads correctly
- [ ] Categories page displays all 6 categories
- [ ] Can create new account (Register)
- [ ] Can login with created account
- [ ] Can register for race categories
- [ ] Can view registrations in dashboard
- [ ] Can edit profile
- [ ] Can change password
- [ ] Can cancel registration
- [ ] Contact form works
- [ ] Admin dashboard loads
- [ ] CSV export functions work

---

## 🐛 Common Issues & Solutions

### Issue: "Connection failed"
**Solution**: Check MySQL is running
```bash
# Windows
tasklist | findstr mysql
# If not running, start it
net start MySQL80
```

### Issue: "Table doesn't exist"
**Solution**: Run database.sql import
```sql
SOURCE C:/xampp/htdocs/bdg_ultra/database.sql;
```

### Issue: "CSS not loading"
**Solution**: Clear cache
```
Ctrl+Shift+Delete (Windows/Linux)
Cmd+Shift+Delete (Mac)
```

### Issue: "Session not working"
**Solution**: Check session folder permissions
```bash
# Make sessions writable
icacls "C:\xampp\tmp" /grant "Everyone:(OI)(CI)F" /T
```

### Issue: "File not found 404"
**Solution**: Check folder name
```bash
# Must be: C:\xampp\htdocs\bdg_ultra\
# Not: C:\xampp\htdocs\bdg_ultra_ultra\
```

---

## 💡 Tips & Tricks

### Generate Test Data Quickly
```sql
-- Insert test user
INSERT INTO users (name, email, phone, auth_provider, password) 
VALUES ('Test User', 'test@example.com', '081234567890', 'email', '$2y$10$...');

-- Register test user to category
INSERT INTO race_13k (user_id, bib_number, status) 
VALUES (1, '13K-0001', 'registered');
```

### Check Current Database Stats
```sql
SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM race_13k) as registered_13k,
    (SELECT COUNT(*) FROM race_27k) as registered_27k,
    (SELECT COUNT(*) FROM race_42k) as registered_42k,
    (SELECT COUNT(*) FROM race_70k) as registered_70k,
    (SELECT COUNT(*) FROM race_100k) as registered_100k,
    (SELECT COUNT(*) FROM race_161k) as registered_161k;
```

### Update Category Quotas
```sql
UPDATE race_categories SET quota = 600 WHERE name LIKE '%13K%';
UPDATE race_categories SET price = 300000 WHERE name LIKE '%27K%';
```

---

## 📋 Deployment Checklist

- [ ] Database backup created
- [ ] config/database.php updated with production credentials
- [ ] .htaccess HTTPS redirect enabled
- [ ] Email configuration updated
- [ ] Admin password protection added
- [ ] Error logging enabled
- [ ] SSL certificate installed
- [ ] Performance optimized
- [ ] Security audit completed
- [ ] All features tested
- [ ] Documentation reviewed

---

## 🔐 Security Reminders

1. ✅ Change database password before production
2. ✅ Enable HTTPS/SSL certificate
3. ✅ Update .htaccess for HTTPS
4. ✅ Setup admin authentication
5. ✅ Regular database backups
6. ✅ Monitor error logs
7. ✅ Update PHP regularly
8. ✅ Sanitize all inputs

---

## 📞 Need Help?

### Documentation
- README.md - Project overview
- SETUP.md - Detailed setup guide
- FEATURES.md - Complete feature list

### Contact
- Email: bdgexplorer.contact@gmail.com
- Phone: +62 812-3456-7890

---

## ⚡ Performance Tips

### For Faster Loading:
1. Enable caching headers
2. Optimize images
3. Minify CSS/JS
4. Use CDN for static files
5. Enable database query caching

### Add to .htaccess:
```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/* "access plus 1 month"
</IfModule>
```

---

## 📊 Database Queries Reference

### Get Category Statistics
```sql
SELECT name, distance, price, quota, registered_count, 
       (quota - registered_count) as available,
       ROUND((registered_count/quota)*100, 2) as percentage
FROM race_categories
ORDER BY name ASC;
```

### Get User Registrations
```sql
SELECT u.name, u.email, 
       CASE 
           WHEN EXISTS(SELECT 1 FROM race_13k WHERE user_id = u.id) THEN '13K'
           WHEN EXISTS(SELECT 1 FROM race_27k WHERE user_id = u.id) THEN '27K'
           -- ... etc
       END as category
FROM users u;
```

### Get Total Registrations by Category
```sql
SELECT 
    '13K' as category, COUNT(*) as total FROM race_13k
UNION ALL
SELECT '27K', COUNT(*) FROM race_27k
UNION ALL
-- ... continue for other categories
```

---

## 🎓 Learning Resources

### PHP
- https://www.php.net/manual/
- W3Schools PHP Tutorial

### MySQL
- https://dev.mysql.com/doc/
- W3Schools MySQL Tutorial

### Tailwind CSS
- https://tailwindcss.com/docs
- Tailwind UI Components

---

## 📈 Next Steps After Deployment

1. Monitor user registrations
2. Track analytics
3. Get user feedback
4. Plan for next events
5. Optimize based on metrics
6. Plan additional features

---

**Last Updated: 2026**
**Version: 1.0.0**

© 2026 BDG Ultra 100
