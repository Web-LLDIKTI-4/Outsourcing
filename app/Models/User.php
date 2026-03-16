<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'jabatan_id',
        'nidn',
        'name',
        'phone',
        'email',
        'password',
        'role',
        'sistem_kerja',
        'image',
        'last_login',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function hasRole($role)
    {
        if ($role == 'supervisor') {
            return $this->role == 'supervisor';
        }

        if ($role == 'pegawai') {
            return $this->role == 'pegawai';
        }

        return false;
    }

    public function jabatan () {
        return $this->hasOne(Jabatan::class, 'id', 'jabatan_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'user_id', 'id');
    }

    /**
     * Relasi ke tabel mentoring sebagai pegawai yang di-mentoring
     */
    public function mentoring()
    {
        return $this->hasOne(Mentoring::class, 'pegawai_id', 'id');
    }

    /**
     * Relasi ke tabel mentoring sebagai supervisor/mentor
     */
    public function mentoringAsSupervisor()
    {
        return $this->hasMany(Mentoring::class, 'supervisor_id', 'id');
    }

    public function logHarian()
    {
        return $this->hasMany(LogHarian::class, 'user_id', 'id');
    }

    public function laporanBulanan()
    {
        return $this->hasMany(LaporanBulanan::class, 'user_id', 'id');
    }
}
