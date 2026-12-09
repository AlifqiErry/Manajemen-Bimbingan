<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_DOSEN = 'dosen';
    public const ROLE_MAHASISWA = 'mahasiswa';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nim_nidn',
        'prodi',
        'no_hp',
        'kuota_bimbingan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'kuota_bimbingan' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function isMahasiswa(): bool
    {
        return $this->role === self::ROLE_MAHASISWA;
    }

    public function scopeDosen($query)
    {
        return $query->where('role', self::ROLE_DOSEN);
    }

    public function scopeMahasiswa($query)
    {
        return $query->where('role', self::ROLE_MAHASISWA);
    }

    public function tugasAkhirs(): HasMany
    {
        return $this->hasMany(TugasAkhir::class, 'mahasiswa_id');
    }

    public function tugasAkhirAktif(): HasOne
    {
        return $this->hasOne(TugasAkhir::class, 'mahasiswa_id')
            ->whereIn('status', ['disetujui', 'menunggu', 'revisi'])
            ->latestOfMany();
    }

    public function bimbinganMahasiswa(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'mahasiswa_id');
    }

    public function bimbinganDosen(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'dosen_id');
    }

    public function tugasAkhirPembimbing1(): HasMany
    {
        return $this->hasMany(TugasAkhir::class, 'pembimbing1_id');
    }

    public function tugasAkhirPembimbing2(): HasMany
    {
        return $this->hasMany(TugasAkhir::class, 'pembimbing2_id');
    }

    public function sidangsMahasiswa(): HasMany
    {
        return $this->hasMany(Sidang::class, 'mahasiswa_id');
    }

    public function ketersediaans(): HasMany
    {
        return $this->hasMany(KetersediaanDosen::class, 'dosen_id');
    }

    public function jumlahBimbinganAktifDosen(): int
    {
        return TugasAkhir::where('status', 'disetujui')
            ->where(function ($q) {
                $q->where('pembimbing1_id', $this->id)
                    ->orWhere('pembimbing2_id', $this->id);
            })
            ->count();
    }

    public function inisial(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials ?: 'U';
    }
}
