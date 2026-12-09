@extends('layouts.app')

@section('title', 'Dashboard Admin — SIMTA')
@section('header', 'Dashboard Koordinator / Admin TA')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengajuan Judul Baru</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['ta_menunggu'] }}</span>
            <span class="text-xs font-semibold text-emerald-600">{{ $stats['ta_disetujui'] }} disetujui</span>
        </div>
        <a href="{{ route('tugas-akhir.index', ['status' => 'menunggu']) }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Verifikasi judul &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Antrean Sidang</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['sidang_diajukan'] }}</span>
            <span class="text-xs font-semibold text-indigo-600">{{ $stats['sidang_terjadwal'] }} terjadwal</span>
        </div>
        <a href="{{ route('sidang.index', ['status' => 'diajukan']) }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Jadwalkan sidang &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bimbingan Bulan Ini</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['bimbingan_bulan_ini'] }}</span>
            <span class="text-xs text-slate-500">Sesi tercatat</span>
        </div>
        <a href="{{ route('bimbingan.index') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Pantau logbook &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sivitas &amp; Ruangan</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['total_mahasiswa'] }}</span>
            <span class="text-xs text-slate-500">{{ $stats['total_dosen'] }} dosen · {{ $stats['ruangan_aktif'] }} ruang</span>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Kelola data &rarr;</a>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Pengajuan Judul Menunggu -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Judul TA Menunggu Verifikasi</h2>
            <a href="{{ route('tugas-akhir.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($taMenunggu as $ta)
                <div class="p-4 hover:bg-slate-50/70 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 line-clamp-1">{{ $ta->judul }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $ta->mahasiswa?->name }} ({{ $ta->mahasiswa?->nim_nidn }}) · {{ $ta->bidang_minat }}</p>
                    </div>
                    <a href="{{ route('tugas-akhir.show', $ta) }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                        Tinjau
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Semua pengajuan judul sudah diproses.</div>
            @endforelse
        </div>
    </div>

    <!-- Pendaftaran Sidang Menunggu -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Pendaftaran Sidang Menunggu Jadwal</h2>
            <a href="{{ route('sidang.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola sidang</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($sidangMenunggu as $s)
                <div class="p-4 hover:bg-slate-50/70 flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900">{{ $s->mahasiswa?->name }} <span class="text-xs font-normal text-slate-500">({{ $s->mahasiswa?->nim_nidn }})</span></p>
                        <p class="text-xs text-slate-600 mt-0.5 line-clamp-1">{{ $s->tugasAkhir?->judul }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Pembimbing 1: {{ $s->tugasAkhir?->pembimbing1?->name ?? '-' }}</p>
                    </div>
                    <a href="{{ route('sidang.index', ['status' => 'diajukan']) }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 text-xs font-semibold hover:bg-amber-100">
                        Jadwalkan
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada pendaftar sidang baru.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Jadwal Sidang Mendatang -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Jadwal Sidang Akhir Mendatang</h2>
        <a href="{{ route('sidang.index', ['status' => 'terjadwal']) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat kalender tabel &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 font-semibold">
            <tr>
                <th class="px-5 py-3 text-left">Waktu</th>
                <th class="px-5 py-3 text-left">Mahasiswa</th>
                <th class="px-5 py-3 text-left">Ruangan</th>
                <th class="px-5 py-3 text-left">Ketua &amp; Anggota Penguji</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($sidangMendatang as $s)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <div class="font-semibold text-slate-900">{{ $s->tanggal_sidang?->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-slate-500">{{ $s->jam_mulai }} – {{ $s->jam_selesai }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $s->mahasiswa?->name }}</div>
                        <div class="text-xs text-slate-500 line-clamp-1 max-w-xs">{{ $s->tugasAkhir?->judul }}</div>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">
                            {{ $s->ruangan?->nama ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">
                        <div>Penguji 1: <span class="font-semibold text-slate-800">{{ $s->ketuaPenguji?->name ?? '-' }}</span></div>
                        <div>Penguji 2: <span class="font-semibold text-slate-800">{{ $s->anggotaPenguji?->name ?? '-' }}</span></div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada jadwal sidang mendatang.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
