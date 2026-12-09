<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bimbingan extends Model
{
    protected $fillable = [
        'tugas_akhir_id',
        'mahasiswa_id',
        'dosen_id',
        'pertemuan_ke',
        'tanggal_bimbingan',
        'jam_mulai',
        'jam_selesai',
        'metode',
        'lokasi_atau_link',
        'topik',
        'deskripsi_mahasiswa',
        'berkas_mahasiswa',
        'status',
        'catatan_dosen',
        'berkas_dosen',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bimbingan' => 'date',
            'verified_at' => 'datetime',
            'pertemuan_ke' => 'integer',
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

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function statusBadge(): array
    {
        return match ($this->status) {
            'selesai' => ['label' => 'Selesai (ACC)', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
            'disetujui' => ['label' => 'Jadwal Disetujui', 'class' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20'],
            'revisi' => ['label' => 'Ada Revisi', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
            'ditolak' => ['label' => 'Ditolak / Reschedule', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
            default => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        };
    }
}
