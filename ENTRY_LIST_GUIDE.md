# 📋 ENTRY LIST MANAGEMENT GUIDE

**Created:** May 18, 2026  
**For:** BDG Ultra 100 Race Management

---

## 🎯 Overview

Entry List adalah daftar resmi peserta yang telah CONFIRMED (terbukti pembayaran dan kualifikasi mereka sudah selesai). Fitur ini memungkinkan:

1. **Public Visibility**: Peserta yang terdaftar dapat dilihat publik
2. **Category Filter**: Peserta dapat disaring berdasarkan kategori race
3. **Dashboard Notification**: Peserta melihat status mereka secara real-time
4. **Admin Control**: Admin bisa manage dan update status semua peserta

---

## 🚀 Workflow Lengkap

### Fase 1: Peserta Mendaftar
```
Peserta → Klik "Daftar Race" → Pilih Kategori → Bayar
Status: "registered" (Pending Confirmation)
```

### Fase 2: Admin Konfirmasi
```
Admin → Cek Pembayaran → Verifikasi Kualifikasi → Confirm
Status: "confirmed" (Masuk Entry List)
```

### Fase 3: Peserta Melihat Hasil
```
Peserta → Login → Dashboard → Lihat "✓ In Entry List"
atau
Peserta → Klik "Entry List" → Lihat Nama & BIB mereka
```

---

## 📱 Untuk Peserta

### Melihat Status Registrasi
1. **Dari Dashboard**
   - Login ke akun
   - Klik "Registrasi Saya" di navbar
   - Lihat status: "⏳ Pending" atau "✓ In Entry List"

2. **Dari Entry List**
   - Klik "Entry List" di navbar
   - Pilih kategori race Anda
   - Cari nama Anda di tabel
   - Lihat BIB number dan status

### Apa Artinya Status?
- **⏳ Pending**: Menunggu admin untuk mengkonfirmasi pembayaran
- **✓ In Entry List**: CONFIRMED! Anda sudah di daftar resmi
- **✕ Cancelled**: Registrasi dibatalkan

---

## 🔧 Untuk Admin

### Akses Manage Registrations
```
URL: http://localhost/bdg_ultra/admin/manage-registrations.php?admin=true
atau
Dari Admin Dashboard → Klik "Kelola Registrasi Peserta"
```

### Apa Yang Bisa Dilakukan

#### 1. **Lihat Semua Peserta**
- Table menampilkan: BIB, Nama, Kategori, Email, Telepon, Status, Tanggal Daftar
- Sort by registration date (terbaru di atas)
- Lihat statistik: Pending / Confirmed / Cancelled

#### 2. **Update Status ke Confirmed**
- Cari peserta di table
- Klik tombol **"Confirm"** (hijau)
- Status berubah dari "Pending" ke "Confirmed"
- Peserta otomatis muncul di Entry List

#### 3. **Cancel Registration**
- Klik tombol **"Cancel"** (merah)
- Status berubah menjadi "Cancelled"
- Peserta tidak lagi di Entry List

---

## 📊 Management Dashboard Statistics

```
┌─────────────────────────────────────────────┐
│ PENDING (Registered)       │  XX peserta   │
├─────────────────────────────────────────────┤
│ CONFIRMED (Entry List)     │  XX peserta   │
├─────────────────────────────────────────────┤
│ CANCELLED                  │  XX peserta   │
└─────────────────────────────────────────────┘
```

Angka-angka ini diupdate REAL-TIME saat Anda mengubah status peserta.

---

## 🔍 Entry List Features

### Filter Berdasarkan Kategori
```
All Categories      → Lihat semua peserta confirmed
13K - Sukawana     → Lihat 13K confirmed saja
27K - Jayagiri     → Lihat 27K confirmed saja
(dan seterusnya...)
```

Setiap tombol kategori menunjukkan:
- Nama kategori
- Jumlah peserta confirmed di kategori itu

### Informasi di Entry List
- **BIB Number**: Nomor identitas peserta (merah)
- **Nama**: Nama lengkap peserta
- **Kategori**: Kategori race (13K, 27K, dll)
- **Jarak**: Jarak yang akan ditempuh
- **Waktu Start**: Jam mulai race
- **Status**: "✓ Confirmed"

---

## 💡 Best Practices

### Daily Workflow Recommended
1. **Pagi**: Admin cek pembayaran peserta baru
2. **Tengah Hari**: Confirm peserta yang sudah bayar
3. **Sore**: Update data dan backup

### Checklist Sebelum Confirm
- [ ] Pembayaran sudah masuk ke rekening
- [ ] Bukti transfer dikonfirmasi
- [ ] Data peserta lengkap dan benar
- [ ] Sudah verifikasi kualifikasi (jika ada)
- [ ] Tidak ada duplikasi

### Bulk Confirmation
Jika ada banyak peserta yang harus di-confirm:
1. Buka Manage Registrations page
2. Untuk setiap peserta, klik "Confirm"
3. Sistem akan update status secara instant
4. Peserta langsung melihat notifikasi di dashboard

---

## 🔐 Admin Security

### Password Protection (Production)
Untuk production, tambahkan authentication di `manage-registrations.php`:

```php
// Di awal file, ganti:
if (!$is_admin) {
    // Dengan proper authentication:
    if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
        header('Location: login.php');
        exit();
    }
}
```

### Current Dev Mode
Saat ini: `?admin=true` parameter (untuk development saja)

---

## 📋 Entry List SQL Queries

### Lihat Semua Confirmed di 13K
```sql
SELECT * FROM race_13k WHERE status = 'confirmed' ORDER BY bib_number;
```

### Count Status
```sql
SELECT status, COUNT(*) FROM race_13k GROUP BY status;
```

### Confirmed Peserta di Semua Kategori
```sql
SELECT 'race_13k' as category, COUNT(*) FROM race_13k WHERE status = 'confirmed'
UNION ALL
SELECT 'race_27k', COUNT(*) FROM race_27k WHERE status = 'confirmed'
UNION ALL
SELECT 'race_42k', COUNT(*) FROM race_42k WHERE status = 'confirmed'
UNION ALL
SELECT 'race_70k', COUNT(*) FROM race_70k WHERE status = 'confirmed'
UNION ALL
SELECT 'race_100k', COUNT(*) FROM race_100k WHERE status = 'confirmed'
UNION ALL
SELECT 'race_161k', COUNT(*) FROM race_161k WHERE status = 'confirmed';
```

---

## 🐛 Troubleshooting

### Entry List Tidak Menampilkan Peserta
**Solusi**: Pastikan ada peserta dengan status='confirmed'
```sql
-- Check current statuses
SELECT status, COUNT(*) FROM race_13k GROUP BY status;

-- Manually confirm for testing
UPDATE race_13k SET status='confirmed' WHERE id=1;
```

### Peserta Tidak Lihat Notifikasi
**Solusi**: 
- Refresh halaman dashboard
- Logout dan login ulang
- Clear browser cache

### Admin Tidak Bisa Update Status
**Solusi**: 
- Pastikan POST request berfungsi
- Check browser developer tools (F12)
- Verifikasi database connection

---

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Check QUICK_REFERENCE.md
2. Check troubleshooting section atas
3. Contact: bdgexplorer.contact@gmail.com

---

## 📅 Version History

- **v1.0** (May 18, 2026): Entry List Management System launched
  - Public Entry List page
  - Admin Management interface
  - Real-time status updates
  - Category filtering
  - Dashboard notifications

---

**Created by: GitHub Copilot**  
**Last Updated: May 18, 2026**
