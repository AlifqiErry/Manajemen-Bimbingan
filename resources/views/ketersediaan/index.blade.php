@extends('layouts.app')

@section('title', 'Ketersediaan Waktu Dosen — SIMTA')
@section('header', 'Ketersediaan Waktu Dosen')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    @if(auth()->user()->isDosen() || auth()->user()->isAdmin())
        <!-- Form Tambah Slot -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs h-fit"
             x-data="{ tipe: 'rutin' }">
            <h2 class="text-base font-bold text-slate-900 mb-1">Tambah Slot Ketersediaan</h2>
            <p class="text-xs text-slate-500 mb-4">Tentukan slot waktu luang atau waktu berhalangan untuk bimbingan dan sidang akhir.</p>

            <form method="POST" action="{{ route('ketersediaan.store') }}" class="space-y-3.5">
                @csrf
                @if(auth()->user()->isAdmin())
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Dosen</label>
                        <select name="dosen_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            @foreach($dosens as $d)
                                <option value="{{ $d->id }}" @selected((string)$dosenFilter === (string)$d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe Jadwal</label>
                    <select name="tipe_jadwal" x-model="tipe" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        <option value="rutin">Rutin Mingguan (Setiap Hari Tertentu)</option>
                        <option value="tanggal">Tanggal Spesifik</option>
                    </select>
                </div>

                <div x-show="tipe === 'rutin'">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Hari</label>
                    <select name="hari_ke" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                        @foreach(\App\Models\KetersediaanDosen::HARI_MAP as $num => $namaHari)
                            <option value="{{ $num }}">{{ $namaHari }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="tipe === 'tanggal'" x-cloak>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ now()->addDays(2)->toDateString() }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="09:00" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" value="12:00" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Peruntukan</label>
                        <select name="untuk_kegiatan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="semua">Bimbingan &amp; Sidang</option>
                            <option value="bimbingan">Khusus Bimbingan</option>
                            <option value="sidang">Khusus Sidang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status Slot</label>
                        <select name="status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="tersedia">Tersedia</option>
                            <option value="tidak_tersedia">Tidak Tersedia (Berhalangan)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan / Lokasi (Opsional)</label>
                    <input type="text" name="catatan" placeholder="Contoh: Ruang Dosen Lt. 2 / Online"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                    Simpan Slot Waktu
                </button>
            </form>
        </div>
    @endif

    <!-- Daftar Slot -->
    <div class="{{ (auth()->user()->isDosen() || auth()->user()->isAdmin()) ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-4">
        @if(auth()->user()->isAdmin())
            <form method="GET" action="{{ route('ketersediaan.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-wrap items-center gap-3">
                <select name="dosen_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white flex-1 min-w-[200px]">
                    <option value="">Semua Dosen</option>
                    @foreach($dosens as $d)
                        <option value="{{ $d->id }}" @selected((string)$dosenFilter === (string)$d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">Filter Dosen</button>
            </form>
        @elseif(auth()->user()->isMahasiswa())
            <div class="rounded-2xl bg-indigo-50 border border-indigo-200 p-4 text-sm text-indigo-900">
                Berikut adalah jadwal ketersediaan waktu dari <strong>Dosen Pembimbing</strong> Anda sebagai referensi saat mengajukan jadwal bimbingan.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Daftar Slot Ketersediaan Dosen</h2>
                <span class="text-xs font-semibold text-slate-500">{{ $slots->count() }} slot tercatat</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-slate-600 font-semibold">
                    <tr>
                        @if(!auth()->user()->isDosen())
                            <th class="px-5 py-3 text-left">Dosen</th>
                        @endif
                        <th class="px-5 py-3 text-left">Hari / Tanggal</th>
                        <th class="px-5 py-3 text-left">Jam</th>
                        <th class="px-5 py-3 text-left">Kegiatan</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        @if(auth()->user()->isDosen() || auth()->user()->isAdmin())
                            <th class="px-5 py-3 text-right">Aksi</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @forelse($slots as $slot)
                        <tr class="hover:bg-slate-50/70">
                            @if(!auth()->user()->isDosen())
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $slot->dosen?->name }}</td>
                            @endif
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $slot->namaHari() }}</div>
                                <div class="text-xs text-slate-400">{{ $slot->tipe_jadwal === 'rutin' ? 'Rutin Mingguan' : 'Tanggal Khusus' }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-bold text-slate-800">{{ $slot->jam_mulai }} – {{ $slot->jam_selesai }}</span>
                                @if($slot->catatan)
                                    <div class="text-xs text-slate-500">{{ $slot->catatan }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-indigo-700">{{ $slot->labelKegiatan() }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $slot->status === 'tersedia' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $slot->status === 'tersedia' ? 'Tersedia' : 'Tidak Tersedia' }}
                                </span>
                            </td>
                            @if(auth()->user()->isDosen() || auth()->user()->isAdmin())
                                <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <form method="POST" action="{{ route('ketersediaan.toggle', $slot) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-indigo-600 hover:underline">
                                            Ubah Status
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('ketersediaan.destroy', $slot) }}" class="inline" onsubmit="return confirm('Hapus slot ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada slot ketersediaan waktu yang tercatat.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
