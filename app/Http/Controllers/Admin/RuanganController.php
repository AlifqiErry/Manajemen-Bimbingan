<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuanganController extends Controller
{
    public function index(): View
    {
        $ruangans = Ruangan::withCount('sidangs')->orderBy('kode')->get();

        return view('admin.ruangans.index', compact('ruangans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:ruangans,kode'],
            'nama' => ['required', 'string', 'max:120'],
            'gedung' => ['nullable', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:200'],
            'tipe' => ['required', Rule::in(['offline', 'online'])],
            'link_meeting' => ['nullable', 'string', 'max:255'],
        ]);

        Ruangan::create([
            ...$validated,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Ruang sidang berhasil ditambahkan.');
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('ruangans', 'kode')->ignore($ruangan->id)],
            'nama' => ['required', 'string', 'max:120'],
            'gedung' => ['nullable', 'string', 'max:100'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:200'],
            'tipe' => ['required', Rule::in(['offline', 'online'])],
            'link_meeting' => ['nullable', 'string', 'max:255'],
        ]);

        $ruangan->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Data ruang sidang berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        $ruangan->delete();

        return back()->with('success', 'Ruang sidang berhasil dihapus.');
    }
}
