<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianSidang extends Model
{
    protected $fillable = [
        'sidang_id',
        'dosen_id',
        'peran',
        'nilai_presentasi',
        'nilai_penguasaan',
        'nilai_metodologi',
        'nilai_penulisan',
        'nilai_total',
        'catatan',
        'rekomendasi',
    ];

    protected function casts(): array
    {
        return [
            'nilai_presentasi' => 'decimal:2',
            'nilai_penguasaan' => 'decimal:2',
            'nilai_metodologi' => 'decimal:2',
            'nilai_penulisan' => 'decimal:2',
            'nilai_total' => 'decimal:2',
        ];
    }

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class, 'sidang_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public static function hitungNilaiTotal(
        float $presentasi,
        float $penguasaan,
        float $metodologi,
        float $penulisan
    ): float {
        return round(
            ($presentasi * 0.20) +
            ($penguasaan * 0.30) +
            ($metodologi * 0.30) +
            ($penulisan * 0.20),
            2
        );
    }

    public function labelPeran(): string
    {
        return match ($this->peran) {
            'pembimbing_1' => 'Pembimbing 1',
            'pembimbing_2' => 'Pembimbing 2',
            'penguji_1' => 'Ketua Penguji (Penguji 1)',
            'penguji_2' => 'Anggota Penguji (Penguji 2)',
            default => ucfirst(str_replace('_', ' ', $this->peran)),
        };
    }
}
