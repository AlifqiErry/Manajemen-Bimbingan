@extends('layouts.app')

@section('title', 'Penilaian Sidang Akhir — SIMTA')
@section('header', 'Penilaian Sidang Akhir (Dosen)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200">
        <h2 class="text-base font-bold text-slate-900">Daftar Sidang untuk Dinilai</h2>
        <p class="text-xs text-slate-500 mt-0.5">Pilih mahasiswa untuk mengisi formulir nilai bobot dan catatan revisi sidang.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 font-semibold">
            <tr>
                <th class="px-5 py-3.5 text-left">Tanggal &amp; Ruang</th>
                <th class="px-5 py-3.5 text-left">Mahasiswa &amp; Judul</th>
                <th class="px-5 py-3.5 text-left">Peran Anda</th>
                <th class="px-5 py-3.5 text-left">Nilai Anda</th>
                <th class="px-5 py-3.5 text-left">Status Sidang</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($sidangs as $s)
                @php
                    $badge = $s->statusBadge();
                    $peran = $s->peranDosen(auth()->id());
                    $nilaiSaya = $s->penilaians->firstWhere('dosen_id', auth()->id());
                @endphp
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="font-semibold text-slate-900">{{ $s->tanggal_sidang?->translatedFormat('d M Y') ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $s->jam_mulai }} – {{ $s->jam_selesai }} · {{ $s->ruangan?->kode }}</div>
                    </td>
                    <td class="px-5 py-4 max-w-md">
                        <div class="font-bold text-slate-900">{{ $s->mahasiswa?->name }} <span class="text-xs font-normal text-slate-500">({{ $s->mahasiswa?->nim_nidn }})</span></div>
                        <div class="text-xs text-slate-600 line-clamp-1">{{ $s->tugasAkhir?->judul }}</div>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-xs font-semibold text-indigo-700">
                        {{ match($peran) {
                            'pembimbing_1' => 'Pembimbing 1',
                            'pembimbing_2' => 'Pembimbing 2',
                            'penguji_1' => 'Ketua Penguji',
                            'penguji_2' => 'Anggota Penguji',
                            default => '-'
                        } }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        @if($nilaiSaya)
                            <span class="font-extrabold text-emerald-700">{{ $nilaiSaya->nilai_total }}</span>
                        @else
                            <span class="text-xs text-amber-600 font-semibold">Belum Dinilai</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-right">
                        <a href="{{ route('sidang.penilaian.show', $s) }}"
                           class="inline-flex px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                            {{ $nilaiSaya ? 'Edit Nilai' : 'Beri Nilai' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada jadwal sidang yang terkait dengan Anda.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
