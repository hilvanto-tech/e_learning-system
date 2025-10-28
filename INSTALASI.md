# 📋 Panduan Instalasi E-Learning SMP Yapenthom II Maumere

## Prasyarat Sistem

- **PHP**: 7.4 atau lebih baru
- **MySQL**: 5.7 atau lebih baru  
- **Apache**: 2.4 atau lebih baru
- **Web Server**: dengan mod_rewrite enabled
- **Browser**: Chrome, Firefox, Safari, atau Edge terbaru

## 🚀 Langkah Instalasi

### 1. Persiapan Environment

#### A. XAMPP (Recommended)
1. Download dan install XAMPP dari https://www.apachefriends.org/
2. Start Apache dan MySQL dari XAMPP Control Panel
3. Pastikan kedua service berjalan dengan status "Running"

#### B. Manual Installation
- Install PHP, MySQL, dan Apache secara terpisah
- Pastikan mod_rewrite Apache aktif
- Konfigurasi PHP untuk mendukung MySQL

### 2. Setup Database

#### A. Buat Database
1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Klik "New" untuk membuat database baru
3. Nama database: `e_learning_smp_yapenthom`
4. Collation: `utf8mb4_unicode_ci`
5. Klik "Create"

#### B. Import Struktur Database
1. Pilih database `e_learning_smp_yapenthom`
2. Klik tab "Import"
3. Klik "Choose File" dan pilih `database.sql`
4. Klik "Go" untuk mengimport

#### C. Import Data Default
1. Pastikan masih di database `e_learning_smp_yapenthom`
2. Klik tab "Import" lagi
3. Klik "Choose File" dan pilih `data_default.sql`
4. Klik "Go" untuk mengimport

### 3. Setup File Proyek

#### A. Copy File
1. Copy folder `e_learning` ke `C:\xampp\htdocs\` (Windows) atau `/var/www/html/` (Linux)
2. Pastikan struktur folder tetap utuh

#### B. Set Permissions (Linux/Mac)
```bash
chmod 755 e_learning/
chmod 755 e_learning/uploads/
chmod 644 e_learning/.htaccess
```

### 4. Konfigurasi Database

#### A. Edit File Konfigurasi
Buka file `config/database.php` dan sesuaikan dengan setting MySQL Anda:

```php
<?php
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $host = 'localhost';        // Ganti jika perlu
        $dbname = 'e_learning_smp_yapenthom';
        $username = 'root';         // Ganti sesuai MySQL user
        $password = '';             // Ganti sesuai MySQL password
        
        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if(self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}
?>
```

### 5. Testing Instalasi

#### A. Akses Website
1. Buka browser
2. Akses `http://localhost/e_learning`
3. Pastikan halaman login muncul

#### B. Test Login
Gunakan kredensial default:

**Admin:**
- Username: `admin`
- Password: `password`

**Guru:**
- Username: `guru1`
- Password: `password`

**Siswa:**
- Username: `siswa1`
- Password: `password`

### 6. Konfigurasi Tambahan

#### A. Upload Folder
Pastikan folder `uploads/` dapat ditulis:
```bash
chmod 755 uploads/
```

#### B. PHP Settings
Pastikan setting PHP memadai:
- `upload_max_filesize = 10M`
- `post_max_size = 10M`
- `max_execution_time = 300`
- `memory_limit = 128M`

#### C. Apache .htaccess
Pastikan file `.htaccess` berfungsi:
1. Cek `AllowOverride All` di konfigurasi Apache
2. Pastikan mod_rewrite aktif

## 🔧 Troubleshooting

### Error: "Connection failed"
**Solusi:**
- Periksa kredensial database di `config/database.php`
- Pastikan MySQL service berjalan
- Cek nama database sudah benar

### Error: "404 Not Found"
**Solusi:**
- Pastikan mod_rewrite Apache aktif
- Cek file `.htaccess` ada dan readable
- Restart Apache service

### Error: "Permission denied"
**Solusi:**
- Set permission folder uploads: `chmod 755 uploads/`
- Pastikan web server memiliki akses write ke folder

### Error: "File upload failed"
**Solusi:**
- Cek setting PHP `upload_max_filesize`
- Pastikan folder uploads writable
- Cek disk space tersedia

### Error: "Database table not found"
**Solusi:**
- Pastikan import `database.sql` berhasil
- Cek nama database di konfigurasi
- Verifikasi semua tabel terbuat

## 📱 Testing Fitur

### 1. Test Admin
- Login sebagai admin
- Cek semua menu admin
- Test CRUD data
- Test generate laporan

### 2. Test Guru
- Login sebagai guru
- Upload materi ajar
- Buat tugas dan ujian
- Kelola presensi

### 3. Test Siswa
- Login sebagai siswa
- Lihat materi ajar
- Kerjakan tugas
- Isi presensi mandiri

## 🔒 Keamanan

### 1. Ganti Password Default
Setelah login pertama kali:
1. Klik menu "Profile"
2. Ubah password
3. Simpan perubahan

### 2. Konfigurasi Server
- Set `display_errors = Off` di production
- Gunakan HTTPS jika memungkinkan
- Backup database secara berkala

### 3. Update Regular
- Update PHP dan MySQL ke versi terbaru
- Monitor log error
- Backup data penting

## 📞 Support

Jika mengalami masalah:

1. **Cek Log Error**
   - Apache error log
   - PHP error log
   - MySQL error log

2. **Verifikasi Prasyarat**
   - PHP version: `php -v`
   - MySQL version: `mysql --version`
   - Apache modules: `apache2ctl -M`

3. **Test Koneksi**
   - Test PHP: `php -m | grep mysql`
   - Test MySQL: `mysql -u root -p`

4. **Kontak Support**
   - Email: support@yapenthom.sch.id
   - Phone: +62-xxx-xxxx-xxxx

---

**Selamat! Sistem E-Learning SMP Yapenthom II Maumere siap digunakan! 🎉**
