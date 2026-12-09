@extends('layouts.app')

@section('title', 'Bimbingan & Logbook — SIMTA')
@section('header', 'Bimbingan & Logbook Tugas Akhir')

@section('content')
<div x-data="{ openAjukan: false, activeModal: null, modalAction: '' }">
    <!-- Filter & Action -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('bimbingan.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari topik, mahasiswa, atau dosen..."
                   class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected($status === 'menunggu')>Menunggu Konfirmasi</option>
                <option value="disetujui" @selected($status === 'disetujui')>Jadwal Disetujui</option>
                <option value="revisi" @selected($status === 'revisi')>Ada Revisi</option>
                <option value="selesai" @selected($status === 'selesai')>Selesai (ACC)</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak / Reschedule</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">Filter</button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            @if(auth()->user()->isMahasiswa() && $tugasAkhirAktif)
                <a href="{{ route('ketersediaan.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
                    Jadwal Pembimbing
                </a>
                <a href="{{ route('bimbingan.kartu', $tugasAkhirAktif) }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold">
                    Cetak Kartu Bimbingan
                </a>
                <button @click="openAjukan = true" type="button"
                        class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm">
                    + Ajukan Bimbingan
                </button>
            @endif
        </div>
    </div>

    @if(auth()->user()->isMahasiswa() && !$tugasAkhirAktif)
        <div class="mt-4 rounded-2xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
            Anda dapat mengajukan jadwal bimbingan setelah judul Tugas Akhir Anda berstatus <strong>Disetujui</strong> oleh Koordinator TA.
        </div>
    @endif

    <!-- Progress banner for student -->
    @if(auth()->user()->isMahasiswa() && $tugasAkhirAktif)
        @php($done = $tugasAkhirAktif->jumlahBimbinganSelesai())
        @php($pct = $tugasAkhirAktif->persenProgresBimbingan())
        <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tugas Akhir Aktif</p>
                <p class="text-sm font-bold text-slate-900">{{ $tugasAkhirAktif->judul }}</p>
            </div>
            <div class="sm:w-64 shrink-0">
                <div class="flex justify-between text-xs font-bold mb-1">
                    <span class="text-slate-600">Bimbingan ACC</span>
                    <span class="text-indigo-700">{{ $done }} / {{ $tugasAkhirAktif->minimal_bimbingan }}</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full {{ $pct >= 100 ? 'bg-emerald-500' : 'bg-indigo-600' }}" style="width: {{ $pct }}%"></div>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Ajukan Bimbingan -->
    @if(auth()->user()->isMahasiswa() && $tugasAkhirAktif)
        <div x-show="openAjukan" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="openAjukan = false" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-slate-900">Ajukan Jadwal Bimbingan</h3>
                    <button @click="openAjukan = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                </div>
                <form method="POST" action="{{ route('bimbingan.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Dosen Pembimbing</label>
                        <select name="dosen_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                            @foreach($pembimbingList as $dosen)
                                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal</label>
                            <input type="date" name="tanggal_bimbingan" value="{{ old('tanggal_bimbingan', now()->addDay()->toDateString()) }}" required
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Mulai</label>
                            <input type="time" name="jam_mulai" value="{{ old('jam_mulai', '10:00') }}" required
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Selesai</label>
                            <input type="time" name="jam_selesai" value="{{ old('jam_selesai', '11:00') }}"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Metode</label>
                            <select name="metode" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white">
                                <option value="offline">Tatap Muka (Offline)</option>
                                <option value="online">Daring (Online / Zoom / Meet)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Lokasi / Link (opsional)</label>
                            <input type="text" name="lokasi_atau_link" placeholder="Ruang Dosen / Link Meet"
                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Topik / Bab Pembahasan</label>
                        <input type="text" name="topik" required placeholder="Contoh: Bab III - Perancangan Sistem & ERD"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Progres / Pertanyaan</label>
                        <textarea name="deskripsi_mahasiswa" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                                  placeholder="Jelaskan bagian yang telah dikerjakan atau kendala yang ingin dikonsultasikan..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Unggah Draft Dokumen (PDF/DOCX/ZIP, maks. 10MB)</label>
                        <input type="file" name="berkas_mahasiswa" accept=".pdf,.doc,.docx,.zip" class="w-full text-sm text-slate-600">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="openAjukan = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Logbook List -->
    <div class="mt-6 space-y-4">
        @forelse($bimbingans as $b)
            @php($badge = $b->statusBadge())
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                            @if($b->pertemuan_ke)
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-xs font-bold">Pertemuan #{{ $b->pertemuan_ke }}</span>
                            @endif
                            <span class="text-xs text-slate-500">
                                {{ $b->tanggal_bimbingan?->translatedFormat('d M Y') }} · {{ $b->jam_mulai }}{{ $b->jam_selesai ? ' - ' . $b->jam_selesai : '' }} · {{ ucfirst($b->metode) }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">{{ $b->topik }}</h3>
                        <p class="text-xs text-slate-500">
                            Mahasiswa: <span class="font-semibold text-slate-700">{{ $b->mahasiswa?->name }}</span> ·
                            Pembimbing: <span class="font-semibold text-slate-700">{{ $b->dosen?->name }}</span>
                            @if($b->lokasi_atau_link)
                                · Lokasi/Link: <span class="font-medium text-indigo-700">{{ $b->lokasi_atau_link }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($b->berkas_mahasiswa)
                            <a href="{{ route('bimbingan.berkas', [$b, 'mahasiswa']) }}"
                               class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Draft Mahasiswa
                            </a>
                        @endif
                        @if($b->berkas_dosen)
                            <a href="{{ route('bimbingan.berkas', [$b, 'dosen']) }}"
                               class="px-3 py-1.5 rounded-lg border border-emerald-200 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100">
                                File Koreksi Dosen
                            </a>
                        @endif
                    </div>
                </div>

                @if($b->deskripsi_mahasiswa)
                    <p class="text-sm text-slate-600 bg-slate-50 rounded-xl p-3 border border-slate-100">{{ $b->deskripsi_mahasiswa }}</p>
                @endif

                @if($b->catatan_dosen)
                    <div class="rounded-xl bg-indigo-50/70 border border-indigo-100 p-3 text-sm text-slate-800">
                        <span class="text-xs font-bold uppercase text-indigo-700 block mb-0.5">Catatan Dosen Pembimbing:</span>
                        {{ $b->catatan_dosen }}
                    </div>
                @endif

                <!-- Aksi Dosen -->
                @if(auth()->user()->isDosen() && auth()->id() === $b->dosen_id)
                    <div class="pt-3 border-t border-slate-100 flex flex-wrap gap-2">
                        @if($b->status === 'menunggu')
                            <button @click="activeModal = 'konfirmasi-{{ $b->id }}'" type="button"
                                    class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                                Konfirmasi Jadwal
                            </button>
                        @endif
                        @if(in_array($b->status, ['menunggu', 'disetujui', 'revisi']))
                            <button @click="activeModal = 'hasil-{{ $b->id }}'" type="button"
                                    class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                Catat Hasil / ACC Bimbingan
                            </button>
                        @endif
                    </div>

                    <!-- Modal Konfirmasi Jadwal -->
                    <div x-show="activeModal === 'konfirmasi-{{ $b->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
                        <div @click.away="activeModal = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                            <h4 class="text-base font-bold text-slate-900">Konfirmasi Jadwal Bimbingan</h4>
                            <form method="POST" action="{{ route('bimbingan.konfirmasi', $b) }}" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Keputusan</label>
                                    <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                        <option value="disetujui">Setujui Jadwal</option>
                                        <option value="ditolak">Tolak / Minta Reschedule</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi / Link Meeting</label>
                                    <input type="text" name="lokasi_atau_link" value="{{ $b->lokasi_atau_link }}" placeholder="Ruang Bimbingan / Link Zoom"
                                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Singkat</label>
                                    <textarea name="catatan_dosen" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button @click="activeModal = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Catat Hasil -->
                    <div x-show="activeModal === 'hasil-{{ $b->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
                        <div @click.away="activeModal = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                            <h4 class="text-base font-bold text-slate-900">Catat Hasil &amp; Evaluasi Bimbingan</h4>
                            <form method="POST" action="{{ route('bimbingan.hasil', $b) }}" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status Hasil Bimbingan</label>
                                    <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                        <option value="selesai">Selesai &amp; ACC Pertemuan (Dihitung ke Syarat Sidang)</option>
                                        <option value="revisi">Ada Revisi (Belum ACC)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / Arahan Revisi Dosen</label>
                                    <textarea name="catatan_dosen" rows="4" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                                              placeholder="Tuliskan poin revisi atau catatan kemajuan...">{{ $b->catatan_dosen }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Unggah File Koreksi (Opsional, PDF/DOCX)</label>
                                    <input type="file" name="berkas_dosen" accept=".pdf,.doc,.docx" class="w-full text-xs text-slate-600">
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button @click="activeModal = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Simpan Logbook</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada riwayat bimbingan yang tercatat.
            </div>
        @endforelse

        @if($bimbingans->hasPages())
            <div>{{ $bimbingans->links() }}</div>
        @endif
    </div>
</div>
@endsection
