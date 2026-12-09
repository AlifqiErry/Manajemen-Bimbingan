@extends('layouts.app')

@section('title', 'Laporan & Rekapitulasi — SIMTA')
@section('header', 'Laporan & Rekapitulasi Tugas Akhir')

@section('content')
<!-- Filter & Export Bar -->
<div class="no-print bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
        <select name="prodi" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Program Studi</option>
            @foreach($prodiList as $p)
                <option value="{{ $p }}" @selected($prodi === $p)>{{ $p }}</option>
            @endforeach
        </select>

        <select name="status_ta" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status TA</option>
            <option value="menunggu" @selected($statusTa === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected($statusTa === 'disetujui')>Disetujui</option>
            <option value="revisi" @selected($statusTa === 'revisi')>Revisi</option>
            <option value="ditolak" @selected($statusTa === 'ditolak')>Ditolak</option>
        </select>

        <select name="status_sidang" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status Sidang</option>
            <option value="diajukan" @selected($statusSidang === 'diajukan')>Menunggu Jadwal</option>
            <option value="terjadwal" @selected($statusSidang === 'terjadwal')>Terjadwal</option>
            <option value="lulus" @selected($statusSidang === 'lulus')>Lulus</option>
            <option value="lulus_revisi" @selected($statusSidang === 'lulus_revisi')>Lulus dengan Revisi</option>
            <option value="tidak_lulus" @selected($statusSidang === 'tidak_lulus')>Tidak Lulus</option>
        </select>

        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">Terapkan Filter</button>
    </form>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        <button type="button" onclick="window.print()"
                class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
            Cetak Laporan
        </button>
        <a href="{{ route('laporan.pdf', request()->query()) }}"
           class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm">
            Ekspor PDF
        </a>
    </div>
</div>

<!-- Ringkasan -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Tugas Akhir</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $ringkasan['total_ta'] }}</p>
        <p class="text-xs text-emerald-600 font-semibold mt-1">{{ $ringkasan['ta_disetujui'] }} disetujui</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bimbingan Terverifikasi</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $ringkasan['total_bimbingan_acc'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Total pertemuan ACC</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Data Sidang Akhir</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $ringkasan['total_sidang'] }}</p>
        <p class="text-xs text-emerald-600 font-semibold mt-1">{{ $ringkasan['sidang_lulus'] }} lulus</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-rata Nilai Sidang</p>
        <p class="text-3xl font-extrabold text-indigo-700 mt-2">
            {{ $ringkasan['rata_nilai'] ? number_format((float)$ringkasan['rata_nilai'], 2) : '-' }}
        </p>
        <p class="text-xs text-slate-500 mt-1">Dari sidang ternilai</p>
    </div>
</div>

<!-- Rekap Tugas Akhir & Bimbingan -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-900">1. Rekapitulasi Tugas Akhir &amp; Progres Bimbingan</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50 text-slate-600 font-bold">
            <tr>
                <th class="px-4 py-3 text-left">NIM</th>
                <th class="px-4 py-3 text-left">Mahasiswa</th>
                <th class="px-4 py-3 text-left">Prodi</th>
                <th class="px-4 py-3 text-left">Judul Tugas Akhir</th>
                <th class="px-4 py-3 text-left">Pembimbing</th>
                <th class="px-4 py-3 text-center">Bimbingan ACC</th>
                <th class="px-4 py-3 text-left">Status</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($tugasAkhirs as $ta)
                @php($badge = $ta->statusBadge())
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap font-mono">{{ $ta->mahasiswa?->nim_nidn }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $ta->mahasiswa?->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $ta->mahasiswa?->prodi }}</td>
                    <td class="px-4 py-3 max-w-sm">{{ $ta->judul }}</td>
                    <td class="px-4 py-3">
                        <div>P1: {{ $ta->pembimbing1?->name ?? '-' }}</div>
                        @if($ta->pembimbing2)
                            <div class="text-slate-500">P2: {{ $ta->pembimbing2->name }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center font-bold">{{ $ta->bimbingan_acc_count }} / {{ $ta->minimal_bimbingan }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex px-2 py-0.5 rounded-full font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Tidak ada data tugas akhir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Rekap Jadwal & Hasil Sidang -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-900">2. Rekapitulasi Jadwal &amp; Nilai Sidang Akhir</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50 text-slate-600 font-bold">
            <tr>
                <th class="px-4 py-3 text-left">Tanggal &amp; Jam</th>
                <th class="px-4 py-3 text-left">Mahasiswa</th>
                <th class="px-4 py-3 text-left">Ruangan</th>
                <th class="px-4 py-3 text-left">Penguji</th>
                <th class="px-4 py-3 text-center">Nilai</th>
                <th class="px-4 py-3 text-left">Status</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($sidangs as $s)
                @php($badge = $s->statusBadge())
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap">
                        {{ $s->tanggal_sidang?->translatedFormat('d M Y') ?? 'Belum dijadwalkan' }}
                        @if($s->jam_mulai)
                            <div class="text-slate-500">{{ $s->jam_mulai }}–{{ $s->jam_selesai }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $s->mahasiswa?->name }}</div>
                        <div class="text-slate-500">{{ $s->mahasiswa?->nim_nidn }}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $s->ruangan?->nama ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div>Ketua: {{ $s->ketuaPenguji?->name ?? '-' }}</div>
                        @if($s->anggotaPenguji)
                            <div class="text-slate-500">Anggota: {{ $s->anggotaPenguji->name }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center font-extrabold text-indigo-700">
                        {{ $s->nilai_akhir ? $s->nilai_akhir . ' (' . $s->nilai_huruf . ')' : '-' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex px-2 py-0.5 rounded-full font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Tidak ada data sidang akhir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($dosens->isNotEmpty())
    <!-- Rekap Beban Dosen (Khusus Admin) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-slate-900">3. Rekapitulasi Beban Bimbingan &amp; Penguji Dosen</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-slate-600 font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">NIDN</th>
                    <th class="px-4 py-3 text-left">Nama Dosen</th>
                    <th class="px-4 py-3 text-left">Prodi</th>
                    <th class="px-4 py-3 text-center">Mhs Bimbingan Aktif</th>
                    <th class="px-4 py-3 text-center">Kuota</th>
                    <th class="px-4 py-3 text-center">Sesi Bimbingan ACC</th>
                    <th class="px-4 py-3 text-center">Total Menguji Sidang</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @foreach($dosens as $d)
                    <tr>
                        <td class="px-4 py-3 font-mono">{{ $d->nim_nidn ?? '-' }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $d->name }}</td>
                        <td class="px-4 py-3">{{ $d->prodi ?? '-' }}</td>
                        <td class="px-4 py-3 text-center font-bold">{{ $d->total_bimbingan_mhs }}</td>
                        <td class="px-4 py-3 text-center">{{ $d->kuota_bimbingan }}</td>
                        <td class="px-4 py-3 text-center font-bold text-emerald-700">{{ $d->total_sesi_acc }}</td>
                        <td class="px-4 py-3 text-center font-bold text-indigo-700">{{ $d->total_menguji }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
