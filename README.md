# E-Learning System SMP Yapenthom II Maumere

Sistem E-Learning berbasis web untuk SMP Yapenthom II Maumere yang dibangun menggunakan PHP native, MySQL, dan HTML/CSS/JavaScript. Sistem ini mendukung tiga jenis pengguna: Admin, Guru, dan Siswa dengan fitur-fitur lengkap sesuai Data Flow Diagram (DFD) yang telah dibuat.

## 🚀 Fitur Utama

### 👨‍💼 Admin
- **Manajemen Pengguna**: CRUD untuk User, Guru, dan Siswa
- **Manajemen Data**: Kelas, Mata Pelajaran, Tahun Ajaran
- **Pengumuman**: Input dan update pengumuman sekolah
- **Kalender Akademik**: Kelola jadwal akademik
- **Laporan**: Generate laporan data siswa, presensi, dan nilai
- **Notifikasi**: Kirim notifikasi ke semua pengguna atau role tertentu

### 👨‍🏫 Guru
- **Materi Ajar**: Upload dan kelola materi pembelajaran
- **Tugas & Ujian**: Buat, kelola, dan koreksi tugas serta ujian online
- **Presensi**: Kelola presensi manual siswa
- **Penilaian**: Input nilai dan sistem penilaian otomatis
- **Forum Diskusi**: Interaksi dengan siswa melalui forum
- **Laporan**: Lihat laporan presensi dan nilai siswa

### 👨‍🎓 Siswa
- **Dashboard**: Akses dashboard pribadi dengan informasi lengkap
- **Materi Ajar**: Lihat dan download materi pembelajaran
- **Tugas & Ujian**: Kerjakan tugas dan ujian online
- **Presensi**: Isi presensi mandiri
- **Nilai**: Lihat nilai dan hasil evaluasi
- **Forum Diskusi**: Berpartisipasi dalam diskusi dengan guru dan siswa lain

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 7.4+ (Native, tanpa framework)
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **UI Framework**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Server**: Apache 2.4+ dengan mod_rewrite

## 📁 Struktur Proyek

```
e_learning/
├── config/
│   ├── database.php          # Konfigurasi database
│   └── config.php            # Konfigurasi umum
├── models/
│   ├── userModel.php         # Model untuk users
│   ├── guruModel.php         # Model untuk guru
│   ├── siswaModel.php        # Model untuk siswa
│   ├── kelasModel.php        # Model untuk kelas
│   ├── mataPelajaranModel.php # Model untuk mata pelajaran
│   ├── presensiModel.php     # Model untuk presensi
│   ├── tugasModel.php        # Model untuk tugas
│   ├── ujianModel.php        # Model untuk ujian
│   ├── penilaianModel.php    # Model untuk penilaian
│   ├── pesanModel.php        # Model untuk forum diskusi
│   └── notifikasiModel.php   # Model untuk notifikasi
├── views/
│   ├── admin/                # Views untuk Admin
│   │   ├── dashboard.php
│   │   ├── users.php
│   │   ├── guru.php
│   │   ├── siswa.php
│   │   ├── kelas.php
│   │   ├── mapel.php
│   │   ├── presensi.php
│   │   ├── nilai.php
│   │   ├── laporan.php
│   │   ├── pengumuman.php
│   │   ├── kalender.php
│   │   ├── tahun_ajaran.php
│   │   ├── diskusi.php
│   │   ├── notifikasi.php
│   │   └── profile.php
│   ├── guru/                 # Views untuk Guru
│   │   ├── dashboard.php
│   │   ├── materi.php
│   │   ├── tugas.php
│   │   ├── ujian.php
│   │   ├── presensi.php
│   │   ├── nilai.php
│   │   ├── laporan.php
│   │   ├── pengumuman.php
│   │   ├── kalender.php
│   │   ├── diskusi.php
│   │   ├── notifikasi.php
│   │   └── profile.php
│   ├── siswa/                # Views untuk Siswa
│   │   ├── dashboard.php
│   │   ├── materi.php
│   │   ├── tugas.php
│   │   ├── ujian.php
│   │   ├── presensi.php
│   │   ├── nilai.php
│   │   ├── laporan.php
│   │   ├── pengumuman.php
│   │   ├── kalender.php
│   │   ├── diskusi.php
│   │   ├── notifikasi.php
│   │   └── profile.php
│   └── auth/                 # Views untuk autentikasi
│       └── login.php
├── includes/
│   ├── header.php            # Header umum
│   └── footer.php            # Footer umum
├── assets/
│   ├── css/
│   │   └── style.css         # CSS kustom
│   └── js/
│       └── script.js         # JavaScript kustom
├── uploads/                  # Folder untuk file upload
├── index.php                 # Entry point utama
├── login.php                 # Halaman login
├── logout.php                # Logout handler
├── 404.php                   # Halaman error 404
├── .htaccess                 # Konfigurasi Apache
└── database.sql              # Script database
```

## 🗄️ Database Schema

Sistem menggunakan 15 tabel utama:

1. **users** - Data pengguna sistem
2. **guru** - Data guru
3. **siswa** - Data siswa
4. **kelas** - Data kelas
5. **mata_pelajaran** - Data mata pelajaran
6. **tahun_ajaran** - Data tahun ajaran
7. **pengumuman** - Pengumuman sekolah
8. **kalender_akademik** - Jadwal akademik
9. **pembagian_kelas** - Pembagian siswa ke kelas
10. **materi_ajar** - Materi pembelajaran
11. **tugas** - Data tugas
12. **ujian** - Data ujian
13. **presensi** - Data presensi
14. **penilaian_otomatis** - Data penilaian
15. **pesan_diskusi** - Forum diskusi
16. **notifikasi** - Sistem notifikasi

