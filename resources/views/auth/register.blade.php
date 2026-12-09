@extends('layouts.guest')

@section('title', 'Daftar Mahasiswa — SIMTA')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-100 via-indigo-50/40 to-slate-100">
    <div class="w-full max-w-lg space-y-6">
        <div class="text-center">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-xl font-extrabold text-slate-900">SIMTA</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-2">Registrasi Akun Mahasiswa</h1>
            <p class="text-sm text-slate-500 mt-1">Buat akun untuk mengajukan judul dan bimbingan tugas akhir.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            @if($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input name="name" type="text" value="{{ old('name') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden"
                           placeholder="Contoh: Raka Pratama">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIM</label>
                        <input name="nim_nidn" type="text" value="{{ old('nim_nidn') }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden"
                               placeholder="210101001">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Program Studi</label>
                        <select name="prodi" required
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden">
                            <option value="Teknik Informatika" @selected(old('prodi') === 'Teknik Informatika')>Teknik Informatika</option>
                            <option value="Sistem Informasi" @selected(old('prodi') === 'Sistem Informasi')>Sistem Informasi</option>
                            <option value="Teknik Komputer" @selected(old('prodi') === 'Teknik Komputer')>Teknik Komputer</option>
                        </select>
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden"
                               placeholder="raka@simta.ac.id">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. WhatsApp / HP</label>
                        <input name="no_hp" type="text" value="{{ old('no_hp') }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden"
                               placeholder="08123456789">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <input name="password" type="password" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                        <input name="password_confirmation" type="password" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm transition">
                    Buat Akun Mahasiswa
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-slate-600">
            Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Masuk</a>
        </p>
    </div>
</div>
@endsection
