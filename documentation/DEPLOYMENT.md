# PANDUAN DEPLOYMENT - Karya Satria Website

## Langkah-langkah Deploy ke Hosting (InfinityFree & Lainnya)

### 1. Persiapan Database

1. Export database dari XAMPP:
   - Buka phpMyAdmin: `http://localhost/phpmyadmin`
   - Pilih database `karya_satria`
   - Klik tab "Export"
   - Pilih "Quick" export method
   - Klik "Go" dan simpan file SQL

2. Import database di hosting:
   - Login ke cPanel hosting Anda
   - Buka phpMyAdmin (atau MySQL Database di InfinityFree)
   - Buat database baru (catat nama database, username, dan password)
   - Pilih database yang baru dibuat
   - Klik tab "Import"
   - Upload file `database.sql`
   - Klik "Go"

### 2. Upload Files

#### Untuk InfinityFree:
1. Login ke control panel InfinityFree
2. Buka **File Manager** atau gunakan FTP
3. Masuk ke folder `htdocs/` (bukan `public_html`)
4. Upload SEMUA file & folder ke `htdocs/`:
   - `admin/` folder
   - `assets/` folder
   - `includes/` folder
   - `uploads/` folder
   - `index.php` ⭐ (file ini HARUS ada di root `htdocs`)
   - `database.sql`
   - `.htaccess`
   - `README.md`
   - `DEPLOYMENT.md`

⚠️ **PENTING**: Jangan upload folder `ks` sendiri! Upload ISI folder `ks` langsung ke `htdocs/`

#### Untuk Hosting Lain:
1. Compress semua file website menjadi ZIP
2. Upload ke hosting via:
   - **File Manager cPanel**, atau
   - **FTP Client** (FileZilla, WinSCP)
3. Extract file ZIP di folder `public_html` atau `www` atau `htdocs`

### 3. Konfigurasi Database

Edit file `includes/db.php`:

```php
// Update dengan kredensial database hosting Anda
define('DB_HOST', 'localhost');  // Biasanya 'localhost' atau 'sqlXXX.infinityfree.com'
define('DB_USER', 'epiz_12345678');  // Username database dari hosting
define('DB_PASS', 'password_anda');   // Password database
define('DB_NAME', 'epiz_12345678_karya_satria');  // Nama database lengkap

// Update dengan URL domain Anda
define('SITE_URL', 'https://yoursite.infinityfreeapp.com');  // atau domain custom Anda
```

**Untuk InfinityFree**:
- DB_HOST: Cek di control panel (biasanya `sql200.infinityfree.com` atau sejenisnya)
- DB_USER: Format `epiz_XXXXXXXX` (lihat di control panel)
- DB_NAME: Format `epiz_XXXXXXXX_namadatabase`
- SITE_URL: URL website Anda (misalnya `https://karyasatria.infinityfreeapp.com`)

### 4. Set Permissions

Pastikan folder `uploads/` memiliki permission 755:
- Via File Manager: Klik kanan → Change Permissions → 755
- Via FTP: Klik kanan folder → File Attributes → 755

⚠️ **PENTING di InfinityFree**: Permission 755 untuk folder, 644 untuk file PHP.

### 5. Testing

1. Buka website Anda di browser: `https://yoursite.infinityfreeapp.com/index.php`
2. Jika berhasil, halaman utama akan tampil
3. Login ke admin panel: `https://yoursite.infinityfreeapp.com/admin/login.php`
   - Username: `admin`
   - Password: `admin123`
4. **PENTING**: Segera ubah password default!

### 6. Security (Opsional tapi Direkomendasikan)

1. **Ubah Password Admin**:
   - Login ke phpMyAdmin di hosting
   - Buka tabel `admin_users`
   - Edit record admin
   - Generate password hash baru: https://phppasswordhash.com/
   - Masukkan hash baru ke kolom `password`

2. **Aktifkan HTTPS**:
   - InfinityFree sudah menyediakan SSL gratis
   - Update `SITE_URL` di `includes/db.php` menjadi `https://`

3. **Backup Rutin**:
   - Backup database secara berkala via phpMyAdmin
   - Download folder `uploads/` yang berisi gambar

## 🔧 Troubleshooting

