# Panduan Penggunaan Sistem Manajemen Akademik

## 📚 Daftar Isi
1. [Login & Dashboard](#login--dashboard)
2. [Manajemen Lembaga](#manajemen-lembaga)
3. [Manajemen Pengguna](#manajemen-pengguna)
4. [Manajemen Role & Hak Akses](#manajemen-role--hak-akses)
5. [Manajemen Data Akademik](#manajemen-data-akademik)
6. [Fitur Absensi](#fitur-absensi)
7. [Manajemen Nilai](#manajemen-nilai)

---

## Login & Dashboard

### Cara Login

1. Buka browser: `http://localhost:8000`
2. Klik tombol "Login" atau langsung ke `http://localhost:8000/login`
3. Masukkan email dan password
4. Klik "Masuk"

### Dashboard

Setelah login, Anda akan melihat dashboard dengan:
- **Statistik Ringkas**: Total lembaga, pengguna, siswa, kelas
- **Quick Actions**: Link cepat ke fitur utama
- **Recent Activities**: Aktivitas terbaru (jika tersedia)

### Navigasi Sidebar

Sidebar di sebelah kiri menampilkan menu sesuai dengan role/permission Anda:

```
├── Dashboard
├── Lembaga (jika punya permission)
├── Pengguna (jika punya permission)
├── Role & Hak Akses (jika punya permission)
├── Data Akademik
│   ├── Siswa
│   ├── Kelas
│   └── Pelajaran
├── Akademik
│   ├── Absensi
│   └── Nilai
└── Profile
```

---

## Manajemen Lembaga

### Daftar Lembaga

1. Klik menu **Lembaga** di sidebar
2. Anda akan melihat tabel semua lembaga beserta:
   - Nama lembaga
   - Tipe (TK, SD, SMP, SMA, SMK)
   - Alamat
   - Kontak
   - Status
   - Aksi (Lihat Detail, Edit, Hapus)

### Menambah Lembaga Baru

1. Klik tombol **+ Tambah Lembaga**
2. Isi form:
   ```
   Nama Lembaga       : [Nama institusi]
   Tipe                : [Pilih: TK/SD/SMP/SMA/SMK]
   Kepala Lembaga      : [Pilih dari user terdaftar]
   Alamat              : [Alamat lengkap]
   Kota                : [Nama kota]
   Provinsi            : [Nama provinsi]
   No. Telepon         : [No. telepon]
   Email               : [Email institusi]
   Website             : [Website - opsional]
   Tahun Berdiri       : [Tahun, misalnya 2010]
   Status              : [Aktif/Non-Aktif]
   ```
3. Klik **Simpan**

### Edit Lembaga

1. Buka menu **Lembaga**
2. Klik tombol **Edit** pada baris lembaga yang ingin diubah
3. Update data yang diperlukan
4. Klik **Simpan**

### Lihat Detail Lembaga

1. Buka menu **Lembaga**
2. Klik nama lembaga atau tombol **Lihat Detail**
3. Anda akan melihat:
   - Informasi lengkap lembaga
   - Kepala lembaga
   - Kontak dan alamat
   - Statistik: Total siswa, guru, kelas, pelajaran

---

## Manajemen Pengguna

### Daftar Pengguna

1. Klik menu **Pengguna** di sidebar
2. Sistem menampilkan:
   - Pilihan lembaga (jika Anda admin yayasan)
   - Tabel pengguna dengan kolom: Nama, Email, Role, Lembaga, Status
   - Pagination (15 per halaman)

### Menambah Pengguna Baru

1. Klik tombol **+ Tambah Pengguna**
2. Isi form:
   ```
   Nama                : [Nama lengkap]
   Email               : [Email unik]
   Lembaga             : [Pilih lembaga]
   Role                : [Pilih role tersedia untuk lembaga]
   No. Identitas       : [NIK/NIP]
   No. Telepon         : [Nomor telepon]
   Alamat              : [Alamat]
   Status              : [Aktif/Non-Aktif]
   Password            : [Password default - akan dikirim email]
   ```
3. Klik **Simpan**
4. Sistem akan generate password otomatis jika tidak diisi

### Edit Pengguna

1. Buka menu **Pengguna**
2. Klik tombol **Edit** pada pengguna yang ingin diubah
3. Update data (password opsional)
4. Klik **Simpan**

### Lihat Detail Pengguna

1. Buka **Pengguna** → Klik nama pengguna
2. Informasi yang ditampilkan:
   - Data personal: Nama, email, nomor identitas
   - Afiliasi: Lembaga, role, tanggal bergabung
   - Hak akses: List permissions yang dimiliki
   - Aksi: Edit, Hapus, Reset Password

---

## Manajemen Role & Hak Akses

### Daftar Role

1. Klik menu **Role & Hak Akses** di sidebar
2. Lihat semua role yang tersedia:
   - Super Admin
   - Admin Yayasan
   - Kepala Lembaga
   - Guru
   - Guru Kelas
   - Guru Mapel
   - Staf Admin
   - Orang Tua
   - Siswa

### Membuat Role Baru

1. Klik tombol **+ Role Baru**
2. Isi form:
   ```
   Nama Role           : [Nama unik, misalnya "Kurikulum"]
   Deskripsi           : [Deskripsi peran]
   Lembaga             : [Pilih lembaga - kosongkan untuk global]
   ```
3. **Pilih Permissions** yang dimiliki role:
   - ✓ manage-institutions (Kelola Lembaga)
   - ✓ view-institutions (Lihat Lembaga)
   - ✓ manage-users (Kelola Pengguna)
   - ✓ view-users (Lihat Pengguna)
   - ✓ manage-roles (Kelola Role)
   - ✓ view-roles (Lihat Role)
   - ✓ manage-students (Kelola Siswa)
   - ✓ view-students (Lihat Siswa)
   - ✓ manage-classes (Kelola Kelas)
   - ✓ view-classes (Lihat Kelas)
   - ✓ manage-lessons (Kelola Pelajaran)
   - ✓ view-lessons (Lihat Pelajaran)
   - ✓ manage-attendance (Kelola Absensi)
   - ✓ view-attendance (Lihat Absensi)
   - ✓ manage-grades (Kelola Nilai)
   - ✓ view-grades (Lihat Nilai)
4. Klik **Simpan**

### Edit Role & Permissions

1. Buka **Role & Hak Akses** → Klik **Edit**
2. Update nama/deskripsi jika diperlukan
3. Checkbox permissions dapat diubah
4. Klik **Simpan**

### Lihat Detail Role

1. Buka **Role & Hak Akses** → Klik nama role
2. Informasi yang ditampilkan:
   - Nama dan deskripsi role
   - Permissions yang dimiliki (grouped by category)
   - Total pengguna dengan role ini
   - Aksi: Edit, Hapus

---

## Manajemen Data Akademik

### Manajemen Kelas

#### Daftar Kelas
1. Klik **Data Akademik** → **Kelas**
2. Tabel menampilkan: Nama Kelas, Tingkat, Guru, Kapasitas, Status

#### Tambah Kelas
1. Klik **+ Tambah Kelas**
2. Isi form:
   ```
   Lembaga             : [Pilih lembaga]
   Nama Kelas          : [Misal: "Kelas 1A", "4B"]
   Tingkat/Grade       : [Pilih grade: TK1/TK2/1/2/3/...]
   Guru Kelas/Homeroom : [Pilih guru]
   Kapasitas           : [Jumlah siswa maksimal, misal: 40]
   Status              : [Aktif/Non-Aktif]
   ```
3. Klik **Simpan**

#### Edit Kelas
1. Klik tombol **Edit** pada kelas
2. Update data
3. Klik **Simpan**

### Manajemen Siswa

#### Daftar Siswa
1. Klik **Data Akademik** → **Siswa**
2. Filter berdasarkan:
   - Lembaga
   - Kelas
   - Status (Aktif, Alumni, Keluar)
3. Tabel menampilkan: NISN, Nama, Kelas, Status, Aksi

#### Tambah Siswa
1. Klik **+ Tambah Siswa**
2. Isi form:
   ```
   Lembaga             : [Pilih lembaga]
   NISN                : [Nomor Induk Siswa Nasional - 10 digit]
   Nama                : [Nama lengkap siswa]
   Kelas               : [Pilih kelas]
   Tempat Lahir        : [Kota tempat lahir]
   Tanggal Lahir       : [DD/MM/YYYY]
   Jenis Kelamin       : [Laki-laki/Perempuan]
   Agama               : [Pilihan agama]
   Alamat              : [Alamat lengkap]
   
   Data Ayah:
   - Nama Ayah
   - Pekerjaan Ayah
   - No. Telepon Ayah
   
   Data Ibu:
   - Nama Ibu
   - Pekerjaan Ibu
   - No. Telepon Ibu
   
   Status              : [Aktif/Non-Aktif/Alumni]
   Tanggal Masuk       : [Tanggal masuk sekolah]
   ```
3. Klik **Simpan**

#### Edit Data Siswa
1. Klik **Edit** pada baris siswa
2. Update data yang diperlukan
3. Klik **Simpan**

### Manajemen Pelajaran

#### Daftar Pelajaran
1. Klik **Data Akademik** → **Pelajaran**
2. Tabel menampilkan: Kode, Nama Pelajaran, Guru, Jam Pembelajaran

#### Tambah Pelajaran
1. Klik **+ Tambah Pelajaran**
2. Isi form:
   ```
   Lembaga             : [Pilih lembaga]
   Kode Pelajaran      : [Kode unik, misal: MTK, BIN, IPA]
   Nama Pelajaran      : [Nama lengkap, misal: Matematika]
   Guru Pengajar       : [Pilih guru]
   Jam Pelajaran/Minggu: [Jumlah jam per minggu]
   Deskripsi           : [Deskripsi mata pelajaran - opsional]
   Status              : [Aktif/Non-Aktif]
   ```
3. Klik **Simpan**

---

## Fitur Absensi

### Daftar Absensi

1. Klik **Akademik** → **Absensi**
2. Pilih filters:
   - Lembaga
   - Kelas
   - Tanggal
3. Tabel menampilkan: Tanggal, Siswa, Kelas, Status, Keterangan

### Mencatat Absensi

#### By Class (Sekaligus 1 Kelas)
1. Klik **+ Input Absensi**
2. Pilih:
   ```
   Tanggal             : [Pilih tanggal]
   Kelas               : [Pilih kelas]
   ```
3. Sistem akan menampilkan daftar siswa di kelas tersebut
4. Untuk setiap siswa, pilih status:
   - **H** = Hadir
   - **S** = Sakit (dengan surat keterangan)
   - **I** = Izin (maksimal 3 hari berturut-turut)
   - **A** = Alpha (tidak ada keterangan)
5. Isi keterangan jika diperlukan
6. Klik **Simpan**

#### By Student (Perubahan Individual)
1. Klik **Edit** pada baris absensi
2. Update status dan keterangan
3. Klik **Simpan**

### Laporan Absensi

1. Buka **Absensi**
2. Filter berdasarkan:
   - Tanggal Mulai - Tanggal Akhir
   - Kelas/Siswa
3. Klik **Lihat Ringkasan**
4. Sistem menampilkan:
   - Persentase kehadiran per siswa
   - Total hari hadir/sakit/izin/alpha
   - Rekomendasi (perhatian jika hadir < 80%)

---

## Manajemen Nilai

### Daftar Nilai

1. Klik **Akademik** → **Nilai**
2. Filter:
   - Lembaga
   - Kelas
   - Pelajaran
   - Siswa
3. Tabel menampilkan: Siswa, Pelajaran, Nilai Harian, UTS, UAS, Nilai Akhir

### Input Nilai

#### Cara Cepat (1 Pelajaran, Semua Siswa)
1. Klik **+ Input Nilai**
2. Pilih:
   ```
   Pelajaran           : [Pilih mata pelajaran]
   Jenis Nilai         : [Harian/UTS/UAS]
   ```
3. Sistem menampilkan daftar siswa
4. Input nilai (0-100) untuk setiap siswa
5. Klik **Simpan**

#### Individual Student
1. Klik **Edit** pada baris nilai siswa
2. Update:
   ```
   Nilai Harian        : [0-100] (bobot 30%)
   Nilai UTS           : [0-100] (bobot 30%)
   Nilai UAS           : [0-100] (bobot 40%)
   ```
3. Sistem otomatis menghitung:
   ```
   Nilai Akhir = (Harian × 0.3) + (UTS × 0.3) + (UAS × 0.4)
   ```
4. Klik **Simpan**

### Lihat Nilai per Siswa

1. Buka **Nilai**
2. Klik nama siswa
3. Tampilan menunjukkan:
   - Data siswa: NISN, nama, kelas
   - Tabel nilai untuk semua pelajaran:
     - Nilai Harian, UTS, UAS
     - Nilai Akhir (otomatis terhitung)
     - Ranking per kelas
   - Total nilai akhir semester

### Cetak Rapor (Fitur Soon)

Fitur pencetakan rapor akan tersedia di update berikutnya dengan:
- Header sekolah
- Data siswa
- Tabel nilai semua pelajaran
- Tanda tangan kepala sekolah dan guru
- Catatan perkembangan

---

## Tips & Trik

### Data Entry Lebih Cepat
- Gunakan Tab untuk pindah antar field form
- Gunakan Enter untuk submit form
- Filters di tabel dapat digunakan untuk mencari data tertentu

### Backup Data Penting
```bash
# Backup database secara berkala
mysqldump -u root akademik_db > backup_$(date +%Y%m%d).sql
```

### Reset Password User
Jika user lupa password:
1. Login sebagai admin
2. Buka **Pengguna** → Klik pada user
3. Klik **Reset Password**
4. Sistem akan generate password baru
5. Infokan password baru ke user (atau email jika available)

### Pagination
- Default: 15 item per halaman
- Klik angka halaman untuk navigasi
- Gunakan search/filter untuk mengurangi item yang ditampilkan

---

## Shortcuts & Hotkeys

| Shortcut | Aksi |
|----------|------|
| `/` | Fokus ke search box (jika ada) |
| `Escape` | Close modal/dialog |
| `Enter` | Submit form |
| `Ctrl+S` | Submit form (jika dikonfigurasi) |

---

## FAQ

### Q: Bagaimana jika ada kesalahan input nilai?
**A:** 
1. Buka **Nilai** → **Edit** pada baris yang salah
2. Koreksi nilai
3. Klik **Simpan**
4. Nilai akhir akan otomatis terhitung ulang

### Q: Bisa ganti password sendiri?
**A:** Ya, buka **Profile** di sidebar → **Ganti Password**

### Q: Bagaimana jika siswa pindah ke kelas lain?
**A:** Edit siswa → Ubah **Kelas** → Simpan. Data nilai akan tetap terassosiasi.

### Q: Apakah data terinkripsi?
**A:** Database disimpan di server MySQL dengan password. Untuk production, gunakan HTTPS dan SSL certificates.

### Q: Berapa banyak data yang bisa disimpan?
**A:** Tergantung kapasitas server/database. Untuk small-medium institution (< 5000 siswa), tidak ada masalah.

---

## Kontak & Support

Untuk pertanyaan teknis lebih lanjut:
- Email: support@akademik-system.local
- WhatsApp: (akan disesuaikan dengan contact person)
- Forum: (jika ada)

---

**Happy Managing! 📊**
