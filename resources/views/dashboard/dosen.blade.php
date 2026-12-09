@extends('layouts.app')

@section('title', 'Dashboard Dosen — SIMTA')
@section('header', 'Dashboard Dosen Pembimbing & Penguji')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Mahasiswa Bimbingan</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['mahasiswa_bimbingan'] }}</span>
            <span class="text-xs text-slate-500">Kuota {{ $stats['kuota'] }}</span>
        </div>
        <a href="{{ route('tugas-akhir.index') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Lihat mahasiswa &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Permintaan Bimbingan</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['bimbingan_menunggu'] }}</span>
            <span class="text-xs font-semibold text-sky-600">Menunggu respon</span>
        </div>
        <a href="{{ route('bimbingan.index', ['status' => 'menunggu']) }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Konfirmasi jadwal &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bimbingan Terverifikasi</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['bimbingan_selesai'] }}</span>
            <span class="text-xs text-emerald-600 font-semibold">Selesai (ACC)</span>
        </div>
        <a href="{{ route('bimbingan.index') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Buka logbook &rarr;</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Agenda Sidang</p>
        <div class="flex items-baseline justify-between mt-2">
            <span class="text-3xl font-extrabold text-slate-900">{{ $stats['sidang_mendatang'] }}</span>
            <span class="text-xs text-slate-500">Terjadwal</span>
        </div>
        <a href="{{ route('sidang.index') }}" class="inline-block mt-3 text-xs font-semibold text-indigo-600 hover:underline">Kelola &amp; nilai &rarr;</a>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Antrean Bimbingan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Agenda &amp; Permintaan Bimbingan</h2>
            <a href="{{ route('bimbingan.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($bimbinganMenunggu as $b)
                @php($badge = $b->statusBadge())
                <div class="p-4 flex items-start justify-between gap-4 hover:bg-slate-50/70">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-slate-900">{{ $b->mahasiswa?->name }}</span>
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        </div>
                        <p class="text-xs text-slate-700 font-medium mt-1">{{ $b->topik }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ $b->tanggal_bimbingan?->translatedFormat('d M Y') }} · {{ $b->jam_mulai }} ({{ ucfirst($b->metode) }})
                        </p>
                    </div>
                    <a href="{{ route('bimbingan.index') }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                        Proses
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Tidak ada agenda bimbingan aktif saat ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Progres Mahasiswa Bimbingan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Progres Mahasiswa Bimbingan</h2>
            <a href="{{ route('tugas-akhir.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Detail TA</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($mahasiswaBimbingan as $ta)
                @php($done = $ta->jumlahBimbinganSelesai())
                @php($pct = $ta->persenProgresBimbingan())
                <div class="p-4 space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900">{{ $ta->mahasiswa?->name }} <span class="text-xs font-normal text-slate-500">({{ $ta->mahasiswa?->nim_nidn }})</span></p>
                            <p class="text-xs text-slate-600 line-clamp-1">{{ $ta->judul }}</p>
                        </div>
                        <span class="shrink-0 text-xs font-bold {{ $done >= $ta->minimal_bimbingan ? 'text-emerald-600' : 'text-slate-600' }}">
                            {{ $done }}/{{ $ta->minimal_bimbingan }} ACC
                        </span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }}" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada mahasiswa bimbingan aktif.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Jadwal Sidang Dosen -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Jadwal Sidang Akhir Anda (Pembimbing / Penguji)</h2>
        <a href="{{ route('sidang.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Buka menu sidang &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 font-semibold">
            <tr>
                <th class="px-5 py-3 text-left">Tanggal &amp; Jam</th>
                <th class="px-5 py-3 text-left">Mahasiswa</th>
                <th class="px-5 py-3 text-left">Peran Anda</th>
                <th class="px-5 py-3 text-left">Ruangan</th>
                <th class="px-5 py-3 text-left">Status</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($sidangTerkait as $s)
                @php($badge = $s->statusBadge())
                @php($peran = $s->peranDosen($dosen->id))
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <div class="font-semibold text-slate-900">{{ $s->tanggal_sidang?->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-slate-500">{{ $s->jam_mulai }} – {{ $s->jam_selesai }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900">{{ $s->mahasiswa?->name }}</div>
                        <div class="text-xs text-slate-500 line-clamp-1 max-w-xs">{{ $s->tugasAkhir?->judul }}</div>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-xs font-semibold text-indigo-700">
                        {{ match($peran) {
                            'pembimbing_1' => 'Pembimbing 1',
                            'pembimbing_2' => 'Pembimbing 2',
                            'penguji_1' => 'Ketua Penguji',
                            'penguji_2' => 'Anggota Penguji',
                            default => '-'
                        } }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-700">{{ $s->ruangan?->nama ?? '-' }}</td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada jadwal sidang terkait akun Anda.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
