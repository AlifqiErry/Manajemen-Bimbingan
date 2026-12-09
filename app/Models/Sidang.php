<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sidang extends Model
{
    protected $fillable = [
        'tugas_akhir_id',
        'mahasiswa_id',
        'ruangan_id',
        'ketua_penguji_id',
        'anggota_penguji_id',
        'tanggal_sidang',
        'jam_mulai',
        'jam_selesai',
        'berkas_naskah',
        'berkas_pendukung',
        'status',
        'catatan_penjadwalan',
        'nilai_akhir',
        'nilai_huruf',
        'catatan_revisi',
        'batas_revisi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sidang' => 'date',
            'batas_revisi' => 'date',
            'nilai_akhir' => 'decimal:2',
        ];
    }

    public function tugasAkhir(): BelongsTo
    {
        return $this->belongsTo(TugasAkhir::class, 'tugas_akhir_id');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function ketuaPenguji(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_penguji_id');
    }

    public function anggotaPenguji(): BelongsTo
    {
        return $this->belongsTo(User::class, 'anggota_penguji_id');
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(PenilaianSidang::class, 'sidang_id');
    }

    public function timDosenIds(): array
    {
        $ids = [
            $this->tugasAkhir?->pembimbing1_id,
            $this->tugasAkhir?->pembimbing2_id,
            $this->ketua_penguji_id,
            $this->anggota_penguji_id,
        ];

        return array_values(array_unique(array_filter($ids)));
    }

    public function peranDosen(int $dosenId): ?string
    {
        if ($this->tugasAkhir?->pembimbing1_id === $dosenId) {
            return 'pembimbing_1';
        }
        if ($this->tugasAkhir?->pembimbing2_id === $dosenId) {
            return 'pembimbing_2';
        }
        if ($this->ketua_penguji_id === $dosenId) {
            return 'penguji_1';
        }
        if ($this->anggota_penguji_id === $dosenId) {
            return 'penguji_2';
        }

        return null;
    }

    public static function konversiNilaiHuruf(float $nilai): string
    {
        return match (true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'A-',
            $nilai >= 75 => 'B+',
            $nilai >= 70 => 'B',
            $nilai >= 65 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 55 => 'C',
            $nilai >= 45 => 'D',
            default => 'E',
        };
    }

    public function statusBadge(): array
    {
        return match ($this->status) {
            'terjadwal' => ['label' => 'Terjadwal', 'class' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20'],
            'lulus' => ['label' => 'Lulus', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
            'lulus_revisi' => ['label' => 'Lulus dengan Revisi', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'tidak_lulus' => ['label' => 'Tidak Lulus / Mengulang', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
            'ditolak' => ['label' => 'Pendaftaran Ditolak', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
            'selesai' => ['label' => 'Sidang Selesai', 'class' => 'bg-teal-50 text-teal-700 ring-teal-600/20'],
            default => ['label' => 'Menunggu Penjadwalan', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        };
    }
}
