<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlatController extends Controller
{
    /**
     * Menampilkan daftar seluruh data alat medis.
     */
    public function index(): View
    {
        $alats = Alat::orderByDesc('id')->get();

        return view('alat.index', compact('alats'));
    }

    /**
     * Menampilkan form tambah data alat medis.
     */
    public function create(): View
    {
        return view('alat.create');
    }

    /**
     * Menyimpan data alat medis baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        Alat::create($this->validateAlat($request));

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat medis berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu data alat medis.
     */
    public function show(string $id): View
    {
        $alat = Alat::findOrFail($id);

        return view('alat.show', compact('alat'));
    }

    /**
     * Menampilkan form ubah data alat medis.
     */
    public function edit(string $id): View
    {
        $alat = Alat::findOrFail($id);

        return view('alat.edit', compact('alat'));
    }

    /**
     * Memperbarui data alat medis yang sudah ada.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $alat = Alat::findOrFail($id);
        $alat->update($this->validateAlat($request));

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat medis berhasil diperbarui.');
    }

    /**
     * Menghapus data alat medis dari database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat medis berhasil dihapus.');
    }

    /**
     * Validasi input form alat medis.
     */
    private function validateAlat(Request $request): array
    {
        return $request->validate([
            'nama_alat' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'digits:4', 'min:1901', 'max:2155'],
            'merek' => ['required', 'string', 'max:60'],
            'lokasi' => ['required', 'string', 'max:10'],
        ], [
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.max' => 'Nama alat maksimal 100 karakter.',
            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.digits' => 'Tahun harus terdiri dari 4 digit.',
            'tahun.min' => 'Tahun minimal 1901.',
            'tahun.max' => 'Tahun maksimal 2155.',
            'merek.required' => 'Merek wajib diisi.',
            'merek.max' => 'Merek maksimal 60 karakter.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 10 karakter.',
        ]);
    }
}
