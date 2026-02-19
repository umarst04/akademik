<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'institution_id',
        'role_id',
        'nip',
        'phone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // User Roles
    const ROLE_SUPER_ADMIN = 'Super Admin';
    const ROLE_ADMIN_YAYASAN = 'Admin Yayasan';
    const ROLE_KEPALA_LEMBAGA = 'Kepala Lembaga';
    const ROLE_GURU = 'Guru';
    const ROLE_GURU_KELAS = 'Guru Kelas';
    const ROLE_GURU_MAPEL = 'Guru Mapel';
    const ROLE_STAF_ADMINISTRASI = 'Staf Administrasi';
    const ROLE_ORANG_TUA = 'Orang Tua';
    const ROLE_SISWA = 'Siswa';

    public static function getRoles()
    {
        return [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN_YAYASAN => 'Admin Yayasan',
            self::ROLE_KEPALA_LEMBAGA => 'Kepala Lembaga',
            self::ROLE_GURU => 'Guru',
            self::ROLE_GURU_KELAS => 'Guru Kelas',
            self::ROLE_GURU_MAPEL => 'Guru Mapel',
            self::ROLE_STAF_ADMINISTRASI => 'Staf Administrasi',
            self::ROLE_ORANG_TUA => 'Orang Tua',
            self::ROLE_SISWA => 'Siswa',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(InstitutionRole::class, 'role_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions');
    }

    public function hasPermission($permission): bool
    {
        return $this->permissions()->where('code', $permission)->exists();
    }
}
