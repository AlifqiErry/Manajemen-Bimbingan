@extends('layouts.app')

@section('title', 'Penjadwalan Sidang & Kalender — SIMTA')
@section('header', 'Penjadwalan Sidang Akhir (Kalender & Anti-Bentrok)')

@section('content')
@php
    $prevMonth = $bulanAwal->copy()->subMonth()->format('Y-m');
    $nextMonth = $bulanAwal->copy()->addMonth()->format('Y-m');
    $startDay = $bulanAwal->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
    $endDay = $bulanAwal->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
    $selectedSidang = $antreanSidang->first() ?? $sidangTerjadwal->first();
@endphp

<div class="grid lg:grid-cols-12 gap-6"
     x-data="{
        sidangId: '{{ old('sidang_id', $selectedSidang?->id ?? '') }}',
        tugasAkhirId: '{{ $selectedSidang?->tugas_akhir_id ?? '' }}',
        mahasiswaNama: '{{ $selectedSidang?->mahasiswa?->name ?? '' }}',
        pembimbingInfo: '{{ $selectedSidang ? trim(($selectedSidang->tugasAkhir?->pembimbing1?->name ?? '-') . ($selectedSidang->tugasAkhir?->pembimbing2 ? ' & ' . $selectedSidang->tugasAkhir->pembimbing2->name : '')) : '' }}',
        tanggal: '{{ old('tanggal_sidang', $selectedSidang?->tanggal_sidang?->toDateString() ?? now()->addDays(3)->toDateString()) }}',
        jamMulai: '{{ old('jam_mulai', $selectedSidang?->jam_mulai ?? '09:00') }}',
        jamSelesai: '{{ old('jam_selesai', $selectedSidang?->jam_selesai ?? '10:30') }}',
        ruanganId: '{{ old('ruangan_id', $selectedSidang?->ruangan_id ?? ($ruangans->first()?->id ?? '')) }}',
        ketuaId: '{{ old('ketua_penguji_id', $selectedSidang?->ketua_penguji_id ?? '') }}',
        anggotaId: '{{ old('anggota_penguji_id', $selectedSidang?->anggota_penguji_id ?? '') }}',
        conflicts: [],
        warnings: [],
        checkedOk: false,
        checking: false,
        pilihSidang(id, taId, mhs, pmb, tgl, mulai, selesai, ruang, ketua, anggota) {
            this.sidangId = String(id);
            this.tugasAkhirId = String(taId);
            this.mahasiswaNama = mhs;
            this.pembimbingInfo = pmb;
            if (tgl) this.tanggal = tgl;
            if (mulai) this.jamMulai = mulai;
            if (selesai) this.jamSelesai = selesai;
            if (ruang) this.ruanganId = String(ruang);
            this.ketuaId = ketua ? String(ketua) : '';
            this.anggotaId = anggota ? String(anggota) : '';
            this.cekBentrok();
        },
        pilihTanggalKalender(tgl) {
            this.tanggal = tgl;
            this.cekBentrok();
        },
        async cekBentrok() {
            if (!this.sidangId || !this.tugasAkhirId) return;
            this.checking = true;
            this.checkedOk = false;
            const params = new URLSearchParams({
                tugas_akhir_id: this.tugasAkhirId,
                ignore_sidang_id: this.sidangId,
                tanggal_sidang: this.tanggal,
                jam_mulai: this.jamMulai,
                jam_selesai: this.jamSelesai,
                ruangan_id: this.ruanganId,
                ketua_penguji_id: this.ketuaId,
                anggota_penguji_id: this.anggotaId,
            });
            try {
                const res = await fetch('{{ route('sidang.cek-bentrok') }}?' + params.toString());
                const data = await res.json();
                this.conflicts = data.conflicts || [];
                this.warnings = data.warnings || [];
                this.checkedOk = data.ok;
            } finally {
                this.checking = false;
            }
        }
     }"
     x-init="cekBentrok()">

    <!-- Kalender Bulanan Sidang -->
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Kalender Sidang Akhir</h2>
                    <p class="text-xs text-slate-500">Klik tanggal pada kalender untuk mengisi tanggal penjadwalan secara cepat.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('sidang.penjadwalan', ['bulan' => $prevMonth]) }}"
                       class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold hover:bg-slate-50">&larr;</a>
                    <span class="px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-bold min-w-[130px] text-center">
                        {{ $bulanAwal->translatedFormat('F Y') }}
                    </span>
                    <a href="{{ route('sidang.penjadwalan', ['bulan' => $nextMonth]) }}"
                       class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold hover:bg-slate-50">&rarr;</a>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-1.5 text-center text-[11px] font-bold uppercase text-slate-400">
                <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
            </div>

            <div class="grid grid-cols-7 gap-1.5">
                @for($day = $startDay->copy(); $day->lte($endDay); $day->addDay())
                    @php
                        $dateKey = $day->toDateString();
                        $inMonth = $day->month === $bulanAwal->month;
                        $isToday = $day->isToday();
                        $events = $sidangBulanIni->get($dateKey, collect());
                    @endphp
                    <div @click="pilihTanggalKalender('{{ $dateKey }}')"
                         :class="tanggal === '{{ $dateKey }}' ? 'ring-2 ring-indigo-600 bg-indigo-50/40' : ''"
                         class="min-h-[86px] rounded-xl border p-1.5 text-left cursor-pointer transition hover:border-indigo-300
                            {{ $inMonth ? 'bg-white border-slate-200' : 'bg-slate-50/60 border-slate-100 text-slate-400' }}">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold {{ $isToday ? 'w-5 h-5 rounded-full bg-indigo-600 text-white inline-flex items-center justify-center' : '' }}">
                                {{ $day->day }}
                            </span>
                            @if($events->isNotEmpty())
                                <span class="text-[10px] font-bold text-indigo-700">{{ $events->count() }}x</span>
                            @endif
                        </div>
                        <div class="mt-1 space-y-1">
                            @foreach($events->take(2) as $ev)
                                <div class="px-1.5 py-0.5 rounded bg-indigo-600 text-white text-[10px] leading-tight truncate"
                                     title="{{ $ev->jam_mulai }} {{ $ev->mahasiswa?->name }} ({{ $ev->ruangan?->kode }})">
                                    {{ $ev->jam_mulai }} {{ \Illuminate\Support\Str::words($ev->mahasiswa?->name, 1, '') }}
                                </div>
                            @endforeach
                            @if($events->count() > 2)
                                <div class="text-[10px] font-semibold text-indigo-700">+{{ $events->count() - 2 }} lainnya</div>
                            @endif
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Antrean Pendaftar Sidang -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-900">Antrean Pendaftar Menunggu Jadwal ({{ $antreanSidang->count() }})</h3>
                <a href="{{ route('ketersediaan.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat Ketersediaan Dosen &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($antreanSidang as $item)
                    <div class="p-4 flex items-center justify-between gap-4 hover:bg-slate-50/70">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900">{{ $item->mahasiswa?->name }} <span class="text-xs font-normal text-slate-500">({{ $item->mahasiswa?->nim_nidn }})</span></p>
                            <p class="text-xs text-slate-600 line-clamp-1">{{ $item->tugasAkhir?->judul }}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pembimbing: {{ $item->tugasAkhir?->pembimbing1?->name ?? '-' }}</p>
                        </div>
                        <button type="button"
                                @click="pilihSidang({{ $item->id }}, {{ $item->tugas_akhir_id }}, @js($item->mahasiswa?->name), @js($item->tugasAkhir?->pembimbing1?->name ?? '-'), '', '09:00', '10:30', '', '', '')"
                                class="shrink-0 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                            Pilih &amp; Jadwalkan
                        </button>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Tidak ada antrean pendaftar sidang baru.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Form Penjadwalan Sidang & Peringatan Bentrok -->
    <div class="lg:col-span-5 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900">Pengaturan Jadwal, Ruang &amp; Penguji</h3>

            @if(!$selectedSidang)
                <p class="text-sm text-slate-500">Belum ada data sidang yang siap dijadwalkan.</p>
            @else
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs space-y-1">
                    <p class="text-slate-400 font-semibold uppercase">Mahasiswa Terpilih</p>
                    <p class="text-sm font-bold text-slate-900" x-text="mahasiswaNama"></p>
                    <p class="text-slate-600">Pembimbing: <span class="font-semibold" x-text="pembimbingInfo"></span></p>
                </div>

                <form method="POST" :action="'{{ url('/sidang') }}/' + sidangId + '/jadwalkan'" class="space-y-3.5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Antrean / Jadwal Sidang</label>
                        <select x-model="sidangId"
                                @change="
                                    const opt = $event.target.selectedOptions[0];
                                    pilihSidang(opt.value, opt.dataset.ta, opt.dataset.mhs, opt.dataset.pmb, opt.dataset.tgl, opt.dataset.mulai, opt.dataset.selesai, opt.dataset.ruang, opt.dataset.ketua, opt.dataset.anggota);
                                "
                                class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            @foreach($antreanSidang->concat($sidangTerjadwal) as $opt)
                                <option value="{{ $opt->id }}"
                                        data-ta="{{ $opt->tugas_akhir_id }}"
                                        data-mhs="{{ $opt->mahasiswa?->name }}"
                                        data-pmb="{{ trim(($opt->tugasAkhir?->pembimbing1?->name ?? '-') . ($opt->tugasAkhir?->pembimbing2 ? ' & ' . $opt->tugasAkhir->pembimbing2->name : '')) }}"
                                        data-tgl="{{ $opt->tanggal_sidang?->toDateString() ?? '' }}"
                                        data-mulai="{{ $opt->jam_mulai ?? '09:00' }}"
                                        data-selesai="{{ $opt->jam_selesai ?? '10:30' }}"
                                        data-ruang="{{ $opt->ruangan_id ?? '' }}"
                                        data-ketua="{{ $opt->ketua_penguji_id ?? '' }}"
                                        data-anggota="{{ $opt->anggota_penguji_id ?? '' }}">
                                    [{{ $opt->status === 'diajukan' ? 'Antrean' : 'Terjadwal' }}] {{ $opt->mahasiswa?->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                            <input type="date" name="tanggal_sidang" x-model="tanggal" @change="cekBentrok()" required
                                   class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Mulai</label>
                            <input type="time" name="jam_mulai" x-model="jamMulai" @change="cekBentrok()" required
                                   class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Selesai</label>
                            <input type="time" name="jam_selesai" x-model="jamSelesai" @change="cekBentrok()" required
                                   class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Ruang Sidang</label>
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
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Ketua Penguji</label>
                            <select name="ketua_penguji_id" x-model="ketuaId" @change="cekBentrok()" required
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                <option value="">-- Pilih --</option>
                                @foreach($dosens as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Anggota Penguji</label>
                            <select name="anggota_penguji_id" x-model="anggotaId" @change="cekBentrok()"
                                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                <option value="">-- Opsional --</option>
                                @foreach($dosens as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Box Peringatan Bentrok & Ketersediaan Dosen -->
                    <div class="rounded-xl border p-3.5 text-xs space-y-2"
                         :class="conflicts.length ? 'bg-rose-50 border-rose-200 text-rose-800' : (warnings.length ? 'bg-amber-50 border-amber-200 text-amber-800' : (checkedOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600'))">
                        <div class="flex items-center justify-between">
                            <span class="font-bold">Status Peringatan Bentrok &amp; Ketersediaan</span>
                            <button type="button" @click="cekBentrok()" class="underline font-semibold text-indigo-700">
                                <span x-show="!checking">Cek Sekarang</span>
                                <span x-show="checking">Memeriksa...</span>
                            </button>
                        </div>

                        <template x-if="conflicts.length > 0">
                            <ul class="list-disc list-inside space-y-0.5 font-medium">
                                <template x-for="c in conflicts" :key="c">
                                    <li x-text="c"></li>
                                </template>
                            </ul>
                        </template>

                        <template x-if="warnings.length > 0">
                            <div class="pt-1 border-t border-amber-200/70">
                                <p class="font-bold">Catatan Ketersediaan Dosen:</p>
                                <ul class="list-disc list-inside space-y-0.5 mt-0.5">
                                    <template x-for="w in warnings" :key="w">
                                        <li x-text="w"></li>
                                    </template>
                                </ul>
                            </div>
                        </template>

                        <template x-if="checkedOk && conflicts.length === 0 && warnings.length === 0">
                            <p class="font-semibold">✓ Jadwal bebas bentrok dan sesuai ketersediaan dosen.</p>
                        </template>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Penjadwalan</label>
                        <textarea name="catatan_penjadwalan" rows="2" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
                    </div>

                    <button type="submit" :disabled="conflicts.length > 0"
                            :class="conflicts.length > 0 ? 'opacity-50 cursor-not-allowed bg-slate-400' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="w-full py-2.5 rounded-xl text-white text-sm font-semibold transition">
                        Tetapkan Jadwal Sidang
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
