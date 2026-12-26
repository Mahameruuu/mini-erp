<?php

namespace App\Http\Controllers;

use App\Http\Requests\NilaiRequest;
use App\Models\Nilai;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NilaiController extends Controller
{
    /**
     * Daftar tugas milik user yang sedang login, dikelompokkan per status.
     */
    public function index(Request $request): View
    {
        $Nilais = $request->user()->Nilais()
            ->with('project')
            ->latest()
            ->get();

        return view('Nilais.index', compact('Nilais'));
    }

    public function create(Request $request): View
    {
        return view('Nilais.create', [
            'Nilai' => new Nilai(['status' => 'todo', 'priority' => 'medium']),
            'projects' => $request->user()->projects()->orderBy('name')->get(),
        ]);
    }

    public function store(NilaiRequest $request): RedirectResponse
    {
        $request->user()->Nilais()->create($request->validated());

        return redirect()->route('Nilais.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Request $request, Nilai $Nilai): View
    {
        $this->ensureOwner($request, $Nilai);

        return view('Nilais.edit', [
            'Nilai' => $Nilai,
            'projects' => $request->user()->projects()->orderBy('name')->get(),
        ]);
    }

    public function update(NilaiRequest $request, Nilai $Nilai): RedirectResponse
    {
        $this->ensureOwner($request, $Nilai);

        $Nilai->update($request->validated());

        return redirect()->route('Nilais.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Request $request, Nilai $Nilai): RedirectResponse
    {
        $this->ensureOwner($request, $Nilai);

        $Nilai->delete();

        return redirect()->route('Nilais.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Authorization: user hanya boleh mengelola tugas miliknya sendiri.
     * Menyembunyikan tombol Edit/Hapus bukan keamanan, jadi dicek di server.
     */
    private function ensureOwner(Request $request, Nilai $Nilai): void
    {
        abort_if($Nilai->user_id !== $request->user()->id, 403);
    }
}
