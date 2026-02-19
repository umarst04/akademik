# Changelog - Sistem Manajemen Akademik

Semua perubahan notabel pada project ini akan didokumentasikan di file ini.

Format dasar mengikuti [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
dan project ini mengikuti [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - 2024-01-15

### Added (Fitur Baru)

#### Core Features
- ✅ Multi-institution support dengan 5 tipe lembaga (TK, SD, SMP, SMA, SMK)
- ✅ Role-based access control (RBAC) dengan 9 role types
- ✅ Permission system dengan 16 permissions grouped in 6 categories
- ✅ User authentication dan authorization
- ✅ Institution-scoped data isolation

#### Academic Management
- ✅ Manajemen lembaga (CRUD)
- ✅ Manajemen pengguna per institusi (CRUD)
- ✅ Manajemen role dan hak akses (CRUD)
- ✅ Manajemen data akademik:
  - Siswa (CRUD, NISN, parent info)
  - Kelas (CRUD, homeroom teacher, capacity tracking)
  - Pelajaran (CRUD, teacher assignment, hours per week)
  - Tingkat/Grade (automatic from classroom)

#### Attendance & Grading
- ✅ Sistem absensi dengan status: Hadir, Sakit, Izin, Alpha
- ✅ Bulk attendance recording (by class)
- ✅ Individual attendance editing
- ✅ Sistem penilaian (nilai) dengan tiga komponen:
  - Nilai Harian (30%)
  - Nilai UTS (30%)
  - Nilai UAS (40%)
- ✅ Otomatis perhitungan nilai akhir
- ✅ Anti-cheat validation (0-100 range)

#### User Interface
- ✅ Bootstrap 5.3.0 responsive design
- ✅ Sidebar navigation dengan icon
- ✅ Responsive layout (desktop, tablet, mobile)
- ✅ Form validation feedback
- ✅ Pagination untuk semua list views
- ✅ Status badges dengan color coding
- ✅ Action buttons (view, edit, delete) pada setiap row

#### Authentication & Security
- ✅ Login page dengan email/password
- ✅ Registration page untuk user baru
- ✅ Password hashing dengan bcrypt
- ✅ CSRF token protection
- ✅ Session-based authentication
- ✅ Permission middleware pada routes

#### Database & ORM
- ✅ 13 database migrations covering all entities
- ✅ 10 Eloquent models dengan proper relationships
- ✅ Soft deletes on key entities
- ✅ Database indexes for performance
- ✅ Foreign key constraints

#### Seeders & Sample Data
- ✅ PermissionSeeder: 16 permissions predefined
- ✅ DatabaseSeeder dengan sample data:
  - 5 institutions (1 TK, 1 SD, 1 SMP, 1 SMA, 1 SMK)
  - 5 institution admins
  - 15 teachers (3 per institution)
  - Grades dan classes
  - Relationships properly set

#### Documentation
- ✅ README.md (400+ lines) dengan project overview dan features
- ✅ INSTALLATION_GUIDE.md (700+ lines) dengan step-by-step setup
- ✅ USAGE_GUIDE.md (500+ lines) dengan user manual per fitur
- ✅ API_DOCUMENTATION.md (600+ lines) dengan endpoint references
- ✅ ARCHITECTURE.md (400+ lines) dengan technical design
- ✅ CHANGELOG.md (this file)

#### Automation & Tools
- ✅ setup.sh untuk Linux/Mac automated installation
- ✅ setup.bat untuk Windows automated installation
- ✅ .gitignore dengan Laravel patterns
- ✅ .env.example template

### Structure

#### Models (10 total)
- Institution.php - Lembaga pendidikan
- User.php - Pengguna sistem
- InstitutionRole.php - Role per institusi
- Permission.php - Hak akses
- Grade.php - Tingkat dan kelas
- ClassRoom.php - Kelas peserta didik
- Student.php - Siswa/peserta didik
- Lesson.php - Mata pelajaran
- Attendance.php - Absensi siswa
- StudentGrade.php - Nilai siswa

#### Controllers (11 total)
- DashboardController.php - Dashboard dengan stats
- InstitutionController.php - Manajemen lembaga
- UserController.php - Manajemen pengguna
- RoleController.php - Manajemen role
- StudentController.php - Manajemen siswa
- ClassRoomController.php - Manajemen kelas
- LessonController.php - Manajemen pelajaran
- AttendanceController.php - Manajemen absensi
- GradeController.php - Manajemen nilai
- LoginController.php - Authentication
- RegisterController.php - User registration

#### Views (30+ total)
- layouts/app.blade.php - Master template
- auth/login.blade.php - Login form
- auth/register.blade.php - Registration form
- welcome.blade.php - Landing page
- dashboard.blade.php - Dashboard
- 28+ CRUD views untuk semua resources

#### Routes
- 50+ named routes dengan permission middleware
- Grouped routes untuk better organization
- RESTful resource routing

#### Migrations (13 total)
- 2024_01_01_000001_create_institutions_table.php
- 2024_01_01_000002_create_institution_roles_table.php
- 2024_01_01_000003_create_users_table.php
- 2024_01_02_000001_create_grades_table.php
- 2024_01_02_000002_create_classrooms_table.php
- 2024_01_02_000003_create_students_table.php
- 2024_01_03_000001_create_permissions_table.php
- 2024_01_03_000002_create_role_permissions_table.php
- 2024_01_03_000003_create_user_permissions_table.php
- 2024_01_04_000001_create_lessons_table.php
- 2024_01_04_000002_create_classroom_lesson_table.php
- 2024_01_04_000003_create_attendances_table.php
- 2024_01_04_000004_create_student_grades_table.php

### Technical Stack
- Laravel 10.x - Web framework
- PHP 8.1+ - Server language
- MySQL/MariaDB - Database
- Bootstrap 5.3.0 - CSS framework
- jQuery - JavaScript library
- Blade - Template engine

### Default Credentials
- Email: admin@akademik.com
- Password: password123
- Role: Super Admin
- Dashboard access: http://localhost:8000

### Installation Methods
1. Automated: `setup.bat` (Windows) or `bash setup.sh` (Linux/Mac)
2. Manual: Step-by-step in INSTALLATION_GUIDE.md

### Known Limitations
- No API token-based authentication (planned for v1.1)
- No email notifications (planned for v1.1)
- No PDF report generation (planned for v1.2)
- No SMS notifications (planned for v1.2)
- No file attachments (planned for v1.2)
- No audit logging (planned for v1.1)
- No bulk import (planned for v1.2)
- No graph/chart reports (planned for v1.2)

---

## [1.1.0] - Planned (Q2 2024)

### Planned Features
- [ ] API token-based authentication (Laravel Sanctum)
- [ ] Email notifications (registration confirmation, password reset)
- [ ] Audit logging (track changes to critical data)
- [ ] Permission policies (row-level data filtering)
- [ ] Extended permission system for more granular control
- [ ] User profile customization (avatar, preferences)
- [ ] Dark mode support
- [ ] Advanced search functionality
- [ ] Export to Excel/CSV
- [ ] Batch operations (bulk delete, bulk status update)
- [ ] Performance optimization (query optimization, caching)
- [ ] Advanced reporting dashboard
- [ ] Parents portal (view child grades, attendance)
- [ ] Teacher assignment to multiple lessons
- [ ] Lesson schedule management
- [ ] Class schedule view

### Bug Fixes
- [ ] TBD

---

## [1.2.0] - Planned (Q3 2024)

### Planned Features
- [ ] PDF report generation (rapor, attendance report)
- [ ] File attachments (syllabus, materials, assignments)
- [ ] SMS notifications (via 3rd party API)
- [ ] Bulk import (students, teachers from CSV)
- [ ] Graph and chart reports (attendance trends, grade distribution)
- [ ] Mobile app (React Native or Flutter)
- [ ] Advanced analytics dashboard
- [ ] Student learning analytics
- [ ] Predictive analytics (at-risk students)
- [ ] Integration with Google Classroom (if feasible)
- [ ] Calendar view for events/schedules
- [ ] Notification system (in-app + email + SMS)

---

## [2.0.0] - Future (TBD)

### Major Changes
- [ ] Complete redesign of UI (modern framework like Vue.js or React)
- [ ] Microservices architecture
- [ ] GraphQL API support
- [ ] Real-time updates (WebSockets)
- [ ] Mobile-first design
- [ ] Advanced financial module (fees, payment tracking)
- [ ] Library management module
- [ ] Sports and activities module
- [ ] Health and wellness tracking
- [ ] Alumni portal
- [ ] Job placement module

---

## [Unreleased]

### Under Development
- Nothing at this time

---

## Migration Guide

### From Initial Setup to v1.1.0
```bash
# Pull latest changes
git pull origin main

# Install new dependencies (if any)
composer install

# Run new migrations (if any)
php artisan migrate

# Seed new data (if any)
php artisan db:seed --class=NewSeeder

# Clear caches
php artisan cache:clear
php artisan config:cache
```

---

## Version Support Matrix

| Version | Status | Initial Release | End of Support |
|---------|--------|-----------------|----------------|
| 1.0.x | Release | 2024-01-15 | 2024-07-15 |
| 1.1.x | Planned | 2024-Q2 | 2024-12-31 |
| 1.2.x | Planned | 2024-Q3 | 2025-06-30 |
| 2.0.0 | Future | TBD | TBD |

---

## Contributing

Untuk berkontribusi pada project ini:
1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## Bug Reports

Untuk melaporkan bug:
1. Cari apakah bug sudah dilaporkan
2. Jika belum, buat issue baru dengan:
   - Deskripsi jelas dari bug
   - Steps to reproduce
   - Expected behavior
   - Actual behavior
   - Environment info (OS, PHP version, browser)

---

## Notes

### Breaking Changes
- None for v1.0.0 (initial release)

### Deprecations
- None for v1.0.0 (initial release)

### Security Updates
- None at this time

### Performance Optimizations
- Database indexes added for frequently queried columns
- Eager loading implemented to prevent N+1 queries
- Pagination implemented on all list views

---

## Credits

Dibuat oleh Development Team untuk kebutuhan Sistem Manajemen Akademik.

---

**Format**: [Keep a Changelog](https://keepachangelog.com/)
**Versioning**: [Semantic Versioning](https://semver.org/)
**Last Updated**: 2024-01-15
