@extends('layouts.guest')

@section('title', 'SIMTA — Manajemen Bimbingan & Penjadwalan Sidang Akhir')

@section('content')
<div class="min-h-screen flex flex-col">
    <!-- Navbar -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-md shadow-indigo-600/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21.5a12.083 12.083 0 01-6.16-10.922L12 14z"/>
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-slate-900 text-lg tracking-tight">SIMTA</span>
                    <span class="hidden sm:inline text-xs text-slate-500 ml-2 border-l border-slate-300 pl-2">Bimbingan &amp; Sidang Tugas Akhir</span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-slate-700 hover:bg-slate-100 text-sm font-semibold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm shadow-indigo-600/25 transition">
                        Daftar Mahasiswa
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/15 border border-indigo-400/30 text-indigo-200 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Platform Akademik Terintegrasi
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Kelola Bimbingan Tugas Akhir &amp; Jadwal Sidang Tanpa Bentrok.
                </h1>
                <p class="text-slate-300 text-base sm:text-lg max-w-2xl leading-relaxed">
                    Dari pengajuan judul, logbook konsultasi digital bersama dosen pembimbing, verifikasi kelayakan sidang otomatis, hingga penjadwalan ruang &amp; penilaian penguji dalam satu sistem.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                       class="px-6 py-3 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-semibold text-sm shadow-lg shadow-indigo-500/30 transition">
                        {{ auth()->check() ? 'Masuk ke Dashboard' : 'Mulai Sekarang' }}
                    </a>
                    <a href="#jadwal-sidang"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-semibold text-sm border border-white/15 transition">
                        Lihat Jadwal Sidang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs border border-white/10 p-5">
                    <p class="text-xs text-indigo-200 font-medium">Mahasiswa Aktif</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $stats['mahasiswa'] }}</p>
                    <p class="text-xs text-slate-300 mt-1">Terdaftar di sistem</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs border border-white/10 p-5">
                    <p class="text-xs text-indigo-200 font-medium">Dosen Pembimbing</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $stats['dosen'] }}</p>
                    <p class="text-xs text-slate-300 mt-1">Pembimbing &amp; penguji</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs border border-white/10 p-5">
                    <p class="text-xs text-emerald-200 font-medium">Bimbingan ACC</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $stats['bimbingan_selesai'] }}</p>
                    <p class="text-xs text-slate-300 mt-1">Pertemuan terverifikasi</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-xs border border-white/10 p-5">
                    <p class="text-xs text-amber-200 font-medium">Sidang Terjadwal</p>
                    <p class="text-3xl font-extrabold mt-1">{{ $stats['sidang_terjadwal'] }}</p>
                    <p class="text-xs text-slate-300 mt-1">Siap dilaksanakan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Sistem -->
    <section class="py-14 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl font-extrabold text-slate-900">Alur Terstruktur Tugas Akhir</h2>
                <p class="text-sm text-slate-500 mt-2">Setiap tahapan tercatat rapi dan transparan bagi mahasiswa, dosen, serta koordinator.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['01', 'Pengajuan Judul', 'Mahasiswa mengajukan topik, abstrak, dan proposal; Koordinator memverifikasi & menetapkan pembimbing.'],
                    ['02', 'Logbook Bimbingan', 'Penjadwalan konsultasi online/offline, unggah draft revisi, catatan dosen, dan kartu bimbingan siap cetak.'],
                    ['03', 'Validasi Syarat & ACC', 'Sistem memeriksa kecukupan jumlah pertemuan bimbingan dan persetujuan ACC layak sidang dari pembimbing.'],
                    ['04', 'Sidang Bebas Bentrok', 'Penjadwalan ruang, ketua & anggota penguji dengan deteksi bentrok waktu otomatis serta rekap nilai akhir.'],
                ] as [$num, $title, $desc])
                    <div class="rounded-2xl border border-slate-200 p-6 bg-slate-50/60 hover:bg-white hover:shadow-md transition">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-indigo-600 text-white text-xs font-bold">{{ $num }}</span>
                        <h3 class="text-base font-bold text-slate-900 mt-4">{{ $title }}</h3>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Jadwal Sidang Publik -->
    <section id="jadwal-sidang" class="py-14 flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900">Jadwal Sidang Akhir Terdekat</h2>
                    <p class="text-sm text-slate-500 mt-1">Informasi pelaksanaan sidang tugas akhir yang telah dijadwalkan.</p>
                </div>
                <a href="{{ route('login') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                    Masuk untuk detail lengkap &rarr;
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-slate-600 font-semibold">
                        <tr>
                            <th class="px-5 py-3.5 text-left">Tanggal &amp; Jam</th>
                            <th class="px-5 py-3.5 text-left">Mahasiswa</th>
                            <th class="px-5 py-3.5 text-left">Judul Tugas Akhir</th>
                            <th class="px-5 py-3.5 text-left">Tim Penguji &amp; Pembimbing</th>
                            <th class="px-5 py-3.5 text-left">Ruangan</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse($jadwalTerdekat as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-slate-900">{{ $item->tanggal_sidang?->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->jam_mulai }} – {{ $item->jam_selesai }} WIB</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-slate-900">{{ $item->mahasiswa?->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->mahasiswa?->nim_nidn }}</div>
                                </td>
                                <td class="px-5 py-4 max-w-md">
                                    <p class="font-medium text-slate-800 line-clamp-2">{{ $item->tugasAkhir?->judul }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600 space-y-0.5">
                                    <div><span class="font-semibold">P1:</span> {{ $item->tugasAkhir?->pembimbing1?->name ?? '-' }}</div>
                                    <div><span class="font-semibold">Penguji 1:</span> {{ $item->ketuaPenguji?->name ?? '-' }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                        {{ $item->ruangan?->nama ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada jadwal sidang akhir terdekat yang dipublikasikan.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} SIMTA — Sistem Manajemen Bimbingan Tugas Akhir &amp; Penjadwalan Sidang Akhir. <br>
        Rekayasa Perangkat Lunak | Kelompok 11 | Muhammad Faqih Azzaidi - 202343502334 | Alifqi Erry Saputra - 202343502340 | Jihadin Falah Sadi Permana - 202343502350
    </footer>
</div>
@endsection
