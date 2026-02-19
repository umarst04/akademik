<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'address',
        'phone',
        'email',
        'principal_name',
        'founded_at',
        'status',
    ];

    protected $casts = [
        'founded_at' => 'date',
    };

    // Institution Types
    const TYPE_TK = 'TK';
    const TYPE_SD = 'SD';
    const TYPE_SMP = 'SMP';
    const TYPE_SMA = 'SMA';
    const TYPE_SMK = 'SMK';

    public static function getTypes()
    {
        return [
            self::TYPE_TK => 'Taman Kanak-Kanak (TK)',
            self::TYPE_SD => 'Sekolah Dasar (SD)',
            self::TYPE_SMP => 'Sekolah Menengah Pertama (SMP)',
            self::TYPE_SMA => 'Sekolah Menengah Atas (SMA)',
            self::TYPE_SMK => 'Sekolah Menengah Kejuruan (SMK)',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function roles(): HasMany
    {
        return $this->hasMany(InstitutionRole::class);
    }
}
