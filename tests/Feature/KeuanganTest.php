<?php

namespace Tests\Feature;

use App\Models\Kas;
use App\Models\Kategori;
use App\Models\Kegiatan;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Transaksi;
use App\Models\TransaksiLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian alur keuangan: hak akses, transaksi, saldo, bukti, laporan, kegiatan, API.
 * Merujuk kasus uji DPPL: TC-05, TC-10 s.d. TC-17, TC-19, TC-26, UT-01 s.d. UT-05.
 * Berjalan di SQLite memori (lihat phpunit.xml): php artisan test
 */
class KeuanganTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $bendahara;
    private User $anggota;
    private Kategori $masuk;
    private Kategori $keluar;
    private Kas $kas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'status_aktif' => true]);
        $this->bendahara = User::factory()->create(['role' => 'bendahara', 'status_aktif' => true]);
        $this->anggota = User::factory()->create(['role' => 'anggota', 'status_aktif' => true]);

        $this->masuk = Kategori::create(['nama_kategori' => 'Iuran Anggota', 'jenis' => 'pemasukan']);
        $this->keluar = Kategori::create(['nama_kategori' => 'Konsumsi', 'jenis' => 'pengeluaran']);
        $this->kas = Kas::create(['nama_kas' => 'Kas Utama', 'saldo_awal' => 0, 'status_aktif' => true]);
    }

    private function saldo(Kas $kas): float
    {
        return (float) $kas->saldo_awal
            + (float) $kas->transaksi()->where('jenis', 'pemasukan')->sum('jumlah')
            - (float) $kas->transaksi()->where('jenis', 'pengeluaran')->sum('jumlah');
    }

    private function data(array $o = []): array
    {
        return array_merge([
            'kas_id' => $this->kas->id,
            'kategori_id' => $this->masuk->id,
            'jenis' => 'pemasukan',
            'tanggal' => '2026-10-05',
            'jumlah' => 100000,
            'sumber_atau_tujuan' => 'Sponsor Uji',
            'keterangan' => 'Uji',
        ], $o);
    }

    private function buatTransaksi(array $o = []): Transaksi
    {
        return Transaksi::create(array_merge([
            'kas_id' => $this->kas->id,
            'kategori_id' => $this->masuk->id,
            'user_id' => $this->bendahara->id,
            'jenis' => 'pemasukan',
            'tanggal' => '2026-10-05',
            'jumlah' => 100000,
            'sumber_atau_tujuan' => 'Sponsor Uji',
            'keterangan' => 'Uji',
        ], $o));
    }

    // ---------------- Hak akses (FR-03, FR-27, TC-05) ----------------

    public function test_anggota_tidak_dapat_mengelola_data_lewat_url(): void
    {
        $this->actingAs($this->anggota);

        $this->get('/transaksi/create')->assertForbidden();
        $this->post('/transaksi', $this->data())->assertForbidden();
        $this->get('/kas/create')->assertForbidden();
        $this->get('/kategori/create')->assertForbidden();
        $this->get('/anggota')->assertForbidden();
        $this->get('/kategori')->assertForbidden();
        $this->get('/kegiatan')->assertForbidden();
        $this->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'bulanan'])->assertForbidden();

        $this->assertSame(0, Transaksi::count());
    }

    public function test_anggota_dapat_membaca_data_FR26(): void
    {
        $this->actingAs($this->anggota);

        $this->get('/dashboard')->assertOk();
        $this->get('/transaksi')->assertOk();
        $this->get('/kas')->assertOk();
        $this->get('/laporan')->assertOk();
        $this->get('/laporan/riwayat')->assertOk();
        $this->get('/notifikasi')->assertOk();
    }

    public function test_admin_tidak_dapat_mencatat_transaksi_dan_bendahara_tidak_dapat_kelola_anggota(): void
    {
        $this->actingAs($this->admin)->post('/transaksi', $this->data())->assertForbidden();
        $this->actingAs($this->admin)->get('/anggota')->assertOk();
        $this->actingAs($this->bendahara)->get('/anggota')->assertForbidden();
        $this->assertSame(0, Transaksi::count());
    }

    public function test_registrasi_publik_ditutup(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.id', 'password' => 'password123', 'password_confirmation' => 'password123'])->assertStatus(404);
        $this->assertSame(0, User::where('email', 'x@x.id')->count());
    }

    public function test_akun_nonaktif_dikeluarkan_dari_sesi(): void
    {
        $this->actingAs($this->anggota);
        $this->anggota->update(['status_aktif' => false]);

        $this->get('/dashboard')->assertRedirect('/login');
    }

    // ---------------- Transaksi dan saldo (TC-10 s.d. TC-17) ----------------

    public function test_saldo_bertambah_dan_berkurang_TC17(): void
    {
        $kas = Kas::create(['nama_kas' => 'Kas Uji Saldo', 'saldo_awal' => 1000000, 'status_aktif' => true]);
        $this->actingAs($this->bendahara);

        $this->post('/transaksi', $this->data(['kas_id' => $kas->id, 'jumlah' => 500000]))->assertSessionHasNoErrors();
        $this->post('/transaksi', $this->data(['kas_id' => $kas->id, 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 200000]))->assertSessionHasNoErrors();

        $this->assertSame(1300000.0, $this->saldo($kas));
        $this->assertSame($this->bendahara->id, Transaksi::first()->user_id);
    }

    public function test_jumlah_nol_negatif_dan_bukan_angka_ditolak_TC11_12_13(): void
    {
        $this->actingAs($this->bendahara);

        foreach ([0, -50000, 'abc', ''] as $jumlah) {
            $this->post('/transaksi', $this->data(['jumlah' => $jumlah]))->assertSessionHasErrors('jumlah');
        }

        $this->assertSame(0, Transaksi::count());
    }

    public function test_sumber_atau_tujuan_dana_wajib_diisi_FR09_FR12(): void
    {
        $this->actingAs($this->bendahara);

        $this->post('/transaksi', $this->data(['sumber_atau_tujuan' => '']))->assertSessionHasErrors('sumber_atau_tujuan');
        $this->post('/transaksi', $this->data(['sumber_atau_tujuan' => str_repeat('a', 151)]))->assertSessionHasErrors('sumber_atau_tujuan');
        $this->assertSame(0, Transaksi::count());

        $this->post('/transaksi', $this->data(['sumber_atau_tujuan' => 'Sponsor PT Maju']))->assertSessionHasNoErrors();
        $this->assertSame('Sponsor PT Maju', Transaksi::first()->sumber_atau_tujuan);
    }

    public function test_jenis_transaksi_harus_sesuai_jenis_kategori(): void
    {
        $this->actingAs($this->bendahara)
            ->post('/transaksi', $this->data(['kategori_id' => $this->keluar->id]))
            ->assertSessionHasErrors('kategori_id');

        $this->assertSame(0, Transaksi::count());
    }

    public function test_pengeluaran_melebihi_saldo_diberi_peringatan_tetapi_tersimpan_OI03(): void
    {
        $this->actingAs($this->bendahara)
            ->post('/transaksi', $this->data(['jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 200000]))
            ->assertSessionHas('error')
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Transaksi::count());
        $this->assertSame(-200000.0, $this->saldo($this->kas));
    }

    public function test_transaksi_membuat_notifikasi_untuk_pengguna_lain_FR30(): void
    {
        $this->actingAs($this->bendahara)->post('/transaksi', $this->data());

        $this->assertSame(1, Notifikasi::where('user_id', $this->admin->id)->count());
        $this->assertSame(1, Notifikasi::where('user_id', $this->anggota->id)->count());
        $this->assertSame(0, Notifikasi::where('user_id', $this->bendahara->id)->count());
    }

    // ---------------- Bukti transaksi (FR-15 s.d. FR-17, NFR-03) ----------------

    public function test_berkas_bukti_tidak_sah_ditolak_TC15_TC16(): void
    {
        Storage::fake('local');
        $this->actingAs($this->bendahara);

        $this->post('/transaksi', $this->data(['bukti_transaksi' => UploadedFile::fake()->create('virus.exe', 10)]))
            ->assertSessionHasErrors('bukti_transaksi');
        $this->post('/transaksi', $this->data(['bukti_transaksi' => UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf')]))
            ->assertSessionHasErrors('bukti_transaksi');

        $this->assertSame(0, Transaksi::count());
    }

    public function test_bukti_valid_tersimpan_privat_dan_hanya_dapat_dibuka_peran_berwenang(): void
    {
        Storage::fake('local');
        $this->actingAs($this->bendahara)
            ->post('/transaksi', $this->data(['bukti_transaksi' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')]))
            ->assertSessionHasNoErrors();

        $transaksi = Transaksi::firstOrFail();
        Storage::disk('local')->assertExists($transaksi->bukti_transaksi);

        auth()->logout();
        $this->get(route('transaksi.bukti', $transaksi))->assertRedirect('/login');
        $this->actingAs($this->anggota)->get(route('transaksi.bukti', $transaksi))->assertForbidden();
        $this->actingAs($this->admin)->get(route('transaksi.bukti', $transaksi))->assertOk();
        $this->actingAs($this->bendahara)->get(route('transaksi.bukti', $transaksi))->assertOk();
    }

    // ---------------- Ubah/hapus dan riwayat perubahan (OI-01, NFR-10) ----------------

    public function test_ubah_dan_hapus_transaksi_tercatat_di_riwayat(): void
    {
        $t = $this->buatTransaksi(['jumlah' => 100000]);
        $this->actingAs($this->bendahara);

        $this->put("/transaksi/{$t->id}", $this->data(['jumlah' => 150000]))->assertSessionHasNoErrors();
        $this->assertEquals(150000, (float) $t->fresh()->jumlah);
        $this->assertSame(1, TransaksiLog::where('transaksi_id', $t->id)->where('aksi', 'ubah')->count());

        $this->delete("/transaksi/{$t->id}");
        $this->assertNull(Transaksi::find($t->id));
        $this->assertSame(1, TransaksiLog::where('transaksi_id', $t->id)->where('aksi', 'hapus')->count());
    }

    // ---------------- Laporan (FR-23 s.d. FR-25, UT-03, UT-05) ----------------

    private function dataUjiOktober(): Kegiatan
    {
        $seminar = Kegiatan::create(['nama_kegiatan' => 'Seminar Teknologi', 'tanggal_mulai' => '2026-10-10', 'tanggal_selesai' => '2026-10-11', 'status' => 'selesai']);
        $this->buatTransaksi(['tanggal' => '2026-10-03', 'jumlah' => 100000]);
        $this->buatTransaksi(['tanggal' => '2026-10-10', 'jumlah' => 250000, 'kegiatan_id' => $seminar->id]);
        $this->buatTransaksi(['tanggal' => '2026-10-11', 'jumlah' => 150000, 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'kegiatan_id' => $seminar->id]);
        $this->buatTransaksi(['tanggal' => '2026-10-20', 'jumlah' => 150000]);
        $this->buatTransaksi(['tanggal' => '2026-11-03', 'jumlah' => 400000]);

        return $seminar;
    }

    public function test_laporan_bulanan_menghasilkan_angka_yang_benar_UT03(): void
    {
        $this->dataUjiOktober();

        $this->actingAs($this->bendahara)->post('/laporan', [
            'tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31',
            'kas_id' => $this->kas->id, 'jenis_periode' => 'bulanan',
        ])->assertRedirect(route('laporan.riwayat'));

        $l = Laporan::firstOrFail();
        $this->assertSame([0.0, 500000.0, 150000.0, 350000.0],
            [(float) $l->saldo_awal, (float) $l->total_pemasukan, (float) $l->total_pengeluaran, (float) $l->saldo_akhir]);
    }

    public function test_laporan_per_kegiatan_dan_periode_kosong_UT05(): void
    {
        $seminar = $this->dataUjiOktober();
        $this->actingAs($this->admin);

        $this->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'kegiatan', 'kegiatan_id' => $seminar->id])->assertSessionHasNoErrors();
        $k = Laporan::latest('id')->first();
        $this->assertSame([250000.0, 150000.0], [(float) $k->total_pemasukan, (float) $k->total_pengeluaran]);

        $this->post('/laporan', ['tanggal_mulai' => '2026-09-01', 'tanggal_akhir' => '2026-09-30', 'jenis_periode' => 'bulanan']);
        $kosong = Laporan::latest('id')->first();
        $this->assertSame([0.0, 0.0], [(float) $kosong->total_pemasukan, (float) $kosong->total_pengeluaran]);
    }

    public function test_validasi_laporan_dan_notifikasi_laporan_tersedia_FR31(): void
    {
        $this->actingAs($this->bendahara);

        $this->post('/laporan', ['tanggal_mulai' => '2026-10-31', 'tanggal_akhir' => '2026-10-01', 'jenis_periode' => 'bulanan'])->assertSessionHasErrors('tanggal_akhir');
        $this->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'kegiatan'])->assertSessionHasErrors('kegiatan_id');
        $this->assertSame(0, Laporan::count());

        $this->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'bulanan']);
        $this->assertSame(1, Notifikasi::where('user_id', $this->anggota->id)->where('judul', 'Laporan Baru Tersedia')->count());
    }

    // ---------------- Kegiatan ----------------

    public function test_bendahara_mengelola_kegiatan(): void
    {
        $this->actingAs($this->bendahara);

        $this->post('/kegiatan', ['nama_kegiatan' => 'Seminar', 'tanggal_mulai' => '2026-10-10', 'tanggal_selesai' => '2026-10-09', 'status' => 'direncanakan'])
            ->assertSessionHasErrors('tanggal_selesai');
        $this->post('/kegiatan', ['nama_kegiatan' => 'Seminar', 'tanggal_mulai' => '2026-10-10', 'tanggal_selesai' => '2026-10-11', 'status' => 'direncanakan'])
            ->assertSessionHasNoErrors();
        $this->assertSame(1, Kegiatan::count());

        $this->buatTransaksi(['kegiatan_id' => Kegiatan::first()->id]);
        $this->delete('/kegiatan/'.Kegiatan::first()->id)->assertSessionHas('error');
        $this->assertSame(1, Kegiatan::count());
    }

    // ---------------- API (FR-32, TC-26) dan dashboard (FR-29) ----------------

    public function test_api_statistik_butuh_login_TC26(): void
    {
        $this->getJson('/api/statistik/bulanan')->assertUnauthorized();
    }

    public function test_api_statistik_mengembalikan_data_bulanan(): void
    {
        $this->dataUjiOktober();

        $this->actingAs($this->anggota)->getJson('/api/statistik/bulanan')
            ->assertOk()
            ->assertJsonPath('data.0.bulan', '2026-10')
            ->assertJsonPath('data.0.pemasukan', 500000)
            ->assertJsonPath('data.0.pengeluaran', 150000)
            ->assertJsonPath('data.1.bulan', '2026-11');
    }

    public function test_dashboard_menampilkan_grafik(): void
    {
        $this->dataUjiOktober();

        $this->actingAs($this->bendahara)->get('/dashboard')->assertOk()->assertSee('grafikBulanan');
    }

    // ---------------- Tampilan sesuai peran: fitur terlarang tidak ditampilkan ----------------

    public function test_menu_samping_sesuai_peran(): void
    {
        $this->actingAs($this->anggota)->get('/dashboard')
            ->assertDontSee(route('kategori.index'))
            ->assertDontSee(route('kegiatan.index'))
            ->assertDontSee(route('anggota.index'));

        $this->actingAs($this->bendahara)->get('/dashboard')
            ->assertSee(route('kategori.index'))
            ->assertSee(route('kegiatan.index'))
            ->assertDontSee(route('anggota.index'));

        $this->actingAs($this->admin)->get('/dashboard')
            ->assertSee(route('kategori.index'))
            ->assertSee(route('kegiatan.index'))
            ->assertSee(route('anggota.index'));
    }

    public function test_tombol_kelola_kas_dan_kategori_hanya_untuk_bendahara(): void
    {
        foreach ([$this->anggota, $this->admin] as $pengguna) {
            $this->actingAs($pengguna)->get('/kas')
                ->assertOk()
                ->assertDontSee(route('kas.create'))
                ->assertDontSee(route('kas.edit', $this->kas->id));
        }
        $this->actingAs($this->admin)->get('/kategori')
            ->assertOk()
            ->assertDontSee(route('kategori.create'))
            ->assertDontSee(route('kategori.edit', $this->masuk->id));

        $this->actingAs($this->bendahara)->get('/kas')
            ->assertSee(route('kas.create'))
            ->assertSee(route('kas.edit', $this->kas->id));
        $this->actingAs($this->bendahara)->get('/kategori')
            ->assertSee(route('kategori.create'))
            ->assertSee(route('kategori.edit', $this->masuk->id));
    }

    public function test_tombol_kelola_transaksi_hanya_untuk_bendahara(): void
    {
        $t = $this->buatTransaksi();

        foreach ([$this->anggota, $this->admin] as $pengguna) {
            $this->actingAs($pengguna)->get('/transaksi')
                ->assertOk()
                ->assertDontSee(route('transaksi.create'))
                ->assertDontSee(route('transaksi.edit', $t->id));
        }

        $this->actingAs($this->bendahara)->get('/transaksi')
            ->assertSee(route('transaksi.create'))
            ->assertSee(route('transaksi.edit', $t->id));
    }

    public function test_tombol_pdf_laporan_tidak_tampil_untuk_anggota(): void
    {
        $this->actingAs($this->bendahara)->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'bulanan']);
        $laporan = Laporan::firstOrFail();

        $this->actingAs($this->anggota)->get(route('laporan.show', $laporan->id))
            ->assertOk()
            ->assertDontSee(route('laporan.pdf', $laporan->id));
        $this->actingAs($this->admin)->get(route('laporan.show', $laporan->id))
            ->assertSee(route('laporan.pdf', $laporan->id));
    }

    public function test_form_simpan_laporan_tidak_tampil_untuk_anggota(): void
    {
        $responseAnggota = $this->actingAs($this->anggota)
            ->get('/laporan');

        $responseAnggota->assertOk();

        $htmlAnggota = $responseAnggota->getContent();

        $this->assertDoesNotMatchRegularExpression(
            '/<form\b(?=[^>]*\bmethod=["\']POST["\'])(?=[^>]*\baction=["\']'
            . preg_quote(route('laporan.store'), '/')
            . '["\'])[^>]*>/i',
            $htmlAnggota
        );

        $responseAdmin = $this->actingAs($this->admin)
            ->get('/laporan');

        $responseAdmin->assertOk();

        $htmlAdmin = $responseAdmin->getContent();

        $this->assertMatchesRegularExpression(
            '/<form\b(?=[^>]*\bmethod=["\']POST["\'])(?=[^>]*\baction=["\']'
            . preg_quote(route('laporan.store'), '/')
            . '["\'])[^>]*>/i',
            $htmlAdmin
        );
    }
}
