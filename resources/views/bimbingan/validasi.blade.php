@extends('layouts.app')

@section('title', 'Validasi Bimbingan Dosen — SIMTA')
@section('header', 'Validasi Log Bimbingan & Komentar Naskah')

@section('content')
<!-- Tabs -->
<div class="bg-white rounded-2xl border border-slate-200 p-2 shadow-xs inline-flex flex-wrap gap-1.5">
    <a href="{{ route('bimbingan.validasi', ['tab' => 'antrean']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $tab === 'antrean' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
        Perlu Validasi / Jadwal Aktif ({{ $counts['antrean'] }})
    </a>
    <a href="{{ route('bimbingan.validasi', ['tab' => 'revisi']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $tab === 'revisi' ? 'bg-amber-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
        Dalam Revisi ({{ $counts['revisi'] }})
    </a>
    <a href="{{ route('bimbingan.validasi', ['tab' => 'selesai']) }}"
       class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $tab === 'selesai' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
        Sudah ACC ({{ $counts['selesai'] }})
    </a>
</div>

<div class="space-y-4">
    @forelse($bimbingans as $b)
        @php($badge = $b->statusBadge())
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        <span class="text-xs font-semibold text-slate-500">
                            {{ $b->tanggal_bimbingan?->translatedFormat('l, d M Y') }} · {{ $b->jam_mulai }} ({{ ucfirst($b->metode) }})
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">{{ $b->topik }}</h3>
                    <p class="text-xs text-slate-600">
                        Mahasiswa: <strong>{{ $b->mahasiswa?->name }}</strong> ({{ $b->mahasiswa?->nim_nidn }}) —
                        <span class="text-slate-500">{{ $b->tugasAkhir?->judul }}</span>
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    @if($b->berkas_mahasiswa)
                        <a href="{{ route('bimbingan.berkas', [$b, 'mahasiswa']) }}"
                           class="px-3.5 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                            Unduh Naskah Mahasiswa
                        </a>
                    @endif
                    @if($b->berkas_dosen)
                        <a href="{{ route('bimbingan.berkas', [$b, 'dosen']) }}"
                           class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100">
                            File Koreksi Anda
                        </a>
                    @endif
                </div>
            </div>

            @if($b->deskripsi_mahasiswa)
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-sm text-slate-700">
                    <span class="text-xs font-bold uppercase text-slate-400 block mb-1">Catatan Mahasiswa:</span>
                    {{ $b->deskripsi_mahasiswa }}
                </div>
            @endif

            <div class="grid lg:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                @if($b->status === 'menunggu')
                    <!-- Form Persetujuan Jadwal -->
                    <form method="POST" action="{{ route('bimbingan.konfirmasi', $b) }}" class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <p class="text-xs font-bold uppercase text-slate-700">1. Konfirmasi Jadwal Bimbingan</p>
                        <div class="grid sm:grid-cols-2 gap-2.5">
                            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                <option value="disetujui">Setujui Jadwal</option>
                                <option value="ditolak">Tolak / Reschedule</option>
                            </select>
                            <input type="text" name="lokasi_atau_link" value="{{ $b->lokasi_atau_link }}" placeholder="Ruang / Link Meeting"
                                   class="rounded-xl border border-slate-300 px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                            Simpan Konfirmasi Jadwal
                        </button>
                    </form>
                @endif

                <!-- Form Validasi Log & Komentar Naskah -->
                <form method="POST" action="{{ route('bimbingan.hasil', $b) }}" enctype="multipart/form-data"
                      class="rounded-xl bg-emerald-50/40 border border-emerald-200 p-4 space-y-3 {{ $b->status !== 'menunggu' ? 'lg:col-span-2' : '' }}">
                    @csrf
                    @method('PATCH')
                    <p class="text-xs font-bold uppercase text-emerald-800">Validasi Log &amp; Komentar Naskah</p>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Status Validasi</label>
                            <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs bg-white">
                                <option value="selesai" @selected($b->status === 'selesai')>Setujui / ACC Pertemuan</option>
                                <option value="revisi" @selected($b->status === 'revisi')>Kembalikan untuk Revisi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Unggah Naskah Berkomentar (Opsional)</label>
                            <input type="file" name="berkas_dosen" accept=".pdf,.doc,.docx" class="w-full text-xs text-slate-600">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Komentar &amp; Arahan Revisi</label>
                        <textarea name="catatan_dosen" rows="2" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs"
                                  placeholder="Tuliskan komentar naskah, poin revisi, atau persetujuan...">{{ $b->catatan_dosen }}</textarea>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                        Simpan Validasi &amp; Komentar
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
            Tidak ada data bimbingan pada kategori ini.
        </div>
    @endforelse

    @if($bimbingans->hasPages())
        <div>{{ $bimbingans->links() }}</div>
    @endif
</div>
@endsection
