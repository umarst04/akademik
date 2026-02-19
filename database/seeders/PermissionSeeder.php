<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Institutions Management
            ['name' => 'Kelola Lembaga', 'code' => 'manage-institutions', 'category' => 'Lembaga', 'description' => 'Tambah, edit, hapus lembaga'],
            ['name' => 'Lihat Lembaga', 'code' => 'view-institutions', 'category' => 'Lembaga', 'description' => 'Melihat daftar lembaga'],

            // Users Management
            ['name' => 'Kelola Pengguna', 'code' => 'manage-users', 'category' => 'Pengguna', 'description' => 'Tambah, edit, hapus pengguna'],
            ['name' => 'Lihat Pengguna', 'code' => 'view-users', 'category' => 'Pengguna', 'description' => 'Melihat daftar pengguna'],

            // Roles Management
            ['name' => 'Kelola Role', 'code' => 'manage-roles', 'category' => 'Role', 'description' => 'Tambah, edit, hapus role dan hak akses'],

            // Students Management
            ['name' => 'Kelola Siswa', 'code' => 'manage-students', 'category' => 'Akademik', 'description' => 'Tambah, edit, hapus siswa'],
            ['name' => 'Lihat Siswa', 'code' => 'view-students', 'category' => 'Akademik', 'description' => 'Melihat daftar siswa'],

            // Classes Management
            ['name' => 'Kelola Kelas', 'code' => 'manage-classes', 'category' => 'Akademik', 'description' => 'Tambah, edit, hapus kelas'],
            ['name' => 'Lihat Kelas', 'code' => 'view-classes', 'category' => 'Akademik', 'description' => 'Melihat daftar kelas'],

            // Lessons Management
            ['name' => 'Kelola Pelajaran', 'code' => 'manage-lessons', 'category' => 'Akademik', 'description' => 'Tambah, edit, hapus pelajaran'],
            ['name' => 'Lihat Pelajaran', 'code' => 'view-lessons', 'category' => 'Akademik', 'description' => 'Melihat daftar pelajaran'],

            // Attendance Management
            ['name' => 'Kelola Absensi', 'code' => 'manage-attendance', 'category' => 'Akademik', 'description' => 'Mencatat, edit, hapus absensi'],
            ['name' => 'Lihat Absensi', 'code' => 'view-attendance', 'category' => 'Akademik', 'description' => 'Melihat daftar absensi'],

            // Grades Management
            ['name' => 'Kelola Nilai', 'code' => 'manage-grades', 'category' => 'Akademik', 'description' => 'Mencatat, edit, hapus nilai siswa'],
            ['name' => 'Lihat Nilai', 'code' => 'view-grades', 'category' => 'Akademik', 'description' => 'Melihat nilai siswa'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['code' => $permission['code']],
                $permission
            );
        }
    }
}
