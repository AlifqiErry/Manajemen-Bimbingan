<?php

namespace App\Http\Controllers;

use App\Models\KetersediaanDosen;
use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KetersediaanDosenController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $dosenFilter = $request->query('dosen_id');

        $query = KetersediaanDosen::with('dosen');

        if ($user->isDosen()) {
            $query->where('dosen_id', $user->id);
        } elseif ($user->isMahasiswa()) {
            $ta = TugasAkhir::where('mahasiswa_id', $user->id)
                ->where('status', 'disetujui')
                ->latest()
                ->first();

            $pembimbingIds = $ta
                ? array_values(array_filter([$ta->pembimbing1_id, $ta->pembimbing2_id]))
                : [];

            $query->whereIn('dosen_id', $pembimbingIds ?: [0])
                ->where('status', 'tersedia');
        } elseif ($dosenFilter) {
            $query->where('dosen_id', $dosenFilter);
        }

        $slots = $query
            ->orderBy('dosen_id')
            ->orderByRaw("CASE WHEN tipe_jadwal = 'rutin' THEN 0 ELSE 1 END")
            ->orderBy('hari_ke')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $dosens = User::dosen()->orderBy('name')->get();

        return view('ketersediaan.index', compact('slots', 'dosens', 'dosenFilter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isDosen() || $user->isAdmin(), 403);

        $validated = $request->validate([
            'dosen_id' => [$user->isAdmin() ? 'required' : 'nullable', 'exists:users,id'],
            'tipe_jadwal' => ['required', Rule::in(['rutin', 'tanggal'])],
            'hari_ke' => ['required_if:tipe_jadwal,rutin', 'nullable', 'integer', 'min:1', 'max:7'],
            'tanggal' => ['required_if:tipe_jadwal,tanggal', 'nullable', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'untuk_kegiatan' => ['required', Rule::in(['semua', 'bimbingan', 'sidang'])],
            'status' => ['required', Rule::in(['tersedia', 'tidak_tersedia'])],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $targetDosenId = $user->isAdmin() ? (int) $validated['dosen_id'] : $user->id;

        KetersediaanDosen::create([
            'dosen_id' => $targetDosenId,
            'tipe_jadwal' => $validated['tipe_jadwal'],
            'hari_ke' => $validated['tipe_jadwal'] === 'rutin' ? $validated['hari_ke'] : null,
            'tanggal' => $validated['tipe_jadwal'] === 'tanggal' ? $validated['tanggal'] : null,
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'untuk_kegiatan' => $validated['untuk_kegiatan'],
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return back()->with('success', 'Slot ketersediaan waktu dosen berhasil ditambahkan.');
    }

    public function toggleStatus(Request $request, KetersediaanDosen $ketersediaan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isDosen() && $ketersediaan->dosen_id === $user->id), 403);

        $ketersediaan->update([
            'status' => $ketersediaan->status === 'tersedia' ? 'tidak_tersedia' : 'tersedia',
        ]);

        return back()->with('success', 'Status slot ketersediaan berhasil diperbarui.');
    }

    public function destroy(Request $request, KetersediaanDosen $ketersediaan): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($user->isDosen() && $ketersediaan->dosen_id === $user->id), 403);

        $ketersediaan->delete();

        return back()->with('success', 'Slot ketersediaan berhasil dihapus.');
    }
}
