# API Documentation - Sistem Manajemen Akademik

## Overview

API ini menyediakan endpoint RESTful untuk mengakses data Sistem Manajemen Akademik. Semua request harus diauthorisasi menggunakan token atau session yang valid.

## Base URL

```
http://localhost:8000/api
https://yourdomain.com/api
```

## Authentication

### Session-Based (Recommended for Web)
```
- Login terlebih dahulu di `/login`
- Session cookie akan disimpan otomatis
- Semua request API akan menggunakan session tersebut
```

### Token-Based (Future Implementation)
```
Akan ditambahkan di update berikutnya dengan Laravel Sanctum
```

---

## Response Format

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... },
  "timestamp": "2024-01-15T10:30:00Z"
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Error message"]
  },
  "timestamp": "2024-01-15T10:30:00Z"
}
```

### Status Codes
- `200` - OK (Success request)
- `201` - Created (Resource created)
- `204` - No Content (Success but no data)
- `400` - Bad Request (Invalid input)
- `401` - Unauthorized (Not logged in)
- `403` - Forbidden (No permission)
- `404` - Not Found (Resource not found)
- `422` - Validation Error (Input invalid)
- `500` - Server Error

---

## Endpoints

### Authentication

#### Login
```
POST /login
Content-Type: application/json

{
  "email": "admin@akademik.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@akademik.com",
    "role": "super-admin"
  }
}
```

#### Logout
```
POST /logout

Response:
{
  "success": true,
  "message": "Logout successful"
}
```

#### Get Current User
```
GET /user-profile

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Admin",
    "email": "admin@akademik.com",
    "role": "super-admin",
    "institution_id": null,
    "permissions": ["manage-institutions", "manage-users", ...]
  }
}
```

---

### Institutions (Lembaga)

#### List All Institutions
```
GET /institutions?page=1&per_page=15

Query Parameters:
- page (optional): Nomor halaman
- per_page (optional): Item per halaman
- status (optional): aktif|non-aktif
- type (optional): tk|sd|smp|sma|smk

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "TK Ceria Jaya",
      "type": "tk",
      "address": "Jln. Pendidikan No. 1",
      "city": "Jakarta",
      "province": "DKI Jakarta",
      "phone": "021-1234567",
      "email": "tk@ceria.sch.id",
      "principal_id": 1,
      "status": "aktif",
      "founded_year": 2010,
      "created_at": "2024-01-01T00:00:00Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "total": 5,
    "per_page": 15,
    "last_page": 1
  }
}
```

#### Get Institution Detail
```
GET /institutions/{id}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "TK Ceria Jaya",
    "type": "tk",
    "address": "Jln. Pendidikan No. 1",
    "city": "Jakarta",
    "province": "DKI Jakarta",
    "phone": "021-1234567",
    "email": "tk@ceria.sch.id",
    "website": "www.ceria.sch.id",
    "principal": {
      "id": 2,
      "name": "Ibu Siti Nurhaliza",
      "email": "principal@ceria.sch.id"
    },
    "stats": {
      "total_students": 150,
      "total_teachers": 12,
      "total_classrooms": 6,
      "total_lessons": 8
    }
  }
}
```

#### Create Institution
```
POST /institutions
Content-Type: application/json
Requires: manage-institutions permission

{
  "name": "SD Negeri 2",
  "type": "sd",
  "address": "Jln. Merdeka No. 2",
  "city": "Bandung",
  "province": "Jawa Barat",
  "phone": "022-7654321",
  "email": "sd2@negeri.sch.id",
  "website": "www.sd2.sch.id",
  "principal_id": 3,
  "status": "aktif",
  "founded_year": 2015
}

Response: 201 Created
{
  "success": true,
  "message": "Institution created successfully",
  "data": { ... }
}
```

#### Update Institution
```
PUT /institutions/{id}
Content-Type: application/json
Requires: manage-institutions permission

{
  "name": "SD Negeri 2 Updated",
  "phone": "022-9876543"
}

Response: 200 OK
{
  "success": true,
  "message": "Institution updated successfully",
  "data": { ... }
}
```

#### Delete Institution
```
DELETE /institutions/{id}
Requires: manage-institutions permission

Response: 204 No Content
```

---

### Users (Pengguna)

#### List Users
```
GET /users?institution_id=1&page=1