## 🚀 Instalasi

### Prasyarat
- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Apache 2.4 atau lebih baru
- Web server dengan mod_rewrite enabled

### Langkah Instalasi

1. **Clone atau download proyek**
   ```bash
   git clone [repository-url]
   cd e_learning
   ```

2. **Setup Database**
   - Buat database baru di MySQL
   - Import file `database.sql` ke database (untuk struktur tabel)
   - Import file `data_default.sql` ke database (untuk data default)
   - Update konfigurasi database di `config/database.php`

3. **Konfigurasi**
   - Update `config/database.php` dengan kredensial database Anda
   - Pastikan folder `uploads/` dapat ditulis (chmod 755)

4. **Setup Web Server**
   - Pastikan mod_rewrite Apache aktif
   - Set document root ke folder `e_learning`
   - Pastikan file `.htaccess` berfungsi

5. **Akses Sistem**
   - Buka browser dan akses `http://localhost/e_learning`
   - Login dengan kredensial default (lihat bagian Default Login)

## 🔐 Default Login

Setelah instalasi, gunakan kredensial berikut untuk login:

### Admin
- **Username**: admin
- **Password**: password

### Guru (contoh)
- **Username**: guru1
- **Password**: password

### Siswa (contoh)
- **Username**: siswa1
- **Password**: password

> **PENTING**: Ganti password default setelah login pertama kali!

## 📊 Fitur Berdasarkan DFD

### DFD Level 0 - Sistem Utama
- **1.0** Manajemen Data Master
- **2.0** Sistem Presensi
- **3.0** Sistem Tugas & Ujian
- **4.0** Sistem Penilaian
- **5.0** Forum Diskusi
- **6.0** Sistem Laporan

### DFD Level 1 - Proses Detail
- **1.1** Entri Data (CRUD operations)
- **1.2** Pengolahan Data (Business logic)
- **1.3** Laporan (Report generation)

### DFD Level 2 - Presensi
- **2.1** Presensi Manual (Guru)
- **2.2** Presensi Mandiri (Siswa)
- **2.3** Validasi Presensi

## 🎨 UI/UX Features

- **Responsive Design**: Tampilan optimal di desktop, tablet, dan mobile
- **Modern Interface**: Menggunakan Bootstrap 5 dengan tema biru sekolah
- **Interactive Elements**: Modal, dropdown, dan komponen interaktif
- **Data Tables**: Tabel dengan fitur search, filter, dan pagination
- **Charts & Statistics**: Dashboard dengan statistik visual
- **Real-time Updates**: Notifikasi dan update data real-time

## 🔒 Keamanan

- **Password Hashing**: Menggunakan PHP password_hash()
- **SQL Injection Protection**: Prepared statements
- **XSS Protection**: Input sanitization
- **Session Management**: Secure session handling
- **Role-based Access**: Kontrol akses berdasarkan role
- **CSRF Protection**: Token validation untuk form

## 📱 Responsive Design

Sistem dirancang untuk berfungsi optimal di berbagai perangkat:
- **Desktop**: Layout penuh dengan sidebar
- **Tablet**: Layout adaptif dengan menu collapsible
- **Mobile**: Layout stack dengan navigasi hamburger

## 🚀 Performance

- **Database Optimization**: Indexed queries dan optimized joins
- **Caching**: Session-based caching untuk data yang sering diakses
- **Lazy Loading**: Load data sesuai kebutuhan
- **Minified Assets**: CSS dan JS yang dioptimalkan

## 🐛 Troubleshooting

### Masalah Umum

1. **Error 500 - Internal Server Error**
   - Periksa konfigurasi PHP error reporting
   - Pastikan file permissions benar
   - Cek log error Apache

2. **Database Connection Failed**
   - Verifikasi kredensial database
   - Pastikan MySQL service berjalan
   - Cek firewall dan port MySQL

3. **File Upload Error**
   - Pastikan folder uploads/ writable
   - Cek PHP upload_max_filesize
   - Verifikasi file permissions

4. **URL Rewriting Tidak Berfungsi**
   - Pastikan mod_rewrite aktif
   - Cek konfigurasi .htaccess
   - Verifikasi AllowOverride di Apache

## 📞 Support

Untuk bantuan teknis atau pertanyaan tentang sistem:

- **Email**: support@yapenthom.sch.id
- **Phone**: +62-xxx-xxxx-xxxx
- **Address**: SMP Yapenthom II Maumere, NTT

## 📄 License

Sistem ini dikembangkan khusus untuk SMP Yapenthom II Maumere. 
Hak cipta dilindungi undang-undang.

## 🔄 Version History

### v1.0.0 (Current)
- Implementasi fitur dasar sesuai DFD
- Sistem autentikasi dan role-based access
- CRUD operations untuk semua entitas
- Sistem presensi manual dan mandiri
- Sistem tugas dan ujian online
- Forum diskusi
- Sistem notifikasi
- Laporan dan export data

---

**Dikembangkan dengan ❤️ untuk SMP Yapenthom II Maumere**