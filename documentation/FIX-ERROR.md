# 🚨 SOLUSI ERROR "Internal Server Error"

## Masalah Anda:
Dari screenshot yang Anda kirim, website menampilkan **"Internal Server Error"** saat mengakses `http://127.0.0.1/ks/index.php`.

## Penyebab:
**Database `karya_satria` belum dibuat atau belum diimport!**

---

## ✅ SOLUSI LENGKAP (Ikuti Step by Step)

### Step 1: Import Database (PENTING!)

1. **Buka phpMyAdmin**
   - Klik: http://localhost/phpmyadmin
   - Atau buka XAMPP Control Panel → klik "Admin" di MySQL

2. **Import Database**
   - Klik tab **"Import"** di menu atas
   - Klik tombol **"Choose File"**
   - Pilih file: `d:\XAMPP\htdocs\ks\database.sql`
   - Scroll ke bawah
   - Klik tombol **"Go"**
   - Tunggu sampai muncul pesan success

3. **Verifikasi Database**
   - Setelah import berhasil, klik **"karya_satria"** di sidebar kiri
   - Pastikan ada 5 tabel:
     - ✅ admin_users
     - ✅ content_sections
     - ✅ images
     - ✅ portfolio_items
     - ✅ services

---

### Step 2: Test Koneksi Database

1. **Buka Test Page**
   - Akses: http://localhost/ks/test-db.php
   - Halaman ini akan mengecek:
     - ✅ Koneksi database
     - ✅ Tabel-tabel ada
     - ✅ Data sudah terisi
     - ✅ Admin user ada
     - ✅ Struktur file OK

2. **Lihat Hasil Test**
   - Jika SEMUA test menunjukkan ✅ (hijau) → **BERHASIL!**
   - Jika ada ❌ (merah) → Baca pesan error dan ikuti solusinya

3. **Screenshot dan Kirim**
   - Jika masih error, screenshot halaman `test-db.php`
   - Kirim ke saya untuk analisa lebih lanjut

---

### Step 3: Test Website

1. **Akses Website Utama**
   - Buka: http://localhost/ks/index.php
   - Harusnya tampil halaman website dengan portfolio
   
2. **Test Admin Login**
   - Buka: http://localhost/ks/admin/login.php
   - Login dengan:
     - **Username:** `admin`
     - **Password:** `admin123`
   - Harusnya masuk ke dashboard

3. **Test Upload Gambar**
   - Dari dashboard, coba tambah portfolio baru
   - Upload gambar
   - Cek apakah muncul di halaman utama

---

## 📁 File yang Saya Buat untuk Anda

### 1. **database.sql** (Updated)
- Database lengkap dengan 5 tabel
- Data sample untuk portfolio, services, dll
- Admin user default: `admin` / `admin123`
- **8 portfolio items** dengan gambar sample (dari brand ternama Indonesia)
- **10 services** sudah terisi

### 2. **test-db.php** (Baru)
- Halaman test untuk cek database connection
- Menampilkan semua error dengan jelas
- Ada instruksi solusi jika ada error
- Bisa cek struktur file juga

---

## 🎯 Checklist Troubleshooting

Jika masih error, cek ini:

- [ ] **XAMPP MySQL sudah running?**
  - Buka XAMPP Control Panel
  - Pastikan "MySQL" ada tulisan "Running" (hijau)
  - Jika belum, klik tombol "Start"

- [ ] **Database sudah diimport?**
  - Buka phpMyAdmin
  - Pastikan ada database `karya_satria` di sidebar kiri
  - Klik database, pastikan ada 5 tabel

- [ ] **File `includes/db.php` ada?**
  - Cek folder: `d:\XAMPP\htdocs\ks\includes\`
  - Pastikan ada file `db.php`

- [ ] **Port 80 tidak bentrok?**
  - Kadang Skype atau aplikasi lain pakai port 80
  - Restart XAMPP atau ubah port

---

## 🔧 Tools Helper

### Test Database Connection:
```
URL: http://localhost/ks/test-db.php
```
Halaman ini akan mengecek SEMUA yang diperlukan website.

### Import Database:
```
URL: http://localhost/phpmyadmin
File: d:\XAMPP\htdocs\ks\database.sql
```

---

## 📊 Data yang Sudah Ada di Database

Setelah import `database.sql`, Anda akan punya:

| Tabel | Jumlah Data | Keterangan |
|-------|-------------|------------|
| **admin_users** | 1 | Admin default: admin/admin123 |
| **content_sections** | 7 | Hero, About, Services, dll |
| **services** | 10 | Digital Marketing, SEO, dll |
| **portfolio_items** | 8 | Campaign sample dengan gambar |
| **images** | 0 | Kosong (untuk upload nanti) |

---

## 🚀 Setelah Database Berhasil

Jika `test-db.php` menunjukkan SEMUA ✅:

1. **Website siap digunakan!**
   - Akses: http://localhost/ks/index.php
   
2. **Admin panel siap!**
   - Akses: http://localhost/ks/admin/login.php
   
3. **Bisa upload gambar!**
   - Login admin → Dashboard → Add Portfolio
   
4. **Siap deploy ke hosting!**
   - Ikuti panduan di `DEPLOYMENT.md`

---

## 📞 Jika Masih Error

Lakukan ini:

1. **Akses test page:**
   ```
   http://localhost/ks/test-db.php
   ```

2. **Screenshot hasilnya** (SEMUA bagian)

3. **Kirim ke saya dengan info:**
   - Screenshot test-db.php
   - Screenshot phpMyAdmin (database karya_satria)
   - Error message yang muncul

Saya akan bantu analisa dan kasih solusi spesifik! 💪

---

## ✨ File Baru yang Saya Buat

```
d:\XAMPP\htdocs\ks\
├── database.sql        ← UPDATED! Import file ini
├── test-db.php         ← BARU! Buka ini untuk test
└── FIX-ERROR.md        ← File ini
```

---

**🎯 LANGKAH PERTAMA: Import `database.sql` ke phpMyAdmin!**

Setelah itu, buka `test-db.php` untuk memastikan semua OK! ✅
