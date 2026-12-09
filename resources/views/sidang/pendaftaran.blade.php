@extends('layouts.app')

@section('title', 'Pendaftaran Sidang Akhir — SIMTA')
@section('header', 'Pendaftaran Sidang Akhir Mahasiswa')

@section('content')
@if(!$tugasAkhirAktif)
    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center space-y-3 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">Judul Tugas Akhir Belum Disetujui</h2>
        <p class="text-sm text-slate-500">Anda harus memiliki judul Tugas Akhir yang disetujui terlebih dahulu sebelum mendaftar sidang akhir.</p>
        <a href="{{ route('tugas-akhir.index') }}" class="inline-flex px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold">
            Buka Pengajuan Judul
        </a>
    </div>
@else
    @php($done = $tugasAkhirAktif->jumlahBimbinganSelesai())
    @php($sidangAktif = $tugasAkhirAktif->sidangTerakhir)
    @php($sudahDaftarAktif = $sidangAktif && in_array($sidangAktif->status, ['diajukan', 'terjadwal', 'selesai', 'lulus', 'lulus_revisi']))

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Pemeriksaan Syarat -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4 h-fit">
            <h2 class="text-base font-bold text-slate-900">Pemeriksaan Syarat Sidang</h2>
            <div class="space-y-3 text-xs">
                <div class="rounded-xl p-3.5 border {{ $tugasAkhirAktif->status === 'disetujui' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                    <p class="font-bold">1. Status Judul Tugas Akhir</p>
                    <p class="mt-0.5">{{ $tugasAkhirAktif->status === 'disetujui' ? '✓ Judul sudah disetujui' : 'Belum disetujui' }}</p>
                </div>

                <div class="rounded-xl p-3.5 border {{ $done >= $tugasAkhirAktif->minimal_bimbingan ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
                    <p class="font-bold">2. Minimal Bimbingan ACC</p>
                    <p class="mt-0.5">Tercapai {{ $done }} dari minimal {{ $tugasAkhirAktif->minimal_bimbingan }} pertemuan ACC</p>
                </div>

                <div class="rounded-xl p-3.5 border {{ $tugasAkhirAktif->acc_sidang_p1 ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                    <p class="font-bold">3. ACC Pembimbing 1</p>
                    <p class="mt-0.5">{{ $tugasAkhirAktif->pembimbing1?->name ?? '-' }} — {{ $tugasAkhirAktif->acc_sidang_p1 ? '✓ Sudah ACC' : 'Menunggu ACC' }}</p>
                </div>

                @if($tugasAkhirAktif->pembimbing2_id)
                    <div class="rounded-xl p-3.5 border {{ $tugasAkhirAktif->acc_sidang_p2 ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                        <p class="font-bold">4. ACC Pembimbing 2</p>
                        <p class="mt-0.5">{{ $tugasAkhirAktif->pembimbing2?->name ?? '-' }} — {{ $tugasAkhirAktif->acc_sidang_p2 ? '✓ Sudah ACC' : 'Menunggu ACC' }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Formulir Pendaftaran & Riwayat -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-base font-bold text-slate-900">Formulir Pendaftaran Sidang Akhir</h2>
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm">
                    <p class="text-xs font-bold uppercase text-slate-400">Judul Tugas Akhir</p>
                    <p class="font-bold text-slate-900 mt-1">{{ $tugasAkhirAktif->judul }}</p>
                </div>

                @if($sudahDaftarAktif)
                    <div class="rounded-xl bg-indigo-50 border border-indigo-200 p-4 text-sm text-indigo-900 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold">Pendaftaran Sidang Anda Sudah Tercatat</p>
                            <p class="text-xs mt-0.5">Status saat ini: <strong>{{ $sidangAktif->statusBadge()['label'] }}</strong></p>
                        </div>
                        <a href="{{ route('sidang.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold shrink-0">
                            Lihat Jadwal &amp; Detail
                        </a>
                    </div>
                @elseif(!$tugasAkhirAktif->isLayakSidang())
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                        Formulir akan terbuka otomatis setelah seluruh syarat kelayakan di samping terpenuhi.
                    </div>
                @else
                    <form method="POST" action="{{ route('sidang.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Naskah Final Tugas Akhir (PDF/DOCX, maks. 15MB) *</label>
                            <input type="file" name="berkas_naskah" required accept=".pdf,.doc,.docx"
                                   class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Berkas Syarat Pendukung (Lembar Pengesahan / Transkrip, PDF/ZIP)</label>
                            <input type="file" name="berkas_pendukung" accept=".pdf,.zip"
                                   class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700">
                        </div>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm">
                            Ajukan Pendaftaran Sidang
                        </button>
                    </form>
                @endif
            </div>

            <!-- Riwayat Pendaftaran -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h3 class="text-base font-bold text-slate-900">Riwayat Pendaftaran Sidang</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($riwayatSidang as $r)
                        @php($badge = $r->statusBadge())
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                                    <span class="text-xs text-slate-400">Didaftarkan {{ $r->created_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                @if($r->tanggal_sidang)
                                    <p class="text-xs text-slate-700 mt-1">
                                        Jadwal: <strong>{{ $r->tanggal_sidang->translatedFormat('d M Y') }}</strong> ({{ $r->jam_mulai }}–{{ $r->jam_selesai }}) · {{ $r->ruangan?->nama }}
                                    </p>
                                @endif
                                @if($r->catatan_penjadwalan)
                                    <p class="text-xs text-slate-500 mt-0.5">Catatan: {{ $r->catatan_penjadwalan }}</p>
                                @endif
                            </div>
                            @if($r->tanggal_sidang)
                                <a href="{{ route('sidang.berita-acara', $r) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold shrink-0">
                                    Undangan / Berita Acara
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-500">Belum ada riwayat pendaftaran sidang.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
