<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KetersediaanDosen extends Model
{
    public const HARI_MAP = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    protected $fillable = [
        'dosen_id',
        'tipe_jadwal',
        'hari_ke',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'untuk_kegiatan',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'hari_ke' => 'integer',
            'tanggal' => 'date',
        ];
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function namaHari(): string
    {
        if ($this->tipe_jadwal === 'tanggal' && $this->tanggal) {
            return $this->tanggal->translatedFormat('l, d M Y');
        }

        return self::HARI_MAP[$this->hari_ke] ?? '-';
    }

    public function labelKegiatan(): string
    {
        return match ($this->untuk_kegiatan) {
            'bimbingan' => 'Bimbingan',
            'sidang' => 'Sidang Akhir',
            default => 'Bimbingan & Sidang',
        };
    }
}
