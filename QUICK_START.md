# Quick Start Guide - Sistem Manajemen Akademik

**Ingin langsung coba sistem?** Ikuti panduan 10 menit ini!

---

## ⚡ 10 Minute Setup

### Step 1: Buka Windows PowerShell (1 menit)

```bash
# Buka folder project
cd C:\laragon\www\akademik

# Atau jika belum ada folder, buat dulu:
mkdir C:\laragon\www\akademik
cd C:\laragon\www\akademik
```

### Step 2: Copy repository ke folder (sudah dilakukan)

Semua file sudah ada di folder akademik.

### Step 3: Jalankan Setup Script (5 menit)

```bash
setup.bat
```

**Script akan melakukan:**
1. ✅ Install composer dependencies
2. ✅ Create file .env
3. ✅ Generate APP_KEY
4. ✅ Create database akademik_db
5. ✅ Run migrations
6. ✅ Seed sample data

**Output yang diharapkan:**
```
[1/6] Installing dependencies...
Composer install completed ✓

[2/6] Creating .env file...
.env file created ✓

[3/6] Generating app key...
APP_KEY generated ✓

[4/6] Creating database...
Database akademik_db created ✓

[5/6] Running migrations...
Tables created ✓

[6/6] Seeding sample data...
Sample data inserted ✓

Setup Complete! 🎉
```

### Step 4: Jalankan Server (30 detik)

```bash
php artisan serve
```

**Output:**
```
Laravel development server started:
http://127.0.0.1:8000
```

### Step 5: Buka Browser (1 menit)

```
Buka: http://localhost:8000
```

---

## 🔐 Login dengan Akun Default

**Email**: `admin@akademik.com`
**Password**: `password123`

Klik tombol "Masuk" dan selesai!

---

## 🎯 5 Langkah Pertama Setelah Login

### 1. Lihat Dashboard (1 menit)
Anda sudah di dashboard. Lihat:
- Total institutions: 5
- Total users: 21
- Total students: [akan di-input nantinya]
- Total classrooms: [ada di sample data]

### 2. Navigate Menu Sidebar (1 menit)
Di sebelah kiri terdapat menu:
- Dashboard ← Anda di sini
- Lembaga
- Pengguna
- Role & Hak Akses
- Data Akademik (Siswa, Kelas, Pelajaran)
- Akademik (Absensi, Nilai)
- Profile

### 3. Buka Lembaga (2 menit)
Klik **Lembaga** di menu
- Lihat 5 institusi sample:
  - TK Ceria Jaya
  - SD Negeri 1
  - SMP Maju Jaya
  - SMA Negeri 1
  - SMK Teknik 1

Klik salah satu untuk lihat detail.

### 4. Buka Pengguna (2 menit)
Klik **Pengguna** di menu
- Lihat 21 users:
  - 1 Super Admin (Anda)
  - 5 kepala lembaga (1 per institusi)
  - 15 guru (3 per institusi)

### 5. Buka Data Akademik (2 menit)
Explore **Data Akademik**:
- **Siswa**: Lihat sample siswa (bila ada)
- **Kelas**: Lihat sample kelas
- **Pelajaran**: Lihat sample pelajaran

---

## 📋 Sample Data Included

Setelah setup, Anda punya:

### Institutions (Lembaga)
```
1. TK Ceria Jaya (TK)
2. SD Negeri 1 (SD)
3. SMP Maju Jaya (SMP)
4. SMA Negeri 1 (SMA)
5. SMK Teknik 1 (SMK)
```

### Users (Pengguna)
```
- 1 Super Admin
  - admin@akademik.com / password123

- 5 Kepala Lembaga
  - principal1@ceria.sch.id
  - principal2@negeri.sch.id
  - principal3@maju.sch.id
  - principal4@negeri.sch.id
  - principal5@teknik.sch.id
  Password: password123

- 15 Teachers
  - teacher1, teacher2, teacher3 (TK Ceria Jaya)
  - teacher4, teacher5, teacher6 (SD Negeri 1)
  - ... dan seterusnya
  Password: password123
```

### Permissions (Hak Akses)
```
16 permissions tersedia:
- manage-institutions, view-institutions
- manage-users, view-users
- manage-roles, view-roles
- manage-students, view-students
- manage-classes, view-classes
- manage-lessons, view-lessons
- manage-attendance, view-attendance
- manage-grades, view-grades
```

---

## ✅ Verification Checklist

Setelah setup, berikut adalah hal yang harus bisa Anda lakukan:

- [ ] Login dengan admin@akademik.com
- [ ] Lihat dashboard dengan statistik
- [ ] Buka menu Lembaga dan lihat 5 institusi
- [ ] Buka menu Pengguna dan lihat 21 users
- [ ] Buka menu Role & Hak Akses
- [ ] Buka Data Akademik → Siswa
- [ ] Buka Data Akademik → Kelas
- [ ] Buka Data Akademik → Pelajaran
- [ ] Buka Akademik → Absensi
- [ ] Buka Akademik → Nilai
- [ ] Klik Profile di sidebar
- [ ] Lihat navbar di atas dengan nama user

