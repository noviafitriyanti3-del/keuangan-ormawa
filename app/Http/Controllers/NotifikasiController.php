<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Menampilkan daftar notifikasi
    public function index()
    {
        $notifikasis = Notifikasi::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        $jumlahBelumDibaca = Notifikasi::where('user_id', auth()->id())
            ->whereNull('dibaca_at')
            ->count();

        $jumlahSudahDibaca = Notifikasi::where('user_id', auth()->id())
            ->whereNotNull('dibaca_at')
            ->count();

        return view('notifikasi.index', compact(
            'notifikasis',
            'jumlahBelumDibaca',
            'jumlahSudahDibaca'
        ));
    }

    // Menandai satu notifikasi sebagai sudah dibaca
    public function tandaiDibaca($id)
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($notifikasi->dibaca_at === null) {
            $notifikasi->update([
                'dibaca_at' => now(),
            ]);
        }

        return redirect()
            ->route('notifikasi.index')
            ->with('success', 'Notifikasi berhasil ditandai sudah dibaca.');
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function tandaiSemuaDibaca()
    {
        Notifikasi::where('user_id', auth()->id())
            ->whereNull('dibaca_at')
            ->update([
                'dibaca_at' => now(),
            ]);

        return redirect()
            ->route('notifikasi.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    // Menghapus notifikasi
    public function destroy($id)
    {
        $notifikasi = Notifikasi::where('user_id', auth()->id())
            ->findOrFail($id);

        $notifikasi->delete();

        return redirect()
            ->route('notifikasi.index')
            ->with('success', 'Notifikasi berhasil dihapus.');
    }
}