### ❌ Error "index.php tidak dapat dimuat" / Halaman Blank

**Penyebab umum di InfinityFree**:

1. **Database tidak terkoneksi**:
   - Cek kredensial database di `includes/db.php`
   - Pastikan DB_HOST, DB_USER, DB_PASS, DB_NAME sudah benar
   - InfinityFree menggunakan hostname spesifik (bukan `localhost`)

2. **Session error**:
   - InfinityFree kadang punya masalah dengan session
   - Sudah ditangani di `includes/db.php` dengan check `session_status()`

3. **File `includes/db.php` tidak ditemukan**:
   - Pastikan folder `includes/` ada di root `htdocs/`
   - Pastikan permission folder `includes/` adalah 755

4. **Lihat error message**:
   - File `includes/db.php` sudah didesain untuk menampilkan error dengan jelas
   - Jika muncul kotak merah, baca pesan errornya
   - Biasanya berisi info koneksi database yang gagal

**Solusi**:
```php
// Test koneksi database dengan membuat file test.php di root:
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'sqlXXX.infinityfree.com';  // Ganti dengan DB_HOST Anda
$user = 'epiz_XXXXXXXX';             // Ganti dengan DB_USER Anda
$pass = 'password_anda';              // Ganti dengan DB_PASS Anda
$name = 'epiz_XXXXXXXX_karya_satria'; // Ganti dengan DB_NAME Anda

$conn = new mysqli($host, $user, $pass, $name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connected successfully!";
}
?>
```

Upload `test.php` ke `htdocs/`, lalu akses `https://yoursite.com/test.php`. Jika berhasil, artinya database OK. Hapus file ini setelah testing.

### ❌ Gambar tidak muncul

**Solusi**:
- Periksa permission folder `uploads/` (harus 755)
- Periksa `SITE_URL` di `includes/db.php` (harus sama dengan URL website)
- Pastikan gambar ada di folder `uploads/`

### ❌ Admin tidak bisa login

**Solusi**:
- Pastikan tabel `admin_users` ada dan memiliki data
- Cek apakah session PHP berfungsi (InfinityFree support PHP sessions)
- Clear browser cookies dan coba lagi

### ❌ Error 500 Internal Server Error

**Solusi**:
- Cek file `.htaccess` - pastikan formatnya benar
- InfinityFree kadang tidak support beberapa directive
- Coba hapus `.htaccess` sementara untuk testing
- Enable error reporting di `includes/db.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', '1');
  ```

### ❌ Folder `includes/` bisa diakses langsung

**Solusi**:
- Pastikan `.htaccess` di root sudah ada
- Cek apakah InfinityFree support `.htaccess` (mereka support)
- Alternatif: Buat file `index.html` kosong di folder `includes/`

## 📋 Checklist Deployment

Sebelum go-live, pastikan:

- ✅ Database sudah diimport
- ✅ File `includes/db.php` sudah dikonfigurasi dengan benar
- ✅ URL di `SITE_URL` sudah benar (dengan `https://`)
- ✅ Folder `uploads/` permission 755
- ✅ Website bisa diakses: `https://yoursite.com/index.php`
- ✅ Admin panel bisa diakses: `https://yoursite.com/admin/login.php`
- ✅ Bisa login dengan `admin`/`admin123`
- ✅ Bisa tambah portfolio baru
- ✅ Portfolio baru muncul di halaman utama
- ✅ Password admin sudah diubah dari default

## 🆘 Kontak Support

Jika masih ada masalah:

1. **InfinityFree Support**:
   - Forum: https://forum.infinityfree.com/
   - Buat thread dengan detail error yang jelas

2. **Info yang perlu disiapkan**:
   - Error message lengkap (screenshot)
   - Versi PHP (cek di cPanel)
   - Isi file `includes/db.php` (sensor password!)
   - Log error dari hosting (jika ada)

---

**Default Login Admin:**
- Username: `admin`
- Password: `admin123`

**⚠️ PENTING**: Segera ubah password setelah login pertama kali!

---

**Catatan**: InfinityFree adalah hosting gratis dengan beberapa limitasi. Jika website sering down atau lemot, pertimbangkan upgrade ke hosting berbayar.
