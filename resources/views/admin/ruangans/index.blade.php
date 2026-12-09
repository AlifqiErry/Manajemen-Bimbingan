@extends('layouts.app')

@section('title', 'Ruang Sidang — SIMTA')
@section('header', 'Manajemen Ruang Sidang')

@section('content')
<div x-data="{ openTambah: false, editId: null }">
    <div class="flex justify-end">
        <button @click="openTambah = true" type="button"
                class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm">
            + Tambah Ruang Sidang
        </button>
    </div>

    <!-- Modal Tambah -->
    <div x-show="openTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="openTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Tambah Ruang Sidang</h3>
            <form method="POST" action="{{ route('admin.ruangans.store') }}" class="space-y-3">
                @csrf
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Ruangan</label>
                        <input type="text" name="kode" required placeholder="RS-01" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe</label>
                        <select name="tipe" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="offline">Offline (Tatap Muka)</option>
                            <option value="online">Online (Virtual)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Ruangan</label>
                    <input type="text" name="nama" required placeholder="Ruang Sidang Utama Lt. 3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Gedung / Lokasi</label>
                        <input type="text" name="gedung" placeholder="Gedung Teknik" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kapasitas</label>
                        <input type="number" name="kapasitas" value="15" min="1" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Link Meeting (jika Online)</label>
                    <input type="text" name="link_meeting" placeholder="https://meet.google.com/..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-indigo-600">
                    Ruangan aktif digunakan
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openTambah = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="mt-4 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 font-semibold">
                <tr>
                    <th class="px-5 py-3.5 text-left">Kode &amp; Nama</th>
                    <th class="px-5 py-3.5 text-left">Lokasi / Link</th>
                    <th class="px-5 py-3.5 text-left">Tipe</th>
                    <th class="px-5 py-3.5 text-left">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @foreach($ruangans as $r)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $r->nama }}</div>
                            <div class="text-xs text-slate-500">{{ $r->kode }} · Kapasitas {{ $r->kapasitas }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            <div>{{ $r->gedung ?? '-' }}</div>
                            @if($r->link_meeting)
                                <div class="text-indigo-600 truncate max-w-xs">{{ $r->link_meeting }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold uppercase">{{ $r->tipe }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $r->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $r->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <button @click="editId = {{ $r->id }}" type="button" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</button>
                            <form method="POST" action="{{ route('admin.ruangans.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus ruangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>

                            <!-- Modal Edit -->
                            <div x-show="editId === {{ $r->id }}" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 text-left">
                                <div @click.away="editId = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                                    <h3 class="text-base font-bold text-slate-900">Edit Ruang Sidang</h3>
                                    <form method="POST" action="{{ route('admin.ruangans.update', $r) }}" class="space-y-3">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kode</label>
                                                <input type="text" name="kode" value="{{ $r->kode }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe</label>
                                                <select name="tipe" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                                    <option value="offline" @selected($r->tipe === 'offline')>Offline</option>
                                                    <option value="online" @selected($r->tipe === 'online')>Online</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama</label>
                                            <input type="text" name="nama" value="{{ $r->nama }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        </div>
                                        <div class="grid sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Gedung</label>
                                                <input type="text" name="gedung" value="{{ $r->gedung }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kapasitas</label>
                                                <input type="number" name="kapasitas" value="{{ $r->kapasitas }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-600 mb-1">Link Meeting</label>
                                            <input type="text" name="link_meeting" value="{{ $r->link_meeting }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        </div>
                                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                                            <input type="checkbox" name="is_active" value="1" @checked($r->is_active) class="rounded border-slate-300 text-indigo-600">
                                            Aktif digunakan
                                        </label>
                                        <div class="flex justify-end gap-2 pt-2">
                                            <button @click="editId = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
