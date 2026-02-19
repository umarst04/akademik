# System Architecture & Technical Design

## 📐 System Overview

Sistem Manajemen Akademik adalah aplikasi berbasis web menggunakan Laravel 10 dengan arsitektur MVC (Model-View-Controller) yang scalable dan multi-institution capable.

```
┌─────────────────────────────────────────────────────────────┐
│                    User Interface Layer                      │
│              (Bootstrap 5 + Blade Templates)                │
├─────────────────────────────────────────────────────────────┤
│                    Web Application Layer                     │
│              (Laravel 10 + Controllers + Routes)            │
├─────────────────────────────────────────────────────────────┤
│                    Business Logic Layer                      │
│        (Models + Services + Middleware + Policies)          │
├─────────────────────────────────────────────────────────────┤
│                    Data Access Layer                         │
│            (Eloquent ORM + Query Builder)                   │
├─────────────────────────────────────────────────────────────┤
│                    Database Layer                            │
│                  (MySQL/MariaDB Tables)                     │
└─────────────────────────────────────────────────────────────┘
```

---

## 🗄️ Database Schema

### Entity Relationship Diagram

```
Institution (Lembaga)
├── id (PK)
├── name
├── type (TK|SD|SMP|SMA|SMK)
├── principal_id (FK:User)
├── address, city, province
├── phone, email, website
├── status
├── founded_year
└── timestamps

    ↓ OneToMany

User (Pengguna)
├── id (PK)
├── name
├── email (unique)
├── institution_id (FK:Institution)
├── role_id (FK:InstitutionRole)
├── identity_number, phone, address
├── status
├── password (bcrypted)
└── timestamps

    ├─ OneToMany ↓

    Grade (Tingkat)
    ├── id (PK)
    ├── institution_id (FK)
    ├── name (e.g., "Grade 1")
    ├── level (e.g., "Kelas 1")
    ├── status
    └── timestamps

        ├─ OneToMany ↓

        ClassRoom (Kelas)
        ├── id (PK)
        ├── institution_id (FK)
        ├── name (e.g., "Kelas 1A")
        ├── grade_id (FK)
        ├── homeroom_teacher_id (FK:User)
        ├── capacity
        ├── status
        └── timestamps

            ├─ OneToMany ↓

            Student (Siswa)
            ├── id (PK)
            ├── institution_id (FK)
            ├── classroom_id (FK)
            ├── nisn (unique)
            ├── name
            ├── birth_place, birth_date
            ├── gender, religion
            ├── address
            ├── father_name, father_job, father_phone
            ├── mother_name, mother_job, mother_phone
            ├── status
            ├── joined_date
            └── timestamps

                ├─ OneToMany ↓
                │  Attendance (Absensi)
                │  ├── id (PK)
                │  ├── student_id (FK)
                │  ├── classroom_id (FK)
                │  ├── date
                │  ├── status (Hadir|Sakit|Izin|Alpha)
                │  ├── remarks
                │  └── timestamps

                └─ OneToMany ↓
                   StudentGrade (Nilai)
                   ├── id (PK)
                   ├── student_id (FK)
                   ├── lesson_id (FK)
                   ├── daily_grade
                   ├── midterm_grade
                   ├── final_grade
                   ├── calculated_score (computed)
                   ├── remarks
                   └── timestamps

    ├─ OneToMany ↓

    Lesson (Pelajaran)
    ├── id (PK)
    ├── institution_id (FK)
    ├── code
    ├── name
    ├── teacher_id (FK:User)
    ├── hours_per_week
    ├── description
    ├── status
    └── timestamps

InstitutionRole (Role per Institusi)
├── id (PK)
├── institution_id (FK:Institution)
├── name
├── description
└── timestamps

    └─ ManyToMany ↓

    Permission (Hak Akses)
    ├── id (PK)
    ├── code
    ├── name
    ├── description
    ├── category
    └── timestamps

        └─ ManyToMany ↓ (RolePermission)
           ├── role_id (FK)
           └── permission_id (FK)

        └─ ManyToMany ↓ (UserPermission)
           ├── user_id (FK)
           └── permission_id (FK)
```

### Key Design Patterns