Jika semua bisa dilakukan, setup **SUKSES**! ✅

---

## 🚀 Next Steps

**Sekarang pilih salah satu:**

### Jika Anda Ingin Belajar Menggunakan Sistem
→ Baca **[USAGE_GUIDE.md](USAGE_GUIDE.md)** untuk panduan fitur lengkap

### Jika Anda Ingin Tahu Lebih Dalam Architecture
→ Baca **[ARCHITECTURE.md](ARCHITECTURE.md)** untuk design patterns

### Jika Anda Ingin Develop/Customize
→ Baca **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)** untuk endpoint reference

### Jika Ada Masalah?
→ Baca **[INSTALLATION_GUIDE.md](INSTALLATION_GUIDE.md)** troubleshooting section

### Ingin Navigasi Semua Dokumentasi?
→ Buka **[INDEX.md](INDEX.md)** untuk melihat semua docs

---

## 🔧 Useful Commands

```bash
# Jalankan server
php artisan serve

# Buka tinker (interactive shell)
php artisan tinker

# Lihat semua routes
php artisan route:list

# Clear cache
php artisan cache:clear

# Reset database (hati-hati!)
php artisan migrate:reset
php artisan migrate
php artisan db:seed

# Generate new migration
php artisan make:migration migration_name

# Generate new controller
php artisan make:controller ControllerName
```

---

## 🐛 Troubleshooting

### Setup Script Tidak Jalan

**Windows (PowerShell):**
```bash
# Cek apakah setup.bat ada
dir setup.bat

# Atau jalankan manual step by step:
composer install
copy .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE akademik_db;"
php artisan migrate
php artisan db:seed
php artisan serve
```

### ERROR: "php: command not found"
```bash
# Gunakan php dari Laragon
# Di Laragon Terminal, bukan PowerShell biasa
```

### ERROR: "Database not found"
```bash
# Pastikan MySQL berjalan
# Buka Laragon, klik MySQL
# Atau manual:
mysql -u root -e "CREATE DATABASE akademik_db;"
```

### ERROR: "Connection refused"
```bash
# Pastikan server berjalan:
php artisan serve

# Akan output:
# Laravel development server started:
# http://127.0.0.1:8000
```

---

## 📊 System Features Checklist

Setelah login, cek fitur ini:

### Management
- [ ] Lihat lembaga (institusi)
- [ ] Lihat pengguna dengan berbagai role
- [ ] Lihat role & permissions
- [ ] (Optional) Buat role baru

### Academic Data
- [ ] Lihat siswa
- [ ] Lihat kelas
- [ ] Lihat pelajaran
- [ ] (Optional) Tambah siswa baru

### Attendance
- [ ] Lihat data absensi
- [ ] (Optional) Input absensi untuk kelas

### Grading
- [ ] Lihat data nilai
- [ ] (Optional) Input nilai siswa

---

## 💡 Tips

1. **Gunakan Chrome/Firefox** - Browser modern untuk UI terbaik
2. **Buka tab baru** - Untuk membaca dokumentasi sambil pakai sistem
3. **Coba semua menu** - Tidak akan merusak apa-apa jika hanya lihat
4. **Backup database** - Sebelum eksperimen data
5. **Read docs perlahan** - Dokumentasi lengkap untuk better understanding

---

## 🎓 Learning Challenge

Setelah 10 menit setup, coba:

1. **Challenge 1** (5 menit)
   - Login dengan admin
   - Buka setiap menu di sidebar
   - Catatan: Ada berapa users yang login?

2. **Challenge 2** (10 menit)
   - Buka USAGE_GUIDE.md
   - Coba tambah institusi baru
   - Screenshot berhasil membuat institusi

3. **Challenge 3** (10 menit)
   - Buka Data Akademik → Siswa
   - Coba tambah siswa baru
   - Fill NISN, nama, kelas, dll
   - Submit form

Jika semua berhasil, Anda sudah siap menggunakan sistem! 🎉

---

## 📞 Still Have Questions?

- **Cara pakai fitur X?** → Baca [USAGE_GUIDE.md](USAGE_GUIDE.md)
- **Gimana install?** → Baca [INSTALLATION_GUIDE.md](INSTALLATION_GUIDE.md)
- **Apa architecture-nya?** → Baca [ARCHITECTURE.md](ARCHITECTURE.md)
- **Apa saja API?** → Baca [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- **Mau tau roadmap?** → Baca [CHANGELOG.md](CHANGELOG.md)
- **Bingung mulai dari mana?** → Baca [INDEX.md](INDEX.md)

---

## 🏁 You're Ready!

**Congratulations!** Anda sekarang punya Sistem Manajemen Akademik yang fully functional.

**Next:**
1. Baca dokumentasi yang relevan
2. Explore sistem
3. Customize sesuai kebutuhan Anda
4. Share dengan tim Anda
5. Deploy ke production (lihat INSTALLATION_GUIDE.md)

---

**Total time to get running: ~15 minutes** ⚡

**Happy using! 🚀**

---

*Jika ada pertanyaan atau masalah, baca dokumentasi yang relevan atau hubungi tim development.*
