<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::withCount('transaksi')->orderByDesc('tanggal_mulai')->get();

        return view('kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return redirect()->route('kegiatan.index');
    }

    public function store(Request $request)
    {
        Kegiatan::create($this->validasi($request));

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $kegiatan->update($this->validasi($request));

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->transaksi()->exists()) {
            return redirect()->route('kegiatan.index')
                ->with('error', 'Kegiatan tidak dapat dihapus karena sudah dipakai transaksi.');
        }

        $kegiatan->delete();

        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
            'anggaran' => 'nullable|numeric|min:0',
            'status' => 'required|in:direncanakan,berlangsung,selesai',
            'deskripsi' => 'nullable|string',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);
    }
}
