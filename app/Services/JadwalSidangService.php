<?php

namespace App\Services;

use App\Models\KetersediaanDosen;
use App\Models\Sidang;
use App\Models\TugasAkhir;
use App\Models\User;
use Carbon\Carbon;

class JadwalSidangService
{
    /**
     * Memeriksa potensi bentrok jadwal ruangan, mahasiswa, dan seluruh tim dosen (pembimbing & penguji).
     *
     * @return list<string>
     */
    public function cekBentrok(array $data, ?int $ignoreSidangId = null): array
    {
        $errors = [];

        $tanggal = $data['tanggal_sidang'] ?? null;
        $jamMulai = $data['jam_mulai'] ?? null;
        $jamSelesai = $data['jam_selesai'] ?? null;
        $ruanganId = isset($data['ruangan_id']) && $data['ruangan_id'] !== '' ? (int) $data['ruangan_id'] : null;
        $ketuaId = isset($data['ketua_penguji_id']) && $data['ketua_penguji_id'] !== '' ? (int) $data['ketua_penguji_id'] : null;
        $anggotaId = isset($data['anggota_penguji_id']) && $data['anggota_penguji_id'] !== ''
            ? (int) $data['anggota_penguji_id']
            : null;

        if ($jamMulai && $jamSelesai && $jamSelesai <= $jamMulai) {
            $errors[] = 'Jam selesai sidang harus lebih akhir daripada jam mulai.';
        }

        if ($ketuaId && $anggotaId && $ketuaId === $anggotaId) {
            $errors[] = 'Ketua Penguji dan Anggota Penguji tidak boleh dosen yang sama.';
        }

        $tugasAkhir = isset($data['tugas_akhir_id'])
            ? TugasAkhir::with(['pembimbing1', 'pembimbing2', 'mahasiswa'])->find($data['tugas_akhir_id'])
            : null;

        if ($tugasAkhir) {
            $pembimbingIds = array_filter([
                $tugasAkhir->pembimbing1_id,
                $tugasAkhir->pembimbing2_id,
            ]);

            if ($ketuaId && in_array($ketuaId, $pembimbingIds, true)) {
                $errors[] = 'Ketua Penguji tidak boleh merangkap sebagai Dosen Pembimbing mahasiswa yang sama.';
            }

            if ($anggotaId && in_array($anggotaId, $pembimbingIds, true)) {
                $errors[] = 'Anggota Penguji tidak boleh merangkap sebagai Dosen Pembimbing mahasiswa yang sama.';
            }
        }

        if (! $tanggal || ! $jamMulai || ! $jamSelesai || $jamSelesai <= $jamMulai) {
            return $errors;
        }

        $sidangsLain = Sidang::with(['tugasAkhir', 'mahasiswa', 'ruangan'])
            ->whereDate('tanggal_sidang', $tanggal)
            ->where('status', 'terjadwal')
            ->when($ignoreSidangId, fn ($q) => $q->where('id', '!=', $ignoreSidangId))
            ->get();

        $dosenTargetIds = array_values(array_unique(array_filter([
            $tugasAkhir?->pembimbing1_id,
            $tugasAkhir?->pembimbing2_id,
            $ketuaId,
            $anggotaId,
        ])));

        $dosenMap = User::whereIn('id', $dosenTargetIds)->pluck('name', 'id');

        foreach ($sidangsLain as $other) {
            if (! $other->jam_mulai || ! $other->jam_selesai) {
                continue;
            }

            $overlap = $other->jam_mulai < $jamSelesai && $other->jam_selesai > $jamMulai;
            if (! $overlap) {
                continue;
            }

            $slotInfo = "{$other->jam_mulai}-{$other->jam_selesai} (Sidang {$other->mahasiswa?->name})";

            if ($ruanganId && $other->ruangan_id === $ruanganId) {
                $namaRuang = $other->ruangan?->nama ?? 'Ruangan terpilih';
                $errors[] = "Bentrok ruangan: {$namaRuang} sudah digunakan pada {$slotInfo}.";
            }

            if ($tugasAkhir && $other->mahasiswa_id === $tugasAkhir->mahasiswa_id) {
                $errors[] = "Bentrok mahasiswa: {$tugasAkhir->mahasiswa?->name} sudah terjadwal sidang lain pada {$slotInfo}.";
            }

            $otherDosenIds = $other->timDosenIds();
            foreach ($dosenTargetIds as $dosenId) {
                if (in_array($dosenId, $otherDosenIds, true)) {
                    $namaDosen = $dosenMap[$dosenId] ?? "Dosen #{$dosenId}";
                    $errors[] = "Bentrok dosen: {$namaDosen} sudah bertugas pada {$slotInfo}.";
                }
            }
        }

        return array_values(array_unique($errors));
    }

