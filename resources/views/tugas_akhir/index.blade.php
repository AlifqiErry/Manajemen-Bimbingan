@extends('layouts.app')

@section('title', 'Tugas Akhir & Pengajuan Judul — SIMTA')
@section('header', 'Tugas Akhir & Pengajuan Judul')

@section('content')
<div x-data="{ openAjukan: false }">
    <!-- Filter & Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('tugas-akhir.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, bidang, atau nama mahasiswa..."
                   class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden">
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected($status === 'menunggu')>Menunggu Verifikasi</option>
                <option value="revisi" @selected($status === 'revisi')>Perlu Revisi</option>
                <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">
                Filter
            </button>
        </form>

        @if(auth()->user()->isMahasiswa() && !$taAktifMahasiswa)
            <button @click="openAjukan = true" type="button"
                    class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shrink-0">
                + Ajukan Judul TA
            </button>
        @endif
    </div>

    <!-- Modal Ajukan Judul (Mahasiswa) -->
    @if(auth()->user()->isMahasiswa() && !$taAktifMahasiswa)
        <div x-show="openAjukan" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="openAjukan = false" class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-slate-900">Pengajuan Judul Tugas Akhir</h3>
                    <button @click="openAjukan = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                </div>
                <form method="POST" action="{{ route('tugas-akhir.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Tugas Akhir</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                               placeholder="Contoh: Implementasi Machine Learning untuk Deteksi Dini...">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Bidang Minat</label>
                            <select name="bidang_minat" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                                <option value="Kecerdasan Buatan & Data Science">Kecerdasan Buatan &amp; Data Science</option>
                                <option value="Jaringan & Keamanan Siber">Jaringan &amp; Keamanan Siber</option>
                                <option value="Sistem Informasi & Enterprise">Sistem Informasi &amp; Enterprise</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Usulan Dosen Pembimbing 1</label>
                            <select name="pembimbing1_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                                <option value="">-- Biarkan Koordinator Memilih --</option>
                                @foreach($dosens as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->prodi }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Abstrak / Ringkasan Masalah</label>
                        <textarea name="abstrak" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                                  placeholder="Jelaskan latar belakang, tujuan, dan metode yang diusulkan (min. 30 karakter)...">{{ old('abstrak') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Berkas Proposal Awal (PDF/DOCX, maks. 10MB)</label>
                        <input type="file" name="berkas_proposal" accept=".pdf,.doc,.docx"
                               class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="openAjukan = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden mt-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 font-semibold">
                <tr>
                    <th class="px-5 py-3.5 text-left">Mahasiswa</th>
                    <th class="px-5 py-3.5 text-left">Judul &amp; Bidang</th>
                    <th class="px-5 py-3.5 text-left">Pembimbing</th>
                    <th class="px-5 py-3.5 text-left">Progres Bimbingan</th>
                    <th class="px-5 py-3.5 text-left">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($tugasAkhirs as $ta)
                    @php($badge = $ta->statusBadge())
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-bold text-slate-900">{{ $ta->mahasiswa?->name }}</div>
                            <div class="text-xs text-slate-500">{{ $ta->mahasiswa?->nim_nidn }} · {{ $ta->mahasiswa?->prodi }}</div>
                        </td>
                        <td class="px-5 py-4 max-w-md">
                            <div class="font-semibold text-slate-900 line-clamp-2">{{ $ta->judul }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $ta->bidang_minat }}</div>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-600 space-y-0.5">
                            <div><span class="font-semibold">P1:</span> {{ $ta->pembimbing1?->name ?? '-' }}</div>
                            <div><span class="font-semibold">P2:</span> {{ $ta->pembimbing2?->name ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="text-xs font-bold text-slate-700">{{ $ta->bimbingan_selesai_count }} / {{ $ta->minimal_bimbingan }} ACC</div>
                            @if($ta->acc_sidang_p1)
                                <span class="text-[11px] text-emerald-600 font-semibold">✓ ACC P1</span>
                            @endif
                            @if($ta->pembimbing2_id && $ta->acc_sidang_p2)
                                <span class="text-[11px] text-emerald-600 font-semibold ml-1">✓ ACC P2</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-right space-x-1.5">
                            <a href="{{ route('tugas-akhir.show', $ta) }}"
                               class="inline-flex px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                                Detail
                            </a>
                            @if($ta->status === 'disetujui')
                                <a href="{{ route('bimbingan.kartu', $ta) }}"
                                   class="inline-flex px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50">
                                    Kartu
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data tugas akhir yang sesuai filter.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($tugasAkhirs->hasPages())
            <div class="px-5 py-3 border-t border-slate-200">{{ $tugasAkhirs->links() }}</div>
        @endif
    </div>
</div>
@endsection