Query Parameters:
- institution_id: Filter by institution
- role: Filter by role
- status: aktif|non-aktif
- search: Cari nama/email

Response:
{
  "success": true,
  "data": [
    {
      "id": 2,
      "name": "Ibu Siti Nurhaliza",
      "email": "principal@ceria.sch.id",
      "role": "kepala-lembaga",
      "institution_id": 1,
      "phone": "0812-3456789",
      "identity_number": "1234567890123456",
      "status": "aktif",
      "created_at": "2024-01-01T00:00:00Z"
    }
  ],
  "pagination": { ... }
}
```

#### Get User Detail
```
GET /users/{id}

Response:
{
  "success": true,
  "data": {
    "id": 2,
    "name": "Ibu Siti Nurhaliza",
    "email": "principal@ceria.sch.id",
    "role": "kepala-lembaga",
    "institution": {
      "id": 1,
      "name": "TK Ceria Jaya"
    },
    "phone": "0812-3456789",
    "identity_number": "1234567890123456",
    "address": "Jln. Pendidikan No. 1",
    "status": "aktif",
    "joined_at": "2024-01-01T00:00:00Z",
    "permissions": ["manage-students", "view-grades", ...]
  }
}
```

#### Create User
```
POST /users
Content-Type: application/json
Requires: manage-users permission

{
  "name": "Pak Bambang",
  "email": "bambang@ceria.sch.id",
  "institution_id": 1,
  "role": "guru",
  "identity_number": "1234567890123456",
  "phone": "0812-9876543",
  "address": "Jln. Pendidikan No. 2",
  "status": "aktif"
}

Response: 201 Created
{
  "success": true,
  "message": "User created successfully",
  "data": { ... }
}
```

#### Update User
```
PUT /users/{id}
Content-Type: application/json
Requires: manage-users permission

{
  "name": "Pak Bambang Sutrisno",
  "phone": "0812-1111111"
}

Response: 200 OK
{
  "success": true,
  "message": "User updated successfully",
  "data": { ... }
}
```

#### Delete User
```
DELETE /users/{id}
Requires: manage-users permission

Response: 204 No Content
```

---

### Students (Siswa)

#### List Students
```
GET /students?institution_id=1&classroom_id=1&page=1

Query Parameters:
- institution_id: Filter by institution
- classroom_id: Filter by classroom
- status: aktif|alumni|keluar
- search: Cari NISN/nama

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "nisn": "1234567890",
      "name": "Ahmad Fahri",
      "classroom": {
        "id": 1,
        "name": "Kelas 1A"
      },
      "birth_place": "Jakarta",
      "birth_date": "2018-05-15",
      "gender": "laki-laki",
      "religion": "islam",
      "address": "Jln. Pendidikan No. 5",
      "status": "aktif",
      "father_name": "Haji Ibrahim",
      "father_job": "Pegawai Negeri",
      "mother_name": "Siti Aminah",
      "mother_job": "Ibu Rumah Tangga",
      "created_at": "2024-01-01T00:00:00Z"
    }
  ],
  "pagination": { ... }
}
```

#### Get Student Detail
```
GET /students/{id}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "nisn": "1234567890",
    "name": "Ahmad Fahri",
    "classroom": { ... },
    "birth_date": "2018-05-15",
    "gender": "laki-laki",
    "religion": "islam",
    "address": "Jln. Pendidikan No. 5",
    "father_name": "Haji Ibrahim",
    "father_phone": "0812-1111111",
    "mother_name": "Siti Aminah",
    "mother_phone": "0812-2222222",
    "status": "aktif",
    "joined_date": "2023-07-01",
    "stats": {
      "total_attendance": 180,
      "absent_days": 8,
      "sick_days": 3,
      "leave_days": 2,
      "average_grade": 85
    }
  }
}
```

#### Create Student
```
POST /students
Content-Type: application/json
Requires: manage-students permission

{
  "institution_id": 1,
  "classroom_id": 1,
  "nisn": "1234567890",
  "name": "Ahmad Fahri",
  "birth_place": "Jakarta",
  "birth_date": "2018-05-15",
  "gender": "laki-laki",
  "religion": "islam",
  "address": "Jln. Pendidikan No. 5",
  "father_name": "Haji Ibrahim",
  "father_job": "Pegawai Negeri",
  "father_phone": "0812-1111111",
  "mother_name": "Siti Aminah",
  "mother_job": "Ibu Rumah Tangga",
  "mother_phone": "0812-2222222",
  "status": "aktif",
  "joined_date": "2023-07-01"
}

