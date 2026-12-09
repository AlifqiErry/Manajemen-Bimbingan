@extends('layouts.app')

@section('title', 'Sidang Akhir & Penjadwalan — SIMTA')
@section('header', 'Sidang Akhir & Penjadwalan')

@section('content')
<div x-data="{ openDaftar: false, activeModal: null }">
    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('sidang.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama mahasiswa atau judul TA..."
                   class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Status</option>
                <option value="diajukan" @selected($status === 'diajukan')>Menunggu Penjadwalan</option>
                <option value="terjadwal" @selected($status === 'terjadwal')>Terjadwal</option>
                <option value="lulus" @selected($status === 'lulus')>Lulus</option>
                <option value="lulus_revisi" @selected($status === 'lulus_revisi')>Lulus dengan Revisi</option>
                <option value="tidak_lulus" @selected($status === 'tidak_lulus')>Tidak Lulus</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">Filter</button>
        </form>

        @if(auth()->user()->isMahasiswa() && $tugasAkhirAktif && $tugasAkhirAktif->isLayakSidang() && (!$tugasAkhirAktif->sidangTerakhir || in_array($tugasAkhirAktif->sidangTerakhir->status, ['ditolak', 'tidak_lulus'])))
            <button @click="openDaftar = true" type="button"
                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm shrink-0">
                + Daftar Sidang Akhir
            </button>
        @endif
    </div>

    <!-- Checklist Kelayakan untuk Mahasiswa -->
    @if(auth()->user()->isMahasiswa())
        @if(!$tugasAkhirAktif)
            <div class="mt-4 rounded-2xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                Anda belum memiliki Tugas Akhir yang disetujui.
            </div>
        @elseif(!$tugasAkhirAktif->sidangTerakhir || in_array($tugasAkhirAktif->sidangTerakhir->status, ['ditolak', 'tidak_lulus']))
            @php($done = $tugasAkhirAktif->jumlahBimbinganSelesai())
            <div class="mt-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900">Checklist Persyaratan Pendaftaran Sidang Akhir</h3>
                <div class="grid sm:grid-cols-3 gap-3 text-xs">
                    <div class="rounded-xl p-3 border {{ $done >= $tugasAkhirAktif->minimal_bimbingan ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                        <p class="font-bold">1. Kuota Bimbingan</p>
                        <p class="mt-1">{{ $done }} / {{ $tugasAkhirAktif->minimal_bimbingan }} pertemuan ACC</p>
                    </div>
                    <div class="rounded-xl p-3 border {{ $tugasAkhirAktif->acc_sidang_p1 ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                        <p class="font-bold">2. ACC Pembimbing 1</p>
                        <p class="mt-1">{{ $tugasAkhirAktif->acc_sidang_p1 ? 'Sudah disetujui' : 'Menunggu ACC' }}</p>
                    </div>
                    <div class="rounded-xl p-3 border {{ (!$tugasAkhirAktif->pembimbing2_id || $tugasAkhirAktif->acc_sidang_p2) ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                        <p class="font-bold">3. ACC Pembimbing 2</p>
                        <p class="mt-1">{{ !$tugasAkhirAktif->pembimbing2_id ? 'Tidak diperlukan' : ($tugasAkhirAktif->acc_sidang_p2 ? 'Sudah disetujui' : 'Menunggu ACC') }}</p>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Modal Daftar Sidang (Mahasiswa) -->
    @if(auth()->user()->isMahasiswa() && $tugasAkhirAktif && $tugasAkhirAktif->isLayakSidang())
        <div x-show="openDaftar" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="openDaftar = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-slate-900">Pendaftaran Sidang Akhir</h3>
                    <button @click="openDaftar = false" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                </div>
                <form method="POST" action="{{ route('sidang.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Naskah Final Tugas Akhir (PDF/DOCX, maks. 15MB) *</label>
                        <input type="file" name="berkas_naskah" required accept=".pdf,.doc,.docx" class="w-full text-sm text-slate-600">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Berkas Syarat Pendukung (Lembar Pengesahan / Transkrip, PDF/ZIP)</label>
                        <input type="file" name="berkas_pendukung" accept=".pdf,.zip" class="w-full text-sm text-slate-600">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="openDaftar = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Daftar Sidang -->
    <div class="mt-6 space-y-4">
        @forelse($sidangs as $s)
            @php($badge = $s->statusBadge())
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            @if($s->nilai_akhir)
                                <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-extrabold">
                                    Nilai Akhir: {{ $s->nilai_akhir }} ({{ $s->nilai_huruf }})
                                </span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900">{{ $s->tugasAkhir?->judul }}</h3>
                        <p class="text-xs text-slate-500">
                            Mahasiswa: <span class="font-bold text-slate-800">{{ $s->mahasiswa?->name }}</span> ({{ $s->mahasiswa?->nim_nidn }}) · {{ $s->mahasiswa?->prodi }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($s->berkas_naskah)
                            <a href="{{ route('sidang.berkas', [$s, 'naskah']) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Naskah TA
                            </a>
                        @endif
                        @if($s->berkas_pendukung)
                            <a href="{{ route('sidang.berkas', [$s, 'pendukung']) }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Berkas Syarat
                            </a>
                        @endif
                        @if($s->tanggal_sidang)
                            <a href="{{ route('sidang.berita-acara', $s) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800">
                                Berita Acara / Undangan
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Grid Jadwal & Penguji -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <div>
                        <span class="text-slate-400 font-semibold uppercase block">Jadwal &amp; Ruang</span>
                        @if($s->tanggal_sidang)
                            <p class="font-bold text-slate-900 mt-1">{{ $s->tanggal_sidang->translatedFormat('d M Y') }}</p>
                            <p class="text-slate-600">{{ $s->jam_mulai }} – {{ $s->jam_selesai }} WIB</p>
                            <p class="text-indigo-700 font-semibold mt-0.5">{{ $s->ruangan?->nama ?? '-' }}</p>
                        @else
                            <p class="text-slate-500 mt-1 italic">Belum dijadwalkan</p>
                        @endif
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold uppercase block">Pembimbing</span>
                        <p class="font-semibold text-slate-800 mt-1">1. {{ $s->tugasAkhir?->pembimbing1?->name ?? '-' }}</p>
                        <p class="text-slate-600">2. {{ $s->tugasAkhir?->pembimbing2?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold uppercase block">Penguji</span>
                        <p class="font-semibold text-slate-800 mt-1">Ketua: {{ $s->ketuaPenguji?->name ?? '-' }}</p>
                        <p class="text-slate-600">Anggota: {{ $s->anggotaPenguji?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 font-semibold uppercase block">Progress Penilaian</span>
                        <p class="font-bold text-slate-900 mt-1">{{ $s->penilaians->count() }} / {{ count($s->timDosenIds()) }} Dosen Menilai</p>
                        @if($s->batas_revisi)
                            <p class="text-amber-700 mt-0.5">Batas Revisi: {{ $s->batas_revisi->translatedFormat('d M Y') }}</p>
                        @endif
                    </div>
                </div>

                @if($s->catatan_revisi)
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-3 text-xs text-amber-900">
                        <span class="font-bold uppercase block mb-0.5">Catatan Revisi Sidang:</span>
                        {{ $s->catatan_revisi }}
                    </div>
                @endif

                <!-- Rekap nilai per penguji (jika ada) -->
                @if($s->penilaians->isNotEmpty())
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-2 text-xs">
                        @foreach($s->penilaians as $p)
                            <div class="rounded-xl border border-slate-200 p-2.5 bg-white">
                                <p class="font-bold text-slate-800">{{ $p->dosen?->name }}</p>
                                <p class="text-slate-400">{{ $p->labelPeran() }}</p>
                                <p class="text-indigo-700 font-extrabold mt-1">Skor: {{ $p->nilai_total }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-2 pt-2 border-t border-slate-100">
                    @if(auth()->user()->isAdmin())
                        <button @click="activeModal = 'jadwal-{{ $s->id }}'" type="button"
                                class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                            {{ $s->tanggal_sidang ? 'Ubah Jadwal & Penguji' : 'Jadwalkan Sidang (Anti-Bentrok)' }}
                        </button>
                        @if(in_array($s->status, ['terjadwal', 'selesai', 'lulus', 'lulus_revisi', 'tidak_lulus']))
                            <button @click="activeModal = 'final-{{ $s->id }}'" type="button"
                                    class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                Finalisasi Kelulusan
                            </button>
                        @endif
                    @endif

                    @if(auth()->user()->isDosen() && $s->peranDosen(auth()->id()) && in_array($s->status, ['terjadwal', 'selesai', 'lulus', 'lulus_revisi']))
                        <button @click="activeModal = 'nilai-{{ $s->id }}'" type="button"
                                class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                            Input / Ubah Penilaian Sidang
                        </button>
                        @if($s->ketua_penguji_id === auth()->id())
                            <button @click="activeModal = 'final-{{ $s->id }}'" type="button"
                                    class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold">
                                Finalisasi Status Sidang
                            </button>
                        @endif
                    @endif
                </div>

                <!-- MODAL PENJADWALAN ADMIN DENGAN LIVE CEK BENTROK -->
                @if(auth()->user()->isAdmin())
                    <div x-show="activeModal === 'jadwal-{{ $s->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
                        <div @click.away="activeModal = null"
                             x-data="{
                                tanggal: '{{ old('tanggal_sidang', $s->tanggal_sidang?->toDateString() ?? now()->addDays(3)->toDateString()) }}',
                                jamMulai: '{{ old('jam_mulai', $s->jam_mulai ?? '09:00') }}',
                                jamSelesai: '{{ old('jam_selesai', $s->jam_selesai ?? '10:30') }}',
                                ruanganId: '{{ old('ruangan_id', $s->ruangan_id ?? '') }}',
                                ketuaId: '{{ old('ketua_penguji_id', $s->ketua_penguji_id ?? '') }}',
                                anggotaId: '{{ old('anggota_penguji_id', $s->anggota_penguji_id ?? '') }}',
                                conflicts: [],
                                checkedOk: false,
                                checking: false,
                                async cekBentrok() {
                                    this.checking = true;
                                    this.checkedOk = false;
                                    const params = new URLSearchParams({
                                        tugas_akhir_id: '{{ $s->tugas_akhir_id }}',
                                        ignore_sidang_id: '{{ $s->id }}',
                                        tanggal_sidang: this.tanggal,
                                        jam_mulai: this.jamMulai,
                                        jam_selesai: this.jamSelesai,
                                        ruangan_id: this.ruanganId,
                                        ketua_penguji_id: this.ketuaId,
                                        anggota_penguji_id: this.anggotaId,
                                    });
                                    const res = await fetch('{{ route('sidang.cek-bentrok') }}?' + params.toString());
                                    const data = await res.json();
                                    this.conflicts = data.conflicts || [];
                                    this.checkedOk = data.ok;
                                    this.checking = false;
                                }
                             }"
                             class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <h4 class="text-base font-bold text-slate-900">Penjadwalan Sidang: {{ $s->mahasiswa?->name }}</h4>
                                    <p class="text-xs text-slate-500">Pembimbing: {{ $s->tugasAkhir?->pembimbing1?->name }} {{ $s->tugasAkhir?->pembimbing2 ? '& ' . $s->tugasAkhir->pembimbing2->name : '' }}</p>
                                </div>
                                <button @click="activeModal = null" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
                            </div>

                            <form method="POST" action="{{ route('sidang.jadwalkan', $s) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')

                                <div class="grid sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Sidang</label>
                                        <input type="date" name="tanggal_sidang" x-model="tanggal" @change="cekBentrok()" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Mulai</label>
                                        <input type="time" name="jam_mulai" x-model="jamMulai" @change="cekBentrok()" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Selesai</label>
                                        <input type="time" name="jam_selesai" x-model="jamSelesai" @change="cekBentrok()" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Ruangan Sidang</label>
                                    <select name="ruangan_id" x-model="ruanganId" @change="cekBentrok()" required
                                            class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                        <option value="">-- Pilih Ruangan --</option>
                                        @foreach($ruangans as $r)
                                            <option value="{{ $r->id }}">{{ $r->kode }} — {{ $r->nama }} ({{ ucfirst($r->tipe) }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Ketua Penguji (Penguji 1)</label>
                                        <select name="ketua_penguji_id" x-model="ketuaId" @change="cekBentrok()" required
                                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                            <option value="">-- Pilih Ketua Penguji --</option>
                                            @foreach($dosens as $d)
                                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Anggota Penguji (Penguji 2)</label>
                                        <select name="anggota_penguji_id" x-model="anggotaId" @change="cekBentrok()"
                                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                            <option value="">-- Opsional --</option>
                                            @foreach($dosens as $d)
                                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Live Conflict Box -->
                                <div class="rounded-xl border p-3 text-xs"
                                     :class="conflicts.length ? 'bg-rose-50 border-rose-200 text-rose-800' : (checkedOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600')">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold">Pemeriksaan Bentrok Jadwal</span>
                                        <button type="button" @click="cekBentrok()" class="underline font-semibold text-indigo-700">
                                            <span x-show="!checking">Cek Ulang</span>
                                            <span x-show="checking">Memeriksa...</span>
                                        </button>
                                    </div>
                                    <template x-if="conflicts.length > 0">
                                        <ul class="list-disc list-inside mt-1.5 space-y-0.5">
                                            <template x-for="c in conflicts" :key="c">
                                                <li x-text="c"></li>
                                            </template>
                                        </ul>
                                    </template>
                                    <template x-if="checkedOk && conflicts.length === 0">
                                        <p class="mt-1 font-semibold">✓ Slot waktu, ruangan, mahasiswa, pembimbing, dan penguji tersedia (bebas bentrok).</p>
                                    </template>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Penjadwalan (Opsional)</label>
                                    <textarea name="catatan_penjadwalan" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $s->catatan_penjadwalan }}</textarea>
                                </div>

                                <div class="flex items-center justify-between pt-2">
                                    <button type="submit" name="aksi" value="tolak"
                                            onclick="return confirm('Tolak pendaftaran sidang ini?')"
                                            class="px-3.5 py-2 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold">
                                        Tolak Pendaftaran
                                    </button>
                                    <div class="flex gap-2">
                                        <button @click="activeModal = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                                            Simpan Jadwal Sidang
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- MODAL PENILAIAN DOSEN -->
                @if(auth()->user()->isDosen() && $s->peranDosen(auth()->id()))
                    @php($nilaiSaya = $s->penilaians->firstWhere('dosen_id', auth()->id()))
                    <div x-show="activeModal === 'nilai-{{ $s->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
                        <div @click.away="activeModal = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                            <h4 class="text-base font-bold text-slate-900">Form Penilaian Sidang Akhir</h4>
                            <p class="text-xs text-slate-500">Mahasiswa: <strong>{{ $s->mahasiswa?->name }}</strong></p>
                            <form method="POST" action="{{ route('sidang.nilai', $s) }}" class="space-y-3">
                                @csrf
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Presentasi (20%)</label>
                                        <input type="number" step="0.01" min="0" max="100" name="nilai_presentasi"
                                               value="{{ $nilaiSaya?->nilai_presentasi ?? 80 }}" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Penguasaan Materi (30%)</label>
                                        <input type="number" step="0.01" min="0" max="100" name="nilai_penguasaan"
                                               value="{{ $nilaiSaya?->nilai_penguasaan ?? 80 }}" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Metodologi &amp; Hasil (30%)</label>
                                        <input type="number" step="0.01" min="0" max="100" name="nilai_metodologi"
                                               value="{{ $nilaiSaya?->nilai_metodologi ?? 80 }}" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tata Tulis Laporan (20%)</label>
                                        <input type="number" step="0.01" min="0" max="100" name="nilai_penulisan"
                                               value="{{ $nilaiSaya?->nilai_penulisan ?? 80 }}" required
                                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Rekomendasi</label>
                                    <select name="rekomendasi" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                        <option value="lulus" @selected($nilaiSaya?->rekomendasi === 'lulus')>Lulus Tanpa Revisi</option>
                                        <option value="lulus_revisi" @selected(($nilaiSaya?->rekomendasi ?? 'lulus_revisi') === 'lulus_revisi')>Lulus dengan Revisi</option>
                                        <option value="tidak_lulus" @selected($nilaiSaya?->rekomendasi === 'tidak_lulus')>Tidak Lulus / Mengulang</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan &amp; Masukan Penguji</label>
                                    <textarea name="catatan" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $nilaiSaya?->catatan }}</textarea>
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button @click="activeModal = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Simpan Nilai</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- MODAL FINALISASI KELULUSAN -->
                @if(auth()->user()->isAdmin() || (auth()->user()->isDosen() && $s->ketua_penguji_id === auth()->id()))
                    <div x-show="activeModal === 'final-{{ $s->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
                        <div @click.away="activeModal = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
                            <h4 class="text-base font-bold text-slate-900">Finalisasi Hasil Sidang Akhir</h4>
                            <form method="POST" action="{{ route('sidang.finalisasi', $s) }}" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Keputusan Sidang</label>
                                    <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                        <option value="lulus" @selected($s->status === 'lulus')>Lulus</option>
                                        <option value="lulus_revisi" @selected($s->status === 'lulus_revisi')>Lulus dengan Revisi</option>
                                        <option value="tidak_lulus" @selected($s->status === 'tidak_lulus')>Tidak Lulus / Mengulang</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Batas Waktu Revisi (Opsional)</label>
                                    <input type="date" name="batas_revisi" value="{{ $s->batas_revisi?->toDateString() }}"
                                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Ringkasan Catatan Revisi</label>
                                    <textarea name="catatan_revisi" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $s->catatan_revisi }}</textarea>
                                </div>
                                <div class="flex justify-end gap-2 pt-2">
                                    <button @click="activeModal = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                    <button type="submit" class="px-5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold">Finalisasi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada data pendaftaran atau jadwal sidang akhir.
            </div>
        @endforelse

        @if($sidangs->hasPages())
            <div>{{ $sidangs->links() }}</div>
        @endif
    </div>
</div>
@endsection