#### 1. Data Isolation by Institution
```php
// Setiap query wajib filter by institution_id
Student::where('institution_id', auth()->user()->institution_id)
    ->where('classroom_id', $classroomId)
    ->get();
```

#### 2. Role-Based Access Control (RBAC)
```php
// Permissions grouped by category
Permission::where('category', 'akademik')->get();

// User dapat memiliki multiple permissions
User::hasMany(Permission::class, 'user_permissions');
```

#### 3. Computed Fields
```php
// StudentGrade calculated_score
$score = ($daily * 0.30) + ($midterm * 0.30) + ($final * 0.40);
```

---

## 📂 Directory Structure

```
akademik/
├── app/
│   ├── Models/                      # Eloquent Models
│   │   ├── Institution.php          # Lembaga
│   │   ├── User.php                 # Pengguna + Auth
│   │   ├── InstitutionRole.php      # Role per institusi
│   │   ├── Permission.php           # Hak akses
│   │   ├── Grade.php                # Tingkat/Grade
│   │   ├── ClassRoom.php            # Kelas
│   │   ├── Student.php              # Siswa
│   │   ├── Lesson.php               # Pelajaran
│   │   ├── Attendance.php           # Absensi
│   │   └── StudentGrade.php         # Nilai siswa
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── InstitutionController.php
│   │   │   ├── UserController.php
│   │   │   ├── RoleController.php
│   │   │   ├── StudentController.php
│   │   │   ├── ClassRoomController.php
│   │   │   ├── LessonController.php
│   │   │   ├── AttendanceController.php
│   │   │   └── GradeController.php
│   │   │
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php     # Auth check
│   │   │   ├── CheckPermission.php  # Permission check
│   │   │   └── InstitutionScope.php # Data isolation
│   │   │
│   │   └── Requests/                # Form validation [Future]
│   │
│   └── Traits/                       # Reusable logic [Future]
│       └── InstitutionScoped.php    # Auto add institution_id
│
├── database/
│   ├── migrations/                  # Schema definitions
│   │   └── 13 migrations
│   │
│   └── seeders/
│       ├── PermissionSeeder.php     # 16 permissions
│       └── DatabaseSeeder.php       # Sample data
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php        # Master layout
│       │
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       │
│       ├── welcome.blade.php        # Landing page
│       ├── dashboard.blade.php      # Dashboard
│       │
│       └── [resources]/             # CRUD views
│           ├── institutions/
│           ├── users/
│           ├── roles/
│           ├── students/
│           ├── classrooms/
│           ├── lessons/
│           ├── attendance/
│           └── grades/
│
├── routes/
│   └── web.php                       # All routes + middleware
│
├── storage/
│   └── logs/
│       └── laravel.log              # Error logs
│
├── .env                              # Environment config
├── .env.example                      # Template
├── .gitignore                        # Git ignore patterns
├── composer.json                     # Dependencies
├── artisan                           # CLI tool
│
└── docs/
    ├── README.md                    # Project overview
    ├── INSTALLATION_GUIDE.md        # Setup instructions
    ├── USAGE_GUIDE.md               # User guide
    ├── API_DOCUMENTATION.md         # API reference
    └── ARCHITECTURE.md              # This file
```

---

## 🔄 Request Flow

### Typical Request Lifecycle

```
1. User Request
   └─> HTTP Request to /institutions

2. Routing
   └─> Route::get('/institutions', 'InstitutionController@index')

3. Middleware Pipeline
   ├─> CheckRequestIsJson (optional)
   ├─> Authenticate (verify session)
   ├─> CheckPermission (verify 'view-institutions')
   └─> InstitutionScope (add institution_id filter)

4. Controller Action
   └─> InstitutionController::index()
       ├─> Validate institution_id (scoped by auth user)
       ├─> Query: Institution::where(...)
       ├─> Paginate results
       └─> Return view with data

5. View Rendering
   └─> resources/views/institutions/index.blade.php
       ├─> Extends layouts/app.blade.php
       ├─> Loop through institutions
       ├─> Render pagination
       └─> Include CSS/JS

6. Response
   └─> HTML Response to Browser
       └─> Browser renders page
```

