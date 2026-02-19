# Panduan Instalasi Sistem Manajemen Akademik

## 📋 Daftar Isi
1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Instalasi di Laragon](#instalasi-di-laragon)
3. [Instalasi Manual](#instalasi-manual)
4. [Konfigurasi Database](#konfigurasi-database)
5. [Troubleshooting](#troubleshooting)

---

## Persyaratan Sistem

### Software yang Diperlukan
- **PHP 8.1+** (Sudah ada di Laragon)
- **Composer** (Sudah ada di Laragon)
- **MySQL/MariaDB 5.7+** (Sudah ada di Laragon)
- **Git** (Opsional)
- **Text Editor** (VS Code, Sublime Text, dll)

### Spesifikasi Minimal
- RAM: 2GB
- Storage: 1GB
- OS: Windows, macOS, atau Linux

---

## Instalasi di Laragon

Laragon adalah development environment yang sempurna untuk Laravel di Windows. Ikuti langkah-langkah ini:

### 1. Download & Install Laragon
- Download dari: https://laragon.org/download/
- Install di lokasi yang diinginkan (misalnya: C:\laragon)
- Jalankan Laragon

### 2. Navigasi ke Folder Project
```bash
# Buka Terminal (Cmd/PowerShell) dan navigasi ke folder akademik
cd C:\laragon\www\akademik
```

### 3. Jalankan Setup Script (Automated)

**Untuk Windows:**
```bash
setup.bat
```

**Untuk macOS/Linux:**
```bash
bash setup.sh
```

Script akan otomatis:
- Install dependencies composer
- Create .env file
- Generate APP_KEY
- Create database
- Run migrations
- Seed sample data

### 4. Jalankan Development Server
```bash
php artisan serve
```

Server akan berjalan di: `http://localhost:8000`

---

## Instalasi Manual

Jika automated setup tidak bekerja, ikuti langkah-langkah manual ini:

### 1. Install Dependencies
```bash
cd C:\laragon\www\akademik
composer install
```

### 2. Copy Environment File
```bash
# Copy .env.example ke .env
copy .env.example .env
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Update .env File
Edit file `.env` dengan text editor:

```env
APP_NAME="Sistem Manajemen Akademik"
APP_ENV=local
APP_KEY=base64:... (sudah di-generate)
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=akademik_db
DB_USERNAME=root
DB_PASSWORD=  (kosong jika tidak ada password)
```

### 5. Create Database
Buka MySQL dan jalankan:
```sql
CREATE DATABASE akademik_db;
```

Atau jika menggunakan terminal:
```bash
mysql -u root -e "CREATE DATABASE akademik_db;"
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed Sample Data
```bash
php artisan db:seed
```

### 8. Start Development Server
```bash
php artisan serve
```

---

## Konfigurasi Database

### MySQL Configuration

#### Jika Menggunakan Laragon:
1. Buka Laragon
2. Klik "MySQL" untuk start MySQL server
3. Klik "Tools" → "MySQL"
4. Database sudah siap digunakan

#### Jika Menggunakan PhpMyAdmin:
1. Buka MySQL di Laragon
2. Akses PhpMyAdmin: `http://localhost/phpmyadmin`
3. Username: `root`
4. Password: (kosong)

#### Membuat Database Manual:
```bash
# Di command prompt
mysql -u root

# Di dalam MySQL
CREATE DATABASE akademik_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

## Troubleshooting

### Error: "php: command not found"
**Solusi:** Pastikan PHP berada di PATH
```bash
# Cek versi PHP
php -v

# Jika tidak ditemukan, tambahkan Laragon bin ke PATH
# Di Laragon, buka Terminal dari Laragon UI
```

### Error: "composer: command not found"
**Solusi:** 
```bash
# Gunakan php artisan untuk menjalankan composer commands
php -r "eval(file_get_contents('https://getcomposer.org/installer'));"

# Atau jalankan dari folder Laragon
C:\laragon\bin\composer\composer.phar install
```

### Error: "Database not found"
**Solusi:**
```bash
# Pastikan MySQL berjalan di Laragon
# Buat database
mysql -u root -e "CREATE DATABASE akademik_db;"

# Run migrations
php artisan migrate
```

### Error: "SQLSTATE[HY000] [1045]"
**Masalah:** Password atau username salah

**Solusi:**
1. Buka `.env` dan periksa credentials MySQL
2. Pastikan MySQL server berjalan
3. Test connection:
```bash
mysql -u root -p[password] -h 127.0.0.1
```

### Error: "Class 'Database\Seeders\PermissionSeeder' not found"
**Solusi:**
```bash
# Composer autoload dumping
composer dump-autoload

# Run seeder lagi
php artisan db:seed
```

### Akses MySQL Setelah Server Berjalan
Jika Anda mengubah password MySQL:

1. Update `.env`:
```env
DB_PASSWORD=your_new_password
```

2. Clear cache:
```bash
php artisan config:cache
php artisan cache:clear
```

---

## Akun Default Setelah Instalasi

**Super Admin:**
- Email: `admin@akademik.com`
- Password: `password123`

**Data Sample:**
- 5 Lembaga (TK, SD, SMP, SMA, SMK)
- 5 Admin (1 per lembaga)
- 15 Guru (3 per lembaga)

---

## Setup User Role & Permissions

### Membuat Role Baru:
1. Login dengan admin account
2. Buka menu "Lembaga" untuk pilih institusi
3. Buka menu "Role & Hak Akses"
4. Klik "Tambah Role"
5. Isi nama role dan pilih permissions
6. Simpan

### Permission yang Tersedia:
- manage-institutions (Kelola Lembaga)
- manage-users (Kelola Pengguna)
- manage-roles (Kelola Role)
- manage-students (Kelola Siswa)
- manage-classes (Kelola Kelas)
- manage-lessons (Kelola Pelajaran)
- manage-attendance (Kelola Absensi)
- manage-grades (Kelola Nilai)

---

## Command Berguna

```bash
# Clear cache
php artisan cache:clear
php artisan config:cache

# Reset database (hati-hati!)
php artisan migrate:reset
php artisan migrate
php artisan db:seed

# View routes
php artisan route:list

# Tinker (interactive shell)
php artisan tinker

# Create migration baru
php artisan make:migration migration_name

# Create controller baru
php artisan make:controller ControllerName

# Create model baru
php artisan make:model ModelName
```

---

## Verifikasi Instalasi

### Checklist Sukses:
- [x] Folder `akademik` ada di `C:\laragon\www\`
- [x] File `.env` sudah dibuat
- [x] Database `akademik_db` sudah ada
- [x] Semua migrations sudah berjalan
- [x] Seeder sudah berjalan
- [x] Server berjalan di `http://localhost:8000`
- [x] Login berhasil dengan `admin@akademik.com`
- [x] Dashboard menampilkan statistik
- [x] Dapat membuka semua menu

---

## Backup Database

### Backup Manual:
```bash
# Export database
mysqldump -u root akademik_db > akademik_backup.sql

# Import database
mysql -u root akademik_db < akademik_backup.sql
```

### Menggunakan Laragon:
1. Buka Laragon
2. Database yang sedang berjalan ada di sidebar
3. Klik kanan → Backup/Export

---

## Support & Bantuan

Jika mengalami masalah:

1. **Cek error message** - Baca error message dengan teliti
2. **Google search** - Most common errors sudah ada solusi online
3. **Check logs** - Lihat `storage/logs/laravel.log`
4. **Stack Exchange** - Tanyakan di Stack Overflow
5. **Dokumentasi Laravel** - https://laravel.com/docs

---

## Next Steps Setelah Instalasi

1. **Ganti admin password** - Menu Profile
2. **Buat lembaga baru** - Sesuaikan nama institusi Anda
3. **Buat user/guru** - Input data guru dan staf
4. **Setup kelas & siswa** - Mulai input data akademik
5. **Configure roles** - Sesuaikan permission per institusi

---

**Happy Learning! 🎓**
