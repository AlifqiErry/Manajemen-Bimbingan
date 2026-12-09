<?php

namespace App\Http\Controllers;

use App\Models\Bimbingan;
use App\Models\Ruangan;
use App\Models\Sidang;
use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function landing(): View
    {
        $jadwalTerdekat = Sidang::with(['mahasiswa', 'tugasAkhir.pembimbing1', 'ketuaPenguji', 'ruangan'])
            ->where('status', 'terjadwal')
            ->whereDate('tanggal_sidang', '>=', now()->toDateString())
            ->orderBy('tanggal_sidang')
            ->orderBy('jam_mulai')
            ->limit(6)
            ->get();

        $stats = [
            'mahasiswa' => User::mahasiswa()->count(),
            'dosen' => User::dosen()->count(),
            'bimbingan_selesai' => Bimbingan::where('status', 'selesai')->count(),
            'sidang_terjadwal' => Sidang::where('status', 'terjadwal')->count(),
        ];

        return view('landing', compact('jadwalTerdekat', 'stats'));
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        return match ($user->role) {
            User::ROLE_ADMIN => $this->adminDashboard(),
            User::ROLE_DOSEN => $this->dosenDashboard($user),
            default => $this->mahasiswaDashboard($user),
        };
    }

    private function adminDashboard(): View
    {
        $stats = [
            'total_mahasiswa' => User::mahasiswa()->count(),
            'total_dosen' => User::dosen()->count(),
            'ta_menunggu' => TugasAkhir::where('status', 'menunggu')->count(),
            'ta_disetujui' => TugasAkhir::where('status', 'disetujui')->count(),
            'bimbingan_bulan_ini' => Bimbingan::whereMonth('tanggal_bimbingan', now()->month)
                ->whereYear('tanggal_bimbingan', now()->year)
                ->count(),
            'sidang_diajukan' => Sidang::where('status', 'diajukan')->count(),
            'sidang_terjadwal' => Sidang::where('status', 'terjadwal')->count(),
            'ruangan_aktif' => Ruangan::active()->count(),
        ];

        $taMenunggu = TugasAkhir::with('mahasiswa')
            ->whereIn('status', ['menunggu', 'revisi'])
            ->latest()
            ->limit(5)
            ->get();

        $sidangMenunggu = Sidang::with(['mahasiswa', 'tugasAkhir.pembimbing1'])
            ->where('status', 'diajukan')
            ->latest()
            ->limit(5)
            ->get();

        $sidangMendatang = Sidang::with(['mahasiswa', 'tugasAkhir', 'ruangan', 'ketuaPenguji', 'anggotaPenguji'])
            ->where('status', 'terjadwal')
            ->orderBy('tanggal_sidang')
            ->orderBy('jam_mulai')
            ->limit(6)
            ->get();

        return view('dashboard.admin', compact('stats', 'taMenunggu', 'sidangMenunggu', 'sidangMendatang'));
    }

    private function dosenDashboard(User $dosen): View
    {
        $mahasiswaBimbingan = TugasAkhir::with(['mahasiswa', 'pembimbing1', 'pembimbing2'])
            ->where('status', 'disetujui')
            ->where(function ($q) use ($dosen) {
                $q->where('pembimbing1_id', $dosen->id)
                    ->orWhere('pembimbing2_id', $dosen->id);
            })
            ->get();

        $bimbinganMenunggu = Bimbingan::with(['mahasiswa', 'tugasAkhir'])
            ->where('dosen_id', $dosen->id)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->orderBy('tanggal_bimbingan')
            ->orderBy('jam_mulai')
            ->limit(8)
            ->get();

        $sidangTerkait = Sidang::with(['mahasiswa', 'tugasAkhir.pembimbing1', 'tugasAkhir.pembimbing2', 'ketuaPenguji', 'anggotaPenguji', 'ruangan', 'penilaians'])
            ->where(function ($q) use ($dosen) {
                $q->where('ketua_penguji_id', $dosen->id)
                    ->orWhere('anggota_penguji_id', $dosen->id)
                    ->orWhereHas('tugasAkhir', function ($sub) use ($dosen) {
                        $sub->where('pembimbing1_id', $dosen->id)
                            ->orWhere('pembimbing2_id', $dosen->id);
                    });
            })
            ->whereIn('status', ['terjadwal', 'selesai', 'lulus', 'lulus_revisi'])
            ->orderBy('tanggal_sidang')
            ->orderBy('jam_mulai')
            ->limit(6)
            ->get();

        $stats = [
            'mahasiswa_bimbingan' => $mahasiswaBimbingan->count(),
            'kuota' => $dosen->kuota_bimbingan,
            'bimbingan_menunggu' => Bimbingan::where('dosen_id', $dosen->id)->where('status', 'menunggu')->count(),
            'bimbingan_selesai' => Bimbingan::where('dosen_id', $dosen->id)->where('status', 'selesai')->count(),
            'sidang_mendatang' => Sidang::where('status', 'terjadwal')
                ->where(function ($q) use ($dosen) {
                    $q->where('ketua_penguji_id', $dosen->id)
                        ->orWhere('anggota_penguji_id', $dosen->id)
                        ->orWhereHas('tugasAkhir', fn ($sub) => $sub->where('pembimbing1_id', $dosen->id)->orWhere('pembimbing2_id', $dosen->id));
                })
                ->count(),
        ];

        return view('dashboard.dosen', compact('stats', 'mahasiswaBimbingan', 'bimbinganMenunggu', 'sidangTerkait', 'dosen'));
    }

    private function mahasiswaDashboard(User $mahasiswa): View
    {
        $tugasAkhir = TugasAkhir::with(['pembimbing1', 'pembimbing2', 'sidangTerakhir.ruangan', 'sidangTerakhir.ketuaPenguji', 'sidangTerakhir.anggotaPenguji'])
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->first();

        $bimbinganTerbaru = $tugasAkhir
            ? $tugasAkhir->bimbingans()->with('dosen')->latest('tanggal_bimbingan')->limit(5)->get()
            : collect();

        $jumlahSelesai = $tugasAkhir ? $tugasAkhir->jumlahBimbinganSelesai() : 0;
        $minimalBimbingan = $tugasAkhir?->minimal_bimbingan ?? 8;
        $persen = $tugasAkhir ? $tugasAkhir->persenProgresBimbingan() : 0;
        $sidang = $tugasAkhir?->sidangTerakhir;

        return view('dashboard.mahasiswa', compact(
            'tugasAkhir',
            'bimbinganTerbaru',
            'jumlahSelesai',
            'minimalBimbingan',
            'persen',
            'sidang'
        ));
    }
}
