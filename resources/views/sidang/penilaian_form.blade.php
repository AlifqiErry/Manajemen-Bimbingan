@extends('layouts.app')

@section('title', 'Formulir Penilaian Sidang — SIMTA')
@section('header', 'Formulir Penilaian & Catatan Revisi Sidang')

@section('content')
<div class="flex items-center justify-between">
    <a href="{{ route('sidang.penilaian.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali ke Daftar Penilaian</a>
    @if($sidang->tanggal_sidang)
        <a href="{{ route('sidang.berita-acara', $sidang) }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
            Lihat Berita Acara
        </a>
    @endif
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Formulir Penilaian -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5"
         x-data="{
            presentasi: {{ old('nilai_presentasi', $nilaiSaya?->nilai_presentasi ?? 80) }},
            penguasaan: {{ old('nilai_penguasaan', $nilaiSaya?->nilai_penguasaan ?? 80) }},
            metodologi: {{ old('nilai_metodologi', $nilaiSaya?->nilai_metodologi ?? 80) }},
            penulisan: {{ old('nilai_penulisan', $nilaiSaya?->nilai_penulisan ?? 80) }},
            get total() {
                const t = (Number(this.presentasi)*0.20) + (Number(this.penguasaan)*0.30) + (Number(this.metodologi)*0.30) + (Number(this.penulisan)*0.20);
                return isNaN(t) ? '0.00' : t.toFixed(2);
            },
            get huruf() {
                const n = parseFloat(this.total);
                if (n >= 85) return 'A';
                if (n >= 80) return 'A-';
                if (n >= 75) return 'B+';
                if (n >= 70) return 'B';
                if (n >= 65) return 'B-';
                if (n >= 60) return 'C+';
                if (n >= 55) return 'C';
                if (n >= 45) return 'D';
                return 'E';
            }
         }">
        <div class="border-b border-slate-100 pb-4">
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                Peran Anda: {{ match($peran) {
                    'pembimbing_1' => 'Pembimbing 1',
                    'pembimbing_2' => 'Pembimbing 2',
                    'penguji_1' => 'Ketua Penguji',
                    'penguji_2' => 'Anggota Penguji',
                    default => $peran
                } }}
            </span>
            <h2 class="text-xl font-extrabold text-slate-900 mt-1">{{ $sidang->mahasiswa?->name }} ({{ $sidang->mahasiswa?->nim_nidn }})</h2>
            <p class="text-sm text-slate-600 mt-0.5">{{ $sidang->tugasAkhir?->judul }}</p>
        </div>

        <form method="POST" action="{{ route('sidang.nilai', $sidang) }}" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Presentasi &amp; Penyampaian (Bobot 20%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_presentasi" x-model="presentasi" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Penguasaan Materi &amp; Tanya Jawab (Bobot 30%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_penguasaan" x-model="penguasaan" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Metodologi &amp; Hasil Penelitian (Bobot 30%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_metodologi" x-model="metodologi" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Sistematika &amp; Tata Tulis Naskah (Bobot 20%)</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_penulisan" x-model="penulisan" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <!-- Live Score Preview -->
            <div class="rounded-xl bg-indigo-50 border border-indigo-200 p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase text-indigo-700">Total Skor Penilaian Anda</p>
                    <p class="text-xs text-indigo-600">Dihitung otomatis sesuai bobot komponen</p>
                </div>
                <div class="text-right">
                    <span class="text-2xl font-extrabold text-indigo-800" x-text="total"></span>
                    <span class="ml-1.5 px-2 py-0.5 rounded-lg bg-indigo-600 text-white text-xs font-bold" x-text="huruf"></span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Rekomendasi Kelulusan</label>
                <select name="rekomendasi" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                    <option value="lulus" @selected(old('rekomendasi', $nilaiSaya?->rekomendasi) === 'lulus')>Lulus Tanpa Revisi</option>
                    <option value="lulus_revisi" @selected(old('rekomendasi', $nilaiSaya?->rekomendasi ?? 'lulus_revisi') === 'lulus_revisi')>Lulus dengan Revisi</option>
                    <option value="tidak_lulus" @selected(old('rekomendasi', $nilaiSaya?->rekomendasi) === 'tidak_lulus')>Tidak Lulus / Mengulang</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan &amp; Poin Revisi</label>
                <textarea name="catatan" rows="4" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                          placeholder="Tuliskan catatan perbaikan naskah atau evaluasi sidang...">{{ old('catatan', $nilaiSaya?->catatan) }}</textarea>
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm">
                Simpan Nilai Sidang
            </button>
        </form>
    </div>

    <!-- Panel Rekap & Finalisasi Ketua Penguji -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
            <h3 class="text-base font-bold text-slate-900">Informasi Pelaksanaan</h3>
            <div class="text-xs space-y-1.5 text-slate-600">
                <p><span class="font-semibold text-slate-800">Tanggal:</span> {{ $sidang->tanggal_sidang?->translatedFormat('l, d M Y') }}</p>
                <p><span class="font-semibold text-slate-800">Waktu:</span> {{ $sidang->jam_mulai }} – {{ $sidang->jam_selesai }} WIB</p>
                <p><span class="font-semibold text-slate-800">Ruangan:</span> {{ $sidang->ruangan?->nama ?? '-' }}</p>
                @if($sidang->berkas_naskah)
                    <div class="pt-2">
                        <a href="{{ route('sidang.berkas', [$sidang, 'naskah']) }}"
                           class="inline-flex px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            Unduh Naskah Final TA
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($sidang->ketua_penguji_id === auth()->id())
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900">Finalisasi Ketua Penguji</h3>
                <form method="POST" action="{{ route('sidang.finalisasi', $sidang) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status Akhir</label>
                        <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="lulus" @selected($sidang->status === 'lulus')>Lulus</option>
                            <option value="lulus_revisi" @selected($sidang->status === 'lulus_revisi')>Lulus dengan Revisi</option>
                            <option value="tidak_lulus" @selected($sidang->status === 'tidak_lulus')>Tidak Lulus</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Batas Revisi</label>
                        <input type="date" name="batas_revisi" value="{{ $sidang->batas_revisi?->toDateString() }}"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Ringkasan Revisi Majelis</label>
                        <textarea name="catatan_revisi" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $sidang->catatan_revisi }}</textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
                        Finalisasi Keputusan Sidang
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
