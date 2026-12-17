<?php

namespace Database\Seeders;

use App\Models\Kas;
use App\Models\Kategori;
use App\Models\Kegiatan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh (kata sandi di-hash otomatis oleh cast "hashed" pada model User)
        foreach ([
            ['Admin Demo', 'admin@ormawa.id', 'admin'],
            ['Bendahara Demo', 'bendahara@ormawa.id', 'bendahara'],
            ['Anggota Demo', 'anggota@ormawa.id', 'anggota'],
        ] as [$nama, $email, $role]) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => 'demo123', 'role' => $role, 'status_aktif' => true]
            );
        }

        // Kategori awal (Perancangan Basis Data, tabel 4.5)
        foreach (['Iuran Anggota', 'Sponsor', 'Donasi', 'Bantuan Lembaga'] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama, 'jenis' => 'pemasukan']);
        }
        foreach (['Konsumsi', 'Perlengkapan', 'Transportasi', 'Publikasi dan Dokumentasi'] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama, 'jenis' => 'pengeluaran']);
        }

        // Data uji hanya untuk lingkungan lokal (Perancangan Basis Data, tabel 5.4)
        if (app()->environment('local') && ! Transaksi::exists()) {
            $this->dataUji();
        }
    }

    private function dataUji(): void
    {
        $bendahara = User::where('email', 'bendahara@ormawa.id')->first();

        $seminar = Kegiatan::create([
            'nama_kegiatan' => 'Seminar Teknologi',
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-11',
            'status' => 'selesai',
        ]);

        $utama = Kas::create(['nama_kas' => 'Kas Utama', 'saldo_awal' => 0, 'status_aktif' => true]);
        $uji = Kas::create(['nama_kas' => 'Kas Uji Saldo', 'saldo_awal' => 1000000, 'status_aktif' => true]);

        $kat = fn (string $nama) => Kategori::where('nama_kategori', $nama)->value('id');

        $baris = [
            [$uji, '2026-10-02', 'pemasukan', 'Iuran Anggota', 500000, null, 'Iuran anggota'],
            [$uji, '2026-10-05', 'pengeluaran', 'Konsumsi', 200000, null, 'Konsumsi rapat'],
            [$utama, '2026-10-03', 'pemasukan', 'Iuran Anggota', 100000, null, 'Iuran anggota'],
            [$utama, '2026-10-10', 'pemasukan', 'Sponsor', 250000, $seminar->id, 'Sponsor seminar'],
            [$utama, '2026-10-11', 'pengeluaran', 'Konsumsi', 150000, $seminar->id, 'Katering seminar'],
            [$utama, '2026-10-20', 'pemasukan', 'Donasi', 150000, null, 'Donasi alumni'],
            [$utama, '2026-11-03', 'pemasukan', 'Donasi', 400000, null, 'Donasi alumni'],
        ];

        DB::transaction(function () use ($baris, $bendahara, $kat) {
            foreach ($baris as [$kas, $tanggal, $jenis, $kategori, $jumlah, $kegiatanId, $keterangan]) {
                Transaksi::create([
                    'kas_id' => $kas->id,
                    'kategori_id' => $kat($kategori),
                    'kegiatan_id' => $kegiatanId,
                    'user_id' => $bendahara->id,
                    'jenis' => $jenis,
                    'tanggal' => $tanggal,
                    'jumlah' => $jumlah,
                    'sumber_atau_tujuan' => $keterangan,
                    'keterangan' => $keterangan,
                ]);
            }
        });
        // Harapan: Kas Utama Rp750.000, Kas Uji Saldo Rp1.300.000, total Rp2.050.000.
    }
}
