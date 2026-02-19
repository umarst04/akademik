# Sistem Manajemen Akademik Multi-Lembaga

Sistem informasi manajemen akademik untuk yayasan dengan multi lembaga (TK, SD, SMP, SMA, SMK) menggunakan Laravel, Bootstrap, dan JavaScript.

## Fitur Utama

### 1. Multi Lembaga
- Kelola TK, SD, SMP, SMA, dan SMK dalam satu sistem
- Isolasi data per lembaga
- Dashboard terintegrasi

### 2. Role Based Access Control (RBAC)
- Super Admin - Mengelola seluruh sistem
- Admin Yayasan - Mengelola semua lembaga
- Kepala Lembaga - Mengelola lembaganya sendiri
- Guru Kelas - Mengelola kelasnya
- Guru Mapel - Mengelola pelajaran
- Staf Administrasi - Tugas administrasi
- Orang Tua - Melihat nilai anak
- Siswa - Melihat nilai sendiri

### 3. Manajemen Akademik
- **Siswa** - Tambah, edit, hapus data siswa dengan NISN
- **Kelas** - Kelola kelas dan guru wali
- **Pelajaran** - Kelola mata pelajaran dan guru pengajar
- **Absensi** - Catat kehadiran siswa (Hadir/Sakit/Izin/Alpha)
- **Nilai** - Masukkan nilai (harian, UTS, UAS) dengan perhitungan otomatis

### 4. Manajemen Pengguna & Hak Akses
- Kelola pengguna per lembaga
- Assign role dengan permissions
- Custom permissions per role

## Struktur Database

```
institutions
├── grades
├── classrooms
│   ├── students
│   └── lessons
├── users
│   ├── institution_roles
│   └── permissions
├── attendances
├── student_grades
└── lessons
```

## Instalasi

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/MariaDB
- Laravel 10.x

### Langkah-langkah Instalasi

1. **Clone/Copy Project**
   ```bash
   cd C:\laragon\www\akademik
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Environment**
   ```bash
   cp .env.example .env
   ```
   
   Edit `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=akademik_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Create Database**
   ```bash
   mysql -u root -e "CREATE DATABASE akademik_db;"
   ```

6. **Migration & Seeding**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Run Server**
   ```bash
   php artisan serve
   ```
   
   Akses: http://localhost:8000

## Akun Default

**Super Admin**
- Email: `admin@akademik.com`
- Password: `password123`

Data seeder juga membuat:
- 5 Lembaga (TK, SD, SMP, SMA, SMK)
- Admin untuk setiap lembaga
- 3 Guru per lembaga

## Struktur Folder

```
akademik/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/
│   │   ├── InstitutionController.php
│   │   ├── UserController.php
│   │   ├── RoleController.php
│   │   ├── StudentController.php
│   │   ├── ClassRoomController.php
│   │   ├── LessonController.php
│   │   ├── AttendanceController.php
│   │   ├── GradeController.php
│   │   └── DashboardController.php
│   └── Models/
│       ├── Institution.php
│       ├── User.php
│       ├── InstitutionRole.php
│       ├── Permission.php
│       ├── Student.php
│       ├── Grade.php
│       ├── ClassRoom.php
│       ├── Lesson.php
│       ├── Attendance.php
│       └── StudentGrade.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── institutions/
│   ├── users/
│   ├── roles/
│   ├── students/
│   ├── classrooms/
│   ├── lessons/
│   ├── attendance/
│   └── grades/
└── routes/
    └── web.php
```

## Permissions

Sistem ini dilengkapi dengan permissions yang dapat dikonfigurasi:

- `manage-institutions` - Kelola lembaga
- `manage-users` - Kelola pengguna
- `manage-roles` - Kelola role
- `manage-students` - Kelola siswa
- `manage-classes` - Kelola kelas
- `manage-lessons` - Kelola pelajaran
- `manage-attendance` - Kelola absensi
- `manage-grades` - Kelola nilai

## Dashboard Features

- Overview statistik (Total Lembaga, Pengguna, Siswa)
- Quick menu untuk akses cepat
- Informasi institusi dan user
- Responsive design dengan Bootstrap 5

## Technology Stack

- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5
- **Database**: MySQL
- **JavaScript**: jQuery, Bootstrap JS
- **HTML**: Blade Templates

## Customization

### Menambah Role Baru
1. Buka menu "Role & Hak Akses"
2. Klik "Tambah Role"
3. Pilih lembaga, beri nama, pilih permissions
4. Simpan

### Assign Permission ke User
1. Edit user
2. Pilih role yang sesuai
3. Atau assign permission spesifik langsung ke user

### Menambah Lembaga Baru
1. Buka menu "Lembaga"
2. Klik "Tambah Lembaga"
3. Isi data lembaga (nama, tipe, kepala, kontak)
4. Simpan

## Tips Penggunaan

- **Isolasi Data**: Setiap user hanya melihat data lembaganya
- **RBAC**: Gunakan role untuk kontrol akses yang fleksibel
- **Backup**: Backup database secara berkala
- **Users**: Buat akun terpisah untuk setiap pengguna
- **Permissions**: Sesuaikan permissions per role sesuai kebutuhan

## Support & Development

Untuk pengembangan lebih lanjut:
- Tambahkan fitur rapor digital
- Integrasi dengan sistem pembayaran
- Mobile app
- SMS notification untuk orang tua
- WhatsApp broadcast
- Sertifikat digital

## License

MIT License - Bebas digunakan untuk keperluan apapun

## Changelog

### v1.0.0 (2024-02-19)
- Initial release
- Multi-lembaga management
- RBAC system
- Akademik module (siswa, kelas, nilai, absensi)
- User & permission management

---

**Created with ♥ for Indonesian Education System**
