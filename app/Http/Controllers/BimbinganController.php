<?php

namespace App\Http\Controllers;

use App\Models\Bimbingan;
use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BimbinganController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');
        $search = $request->query('q');

        $query = Bimbingan::with(['mahasiswa', 'dosen', 'tugasAkhir']);

        if ($user->isMahasiswa()) {
            $query->where('mahasiswa_id', $user->id);
        } elseif ($user->isDosen()) {
            $query->where('dosen_id', $user->id);
        }

        $bimbingans = $query
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('topik', 'like', "%{$search}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('name', 'like', "%{$search}%")->orWhere('nim_nidn', 'like', "%{$search}%"))
                        ->orWhereHas('dosen', fn ($d) => $d->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal_bimbingan')
            ->orderByDesc('jam_mulai')
            ->paginate(12)
            ->withQueryString();

        $tugasAkhirAktif = null;
        $pembimbingList = collect();

        if ($user->isMahasiswa()) {
            $tugasAkhirAktif = TugasAkhir::with(['pembimbing1', 'pembimbing2'])
                ->where('mahasiswa_id', $user->id)
                ->where('status', 'disetujui')
                ->latest()
                ->first();

            if ($tugasAkhirAktif) {
                $pembimbingList = collect([
                    $tugasAkhirAktif->pembimbing1,
                    $tugasAkhirAktif->pembimbing2,
                ])->filter();
            }
        }

        return view('bimbingan.index', compact('bimbingans', 'status', 'search', 'tugasAkhirAktif', 'pembimbingList'));
    }

    public function validasi(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $tab = $request->query('tab', 'antrean');

        $bimbingans = Bimbingan::with(['mahasiswa', 'tugasAkhir'])
            ->where('dosen_id', $user->id)
            ->when($tab === 'antrean', fn ($q) => $q->whereIn('status', ['menunggu', 'disetujui']))
            ->when($tab === 'revisi', fn ($q) => $q->where('status', 'revisi'))
            ->when($tab === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 WHEN status = 'disetujui' THEN 1 WHEN status = 'revisi' THEN 2 ELSE 3 END")
            ->orderBy('tanggal_bimbingan')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'antrean' => Bimbingan::where('dosen_id', $user->id)->whereIn('status', ['menunggu', 'disetujui'])->count(),
            'revisi' => Bimbingan::where('dosen_id', $user->id)->where('status', 'revisi')->count(),
            'selesai' => Bimbingan::where('dosen_id', $user->id)->where('status', 'selesai')->count(),
        ];

        return view('bimbingan.validasi', compact('bimbingans', 'tab', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa(), 403);

        $tugasAkhir = TugasAkhir::where('mahasiswa_id', $user->id)
            ->where('status', 'disetujui')
            ->latest()
            ->first();

        if (! $tugasAkhir) {
            return back()->with('error', 'Judul tugas akhir Anda harus disetujui terlebih dahulu sebelum mengajukan bimbingan.');
        }

        $allowedDosenIds = array_filter([$tugasAkhir->pembimbing1_id, $tugasAkhir->pembimbing2_id]);

        $validated = $request->validate([
            'dosen_id' => ['required', Rule::in($allowedDosenIds)],
            'tanggal_bimbingan' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
            'metode' => ['required', Rule::in(['offline', 'online'])],
            'lokasi_atau_link' => ['nullable', 'string', 'max:255'],
            'topik' => ['required', 'string', 'max:255'],
            'deskripsi_mahasiswa' => ['nullable', 'string', 'max:2000'],
            'berkas_mahasiswa' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:10240'],
        ]);

        $filePath = $request->hasFile('berkas_mahasiswa')
            ? $request->file('berkas_mahasiswa')->store('bimbingan/mahasiswa', 'local')
            : null;

        Bimbingan::create([
            'tugas_akhir_id' => $tugasAkhir->id,
            'mahasiswa_id' => $user->id,
            'dosen_id' => $validated['dosen_id'],
            'tanggal_bimbingan' => $validated['tanggal_bimbingan'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'] ?? null,
            'metode' => $validated['metode'],
            'lokasi_atau_link' => $validated['lokasi_atau_link'] ?? null,
            'topik' => $validated['topik'],
            'deskripsi_mahasiswa' => $validated['deskripsi_mahasiswa'] ?? null,
            'berkas_mahasiswa' => $filePath,
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Pengajuan jadwal bimbingan berhasil dikirim ke dosen pembimbing.');
    }

    public function konfirmasi(Request $request, Bimbingan $bimbingan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isDosen() && $bimbingan->dosen_id === $user->id, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'lokasi_atau_link' => ['nullable', 'string', 'max:255'],
            'catatan_dosen' => ['nullable', 'string', 'max:1000'],
        ]);

        $bimbingan->update([
            'status' => $validated['status'],
            'lokasi_atau_link' => $validated['lokasi_atau_link'] ?: $bimbingan->lokasi_atau_link,
            'catatan_dosen' => $validated['catatan_dosen'] ?? $bimbingan->catatan_dosen,
        ]);

        $msg = $validated['status'] === 'disetujui'
            ? 'Jadwal bimbingan disetujui.'
            : 'Jadwal bimbingan ditolak / diminta reschedule.';

        return back()->with('success', $msg);
    }

    public function catatHasil(Request $request, Bimbingan $bimbingan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isDosen() && $bimbingan->dosen_id === $user->id, 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['selesai', 'revisi'])],
            'catatan_dosen' => ['required', 'string', 'max:2500'],
            'berkas_dosen' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        if ($request->hasFile('berkas_dosen')) {
            if ($bimbingan->berkas_dosen) {
                Storage::disk('local')->delete($bimbingan->berkas_dosen);
            }
            $bimbingan->berkas_dosen = $request->file('berkas_dosen')->store('bimbingan/dosen', 'local');
        }

        $pertemuanKe = $bimbingan->pertemuan_ke;
        if ($validated['status'] === 'selesai' && ! $pertemuanKe) {
            $maxPertemuan = Bimbingan::where('tugas_akhir_id', $bimbingan->tugas_akhir_id)
                ->where('status', 'selesai')
                ->max('pertemuan_ke');
            $pertemuanKe = ($maxPertemuan ?? 0) + 1;
        }

        $bimbingan->update([
            'status' => $validated['status'],
            'catatan_dosen' => $validated['catatan_dosen'],
            'berkas_dosen' => $bimbingan->berkas_dosen,
            'pertemuan_ke' => $pertemuanKe,
            'verified_at' => $validated['status'] === 'selesai' ? now() : null,
        ]);

        return back()->with('success', 'Catatan hasil bimbingan berhasil disimpan.');
    }

    public function kartu(Request $request, TugasAkhir $tugasAkhir): View
    {
        $user = $request->user();
        $allowed = $user->isAdmin()
            || ($user->isMahasiswa() && $tugasAkhir->mahasiswa_id === $user->id)
            || ($user->isDosen() && in_array($user->id, [$tugasAkhir->pembimbing1_id, $tugasAkhir->pembimbing2_id], true));

        abort_unless($allowed, 403);

        $tugasAkhir->load([
            'mahasiswa',
            'pembimbing1',
            'pembimbing2',
            'bimbingans' => fn ($q) => $q->with('dosen')->whereIn('status', ['selesai', 'revisi'])->orderBy('tanggal_bimbingan'),
        ]);

        return view('bimbingan.kartu', compact('tugasAkhir'));
    }

    public function downloadBerkas(Request $request, Bimbingan $bimbingan, string $jenis): StreamedResponse
    {
        $user = $request->user();
        $allowed = $user->isAdmin()
            || ($user->isMahasiswa() && $bimbingan->mahasiswa_id === $user->id)
            || ($user->isDosen() && $bimbingan->dosen_id === $user->id);

        abort_unless($allowed, 403);

        $path = $jenis === 'dosen' ? $bimbingan->berkas_dosen : $bimbingan->berkas_mahasiswa;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk('local')->download($path);
    }
}
