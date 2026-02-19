<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institution;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed permissions first
        $this->call(PermissionSeeder::class);

        // Create institutions
        $tk = Institution::create([
            'name' => 'TK Ceria Jaya',
            'type' => 'TK',
            'address' => 'Jl. Pendidikan No. 1',
            'phone' => '081234567890',
            'email' => 'tk@sekolah.id',
            'principal_name' => 'Ibu Siti',
            'founded_at' => '2010-01-15',
            'status' => 'active',
        ]);

        $sd = Institution::create([
            'name' => 'SD Negeri 1',
            'type' => 'SD',
            'address' => 'Jl. Pendidikan No. 2',
            'phone' => '081234567891',
            'email' => 'sd@sekolah.id',
            'principal_name' => 'Bapak Ahmad',
            'founded_at' => '2008-03-20',
            'status' => 'active',
        ]);

        $smp = Institution::create([
            'name' => 'SMP Maju Jaya',
            'type' => 'SMP',
            'address' => 'Jl. Pendidikan No. 3',
            'phone' => '081234567892',
            'email' => 'smp@sekolah.id',
            'principal_name' => 'Bapak Budi',
            'founded_at' => '2005-06-10',
            'status' => 'active',
        ]);

        $sma = Institution::create([
            'name' => 'SMA Negeri 1',
            'type' => 'SMA',
            'address' => 'Jl. Pendidikan No. 4',
            'phone' => '081234567893',
            'email' => 'sma@sekolah.id',
            'principal_name' => 'Bapak Hasan',
            'founded_at' => '2000-01-05',
            'status' => 'active',
        ]);

        $smk = Institution::create([
            'name' => 'SMK Teknik 1',
            'type' => 'SMK',
            'address' => 'Jl. Pendidikan No. 5',
            'phone' => '081234567894',
            'email' => 'smk@sekolah.id',
            'principal_name' => 'Bapak Rudi',
            'founded_at' => '2002-08-12',
            'status' => 'active',
        ]);

        // Create grades for each institution
        foreach ([$tk, $sd, $smp, $sma, $smk] as $index => $institution) {
            $maxGrades = $institution->type == 'TK' ? 1 : ($institution->type == 'SD' ? 6 : 3);
            for ($i = 1; $i <= $maxGrades; $i++) {
                Grade::create([
                    'institution_id' => $institution->id,
                    'name' => match($institution->type) {
                        'TK' => 'Kelompok B',
                        'SD' => "Kelas $i",
                        'SMP' => "Kelas $i",
                        'SMA' => "Kelas $i",
                        'SMK' => "Kelas $i",
                    },
                    'level' => $i,
                ]);
            }
        }

        // Create super admin user
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@akademik.com',
            'password' => Hash::make('password123'),
            'nip' => 'SA001',
            'status' => 'active',
        ]);

        // Create admin yayasan for each institution
        foreach ([$tk, $sd, $smp, $sma, $smk] as $institution) {
            User::create([
                'name' => "Admin {$institution->name}",
                'email' => "admin{$institution->id}@akademik.com",
                'password' => Hash::make('password123'),
                'institution_id' => $institution->id,
                'nip' => "ADM{$institution->id}",
                'status' => 'active',
            ]);

            // Create some teachers
            for ($i = 1; $i <= 3; $i++) {
                User::create([
                    'name' => "Guru {$i} - {$institution->name}",
                    'email' => "guru{$i}@{$institution->id}.com",
                    'password' => Hash::make('password123'),
                    'institution_id' => $institution->id,
                    'nip' => "GR{$institution->id}{$i}",
                    'status' => 'active',
                ]);
            }
        }

        echo "Database seeding berhasil! 
        
Data yang dibuat:
- 5 Lembaga (TK, SD, SMP, SMA, SMK)
- 1 Super Admin
- 5 Admin per Lembaga
- 15 Guru (3 per Lembaga)

Akun login:
Email: admin@akademik.com
Password: password123
        ";
    }
}
