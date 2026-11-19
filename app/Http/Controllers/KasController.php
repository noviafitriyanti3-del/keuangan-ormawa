<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use Illuminate\Http\Request;

class KasController extends Controller
{
    public function index()
    {
        $kas = Kas::latest()->get();

        return view('kas.index', compact('kas'));
    }

    public function create()
    {
        return view('kas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kas' => 'required|string|max:255',
            'saldo_awal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $validated['status_aktif'] = true;

        Kas::create($validated);

        return redirect()
            ->route('kas.index')
            ->with('success', 'Data kas berhasil ditambahkan.');
    }

    public function edit(Kas $kas)
    {
        return view('kas.edit', compact('kas'));
    }

    public function update(Request $request, Kas $kas)
    {
        $validated = $request->validate([
            'nama_kas' => 'required|string|max:255',
            'saldo_awal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'status_aktif' => 'required|boolean',
        ]);

        $kas->update($validated);

        return redirect()
            ->route('kas.index')
            ->with('success', 'Data kas berhasil diperbarui.');
    }

    public function destroy(Kas $kas)
    {
        if ($kas->transaksi()->exists()) {
            return redirect()
                ->route('kas.index')
                ->with('error', 'Kas tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        $kas->delete();

        return redirect()
            ->route('kas.index')
            ->with('success', 'Data kas berhasil dihapus.');
    }
}