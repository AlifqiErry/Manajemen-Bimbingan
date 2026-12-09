<?php

namespace App\Http\Controllers;

use App\Models\Bimbingan;
use App\Models\Sidang;
use App\Models\TugasAkhir;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->gatherReportData($request);

        return view('laporan.index', $data);
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->gatherReportData($request);
        $data['generatedAt'] = now();

        $pdf = Pdf::loadView('laporan.pdf', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-bimbingan-sidang-' . now()->format('Ymd-His') . '.pdf');
    }

    private function gatherReportData(Request $request): array
    {
        $user = $request->user();
        $prodi = $request->query('prodi');
        $statusTa = $request->query('status_ta');
        $statusSidang = $request->query('status_sidang');

        $taQuery = TugasAkhir::with(['mahasiswa', 'pembimbing1', 'pembimbing2'])
            ->withCount(['bimbingans as bimbingan_acc_count' => fn ($q) => $q->where('status', 'selesai')]);

        $sidangQuery = Sidang::with([
            'mahasiswa',
            'tugasAkhir.pembimbing1',
            'ketuaPenguji',
            'anggotaPenguji',
            'ruangan',
        ]);

        if ($user->isDosen()) {
            $taQuery->where(function ($q) use ($user) {
                $q->where('pembimbing1_id', $user->id)
                    ->orWhere('pembimbing2_id', $user->id);
            });

            $sidangQuery->where(function ($q) use ($user) {
                $q->where('ketua_penguji_id', $user->id)
                    ->orWhere('anggota_penguji_id', $user->id)
                    ->orWhereHas('tugasAkhir', fn ($sub) => $sub->where('pembimbing1_id', $user->id)->orWhere('pembimbing2_id', $user->id));
            });
        } elseif ($user->isMahasiswa()) {
            $taQuery->where('mahasiswa_id', $user->id);
            $sidangQuery->where('mahasiswa_id', $user->id);
        }

        if ($prodi) {
            $taQuery->whereHas('mahasiswa', fn ($q) => $q->where('prodi', $prodi));
            $sidangQuery->whereHas('mahasiswa', fn ($q) => $q->where('prodi', $prodi));
        }

        if ($statusTa) {
            $taQuery->where('status', $statusTa);
        }

        if ($statusSidang) {
            $sidangQuery->where('status', $statusSidang);
        }

        $tugasAkhirs = $taQuery->latest()->get();
        $sidangs = $sidangQuery->orderByDesc('tanggal_sidang')->get();

        $dosens = $user->isAdmin()
            ? User::dosen()->orderBy('name')->get()->map(function (User $dosen) {
                $dosen->total_bimbingan_mhs = TugasAkhir::where('status', 'disetujui')
                    ->where(fn ($q) => $q->where('pembimbing1_id', $dosen->id)->orWhere('pembimbing2_id', $dosen->id))
                    ->count();
                $dosen->total_sesi_acc = Bimbingan::where('dosen_id', $dosen->id)->where('status', 'selesai')->count();
                $dosen->total_menguji = Sidang::where(fn ($q) => $q->where('ketua_penguji_id', $dosen->id)->orWhere('anggota_penguji_id', $dosen->id))->count();

                return $dosen;
            })
            : collect();

        $prodiList = User::whereNotNull('prodi')->distinct()->orderBy('prodi')->pluck('prodi');

        $ringkasan = [
            'total_ta' => $tugasAkhirs->count(),
            'ta_disetujui' => $tugasAkhirs->where('status', 'disetujui')->count(),
            'total_bimbingan_acc' => $tugasAkhirs->sum('bimbingan_acc_count'),
            'total_sidang' => $sidangs->count(),
            'sidang_lulus' => $sidangs->whereIn('status', ['lulus', 'lulus_revisi'])->count(),
            'rata_nilai' => $sidangs->whereNotNull('nilai_akhir')->avg('nilai_akhir'),
        ];

        return compact(
            'tugasAkhirs',
            'sidangs',
            'dosens',
            'prodiList',
            'prodi',
            'statusTa',
            'statusSidang',
            'ringkasan'
        );
    }
}
