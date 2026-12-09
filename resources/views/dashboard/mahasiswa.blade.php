@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa — SIMTA')
@section('header', 'Dashboard Tugas Akhir Mahasiswa')

@section('content')
@if(!$tugasAkhir)
    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center space-y-4 shadow-xs">
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Anda Belum Mengajukan Judul Tugas Akhir</h2>
        <p class="text-sm text-slate-500 max-w-md mx-auto">
            Mulai perjalanan tugas akhir Anda dengan mengajukan topik, abstrak, dan proposal awal untuk diverifikasi oleh Koordinator TA.
        </p>
        <a href="{{ route('tugas-akhir.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm">
            Ajukan Judul Sekarang
        </a>
    </div>
@else
    @php($taBadge = $tugasAkhir->statusBadge())
    <!-- Header card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $taBadge['class'] }}">{{ $taBadge['label'] }}</span>
                    <span class="text-xs font-medium text-slate-500">{{ $tugasAkhir->bidang_minat }}</span>
                </div>
                <h2 class="text-xl font-extrabold text-slate-900 leading-snug">{{ $tugasAkhir->judul }}</h2>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="{{ route('tugas-akhir.show', $tugasAkhir) }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Detail TA
                </a>
                @if($tugasAkhir->status === 'disetujui')
                    <a href="{{ route('bimbingan.kartu', $tugasAkhir) }}" class="px-3.5 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                        Kartu Bimbingan
                    </a>
                @endif
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase">Pembimbing 1</p>
                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $tugasAkhir->pembimbing1?->name ?? 'Belum ditetapkan' }}</p>
                @if($tugasAkhir->pembimbing1)
                    <span class="text-xs {{ $tugasAkhir->acc_sidang_p1 ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                        {{ $tugasAkhir->acc_sidang_p1 ? '✓ ACC Sidang' : 'Belum ACC Sidang' }}
                    </span>
                @endif
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase">Pembimbing 2</p>
                <p class="text-sm font-bold text-slate-900 mt-0.5">{{ $tugasAkhir->pembimbing2?->name ?? 'Tidak ada / Opsional' }}</p>
                @if($tugasAkhir->pembimbing2)
                    <span class="text-xs {{ $tugasAkhir->acc_sidang_p2 ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">
                        {{ $tugasAkhir->acc_sidang_p2 ? '✓ ACC Sidang' : 'Belum ACC Sidang' }}
                    </span>
                @endif
            </div>
            <div>
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-400 uppercase">Progres Bimbingan</p>
                    <span class="text-xs font-bold text-indigo-700">{{ $jumlahSelesai }} / {{ $minimalBimbingan }} ACC</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-slate-100 mt-2 overflow-hidden">
                    <div class="h-full rounded-full {{ $persen >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }}" style="width: {{ $persen }}%"></div>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">{{ $persen }}% menuju syarat minimal sidang</p>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Riwayat Bimbingan Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Bimbingan Terbaru</h3>
                <a href="{{ route('bimbingan.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Ajukan / Lihat Semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($bimbinganTerbaru as $b)
                    @php($badge = $b->statusBadge())
                    <div class="p-4 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $b->topik }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $b->dosen?->name }} · {{ $b->tanggal_bimbingan?->translatedFormat('d M Y') }} ({{ $b->jam_mulai }})</p>
                        </div>
                        <span class="shrink-0 inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada catatan bimbingan.</div>
                @endforelse
            </div>
        </div>

        <!-- Status Sidang Akhir -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Status Sidang Akhir</h3>
                <a href="{{ route('sidang.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Buka Halaman Sidang</a>
            </div>

            @if($sidang)
                @php($sBadge = $sidang->statusBadge())
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500">Status Saat Ini</span>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $sBadge['class'] }}">{{ $sBadge['label'] }}</span>
                    </div>
                    @if($sidang->tanggal_sidang)
                        <div class="text-sm space-y-1 pt-2 border-t border-slate-200">
                            <p><span class="text-slate-500">Tanggal:</span> <span class="font-semibold">{{ $sidang->tanggal_sidang->translatedFormat('l, d F Y') }}</span></p>
                            <p><span class="text-slate-500">Waktu:</span> <span class="font-semibold">{{ $sidang->jam_mulai }} – {{ $sidang->jam_selesai }} WIB</span></p>
                            <p><span class="text-slate-500">Ruangan:</span> <span class="font-semibold">{{ $sidang->ruangan?->nama ?? '-' }}</span></p>
                            <p><span class="text-slate-500">Penguji:</span> <span class="font-semibold">{{ $sidang->ketuaPenguji?->name ?? '-' }}</span> {{ $sidang->anggotaPenguji ? '& ' . $sidang->anggotaPenguji->name : '' }}</p>
                        </div>
                    @endif
                    @if($sidang->nilai_akhir)
                        <div class="pt-2 border-t border-slate-200 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500">Nilai Akhir</span>
                            <span class="text-lg font-extrabold text-indigo-700">{{ $sidang->nilai_akhir }} ({{ $sidang->nilai_huruf }})</span>
                        </div>
                    @endif
                </div>
            @else
                <div class="space-y-2 text-sm">
                    <p class="text-slate-600">Syarat pendaftaran sidang akhir:</p>
                    <ul class="space-y-1.5 text-xs">
                        <li class="flex items-center gap-2 {{ $tugasAkhir->status === 'disetujui' ? 'text-emerald-700' : 'text-slate-500' }}">
                            <span>{{ $tugasAkhir->status === 'disetujui' ? '✓' : '○' }}</span> Judul tugas akhir disetujui
                        </li>
                        <li class="flex items-center gap-2 {{ $jumlahSelesai >= $minimalBimbingan ? 'text-emerald-700' : 'text-slate-500' }}">
                            <span>{{ $jumlahSelesai >= $minimalBimbingan ? '✓' : '○' }}</span> Minimal {{ $minimalBimbingan }} kali bimbingan ACC (saat ini: {{ $jumlahSelesai }})
                        </li>
                        <li class="flex items-center gap-2 {{ $tugasAkhir->sudahAccSemuaPembimbing() ? 'text-emerald-700' : 'text-slate-500' }}">
                            <span>{{ $tugasAkhir->sudahAccSemuaPembimbing() ? '✓' : '○' }}</span> ACC layak sidang dari seluruh pembimbing
                        </li>
                    </ul>
                    @if($tugasAkhir->isLayakSidang())
                        <a href="{{ route('sidang.index') }}" class="inline-flex mt-3 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                            Daftar Sidang Sekarang
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endif
@endsection