    /**
     * Peringatan lunak berdasarkan slot ketersediaan dosen yang diinput pada Halaman Ketersediaan Dosen.
     *
     * @return list<string>
     */
    public function cekKetersediaanDosen(array $data): array
    {
        $warnings = [];

        $tanggal = $data['tanggal_sidang'] ?? null;
        $jamMulai = $data['jam_mulai'] ?? null;
        $jamSelesai = $data['jam_selesai'] ?? null;
        if (! $tanggal || ! $jamMulai || ! $jamSelesai || $jamSelesai <= $jamMulai) {
            return $warnings;
        }

        $tugasAkhir = isset($data['tugas_akhir_id'])
            ? TugasAkhir::find($data['tugas_akhir_id'])
            : null;

        $ketuaId = isset($data['ketua_penguji_id']) && $data['ketua_penguji_id'] !== '' ? (int) $data['ketua_penguji_id'] : null;
        $anggotaId = isset($data['anggota_penguji_id']) && $data['anggota_penguji_id'] !== '' ? (int) $data['anggota_penguji_id'] : null;

        $dosenTargetIds = array_values(array_unique(array_filter([
            $tugasAkhir?->pembimbing1_id,
            $tugasAkhir?->pembimbing2_id,
            $ketuaId,
            $anggotaId,
        ])));

        if (empty($dosenTargetIds)) {
            return $warnings;
        }

        $carbonDate = Carbon::parse($tanggal);
        $hariKe = $carbonDate->dayOfWeekIso; // 1 = Senin .. 7 = Minggu
        $dosenMap = User::whereIn('id', $dosenTargetIds)->pluck('name', 'id');

        $slotsByDosen = KetersediaanDosen::whereIn('dosen_id', $dosenTargetIds)
            ->whereIn('untuk_kegiatan', ['semua', 'sidang'])
            ->get()
            ->groupBy('dosen_id');

        foreach ($dosenTargetIds as $dosenId) {
            $slots = $slotsByDosen->get($dosenId);
            if (! $slots || $slots->isEmpty()) {
                continue;
            }

            $namaDosen = $dosenMap[$dosenId] ?? "Dosen #{$dosenId}";

            // Cek apakah ada blok "tidak_tersedia" yang bersinggungan pada tanggal/hari tersebut
            $blocked = $slots->where('status', 'tidak_tersedia')->first(function ($slot) use ($tanggal, $hariKe, $jamMulai, $jamSelesai) {
                $matchDay = ($slot->tipe_jadwal === 'tanggal' && $slot->tanggal?->toDateString() === $tanggal)
                    || ($slot->tipe_jadwal === 'rutin' && $slot->hari_ke === $hariKe);

                return $matchDay && $slot->jam_mulai < $jamSelesai && $slot->jam_selesai > $jamMulai;
            });

            if ($blocked) {
                $warnings[] = "{$namaDosen} menandai TIDAK TERSEDIA pada waktu tersebut ({$blocked->jam_mulai}-{$blocked->jam_selesai}).";
                continue;
            }

            $availableSlots = $slots->where('status', 'tersedia');
            if ($availableSlots->isNotEmpty()) {
                $covers = $availableSlots->contains(function ($slot) use ($tanggal, $hariKe, $jamMulai, $jamSelesai) {
                    $matchDay = ($slot->tipe_jadwal === 'tanggal' && $slot->tanggal?->toDateString() === $tanggal)
                        || ($slot->tipe_jadwal === 'rutin' && $slot->hari_ke === $hariKe);

                    return $matchDay && $slot->jam_mulai <= $jamMulai && $slot->jam_selesai >= $jamSelesai;
                });

                if (! $covers) {
                    $warnings[] = "Slot {$jamMulai}-{$jamSelesai} berada di luar jam ketersediaan yang diisi {$namaDosen}.";
                }
            }
        }

        return $warnings;
    }

    public function rekapNilai(Sidang $sidang): void
    {
        $penilaians = $sidang->penilaians()->get();
        if ($penilaians->isEmpty()) {
            return;
        }

        $rataRata = round((float) $penilaians->avg('nilai_total'), 2);
        $sidang->update([
            'nilai_akhir' => $rataRata,
            'nilai_huruf' => Sidang::konversiNilaiHuruf($rataRata),
        ]);
    }
}
