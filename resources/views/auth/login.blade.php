@extends('layouts.guest')

@section('title', 'Masuk — SIMTA')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-100 via-indigo-50/40 to-slate-100">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-600/25">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21.5a12.083 12.083 0 01-6.16-10.922L12 14z"/>
                    </svg>
                </div>
                <span class="text-xl font-extrabold text-slate-900">SIMTA</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 mt-4">Masuk ke Akun Anda</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola bimbingan tugas akhir dan jadwal sidang.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            @if($errors->any())
                <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Akademik</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden"
                           placeholder="nama@kampus.ac.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-hidden"
                           placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Ingat saya
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-sm shadow-indigo-600/20 transition">
                    Masuk
                </button>
            </form>

            <!-- Quick demo accounts -->
            <div class="mt-6 pt-5 border-t border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Akun Demo Cepat (Password: password)</p>
                <div class="grid grid-cols-3 gap-2 text-xs">
                    <button type="button" onclick="fillDemo('admin@simta.ac.id')"
                            class="px-2.5 py-2 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold border border-amber-200 transition">
                        Admin TA
                    </button>
                    <button type="button" onclick="fillDemo('budi.dosen@simta.ac.id')"
                            class="px-2.5 py-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-semibold border border-emerald-200 transition">
                        Dosen
                    </button>
                    <button type="button" onclick="fillDemo('andi.mhs@simta.ac.id')"
                            class="px-2.5 py-2 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-800 font-semibold border border-sky-200 transition">
                        Mahasiswa
                    </button>
                </div>
            </div>
        </div>

        <p class="text-center text-sm text-slate-600">
            Mahasiswa baru?
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Daftar Akun</a>
        </p>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
