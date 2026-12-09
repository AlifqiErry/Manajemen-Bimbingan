<?php

namespace App\Http\Controllers;

use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TugasAkhirController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');
        $search = $request->query('q');

        $query = TugasAkhir::with(['mahasiswa', 'pembimbing1', 'pembimbing2'])
            ->withCount(['bimbingans as bimbingan_selesai_count' => fn ($q) => $q->where('status', 'selesai')]);

        if ($user->isMahasiswa()) {
            $query->where('mahasiswa_id', $user->id);
        } elseif ($user->isDosen()) {
            $query->where(function ($q) use ($user) {
                $q->where('pembimbing1_id', $user->id)
                    ->orWhere('pembimbing2_id', $user->id);
            });
        }

        $tugasAkhirs = $query
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('judul', 'like', "%{$search}%")
                        ->orWhere('bidang_minat', 'like', "%{$search}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('name', 'like', "%{$search}%")->orWhere('nim_nidn', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $dosens = User::dosen()->orderBy('name')->get();
        $taAktifMahasiswa = $user->isMahasiswa()
            ? TugasAkhir::where('mahasiswa_id', $user->id)->whereIn('status', ['menunggu', 'revisi', 'disetujui'])->latest()->first()
            : null;

        return view('tugas_akhir.index', compact('tugasAkhirs', 'dosens', 'status', 'search', 'taAktifMahasiswa'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa(), 403);

        $existing = TugasAkhir::where('mahasiswa_id', $user->id)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah memiliki pengajuan tugas akhir yang aktif atau sedang diproses.');
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'bidang_minat' => ['required', 'string', 'max:100'],
            'abstrak' => ['required', 'string', 'min:30'],
            'pembimbing1_id' => ['nullable', 'exists:users,id'],
            'berkas_proposal' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        if (! empty($validated['pembimbing1_id'])) {
            $isDosen = User::where('id', $validated['pembimbing1_id'])->where('role', User::ROLE_DOSEN)->exists();
            if (! $isDosen) {
                return back()->withErrors(['pembimbing1_id' => 'Usulan pembimbing harus merupakan akun dosen.'])->withInput();
            }
        }

        $proposalPath = $request->hasFile('berkas_proposal')
            ? $request->file('berkas_proposal')->store('proposals', 'local')
            : null;

        TugasAkhir::create([
            'mahasiswa_id' => $user->id,
            'pembimbing1_id' => $validated['pembimbing1_id'] ?? null,
            'judul' => $validated['judul'],
            'bidang_minat' => $validated['bidang_minat'],
            'abstrak' => $validated['abstrak'],
            'berkas_proposal' => $proposalPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('tugas-akhir.index')
            ->with('success', 'Pengajuan judul tugas akhir berhasil dikirim untuk diverifikasi.');
    }

    public function show(Request $request, TugasAkhir $tugasAkhir): View
    {
        $this->authorizeView($request->user(), $tugasAkhir);

        $tugasAkhir->load([
            'mahasiswa',
            'pembimbing1',
            'pembimbing2',
            'bimbingans.dosen',
            'sidangTerakhir.ruangan',
            'sidangTerakhir.ketuaPenguji',
            'sidangTerakhir.anggotaPenguji',
        ]);

        $dosens = User::dosen()->orderBy('name')->get();

        return view('tugas_akhir.show', compact('tugasAkhir', 'dosens'));
    }

    public function update(Request $request, TugasAkhir $tugasAkhir): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa() && $tugasAkhir->mahasiswa_id === $user->id, 403);

        if (! in_array($tugasAkhir->status, ['menunggu', 'revisi'], true)) {
            return back()->with('error', 'Judul tugas akhir yang sudah disetujui/ditolak tidak dapat diubah.');
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'bidang_minat' => ['required', 'string', 'max:100'],
            'abstrak' => ['required', 'string', 'min:30'],
            'berkas_proposal' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        if ($request->hasFile('berkas_proposal')) {
            if ($tugasAkhir->berkas_proposal) {
                Storage::disk('local')->delete($tugasAkhir->berkas_proposal);
            }
            $validated['berkas_proposal'] = $request->file('berkas_proposal')->store('proposals', 'local');
        }

        $tugasAkhir->update([
            ...$validated,
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Revisi pengajuan tugas akhir berhasil disimpan.');
    }

    public function verifikasi(Request $request, TugasAkhir $tugasAkhir): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'revisi', 'ditolak', 'menunggu'])],
            'pembimbing1_id' => ['nullable', 'exists:users,id'],
            'pembimbing2_id' => ['nullable', 'exists:users,id', 'different:pembimbing1_id'],
            'minimal_bimbingan' => ['required', 'integer', 'min:1', 'max:30'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === 'disetujui' && empty($validated['pembimbing1_id'])) {
            return back()->with('error', 'Pembimbing 1 wajib ditetapkan sebelum menyetujui judul tugas akhir.');
        }

        $tugasAkhir->update([
            'status' => $validated['status'],
            'pembimbing1_id' => ! empty($validated['pembimbing1_id']) ? $validated['pembimbing1_id'] : null,
            'pembimbing2_id' => ! empty($validated['pembimbing2_id']) ? $validated['pembimbing2_id'] : null,
            'minimal_bimbingan' => $validated['minimal_bimbingan'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'disetujui_pada' => $validated['status'] === 'disetujui' ? ($tugasAkhir->disetujui_pada ?? now()) : null,
        ]);

        return back()->with('success', 'Status dan dosen pembimbing tugas akhir berhasil diperbarui.');
    }

    public function accSidang(Request $request, TugasAkhir $tugasAkhir): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isDosen(), 403);

        $isP1 = $tugasAkhir->pembimbing1_id === $user->id;
        $isP2 = $tugasAkhir->pembimbing2_id === $user->id;

        if (! $isP1 && ! $isP2) {
            abort(403, 'Anda bukan dosen pembimbing tugas akhir ini.');
        }

        if ($tugasAkhir->jumlahBimbinganSelesai() < $tugasAkhir->minimal_bimbingan) {
            return back()->with('error', "Mahasiswa belum memenuhi syarat minimal {$tugasAkhir->minimal_bimbingan} kali bimbingan selesai.");
        }

        if ($isP1) {
            $tugasAkhir->acc_sidang_p1 = ! $tugasAkhir->acc_sidang_p1;
        }
        if ($isP2) {
            $tugasAkhir->acc_sidang_p2 = ! $tugasAkhir->acc_sidang_p2;
        }
        $tugasAkhir->save();

        return back()->with('success', 'Status persetujuan (ACC) kelayakan sidang akhir berhasil diperbarui.');
    }

    public function downloadProposal(Request $request, TugasAkhir $tugasAkhir): StreamedResponse
    {
        $this->authorizeView($request->user(), $tugasAkhir);

        if (! $tugasAkhir->berkas_proposal || ! Storage::disk('local')->exists($tugasAkhir->berkas_proposal)) {
            abort(404, 'Berkas proposal tidak ditemukan.');
        }

        return Storage::disk('local')->download($tugasAkhir->berkas_proposal);
    }

    private function authorizeView(User $user, TugasAkhir $tugasAkhir): void
    {
        if ($user->isAdmin()) {
            return;
        }
        if ($user->isMahasiswa() && $tugasAkhir->mahasiswa_id === $user->id) {
            return;
        }
        if ($user->isDosen() && in_array($user->id, [$tugasAkhir->pembimbing1_id, $tugasAkhir->pembimbing2_id], true)) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke tugas akhir ini.');
    }
}
