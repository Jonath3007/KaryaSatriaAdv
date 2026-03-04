# Karya Satria Advertising Website

Website dinamis untuk Karya Satria Advertising dengan sistem manajemen konten (CMS) untuk admin.

## 📁 Struktur Folder

```
ks/
├── admin/              # Panel admin untuk mengelola konten (LOGIN REQUIRED)
│   ├── login.php       # Halaman login admin
│   ├── dashboard.php   # Dashboard admin
│   ├── add_portfolio.php
│   ├── edit_portfolio.php
│   ├── delete_portfolio.php
│   ├── add_service.php
│   ├── edit_service.php
│   ├── delete_service.php
│   └── ...
├── assets/             # File CSS, JavaScript, dan gambar statis
│   ├── style.css       # Stylesheet utama
│   ├── script.js       # JavaScript untuk interaksi
│   └── logoks.png      # Logo perusahaan
├── includes/           # File PHP yang di-include (PROTECTED)
│   └── db.php          # Koneksi database & session management
├── uploads/            # Gambar yang diupload admin
│   └── ...             # Gambar portfolio (generated)
├── index.php           # Halaman utama website (PUBLIC - untuk pengunjung)
├── database.sql        # Database schema & data
├── .htaccess           # Security configuration
├── DEPLOYMENT.md       # Panduan deployment ke hosting
└── README.md           # File ini
```

## 👥 Role Management

### 1. **Pengunjung (Users)**
- **Akses**: `index.php` (halaman utama website)
- **Hak**: Hanya bisa MELIHAT konten website
- **Login**: TIDAK perlu login

### 2. **Admin**
- **Akses**: Semua file di folder `admin/`
- **Hak**: Bisa mengelola konten website:
  - Upload/edit/hapus gambar portfolio
  - Edit teks (Hero, About, Services, dll)
  - Tambah/edit/hapus services
- **Login**: WAJIB login terlebih dahulu

**Default Login Admin:**
- Username: `admin`
- Password: `admin123`
- ⚠️ **PENTING**: Segera ubah password setelah login pertama!

## 🚀 Cara Install Lokal (XAMPP)

1. **Copy folder** `ks` ke `D:\XAMPP\htdocs\`

2. **Import database**:
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Buat database baru: `karya_satria`
   - Import file `database.sql`

3. **Konfigurasi** (jika perlu):
   - Edit `includes/db.php`
   - Ubah DB_HOST, DB_USER, DB_PASS, DB_NAME sesuai setup Anda

4. **Akses website**:
   - Website: `http://localhost/ks/index.php`
   - Admin: `http://localhost/ks/admin/login.php`

## 📤 Deploy ke Hosting

Ikuti panduan lengkap di file [DEPLOYMENT.md](DEPLOYMENT.md) untuk:
- Export/import database
- Upload files via FTP/cPanel
- Konfigurasi untuk production
- Troubleshooting

### Problem di InfinityFree: "index.php tidak dapat dimuat"

**Solusi yang sudah diterapkan**:
1. ✅ File `includes/db.php` dengan error handling yang baik
2. ✅ Menampilkan pesan error yang jelas jika database gagal connect
3. ✅ Logging error untuk debugging
4. ✅ Path relatif untuk semua file

**Cara debug**:
- Pastikan database sudah dibuat dan diimport
- Cek kredensial database di `includes/db.php`
- Lihat error message yang ditampilkan di browser

## 🔒 Keamanan

- ✅ Session-based authentication untuk admin
- ✅ Password menggunakan PHP `password_hash()`
- ✅ SQL Injection protection (prepared statements)
- ✅ XSS protection (`htmlspecialchars()`)
- ✅ `.htaccess` melindungi file sensitif
- ✅ Folder `includes/` tidak bisa diakses langsung dari browser

## 📝 Cara Menggunakan Admin Panel

### Login
1. Buka `https://yourdomain.com/admin/login.php`
2. Masukkan username & password
3. Klik "Login"

### Tambah Portfolio
1. Dari dashboard, scroll ke **Portfolio Management**
2. Klik **"Add New Portfolio Item"**
3. Isi form:
   - Nama campaign
   - Deskripsi
   - Upload gambar utama (required)
   - Upload gambar tambahan (optional)
4. Klik **"Tambah Portfolio"**
5. Portfolio akan langsung muncul di `index.php`

### Edit Portfolio
1. Klik tombol **"Edit"** pada portfolio yang ingin diubah
2. Ubah data yang diperlukan
3. Upload gambar baru (opsional, biarkan kosong untuk keep gambar lama)
4. Klik **"Update Portfolio"**

### Hapus Portfolio
1. Klik tombol **"Delete"** pada portfolio
2. Konfirmasi penghapusan
3. Portfolio dan gambar terkait akan dihapus

### Edit Teks Website
1. Scroll ke section **Content Management**
2. Edit teks (Hero Title, About, dll)
3. Klik **"Update"**
4. Refresh halaman utama untuk melihat perubahan

## 🛠️ Teknologi

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache (with mod_rewrite)

## 📞 Support

Jika ada masalah:
1. Cek file `DEPLOYMENT.md` untuk troubleshooting
2. Periksa error log di hosting
3. Hubungi support hosting dengan informasi error yang jelas

---

**© 2026 Karya Satria Advertising**