Response: 201 Created
{
  "success": true,
  "message": "Student created successfully",
  "data": { ... }
}
```

---

### Classrooms (Kelas)

#### List Classrooms
```
GET /classrooms?institution_id=1&page=1

Query Parameters:
- institution_id: Filter by institution
- grade_id: Filter by grade
- status: aktif|non-aktif

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Kelas 1A",
      "grade": {
        "id": 1,
        "name": "Grade 1",
        "level": "Kelas 1"
      },
      "homeroom_teacher": {
        "id": 3,
        "name": "Pak Bambang"
      },
      "capacity": 40,
      "total_students": 38,
      "status": "aktif"
    }
  ],
  "pagination": { ... }
}
```

#### Get Classroom Detail
```
GET /classrooms/{id}

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Kelas 1A",
    "grade": { ... },
    "homeroom_teacher": { ... },
    "capacity": 40,
    "total_students": 38,
    "status": "aktif",
    "students": [
      {
        "id": 1,
        "nisn": "1234567890",
        "name": "Ahmad Fahri"
      }
    ],
    "lessons": [
      {
        "id": 1,
        "code": "MTK",
        "name": "Matematika",
        "teacher": "Pak Bambang"
      }
    ]
  }
}
```

#### Create Classroom
```
POST /classrooms
Content-Type: application/json
Requires: manage-classes permission

{
  "institution_id": 1,
  "name": "Kelas 1A",
  "grade_id": 1,
  "homeroom_teacher_id": 3,
  "capacity": 40,
  "status": "aktif"
}

Response: 201 Created
{
  "success": true,
  "message": "Classroom created successfully",
  "data": { ... }
}
```

---

### Lessons (Pelajaran)

#### List Lessons
```
GET /lessons?institution_id=1&page=1

Query Parameters:
- institution_id: Filter by institution
- status: aktif|non-aktif

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "code": "MTK",
      "name": "Matematika",
      "teacher": {
        "id": 3,
        "name": "Pak Bambang"
      },
      "hours_per_week": 4,
      "status": "aktif"
    }
  ],
  "pagination": { ... }
}
```

#### Create Lesson
```
POST /lessons
Content-Type: application/json
Requires: manage-lessons permission

{
  "institution_id": 1,
  "code": "MTK",
  "name": "Matematika",
  "teacher_id": 3,
  "hours_per_week": 4,
  "description": "Pelajaran matematika tingkat dasar",
  "status": "aktif"
}

Response: 201 Created
{
  "success": true,
  "message": "Lesson created successfully",
  "data": { ... }
}
```

---

### Attendance (Absensi)

#### List Attendance
```
GET /attendance?classroom_id=1&date_from=2024-01-01&date_to=2024-01-31

Query Parameters:
- classroom_id: Filter by classroom
- student_id: Filter by student
- date_from: Start date (YYYY-MM-DD)
- date_to: End date (YYYY-MM-DD)
- status: Hadir|Sakit|Izin|Alpha

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "date": "2024-01-15",
      "student": {
        "id": 1,
        "nisn": "1234567890",
        "name": "Ahmad Fahri"
      },
      "classroom": {
        "id": 1,
        "name": "Kelas 1A"
      },
      "status": "Hadir",
      "remarks": null
    }
  ]
}
```

#### Record Attendance
```
POST /attendance
Content-Type: application/json
Requires: manage-attendance permission

{
  "date": "2024-01-15",
  "student_id": 1,
  "classroom_id": 1,
  "status": "Hadir",
  "remarks": null
}

Response: 201 Created
{
  "success": true,
  "message": "Attendance recorded successfully",
  "data": { ... }
}
```

#### Bulk Record Attendance (By Class)
```
POST /attendance/bulk-by-class
Content-Type: application/json

{
  "date": "2024-01-15",
  "classroom_id": 1,
  "attendance": [
    {
      "student_id": 1,
      "status": "Hadir",
      "remarks": null
    },
    {
      "student_id": 2,
      "status": "Sakit",
      "remarks": "Demam"
    }
  ]
}

Response: 201 Created
{
  "success": true,
  "message": "Bulk attendance recorded successfully",
  "data": [ ... ]
}
```

---

### Grades (Nilai)

#### List Grades
```
GET /grades?classroom_id=1&lesson_id=1&page=1

