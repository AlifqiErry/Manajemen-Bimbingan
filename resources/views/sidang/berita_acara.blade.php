@extends('layouts.app')

@section('title', 'Berita Acara Sidang Akhir — SIMTA')
@section('header', 'Berita Acara & Undangan Sidang Akhir')

@section('content')
<div class="no-print flex items-center justify-between">
    <a href="{{ route('sidang.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali ke Sidang</a>
    <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
        Cetak Berita Acara
    </button>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xs space-y-6">
    <div class="text-center border-b-2 border-slate-800 pb-4">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Sistem Manajemen Bimbingan &amp; Sidang Tugas Akhir (SIMTA)</p>
        <h2 class="text-xl font-extrabold text-slate-900 mt-1">BERITA ACARA PELAKSANAAN SIDANG TUGAS AKHIR</h2>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 text-sm">
        <div class="space-y-1">
            <p><span class="text-slate-500 inline-block w-32">Nama Mahasiswa</span>: <span class="font-bold">{{ $sidang->mahasiswa?->name }}</span></p>
            <p><span class="text-slate-500 inline-block w-32">NIM</span>: {{ $sidang->mahasiswa?->nim_nidn }}</p>
            <p><span class="text-slate-500 inline-block w-32">Program Studi</span>: {{ $sidang->mahasiswa?->prodi }}</p>
        </div>
        <div class="space-y-1">
            <p><span class="text-slate-500 inline-block w-32">Tanggal Sidang</span>: <span class="font-bold">{{ $sidang->tanggal_sidang?->translatedFormat('l, d F Y') }}</span></p>
            <p><span class="text-slate-500 inline-block w-32">Waktu</span>: {{ $sidang->jam_mulai }} – {{ $sidang->jam_selesai }} WIB</p>
            <p><span class="text-slate-500 inline-block w-32">Ruangan</span>: {{ $sidang->ruangan?->nama ?? '-' }} ({{ $sidang->ruangan?->gedung ?? '-' }})</p>
        </div>
    </div>

    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm">
        <span class="text-xs font-bold uppercase text-slate-400 block">Judul Tugas Akhir</span>
        <p class="font-bold text-slate-900 mt-1">{{ $sidang->tugasAkhir?->judul }}</p>
    </div>

    <!-- Rekap Nilai -->
    <div class="space-y-2">
        <h3 class="text-sm font-bold text-slate-900">Rekapitulasi Penilaian Majelis Sidang</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-slate-300 text-xs">
                <thead class="bg-slate-100 text-slate-700 font-bold">
                <tr>
                    <th class="border border-slate-300 px-3 py-2 text-left">Dosen</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Peran</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Presentasi</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Penguasaan</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Metodologi</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Penulisan</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Total</th>
                </tr>
                </thead>
                <tbody>
                @forelse($sidang->penilaians as $p)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2 font-semibold">{{ $p->dosen?->name }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $p->labelPeran() }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center">{{ $p->nilai_presentasi }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center">{{ $p->nilai_penguasaan }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center">{{ $p->nilai_metodologi }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center">{{ $p->nilai_penulisan }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center font-bold">{{ $p->nilai_total }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border border-slate-300 px-3 py-5 text-center text-slate-500">Penilaian belum diinput oleh majelis sidang.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl border border-slate-300 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm">
        <div>
            <p class="text-xs text-slate-500 uppercase font-bold">Keputusan Sidang Akhir</p>
            <p class="text-lg font-extrabold text-slate-900 mt-0.5">{{ $sidang->statusBadge()['label'] }}</p>
            @if($sidang->catatan_revisi)
                <p class="text-xs text-slate-600 mt-1">Catatan Revisi: {{ $sidang->catatan_revisi }}</p>
            @endif
        </div>
        @if($sidang->nilai_akhir)
            <div class="text-right">
                <p class="text-xs text-slate-500 uppercase font-bold">Nilai Akhir</p>
                <p class="text-2xl font-extrabold text-indigo-700">{{ $sidang->nilai_akhir }} ({{ $sidang->nilai_huruf }})</p>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-3 gap-6 pt-6 text-xs text-center">
        <div>
            <p class="text-slate-500">Pembimbing 1,</p>
            <div class="h-14"></div>
            <p class="font-bold underline">{{ $sidang->tugasAkhir?->pembimbing1?->name ?? '...................' }}</p>
        </div>
        <div>
            <p class="text-slate-500">Ketua Penguji,</p>
            <div class="h-14"></div>
            <p class="font-bold underline">{{ $sidang->ketuaPenguji?->name ?? '...................' }}</p>
        </div>
        <div>
            <p class="text-slate-500">Anggota Penguji,</p>
            <div class="h-14"></div>
            <p class="font-bold underline">{{ $sidang->anggotaPenguji?->name ?? '...................' }}</p>
        </div>
    </div>
</div>
@endsection
