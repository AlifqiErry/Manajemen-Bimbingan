<?php

namespace App\Http\Controllers;

use App\Models\PenilaianSidang;
use App\Models\Ruangan;
use App\Models\Sidang;
use App\Models\TugasAkhir;
use App\Models\User;
use App\Services\JadwalSidangService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SidangController extends Controller
{
    public function __construct(private readonly JadwalSidangService $jadwalService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');
        $search = $request->query('q');

        $query = Sidang::with([
            'mahasiswa',
            'tugasAkhir.pembimbing1',
            'tugasAkhir.pembimbing2',
            'ruangan',
            'ketuaPenguji',
            'anggotaPenguji',
            'penilaians.dosen',
        ]);

        if ($user->isMahasiswa()) {
            $query->where('mahasiswa_id', $user->id);
        } elseif ($user->isDosen()) {
            $query->where(function ($q) use ($user) {
                $q->where('ketua_penguji_id', $user->id)
                    ->orWhere('anggota_penguji_id', $user->id)
                    ->orWhereHas('tugasAkhir', function ($sub) use ($user) {
                        $sub->where('pembimbing1_id', $user->id)
                            ->orWhere('pembimbing2_id', $user->id);
                    });
            });
        }

        $sidangs = $query
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('mahasiswa', fn ($m) => $m->where('name', 'like', "%{$search}%")->orWhere('nim_nidn', 'like', "%{$search}%"))
                        ->orWhereHas('tugasAkhir', fn ($t) => $t->where('judul', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("CASE WHEN status = 'diajukan' THEN 0 WHEN status = 'terjadwal' THEN 1 ELSE 2 END")
            ->orderBy('tanggal_sidang')
            ->paginate(10)
            ->withQueryString();

        $tugasAkhirAktif = $user->isMahasiswa()
            ? TugasAkhir::with(['pembimbing1', 'pembimbing2', 'sidangTerakhir'])
                ->where('mahasiswa_id', $user->id)
                ->where('status', 'disetujui')
                ->latest()
                ->first()
            : null;

        $ruangans = $user->isAdmin() ? Ruangan::active()->orderBy('kode')->get() : collect();
        $dosens = $user->isAdmin() ? User::dosen()->orderBy('name')->get() : collect();

        return view('sidang.index', compact('sidangs', 'status', 'search', 'tugasAkhirAktif', 'ruangans', 'dosens'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa(), 403);

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $user->id)
            ->where('status', 'disetujui')
            ->latest()
            ->first();

        if (! $tugasAkhir || ! $tugasAkhir->isLayakSidang()) {
            return back()->with('error', 'Anda belum memenuhi semua syarat kelayakan pendaftaran sidang akhir.');
        }

        $hasActiveSidang = Sidang::where('tugas_akhir_id', $tugasAkhir->id)
            ->whereIn('status', ['diajukan', 'terjadwal', 'lulus', 'lulus_revisi', 'selesai'])
            ->exists();

        if ($hasActiveSidang) {
            return back()->with('error', 'Pendaftaran sidang untuk tugas akhir ini sudah ada atau telah selesai.');
        }

        $validated = $request->validate([
            'berkas_naskah' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:15360'],
            'berkas_pendukung' => ['nullable', 'file', 'mimes:pdf,zip', 'max:10240'],
        ]);

        $naskahPath = $request->file('berkas_naskah')->store('sidang/naskah', 'local');
        $pendukungPath = $request->hasFile('berkas_pendukung')
            ? $request->file('berkas_pendukung')->store('sidang/pendukung', 'local')
            : null;

        Sidang::create([
            'tugas_akhir_id' => $tugasAkhir->id,
            'mahasiswa_id' => $user->id,
            'berkas_naskah' => $naskahPath,
            'berkas_pendukung' => $pendukungPath,
            'status' => 'diajukan',
        ]);

        return back()->with('success', 'Pendaftaran sidang akhir berhasil dikirim. Menunggu penjadwalan oleh Koordinator TA.');
    }

    public function jadwalkan(Request $request, Sidang $sidang): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($request->input('aksi') === 'tolak') {
            $request->validate(['catatan_penjadwalan' => ['required', 'string', 'max:1000']]);
            $sidang->update([
                'status' => 'ditolak',
                'catatan_penjadwalan' => $request->input('catatan_penjadwalan'),
            ]);

            return back()->with('success', 'Pendaftaran sidang ditolak dengan catatan perbaikan.');
        }

        $validated = $request->validate([
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'ketua_penguji_id' => ['required', 'exists:users,id'],
            'anggota_penguji_id' => ['nullable', 'exists:users,id'],
            'tanggal_sidang' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'catatan_penjadwalan' => ['nullable', 'string', 'max:1000'],
        ]);

        $conflicts = $this->jadwalService->cekBentrok([
            ...$validated,
            'tugas_akhir_id' => $sidang->tugas_akhir_id,
        ], $sidang->id);

        if (! empty($conflicts)) {
            return back()->withErrors(['jadwal' => $conflicts])->withInput();
        }

        $sidang->update([
            'ruangan_id' => $validated['ruangan_id'],
            'ketua_penguji_id' => $validated['ketua_penguji_id'],
            'anggota_penguji_id' => ! empty($validated['anggota_penguji_id']) ? $validated['anggota_penguji_id'] : null,
            'tanggal_sidang' => $validated['tanggal_sidang'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'catatan_penjadwalan' => $validated['catatan_penjadwalan'] ?? null,
            'status' => 'terjadwal',
        ]);

        return back()->with('success', 'Jadwal sidang akhir berhasil ditetapkan tanpa bentrok.');
    }

    public function cekBentrokJson(Request $request): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $payload = $request->only([
            'tugas_akhir_id',
            'tanggal_sidang',
            'jam_mulai',
            'jam_selesai',
            'ruangan_id',
            'ketua_penguji_id',
            'anggota_penguji_id',
        ]);

        $conflicts = $this->jadwalService->cekBentrok(
            $payload,
            $request->integer('ignore_sidang_id') ?: null
        );

        $warnings = $this->jadwalService->cekKetersediaanDosen($payload);

        return response()->json([
            'ok' => empty($conflicts),
            'conflicts' => $conflicts,
            'warnings' => $warnings,
        ]);
    }

    public function pendaftaran(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa(), 403);

        $tugasAkhirAktif = TugasAkhir::with([
            'pembimbing1',
            'pembimbing2',
            'sidangTerakhir.ruangan',
            'sidangTerakhir.ketuaPenguji',
            'sidangTerakhir.anggotaPenguji',
        ])
            ->where('mahasiswa_id', $user->id)
            ->where('status', 'disetujui')
            ->latest()
            ->first();

        $riwayatSidang = Sidang::with(['ruangan', 'ketuaPenguji', 'anggotaPenguji', 'tugasAkhir'])
            ->where('mahasiswa_id', $user->id)
            ->latest()
            ->get();

        return view('sidang.pendaftaran', compact('tugasAkhirAktif', 'riwayatSidang'));
    }

    public function penjadwalan(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $bulanParam = $request->query('bulan', now()->format('Y-m'));
        $bulanAwal = \Carbon\Carbon::createFromFormat('Y-m', $bulanParam)->startOfMonth();
        $bulanAkhir = $bulanAwal->copy()->endOfMonth();

        $sidangBulanIni = Sidang::with(['mahasiswa', 'tugasAkhir.pembimbing1', 'tugasAkhir.pembimbing2', 'ruangan', 'ketuaPenguji', 'anggotaPenguji'])
            ->where('status', 'terjadwal')
            ->whereBetween('tanggal_sidang', [$bulanAwal->toDateString(), $bulanAkhir->toDateString()])
            ->orderBy('tanggal_sidang')
            ->orderBy('jam_mulai')
            ->get()
            ->groupBy(fn ($item) => $item->tanggal_sidang?->toDateString());

        $antreanSidang = Sidang::with(['mahasiswa', 'tugasAkhir.pembimbing1', 'tugasAkhir.pembimbing2'])
            ->where('status', 'diajukan')
            ->latest()
            ->get();

        $sidangTerjadwal = Sidang::with(['mahasiswa', 'tugasAkhir.pembimbing1', 'ruangan', 'ketuaPenguji', 'anggotaPenguji'])
            ->where('status', 'terjadwal')
            ->orderBy('tanggal_sidang')
            ->orderBy('jam_mulai')
            ->get();

        $ruangans = Ruangan::active()->orderBy('kode')->get();
        $dosens = User::dosen()->with('ketersediaans')->orderBy('name')->get();

        return view('sidang.penjadwalan', compact(
            'bulanAwal',
            'sidangBulanIni',
            'antreanSidang',
            'sidangTerjadwal',
            'ruangans',
            'dosens'
        ));
    }

    public function penilaianIndex(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $sidangs = Sidang::with([
            'mahasiswa',
            'tugasAkhir.pembimbing1',
            'tugasAkhir.pembimbing2',
            'ruangan',
            'ketuaPenguji',
            'anggotaPenguji',
            'penilaians',
        ])
            ->where(function ($q) use ($user) {
                $q->where('ketua_penguji_id', $user->id)
                    ->orWhere('anggota_penguji_id', $user->id)
                    ->orWhereHas('tugasAkhir', fn ($sub) => $sub->where('pembimbing1_id', $user->id)->orWhere('pembimbing2_id', $user->id));
            })
            ->whereIn('status', ['terjadwal', 'selesai', 'lulus', 'lulus_revisi', 'tidak_lulus'])
            ->orderByRaw("CASE WHEN status = 'terjadwal' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_sidang')
            ->get();

        return view('sidang.penilaian_index', compact('sidangs'));
    }

    public function penilaianShow(Request $request, Sidang $sidang): View
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $sidang->load([
            'mahasiswa',
            'tugasAkhir.pembimbing1',
            'tugasAkhir.pembimbing2',
            'ruangan',
            'ketuaPenguji',
            'anggotaPenguji',
            'penilaians.dosen',
        ]);

        $peran = $sidang->peranDosen($user->id);
        abort_unless($peran !== null, 403);

        $nilaiSaya = $sidang->penilaians->firstWhere('dosen_id', $user->id);

        return view('sidang.penilaian_form', compact('sidang', 'peran', 'nilaiSaya'));
    }

    public function simpanNilai(Request $request, Sidang $sidang): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $sidang->load('tugasAkhir');
        $peran = $sidang->peranDosen($user->id);
        abort_unless($peran !== null, 403, 'Anda tidak terdaftar pada tim penguji atau pembimbing sidang ini.');

        $validated = $request->validate([
            'nilai_presentasi' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_penguasaan' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_metodologi' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_penulisan' => ['required', 'numeric', 'min:0', 'max:100'],
            'rekomendasi' => ['required', Rule::in(['lulus', 'lulus_revisi', 'tidak_lulus'])],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $total = PenilaianSidang::hitungNilaiTotal(
            (float) $validated['nilai_presentasi'],
            (float) $validated['nilai_penguasaan'],
            (float) $validated['nilai_metodologi'],
            (float) $validated['nilai_penulisan']
        );

        PenilaianSidang::updateOrCreate(
            ['sidang_id' => $sidang->id, 'dosen_id' => $user->id],
            [
                'peran' => $peran,
                'nilai_presentasi' => $validated['nilai_presentasi'],
                'nilai_penguasaan' => $validated['nilai_penguasaan'],
                'nilai_metodologi' => $validated['nilai_metodologi'],
                'nilai_penulisan' => $validated['nilai_penulisan'],
                'nilai_total' => $total,
                'rekomendasi' => $validated['rekomendasi'],
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        $this->jadwalService->rekapNilai($sidang);

        return back()->with('success', "Penilaian sidang Anda berhasil disimpan (Nilai Total: {$total}).");
    }

    public function finalisasi(Request $request, Sidang $sidang): RedirectResponse
    {
        $user = $request->user();
        $sidang->load('tugasAkhir');

        $allowed = $user->isAdmin() || ($user->isDosen() && $sidang->ketua_penguji_id === $user->id);
        abort_unless($allowed, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['lulus', 'lulus_revisi', 'tidak_lulus'])],
            'catatan_revisi' => ['nullable', 'string', 'max:3000'],
            'batas_revisi' => ['nullable', 'date'],
        ]);

        $this->jadwalService->rekapNilai($sidang);
        $sidang->refresh();

        $sidang->update([
            'status' => $validated['status'],
            'catatan_revisi' => $validated['catatan_revisi'] ?? null,
            'batas_revisi' => $validated['batas_revisi'] ?? null,
        ]);

        return back()->with('success', 'Status kelulusan sidang akhir berhasil difinalisasi.');
    }

    public function beritaAcara(Request $request, Sidang $sidang): View
    {
        $user = $request->user();
        $sidang->load([
            'mahasiswa',
            'tugasAkhir.pembimbing1',
            'tugasAkhir.pembimbing2',
            'ruangan',
            'ketuaPenguji',
            'anggotaPenguji',
            'penilaians.dosen',
        ]);

        $allowed = $user->isAdmin()
            || ($user->isMahasiswa() && $sidang->mahasiswa_id === $user->id)
            || ($user->isDosen() && in_array($user->id, $sidang->timDosenIds(), true));

        abort_unless($allowed, 403);

        return view('sidang.berita_acara', compact('sidang'));
    }

    public function downloadBerkas(Request $request, Sidang $sidang, string $jenis): StreamedResponse
    {
        $user = $request->user();
        $sidang->load('tugasAkhir');

        $allowed = $user->isAdmin()
            || ($user->isMahasiswa() && $sidang->mahasiswa_id === $user->id)
            || ($user->isDosen() && in_array($user->id, $sidang->timDosenIds(), true));

        abort_unless($allowed, 403);

        $path = $jenis === 'pendukung' ? $sidang->berkas_pendukung : $sidang->berkas_naskah;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas sidang tidak ditemukan.');
        }

        return Storage::disk('local')->download($path);
    }
}
