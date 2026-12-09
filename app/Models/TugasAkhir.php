<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TugasAkhir extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'pembimbing1_id',
        'pembimbing2_id',
        'judul',
        'bidang_minat',
        'abstrak',
        'berkas_proposal',
        'status',
        'catatan_admin',
        'minimal_bimbingan',
        'acc_sidang_p1',
        'acc_sidang_p2',
        'disetujui_pada',
    ];

    protected function casts(): array
    {
        return [
            'minimal_bimbingan' => 'integer',
            'acc_sidang_p1' => 'boolean',
            'acc_sidang_p2' => 'boolean',
            'disetujui_pada' => 'datetime',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function pembimbing1(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing1_id');
    }

    public function pembimbing2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembimbing2_id');
    }

    public function bimbingans(): HasMany
    {
        return $this->hasMany(Bimbingan::class, 'tugas_akhir_id');
    }

    public function sidangs(): HasMany
    {
        return $this->hasMany(Sidang::class, 'tugas_akhir_id');
    }

    public function sidangTerakhir(): HasOne
    {
        return $this->hasOne(Sidang::class, 'tugas_akhir_id')->latestOfMany();
    }

    public function jumlahBimbinganSelesai(): int
    {
        return $this->bimbingans()->where('status', 'selesai')->count();
    }

    public function persenProgresBimbingan(): int
    {
        $min = max(1, (int) $this->minimal_bimbingan);
        $done = $this->jumlahBimbinganSelesai();

        return (int) min(100, round(($done / $min) * 100));
    }

    public function sudahAccSemuaPembimbing(): bool
    {
        if (! $this->pembimbing1_id) {
            return false;
        }

        if ($this->pembimbing2_id) {
            return $this->acc_sidang_p1 && $this->acc_sidang_p2;
        }

        return $this->acc_sidang_p1;
    }

    public function isLayakSidang(): bool
    {
        return $this->status === 'disetujui'
            && $this->jumlahBimbinganSelesai() >= $this->minimal_bimbingan
            && $this->sudahAccSemuaPembimbing();
    }

    public function statusBadge(): array
    {
        return match ($this->status) {
            'disetujui' => ['label' => 'Disetujui', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
            'revisi' => ['label' => 'Perlu Revisi', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
            default => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        };
    }
}
