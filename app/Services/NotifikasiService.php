<?php

namespace App\Services;

use App\Models\User;
use App\Models\Notifikasi;

class NotifikasiService
{
    // =========================================
    // MENGIRIM NOTIFIKASI KE PENGGUNA LAIN
    // =========================================

    public static function kirimKePenggunaLain(
        string $judul,
        string $pesan,
        string $tipe = 'info',
        ?string $link = null,
        ?int $pengirimId = null
    ): void {

        $pengguna = User::query()
            ->where('status_aktif', 1)
            ->when($pengirimId !== null, function ($query) use ($pengirimId) {
                $query->where('id', '!=', $pengirimId);
            })
            ->get();

        foreach ($pengguna as $user) {
            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'tipe' => $tipe,
                'link' => $link,
                'dibaca_at' => null,
            ]);
        }
    }

    // =========================================
    // MENGIRIM NOTIFIKASI BERDASARKAN ROLE
    // =========================================

    public static function kirimKeRole(
        array $roles,
        string $judul,
        string $pesan,
        string $tipe = 'info',
        ?string $link = null,
        ?int $pengirimId = null
    ): void {

        $pengguna = User::query()
            ->where('status_aktif', 1)
            ->whereIn('role', $roles)
            ->when($pengirimId !== null, function ($query) use ($pengirimId) {
                $query->where('id', '!=', $pengirimId);
            })
            ->get();

        foreach ($pengguna as $user) {
            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => $judul,
                'pesan' => $pesan,
                'tipe' => $tipe,
                'link' => $link,
                'dibaca_at' => null,
            ]);
        }
    }
}