### Authentication Flow

```
1. User visits /login
2. System displays login form
3. User submits credentials
4. LoginController@store validates input
5. Laravel Auth facade authenticates user
6. Session is created and saved
7. User is redirected to /dashboard
8. Subsequent requests carry session cookie
9. Middleware validates session on each request
10. If session valid, request proceeds
11. If session invalid/expired, redirect to /login
```

---

## 🔐 Security Architecture

### Authentication
- **Type**: Session-based (Laravel's default)
- **Session Storage**: File/Database/Redis (configurable)
- **Password Hashing**: bcrypt (Laravel's default)
- **CSRF Protection**: Enabled on all POST/PUT/DELETE

### Authorization
- **Type**: Permission-based access control
- **Middleware**: `CheckPermission` on routes
- **Policy**: [Future - Laravel Policies]

### Data Isolation
- **Institution Scoping**: Automatic via middleware
- **User-Institution Binding**: Required on all models
- **Data Access**: Query scoped by `institution_id`

### Validation
- **Input Validation**: Server-side via Controller
- **Database Validation**: Unique constraints, foreign keys
- **HTML5 Validation**: Client-side feedback

---

## 🚀 Performance Considerations

### Database Optimization
```php
// Use eager loading to prevent N+1 queries
Student::with('classroom', 'user')->get();

// Use indexes on frequently queried columns
Schema::create('students', function (Blueprint $table) {
    $table->index('institution_id');
    $table->index('classroom_id');
    $table->unique('nisn');
});
```

### Query Optimization
```php
// Pagination to limit data transfer
Student::paginate(15);

// Selective columns to reduce memory
Student::select(['id', 'nisn', 'name'])->get();

// Database-side filtering instead of PHP filtering
Student::where('status', 'aktif')->get();
```

### Caching [Future]
```php
// Cache static data
$institutions = Cache::remember('institutions', 3600, function () {
    return Institution::all();
});
```

---

## 🔄 Data Flow Examples

### Creating a Student (Happy Path)

```
User fills form in /students/create
    ↓
Form submits to POST /students
    ↓
Middleware verifies authentication & 'manage-students' permission
    ↓
StudentController@store() receives request
    ↓
Validate input:
- NISN 10 digits, unique
- Name required
- Classroom exists
- Institution matches user's institution
    ↓
Create record:
- Insert into 'students' table
- Set institution_id from auth user
- Soft delete enabled
    ↓
Database confirms insert
    ↓
Redirect to students.show with success message
    ↓
User sees confirmation & student detail page
```

### Recording Attendance (Bulk)

```
User selects class & date in /attendance/create
    ↓
POST /attendance/bulk-by-class
    ↓
AttendanceController@bulkByClass() receives request
    ↓
Get all students in classroom
    ↓
Loop through students:
├─ Validate status (Hadir|Sakit|Izin|Alpha)
├─ Check if attendance already exists for this date
└─ Create or update attendance record
    ↓
Database inserts/updates records
    ↓
Redirect with success: "38 siswa berhasil dicatat"
    ↓
User returns to attendance index
```

### Calculating Final Grade

```
Teacher enters grades in /grades/edit
    ↓
PUT /grades/{id} receives request
    ↓
GradeController@update() validates input:
├─ Daily grade: 0-100
├─ Midterm grade: 0-100
└─ Final grade: 0-100
    ↓
Calculate final score:
$final = ($daily × 0.30) + ($midterm × 0.30) + ($final × 0.40)
    ↓
Store calculated_score in database
    ↓
Redirect to grades.show
    ↓
User sees: "Nilai akhir: 85.3 (Nilai A)"
```

---

## 🔌 Integration Points

### External Services [Future]
- **Email**: Send notifications via Laravel Mail
- **SMS**: Send OTP via 3rd party API
- **PDF**: Generate reports via DomPDF
- **Storage**: Store documents in S3/Cloud Storage

### API Integration [Future]
- RESTful API for mobile apps
- Token-based authentication (Sanctum)
- JSON response format
- Versioning support (/api/v1/, /api/v2/)

---

## 📊 Scalability Strategy

### Horizontal Scaling
```
Load Balancer
├── Web Server 1
├── Web Server 2
└── Web Server 3
    └─ Shared Database (Master-Slave)
    └─ Shared File Storage (NFS)
    └─ Shared Cache (Redis)
```

### Vertical Scaling
```
Single Server Optimization
├─ Upgrade PHP to latest version
├─ Enable opcache
├─ Increase MySQL buffer pool
├─ Add redis for caching
├─ Optimize queries with indexes
└─ Implement database connection pooling
```

---

## 🧪 Testing Strategy [Future]

### Unit Tests
```php
// Test model relationships
test('student belongs to classroom', function () {
    $student = Student::factory()->create();
    $this->assertTrue($student->classroom()->exists());
});
```

### Feature Tests
```php
// Test CRUD operations
test('can create institutional student', function () {
    $this->actingAs($teacher)
        ->post('/students', [...])
        ->assertRedirect('/students');
});
```

### Integration Tests
```php
// Test full workflows
// - Create institution, add user, create class, add students, etc.
```

---

## 📚 Technology Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| Framework | Laravel | 10.x |
| Language | PHP | 8.1+ |
| Frontend | Bootstrap | 5.3.0 |
| CSS | Bootstrap + Custom CSS | - |
| JavaScript | Vanilla JS + jQuery | - |
| Database | MySQL/MariaDB | 5.7+ |
| Session | File/Database | - |
| Authentication | Laravel Auth | Built-in |
| ORM | Eloquent | Built-in |
| Templating | Blade | Built-in |

---

## ⚙️ Configuration Management

### Environment Variables (.env)
```env
# App
APP_NAME=Sistem Manajemen Akademik
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_USERNAME=root
DB_PASSWORD=

# Mail [Future]
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io

# Cache
CACHE_DRIVER=file
QUEUE_DRIVER=sync

# Session
SESSION_DRIVER=file
```

### Application Config
- `config/app.php` - Core settings
- `config/database.php` - Database config
- `config/auth.php` - Authentication
- `config/session.php` - Session settings
- `config/cache.php` - Cache settings

---

## 📈 Monitoring & Logging

### Log Levels
- **debug**: Detailed debug info
- **info**: Interesting events
- **notice**: Normal conditions
- **warning**: Abnormal conditions
- **error**: Error conditions
- **critical**: Critical conditions
- **alert**: Immediate action required
- **emergency**: System unusable

### Log Location
```
storage/logs/laravel.log
storage/logs/laravel-2024-01-15.log
```

### Key Metrics to Monitor
- Response time per page
- Database query count
- Session count
- Memory usage
- File upload frequency
- User concurrent sessions

---

## 🔄 Deployment Strategy

### Pre-Production
1. Setup server with PHP 8.1+, MySQL 5.7+
2. Install Composer dependencies
3. Setup environment variables
4. Run migrations
5. Seed sample data
6. Configure web server (Nginx/Apache)
7. Setup SSL certificate
8. Configure backup strategy
9. Setup monitoring/logging

### Production Checklist
```
□ APP_DEBUG=false
□ APP_ENV=production
□ APP_URL=https://yourdomain.com
□ Database credentials are secure
□ Backups are automated
□ Logs are rotatng
□ SSL certificate installed
□ Firewall configured
□ Rate limiting enabled
□ Security headers set
□ Regular security audits scheduled
```

---

## 🆘 Troubleshooting Guide

### Common Issues

**Issue**: Routes not working
```
Solution:
1. Run: php artisan route:cache
2. Clear: php artisan route:clear
3. Check: routes/web.php for syntax errors
```

**Issue**: Permissions denied
```
Solution:
1. Run migrations: php artisan migrate
2. Check user role: SELECT * FROM institution_roles WHERE id = ?
3. Verify permissions: SELECT * FROM permissions WHERE code = ?
4. Check role_permissions junction table
```

**Issue**: Database connection error
```
Solution:
1. Check .env database credentials
2. Verify MySQL is running
3. Test connection: mysql -u root -p akademik_db
4. Check database exists: SHOW DATABASES;
```

---

**Document Version**: 1.0
**Last Updated**: 2024-01-15
**Maintained By**: Development Team
