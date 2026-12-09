@extends('layouts.app')

@section('title', 'Kartu Bimbingan Tugas Akhir — SIMTA')
@section('header', 'Kartu Bimbingan Digital')

@section('content')
<div class="no-print flex items-center justify-between">
    <a href="{{ route('bimbingan.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali ke Bimbingan</a>
    <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
        Cetak / Simpan PDF
    </button>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xs space-y-6">
    <div class="text-center border-b-2 border-slate-800 pb-4">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Sistem Manajemen Bimbingan Tugas Akhir (SIMTA)</p>
        <h2 class="text-xl font-extrabold text-slate-900 mt-1">KARTU KENDALI BIMBINGAN TUGAS AKHIR</h2>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 text-sm">
        <div class="space-y-1">
            <p><span class="text-slate-500 inline-block w-32">Nama Mahasiswa</span>: <span class="font-bold">{{ $tugasAkhir->mahasiswa?->name }}</span></p>
            <p><span class="text-slate-500 inline-block w-32">NIM</span>: {{ $tugasAkhir->mahasiswa?->nim_nidn }}</p>
            <p><span class="text-slate-500 inline-block w-32">Program Studi</span>: {{ $tugasAkhir->mahasiswa?->prodi }}</p>
        </div>
        <div class="space-y-1">
            <p><span class="text-slate-500 inline-block w-32">Pembimbing 1</span>: <span class="font-semibold">{{ $tugasAkhir->pembimbing1?->name ?? '-' }}</span></p>
            <p><span class="text-slate-500 inline-block w-32">Pembimbing 2</span>: <span class="font-semibold">{{ $tugasAkhir->pembimbing2?->name ?? '-' }}</span></p>
            <p><span class="text-slate-500 inline-block w-32">Target Minimal</span>: {{ $tugasAkhir->minimal_bimbingan }} Pertemuan ACC</p>
        </div>
    </div>

    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm">
        <span class="text-xs font-bold uppercase text-slate-400 block">Judul Tugas Akhir</span>
        <p class="font-bold text-slate-900 mt-1">{{ $tugasAkhir->judul }}</p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-slate-300 text-xs">
            <thead class="bg-slate-100 text-slate-700 font-bold">
            <tr>
                <th class="border border-slate-300 px-3 py-2 text-center w-12">No</th>
                <th class="border border-slate-300 px-3 py-2 text-left w-28">Tanggal</th>
                <th class="border border-slate-300 px-3 py-2 text-left">Topik / Materi</th>
                <th class="border border-slate-300 px-3 py-2 text-left">Catatan Pembimbing</th>
                <th class="border border-slate-300 px-3 py-2 text-left w-40">Dosen</th>
                <th class="border border-slate-300 px-3 py-2 text-center w-24">Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($tugasAkhir->bimbingans as $index => $item)
                <tr>
                    <td class="border border-slate-300 px-3 py-2 text-center font-semibold">{{ $item->pertemuan_ke ?? ($index + 1) }}</td>
                    <td class="border border-slate-300 px-3 py-2 whitespace-nowrap">{{ $item->tanggal_bimbingan?->format('d/m/Y') }}</td>
                    <td class="border border-slate-300 px-3 py-2 font-medium">{{ $item->topik }}</td>
                    <td class="border border-slate-300 px-3 py-2">{{ $item->catatan_dosen ?? '-' }}</td>
                    <td class="border border-slate-300 px-3 py-2">{{ $item->dosen?->name }}</td>
                    <td class="border border-slate-300 px-3 py-2 text-center font-bold {{ $item->status === 'selesai' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $item->status === 'selesai' ? 'ACC' : 'Revisi' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="border border-slate-300 px-3 py-6 text-center text-slate-500">Belum ada riwayat bimbingan terverifikasi.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="grid grid-cols-2 gap-8 pt-6 text-xs text-center">
        <div>
            <p class="text-slate-500">Dosen Pembimbing 1,</p>
            <div class="h-16"></div>
            <p class="font-bold underline">{{ $tugasAkhir->pembimbing1?->name ?? '...........................' }}</p>
            <p class="text-slate-400">NIDN: {{ $tugasAkhir->pembimbing1?->nim_nidn ?? '-' }}</p>
        </div>
        <div>
            <p class="text-slate-500">Dosen Pembimbing 2,</p>
            <div class="h-16"></div>
            <p class="font-bold underline">{{ $tugasAkhir->pembimbing2?->name ?? '...........................' }}</p>
            <p class="text-slate-400">NIDN: {{ $tugasAkhir->pembimbing2?->nim_nidn ?? '-' }}</p>
        </div>
    </div>
</div>
@endsection