Query Parameters:
- classroom_id: Filter by classroom
- lesson_id: Filter by lesson
- student_id: Filter by student

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "student": {
        "id": 1,
        "name": "Ahmad Fahri"
      },
      "lesson": {
        "id": 1,
        "name": "Matematika"
      },
      "daily_grade": 85,
      "midterm_grade": 80,
      "final_grade": 82,
      "calculated_score": 81.8,
      "grade_letter": "A",
      "remarks": null
    }
  ],
  "pagination": { ... }
}
```

#### Get Student Grades
```
GET /grades/student/{student_id}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "lesson_name": "Matematika",
      "daily_grade": 85,
      "midterm_grade": 80,
      "final_grade": 82,
      "calculated_score": 81.8,
      "grade_letter": "A"
    }
  ]
}
```

#### Record Grade
```
POST /grades
Content-Type: application/json
Requires: manage-grades permission

{
  "student_id": 1,
  "lesson_id": 1,
  "daily_grade": 85,
  "midterm_grade": 80,
  "final_grade": 82,
  "remarks": null
}

Response: 201 Created
{
  "success": true,
  "message": "Grade created successfully",
  "data": {
    "id": 1,
    "calculated_score": 81.8,
    "grade_letter": "A"
  }
}
```

#### Update Grade
```
PUT /grades/{id}
Content-Type: application/json

{
  "daily_grade": 88,
  "midterm_grade": 85,
  "final_grade": 87
}

Response: 200 OK
{
  "success": true,
  "message": "Grade updated successfully",
  "data": {
    "id": 1,
    "calculated_score": 86.2,
    "grade_letter": "A"
  }
}
```

---

## Rate Limiting

Currently no rate limiting is enabled. For production:
- Implement rate limiting using `throttle` middleware
- Recommended: 60 requests per minute per IP

## Versioning

Current API Version: **v1** (implied)

Future versions will be available at:
- `/api/v2/...`
- `/api/v3/...`

## Error Codes

| Code | Message | Description |
|------|---------|-------------|
| 401 | Unauthorized | User tidak login atau session expired |
| 403 | Forbidden | User tidak punya permission |
| 404 | Not Found | Resource tidak ditemukan |
| 422 | Validation Error | Input validation gagal |
| 500 | Server Error | Error di server |

## Best Practices

1. **Always validate input** sebelum kirim ke API
2. **Use pagination** untuk large datasets
3. **Cache responses** jika memungkinkan
4. **Handle errors** dan tampilkan user-friendly messages
5. **Use HTTPS** untuk production
6. **Never expose sensitive data** di responses
7. **Log API calls** untuk debugging

---

## Examples

### cURL Examples

#### Login
```bash
curl -X POST http://localhost:8000/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@akademik.com",
    "password": "password123"
  }'
```

#### Get Institutions (with auth)
```bash
curl -X GET http://localhost:8000/api/institutions \
  -b "LARAVEL_SESSION=..." \
  -H "Accept: application/json"
```

#### Create Student
```bash
curl -X POST http://localhost:8000/api/students \
  -H "Content-Type: application/json" \
  -b "LARAVEL_SESSION=..." \
  -d '{
    "institution_id": 1,
    "classroom_id": 1,
    "nisn": "1234567890",
    "name": "Ahmad Fahri",
    "birth_place": "Jakarta",
    "birth_date": "2018-05-15",
    "gender": "laki-laki",
    "religion": "islam",
    "address": "Jln. Pendidikan No. 5",
    "father_name": "Haji Ibrahim",
    "mother_name": "Siti Aminah",
    "status": "aktif"
  }'
```

###JavaScript/Fetch Examples

#### Login & Get Token
```javascript
// login
const response = await fetch('http://localhost:8000/login', {
  method: 'POST',
  credentials: 'include',
  headers: {'Content-Type': 'application/json'},
  body: JSON.stringify({
    email: 'admin@akademik.com',
    password: 'password123'
  })
});

// subsequent API calls
const students = await fetch('http://localhost:8000/api/students', {
  method: 'GET',
  credentials: 'include',
  headers: {'Accept': 'application/json'}
});
```

---

## Support

Untuk pertanyaan API, hubungi tim development atau lihat Laravel documentation di https://laravel.com/docs

---

**Last Updated:** 2024-01-15
