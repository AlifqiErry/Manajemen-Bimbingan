@extends('layouts.app')

@section('title', 'Manajemen Pengguna — SIMTA')
@section('header', 'Manajemen Data Pengguna')

@section('content')
<div x-data="{ openTambah: false, editId: null }">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, NIM/NIDN..."
                   class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            <select name="role" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Peran</option>
                <option value="mahasiswa" @selected($role === 'mahasiswa')>Mahasiswa</option>
                <option value="dosen" @selected($role === 'dosen')>Dosen</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold">Filter</button>
        </form>
        <button @click="openTambah = true" type="button"
                class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            + Tambah Pengguna
        </button>
    </div>

    <!-- Modal Tambah -->
    <div x-show="openTambah" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60">
        <div @click.away="openTambah = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
            <h3 class="text-lg font-bold text-slate-900">Tambah Pengguna Baru</h3>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Peran</label>
                        <select name="role" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">NIM / NIDN</label>
                        <input type="text" name="nim_nidn" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Program Studi</label>
                        <input type="text" name="prodi" value="Teknik Informatika" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kuota Bimbingan (Dosen)</label>
                        <input type="number" name="kuota_bimbingan" value="10" min="1" max="50" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi</label>
                        <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openTambah = false" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 font-semibold">
                <tr>
                    <th class="px-5 py-3.5 text-left">Nama &amp; Email</th>
                    <th class="px-5 py-3.5 text-left">Peran</th>
                    <th class="px-5 py-3.5 text-left">NIM / NIDN</th>
                    <th class="px-5 py-3.5 text-left">Prodi</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $u->name }}</div>
                            <div class="text-xs text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                                {{ $u->isAdmin() ? 'bg-amber-50 text-amber-700' : ($u->isDosen() ? 'bg-emerald-50 text-emerald-700' : 'bg-sky-50 text-sky-700') }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-700">{{ $u->nim_nidn ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $u->prodi ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <button @click="editId = {{ $u->id }}" type="button" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</button>
                            @if(auth()->id() !== $u->id)
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            @endif

                            <!-- Modal Edit -->
                            <div x-show="editId === {{ $u->id }}" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 text-left">
                                <div @click.away="editId = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                                    <h3 class="text-base font-bold text-slate-900">Edit Pengguna: {{ $u->name }}</h3>
                                    <form method="POST" action="{{ route('admin.users.update', $u) }}" class="space-y-3">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama</label>
                                            <input type="text" name="name" value="{{ $u->name }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        </div>
                                        <div class="grid sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                                                <input type="email" name="email" value="{{ $u->email }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Peran</label>
                                                <select name="role" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                                                    <option value="mahasiswa" @selected($u->role === 'mahasiswa')>Mahasiswa</option>
                                                    <option value="dosen" @selected($u->role === 'dosen')>Dosen</option>
                                                    <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="grid sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">NIM / NIDN</label>
                                                <input type="text" name="nim_nidn" value="{{ $u->nim_nidn }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Prodi</label>
                                                <input type="text" name="prodi" value="{{ $u->prodi }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                        </div>
                                        <div class="grid sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Kuota Bimbingan</label>
                                                <input type="number" name="kuota_bimbingan" value="{{ $u->kuota_bimbingan }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-600 mb-1">Password Baru (opsional)</label>
                                                <input type="password" name="password" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                            </div>
                                        </div>
                                        <div class="flex justify-end gap-2 pt-2">
                                            <button @click="editId = null" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                                            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Simpan Perubahan</button>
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
        @if($users->hasPages())
            <div class="px-5 py-3 border-t border-slate-200">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
