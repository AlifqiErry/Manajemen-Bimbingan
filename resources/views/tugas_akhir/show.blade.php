@extends('layouts.app')

@section('title', 'Detail Tugas Akhir — SIMTA')
@section('header', 'Detail Tugas Akhir')

@section('content')
@php($badge = $tugasAkhir->statusBadge())
<div class="flex items-center justify-between">
    <a href="{{ route('tugas-akhir.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali ke daftar</a>
    @if($tugasAkhir->status === 'disetujui')
        <a href="{{ route('bimbingan.kartu', $tugasAkhir) }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
            Cetak Kartu Bimbingan
        </a>
    @endif
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Informasi Utama -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">{{ $tugasAkhir->bidang_minat }}</span>
            </div>
            <h2 class="text-xl font-extrabold text-slate-900">{{ $tugasAkhir->judul }}</h2>
            <div class="text-sm text-slate-600 space-y-1">
                <p><span class="font-semibold text-slate-800">Mahasiswa:</span> {{ $tugasAkhir->mahasiswa?->name }} ({{ $tugasAkhir->mahasiswa?->nim_nidn }} · {{ $tugasAkhir->mahasiswa?->prodi }})</p>
                <p><span class="font-semibold text-slate-800">Pembimbing 1:</span> {{ $tugasAkhir->pembimbing1?->name ?? 'Belum ditetapkan' }}</p>
                <p><span class="font-semibold text-slate-800">Pembimbing 2:</span> {{ $tugasAkhir->pembimbing2?->name ?? '-' }}</p>
            </div>
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Abstrak / Ringkasan</h3>
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $tugasAkhir->abstrak }}</p>
            </div>
            @if($tugasAkhir->catatan_admin)
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                    <p class="font-bold text-xs uppercase tracking-wider mb-1">Catatan Koordinator TA:</p>
                    <p>{{ $tugasAkhir->catatan_admin }}</p>
                </div>
            @endif
            @if($tugasAkhir->berkas_proposal)
                <div class="pt-2">
                    <a href="{{ route('tugas-akhir.proposal', $tugasAkhir) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Unduh Berkas Proposal
                    </a>
                </div>
            @endif
        </div>

        <!-- Edit/Revisi untuk Mahasiswa jika menunggu/revisi -->
        @if(auth()->user()->isMahasiswa() && auth()->id() === $tugasAkhir->mahasiswa_id && in_array($tugasAkhir->status, ['menunggu', 'revisi']))
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900">Perbarui / Revisi Pengajuan Judul</h3>
                <form method="POST" action="{{ route('tugas-akhir.update', $tugasAkhir) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Judul</label>
                        <input type="text" name="judul" value="{{ old('judul', $tugasAkhir->judul) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Bidang Minat</label>
                        <input type="text" name="bidang_minat" value="{{ old('bidang_minat', $tugasAkhir->bidang_minat) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Abstrak</label>
                        <textarea name="abstrak" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('abstrak', $tugasAkhir->abstrak) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Unggah Proposal Baru (opsional)</label>
                        <input type="file" name="berkas_proposal" accept=".pdf,.doc,.docx" class="w-full text-sm text-slate-600">
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                        Simpan Revisi
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Panel Aksi Role -->
    <div class="space-y-6">
        <!-- Verifikasi Admin -->
        @if(auth()->user()->isAdmin())
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900">Verifikasi &amp; Penetapan Pembimbing</h3>
                <form method="POST" action="{{ route('tugas-akhir.verifikasi', $tugasAkhir) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status Pengajuan</label>
                        <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="menunggu" @selected($tugasAkhir->status === 'menunggu')>Menunggu Verifikasi</option>
                            <option value="disetujui" @selected($tugasAkhir->status === 'disetujui')>Disetujui</option>
                            <option value="revisi" @selected($tugasAkhir->status === 'revisi')>Perlu Revisi</option>
                            <option value="ditolak" @selected($tugasAkhir->status === 'ditolak')>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Pembimbing 1</label>
                        <select name="pembimbing1_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="">-- Pilih Pembimbing 1 --</option>
                            @foreach($dosens as $d)
                                <option value="{{ $d->id }}" @selected($tugasAkhir->pembimbing1_id === $d->id)>
                                    {{ $d->name }} ({{ $d->jumlahBimbinganAktifDosen() }}/{{ $d->kuota_bimbingan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Pembimbing 2 (Opsional)</label>
                        <select name="pembimbing2_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="">-- Tidak Ada --</option>
                            @foreach($dosens as $d)
                                <option value="{{ $d->id }}" @selected($tugasAkhir->pembimbing2_id === $d->id)>
                                    {{ $d->name }} ({{ $d->jumlahBimbinganAktifDosen() }}/{{ $d->kuota_bimbingan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Minimal Bimbingan ACC Sebelum Sidang</label>
                        <input type="number" name="minimal_bimbingan" min="1" max="30" value="{{ old('minimal_bimbingan', $tugasAkhir->minimal_bimbingan) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Koordinator</label>
                        <textarea name="catatan_admin" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('catatan_admin', $tugasAkhir->catatan_admin) }}</textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                        Simpan Keputusan
                    </button>
                </form>
            </div>
        @endif

        <!-- Panel ACC Sidang untuk Dosen Pembimbing -->
        @if(auth()->user()->isDosen() && in_array(auth()->id(), [$tugasAkhir->pembimbing1_id, $tugasAkhir->pembimbing2_id]))
            @php($isP1 = auth()->id() === $tugasAkhir->pembimbing1_id)
            @php($sudahAcc = $isP1 ? $tugasAkhir->acc_sidang_p1 : $tugasAkhir->acc_sidang_p2)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900">Persetujuan Kelayakan Sidang</h3>
                <p class="text-sm text-slate-600">
                    Progres bimbingan selesai: <span class="font-bold text-slate-900">{{ $tugasAkhir->jumlahBimbinganSelesai() }} / {{ $tugasAkhir->minimal_bimbingan }}</span> pertemuan.
                </p>
                <form method="POST" action="{{ route('tugas-akhir.acc-sidang', $tugasAkhir) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl text-sm font-semibold transition {{ $sudahAcc ? 'bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                        {{ $sudahAcc ? 'Batalkan ACC Layak Sidang' : 'Berikan ACC Layak Sidang' }}
                    </button>
                </form>
            </div>
        @endif

        <!-- Ringkasan Progres -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
            <h3 class="text-base font-bold text-slate-900">Ringkasan Syarat Sidang</h3>
            <div class="text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="text-slate-500">Bimbingan Selesai (ACC)</span>
                    <span class="font-bold">{{ $tugasAkhir->jumlahBimbinganSelesai() }} / {{ $tugasAkhir->minimal_bimbingan }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">ACC Pembimbing 1</span>
                    <span class="font-bold {{ $tugasAkhir->acc_sidang_p1 ? 'text-emerald-600' : 'text-slate-400' }}">{{ $tugasAkhir->acc_sidang_p1 ? 'Sudah ACC' : 'Belum' }}</span>
                </div>
                @if($tugasAkhir->pembimbing2_id)
                    <div class="flex justify-between">
                        <span class="text-slate-500">ACC Pembimbing 2</span>
                        <span class="font-bold {{ $tugasAkhir->acc_sidang_p2 ? 'text-emerald-600' : 'text-slate-400' }}">{{ $tugasAkhir->acc_sidang_p2 ? 'Sudah ACC' : 'Belum' }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
