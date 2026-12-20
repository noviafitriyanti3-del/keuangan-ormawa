<?php

namespace Tests\Feature;

use App\Models\Kas;
use App\Models\Kategori;
use App\Models\Kegiatan;
use App\Models\Laporan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian: pemasukan/pengeluaran, perhitungan saldo, laporan, dan ekspor PDF.
 * Disusun oleh bagian Pengujian & Diagram.
 * Jalankan: php artisan test --filter=PengujianKeuanganTest
 *
 * Tes ber-label [BUG?] memeriksa perilaku yang SEHARUSNYA. Jika gagal,
 * berarti ada bug yang perlu dicatat di dokumen temuan.
 */
class PengujianKeuanganTest extends TestCase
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

    private function buat(array $o = []): Transaksi
    {
        return Transaksi::create(array_merge([
            'kas_id' => $this->kas->id,
            'kategori_id' => $this->masuk->id,
            'user_id' => $this->bendahara->id,
            'jenis' => 'pemasukan',
            'tanggal' => '2026-10-05',
            'jumlah' => 100000,
            'sumber_atau_tujuan' => 'Sponsor Uji',
        ], $o));
    }

    private function laporan(array $o = []): Laporan
    {
        $this->actingAs($this->bendahara)->post('/laporan', array_merge([
            'tanggal_mulai' => '2026-10-01',
            'tanggal_akhir' => '2026-10-31',
            'jenis_periode' => 'bulanan',
        ], $o))->assertSessionHasNoErrors();

        return Laporan::latest('id')->firstOrFail();
    }

    // =============== A. PEMASUKAN DAN PENGELUARAN ===============

    public function test_A01_tambah_pemasukan_valid_tersimpan_dengan_pencatat(): void
    {
        $this->actingAs($this->bendahara)->post('/transaksi', $this->data())
            ->assertRedirect(route('transaksi.index'))
            ->assertSessionHas('success');

        $t = Transaksi::firstOrFail();
        $this->assertSame('pemasukan', $t->jenis);
        $this->assertSame($this->bendahara->id, $t->user_id);
    }

    public function test_A02_tambah_pengeluaran_valid_tersimpan(): void
    {
        $this->buat(['jumlah' => 500000]);

        $this->actingAs($this->bendahara)->post('/transaksi', $this->data([
            'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 200000,
        ]))->assertSessionHasNoErrors()->assertSessionMissing('error');

        $this->assertSame(1, Transaksi::where('jenis', 'pengeluaran')->count());
    }

    /** @dataProvider fieldWajib */
    public function test_A03_field_wajib_ditolak_jika_kosong(string $field): void
    {
        $this->actingAs($this->bendahara)->post('/transaksi', $this->data([$field => '']))
            ->assertSessionHasErrors($field);
        $this->assertSame(0, Transaksi::count());
    }

    public static function fieldWajib(): array
    {
        return [['kas_id'], ['kategori_id'], ['jenis'], ['tanggal'], ['jumlah'], ['sumber_atau_tujuan']];
    }

    public function test_A04_tanggal_tidak_valid_dan_jenis_tidak_dikenal_ditolak(): void
    {
        $this->actingAs($this->bendahara);
        $this->post('/transaksi', $this->data(['tanggal' => 'bukan-tanggal']))->assertSessionHasErrors('tanggal');
        $this->post('/transaksi', $this->data(['jenis' => 'transfer']))->assertSessionHasErrors('jenis');
        $this->post('/transaksi', $this->data(['kas_id' => 9999]))->assertSessionHasErrors('kas_id');
        $this->post('/transaksi', $this->data(['kategori_id' => 9999]))->assertSessionHasErrors('kategori_id');
        $this->post('/transaksi', $this->data(['kegiatan_id' => 9999]))->assertSessionHasErrors('kegiatan_id');
        $this->assertSame(0, Transaksi::count());
    }

    public function test_A05_kas_nonaktif_tidak_bisa_dipakai_transaksi_baru(): void
    {
        $nonaktif = Kas::create(['nama_kas' => 'Kas Lama', 'saldo_awal' => 0, 'status_aktif' => false]);

        $this->actingAs($this->bendahara)->post('/transaksi', $this->data(['kas_id' => $nonaktif->id]))
            ->assertNotFound();
        $this->assertSame(0, Transaksi::count());
    }

    public function test_A06_jumlah_desimal_tersimpan_tepat(): void
    {
        $this->actingAs($this->bendahara)->post('/transaksi', $this->data(['jumlah' => '1500.75']))
            ->assertSessionHasNoErrors();

        $this->assertEquals(1500.75, $this->saldo($this->kas));
    }

    public function test_A07_filter_dan_pencarian_daftar_transaksi(): void
    {
        $this->buat(['jenis' => 'pemasukan', 'keterangan' => 'iuran oktober', 'tanggal' => '2026-10-02']);
        $this->buat(['jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'keterangan' => 'beli snack', 'tanggal' => '2026-11-02']);

        $this->actingAs($this->anggota);
        $this->get('/transaksi?jenis=pengeluaran')->assertOk()->assertSee('beli snack')->assertDontSee('iuran oktober');
        $this->get('/transaksi?search=iuran')->assertOk()->assertSee('iuran oktober')->assertDontSee('beli snack');
        $this->get('/transaksi?tanggal_mulai=2026-11-01&tanggal_selesai=2026-11-30')->assertOk()->assertSee('beli snack')->assertDontSee('iuran oktober');
    }

    public function test_A08_anggota_tidak_bisa_ubah_atau_hapus_transaksi(): void
    {
        $t = $this->buat();
        $this->actingAs($this->anggota);

        $this->put("/transaksi/{$t->id}", $this->data(['jumlah' => 1]))->assertForbidden();
        $this->delete("/transaksi/{$t->id}")->assertForbidden();
        $this->assertNotNull($t->fresh());
        $this->assertEquals(100000, (float) $t->fresh()->jumlah);
    }

    public function test_A09_halaman_detail_transaksi_tampil(): void
    {
        $t = $this->buat(['sumber_atau_tujuan' => 'Sponsor Detail']);

        $this->actingAs($this->anggota)->get("/transaksi/{$t->id}")->assertOk()->assertSee('Sponsor Detail');
        $this->actingAs($this->anggota)->get('/transaksi/9999')->assertNotFound();
    }

    // =============== B. PERHITUNGAN SALDO ===============

    public function test_B01_saldo_setelah_ubah_jumlah_dan_hapus(): void
    {
        $kas = Kas::create(['nama_kas' => 'Kas B', 'saldo_awal' => 1000000, 'status_aktif' => true]);
        $t = $this->buat(['kas_id' => $kas->id, 'jumlah' => 300000]);
        $this->assertSame(1300000.0, $this->saldo($kas));

        $this->actingAs($this->bendahara)->put("/transaksi/{$t->id}", $this->data(['kas_id' => $kas->id, 'jumlah' => 100000]))
            ->assertSessionHasNoErrors();
        $this->assertSame(1100000.0, $this->saldo($kas));

        $this->delete("/transaksi/{$t->id}");
        $this->assertSame(1000000.0, $this->saldo($kas));
    }

    public function test_B02_ubah_jenis_pemasukan_menjadi_pengeluaran_menghitung_ulang_saldo(): void
    {
        $t = $this->buat(['jumlah' => 100000]);

        $this->actingAs($this->bendahara)->put("/transaksi/{$t->id}", $this->data([
            'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 100000,
        ]))->assertSessionHasNoErrors();

        $this->assertSame(-100000.0, $this->saldo($this->kas));
    }

    public function test_B03_dashboard_total_saldo_sama_dengan_jumlah_saldo_semua_kas(): void
    {
        $kas2 = Kas::create(['nama_kas' => 'Kas Kedua', 'saldo_awal' => 250000, 'status_aktif' => true]);
        $this->buat(['jumlah' => 400000]);
        $this->buat(['kas_id' => $kas2->id, 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 50000]);

        $total = $this->saldo($this->kas) + $this->saldo($kas2);
        $this->assertSame(600000.0, $total);

        $r = $this->actingAs($this->anggota)->get('/dashboard')->assertOk();
        $this->assertEquals($total, (float) $r->viewData('totalSaldoKas'));
        $this->assertEquals($total, $r->viewData('daftarKas')->sum('saldo'));
    }

    public function test_B04_saldo_tiap_kas_terpisah(): void
    {
        $kas2 = Kas::create(['nama_kas' => 'Kas Kedua', 'saldo_awal' => 0, 'status_aktif' => true]);
        $this->buat(['jumlah' => 100000]);
        $this->buat(['kas_id' => $kas2->id, 'jumlah' => 30000]);

        $this->assertSame(100000.0, $this->saldo($this->kas));
        $this->assertSame(30000.0, $this->saldo($kas2));
    }

    public function test_B05_peringatan_saldo_saat_ubah_pengeluaran_pada_kas_yang_dipilih(): void
    {
        // [BUG?] update() memilih kas dengan where(aktif) OR where(id lama) lalu find(id baru).
        $this->kas->update(['saldo_awal' => 10000000]);   // kas aktif pertama: saldo besar
        $kasB = Kas::create(['nama_kas' => 'Kas B', 'saldo_awal' => 0, 'status_aktif' => true]);
        $t = $this->buat(['kas_id' => $kasB->id, 'jumlah' => 100000]);

        $this->actingAs($this->bendahara)->put("/transaksi/{$t->id}", $this->data([
            'kas_id' => $kasB->id, 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 500000,
        ]))->assertSessionHas('error');
    }

    public function test_B06_ubah_transaksi_tidak_boleh_memindahkan_ke_kas_nonaktif(): void
    {
        // [BUG?] kas nonaktif tidak boleh dipakai (konsisten dengan store()).
        $nonaktif = Kas::create(['nama_kas' => 'Kas Lama', 'saldo_awal' => 0, 'status_aktif' => false]);
        $t = $this->buat();

        $this->actingAs($this->bendahara)->put("/transaksi/{$t->id}", $this->data(['kas_id' => $nonaktif->id]));

        $this->assertSame($this->kas->id, $t->fresh()->kas_id);
    }

    // =============== C. LAPORAN ===============

    private function dataLaporan(): void
    {
        $this->kas->update(['saldo_awal' => 1000000]);
        $this->buat(['tanggal' => '2026-09-30', 'jumlah' => 200000]);                                              // sebelum periode
        $this->buat(['tanggal' => '2026-09-15', 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 50000]);
        $this->buat(['tanggal' => '2026-10-01', 'jumlah' => 300000]);                                              // batas awal
        $this->buat(['tanggal' => '2026-10-15', 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 120000]);
        $this->buat(['tanggal' => '2026-10-30', 'jumlah' => 80000]);                                               // dekat batas akhir
        $this->buat(['tanggal' => '2026-11-01', 'jumlah' => 999000]);                                              // setelah periode
    }

    public function test_C01_saldo_awal_pemasukan_pengeluaran_dan_saldo_akhir_benar(): void
    {
        $this->dataLaporan();
        $l = $this->laporan(['kas_id' => $this->kas->id]);

        // saldo awal = 1.000.000 + 200.000 - 50.000 = 1.150.000
        $this->assertEquals(1150000, (float) $l->saldo_awal);
        $this->assertEquals(380000, (float) $l->total_pemasukan);   // 1 Okt + 30 Okt
        $this->assertEquals(120000, (float) $l->total_pengeluaran);
        $this->assertEquals(1410000, (float) $l->saldo_akhir);
    }

    public function test_C01b_transaksi_pada_tanggal_akhir_periode_ikut_dihitung(): void
    {
        // Hanya bermakna di MySQL: SQLite menyimpan tanggal dengan jam sehingga batas akhir terlewat.
        if (\Illuminate\Support\Facades\DB::getDriverName() === 'sqlite') {
            $this->markTestSkipped('Uji manual di MySQL: transaksi tanggal 31 Okt harus masuk laporan 1-31 Okt.');
        }

        $this->buat(['tanggal' => '2026-10-31', 'jumlah' => 80000]);
        $l = $this->laporan();

        $this->assertEquals(80000, (float) $l->total_pemasukan);
    }

    public function test_C02_saldo_akhir_laporan_sama_dengan_saldo_kas_pada_tanggal_akhir(): void
    {
        $this->dataLaporan();
        $l = $this->laporan(['kas_id' => $this->kas->id]);

        $saldoSampai31Okt = 1000000
            + Transaksi::where('jenis', 'pemasukan')->where('tanggal', '<=', '2026-10-31')->sum('jumlah')
            - Transaksi::where('jenis', 'pengeluaran')->where('tanggal', '<=', '2026-10-31')->sum('jumlah');

        $this->assertEquals($saldoSampai31Okt, (float) $l->saldo_akhir);
    }

    public function test_C03_laporan_semua_kas_menjumlahkan_seluruh_kas(): void
    {
        $this->kas->update(['saldo_awal' => 100000]);
        $kas2 = Kas::create(['nama_kas' => 'Kas Kedua', 'saldo_awal' => 50000, 'status_aktif' => true]);
        $this->buat(['tanggal' => '2026-10-10', 'jumlah' => 10000]);
        $this->buat(['kas_id' => $kas2->id, 'tanggal' => '2026-10-11', 'jumlah' => 20000]);

        $l = $this->laporan();   // tanpa kas_id = semua kas

        $this->assertNull($l->kas_id);
        $this->assertEquals(150000, (float) $l->saldo_awal);
        $this->assertEquals(30000, (float) $l->total_pemasukan);
        $this->assertEquals(180000, (float) $l->saldo_akhir);
    }

    public function test_C04_tampilan_laporan_sama_dengan_laporan_tersimpan(): void
    {
        $this->dataLaporan();
        $query = ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'kas_id' => $this->kas->id];

        $r = $this->actingAs($this->bendahara)->get('/laporan?'.http_build_query($query))->assertOk();
        $l = $this->laporan(['kas_id' => $this->kas->id]);

        $this->assertEquals((float) $l->saldo_awal, $r->viewData('saldoAwal'));
        $this->assertEquals((float) $l->total_pemasukan, $r->viewData('totalPemasukan'));
        $this->assertEquals((float) $l->total_pengeluaran, $r->viewData('totalPengeluaran'));
        $this->assertEquals((float) $l->saldo_akhir, $r->viewData('saldoAkhir'));
    }

    public function test_C05_periode_tanpa_transaksi_menghasilkan_nol_dan_saldo_tetap(): void
    {
        $this->kas->update(['saldo_awal' => 500000]);
        $l = $this->laporan(['tanggal_mulai' => '2026-01-01', 'tanggal_akhir' => '2026-01-31']);

        $this->assertEquals([500000.0, 0.0, 0.0, 500000.0],
            [(float) $l->saldo_awal, (float) $l->total_pemasukan, (float) $l->total_pengeluaran, (float) $l->saldo_akhir]);
    }

    public function test_C06_laporan_per_kegiatan_hanya_menghitung_transaksi_kegiatan_itu(): void
    {
        $seminar = Kegiatan::create(['nama_kegiatan' => 'Seminar', 'tanggal_mulai' => '2026-10-10', 'tanggal_selesai' => '2026-10-11', 'status' => 'selesai']);
        $this->buat(['tanggal' => '2026-10-10', 'jumlah' => 250000, 'kegiatan_id' => $seminar->id]);
        $this->buat(['tanggal' => '2026-10-11', 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 100000, 'kegiatan_id' => $seminar->id]);
        $this->buat(['tanggal' => '2026-10-12', 'jumlah' => 777000]); // bukan kegiatan ini

        $l = $this->laporan(['jenis_periode' => 'kegiatan', 'kegiatan_id' => $seminar->id]);

        $this->assertEquals([250000.0, 100000.0], [(float) $l->total_pemasukan, (float) $l->total_pengeluaran]);
    }

    public function test_C07_validasi_form_laporan(): void
    {
        $this->actingAs($this->bendahara);
        $this->post('/laporan', ['jenis_periode' => 'bulanan'])->assertSessionHasErrors(['tanggal_mulai', 'tanggal_akhir']);
        $this->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'tahunan'])->assertSessionHasErrors('jenis_periode');
        $this->post('/laporan', ['tanggal_mulai' => '2026-10-01', 'tanggal_akhir' => '2026-10-31', 'jenis_periode' => 'bulanan', 'kas_id' => 9999])->assertSessionHasErrors('kas_id');
        $this->assertSame(0, Laporan::count());
    }

    public function test_C08_riwayat_dan_detail_laporan_dapat_dibuka_semua_peran(): void
    {
        $l = $this->laporan();

        foreach ([$this->admin, $this->bendahara, $this->anggota] as $u) {
            $this->actingAs($u)->get('/laporan/riwayat')->assertOk()->assertSee($l->judul_laporan);
            $this->actingAs($u)->get("/laporan/{$l->id}")->assertOk()->assertSee($l->judul_laporan);
        }
        $this->actingAs($this->anggota)->get('/laporan/9999')->assertNotFound();
    }

    public function test_C09_laporan_tersimpan_tidak_berubah_walau_transaksi_diubah_kemudian(): void
    {
        $this->buat(['tanggal' => '2026-10-10', 'jumlah' => 100000]);
        $l = $this->laporan();

        $this->buat(['tanggal' => '2026-10-12', 'jumlah' => 900000]);

        $this->assertEquals(100000, (float) $l->fresh()->total_pemasukan);
    }

    // =============== D. EKSPOR PDF ===============

    public function test_D01_bendahara_dan_admin_dapat_mengunduh_pdf_yang_valid(): void
    {
        $this->buat(['tanggal' => '2026-10-10', 'jumlah' => 100000]);
        $l = $this->laporan();

        foreach ([$this->bendahara, $this->admin] as $u) {
            $r = $this->actingAs($u)->get(route('laporan.pdf', $l->id))->assertOk();

            $this->assertStringContainsString('application/pdf', $r->headers->get('Content-Type'));
            $this->assertStringContainsString('attachment', $r->headers->get('Content-Disposition'));
            $this->assertStringContainsString("Laporan-Keuangan-Ormawa-{$l->id}.pdf", $r->headers->get('Content-Disposition'));
            $this->assertStringStartsWith('%PDF', $r->getContent());
            $this->assertGreaterThan(1000, strlen($r->getContent()));
        }
    }

    public function test_D02_anggota_dan_tamu_tidak_dapat_mengunduh_pdf(): void
    {
        $l = $this->laporan();
        auth()->logout();

        $this->get(route('laporan.pdf', $l->id))->assertRedirect('/login');
        $this->actingAs($this->anggota)->get(route('laporan.pdf', $l->id))->assertForbidden();
    }

    public function test_D03_pdf_laporan_tidak_ada_menghasilkan_404(): void
    {
        $this->actingAs($this->bendahara)->get('/laporan/9999/pdf')->assertNotFound();
    }

    public function test_D04_isi_pdf_memuat_angka_yang_sama_dengan_laporan(): void
    {
        $this->kas->update(['saldo_awal' => 1000000]);
        $this->buat(['tanggal' => '2026-10-10', 'jumlah' => 250000]);
        $this->buat(['tanggal' => '2026-10-11', 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 75000]);
        $l = $this->laporan(['kas_id' => $this->kas->id]);

        $html = view('laporan.pdf', ['laporan' => $l->load(['user', 'kas'])])->render();

        $this->assertStringContainsString('Rp1.000.000', $html);   // saldo awal
        $this->assertStringContainsString('Rp250.000', $html);     // pemasukan
        $this->assertStringContainsString('Rp75.000', $html);      // pengeluaran
        $this->assertStringContainsString('Rp1.175.000', $html);   // saldo akhir
        $this->assertStringContainsString('Kas Utama', $html);
        $this->assertStringContainsString($l->judul_laporan, $html);
    }

    public function test_D05_pdf_laporan_semua_kas_menampilkan_label_semua_kas(): void
    {
        $l = $this->laporan();
        $html = view('laporan.pdf', ['laporan' => $l->load(['user', 'kas'])])->render();

        $this->assertStringContainsString('Semua Kas', $html);
    }

    public function test_D06_pdf_saldo_negatif_dan_nol_tidak_error(): void
    {
        $this->buat(['tanggal' => '2026-10-10', 'jenis' => 'pengeluaran', 'kategori_id' => $this->keluar->id, 'jumlah' => 5000]);
        $l = $this->laporan();

        $this->actingAs($this->bendahara)->get(route('laporan.pdf', $l->id))->assertOk();
        $this->assertEquals(-5000, (float) $l->saldo_akhir);
    }

    public function test_D07_pdf_memuat_rincian_transaksi_periode(): void
    {
        // Pengecekan kesesuaian dengan kebutuhan: laporan keuangan biasanya memuat daftar transaksi.
        $this->buat(['tanggal' => '2026-10-10', 'jumlah' => 100000, 'sumber_atau_tujuan' => 'Sponsor Rincian']);
        $l = $this->laporan();

        $html = view('laporan.pdf', ['laporan' => $l->load(['user', 'kas'])])->render();

        $this->assertStringContainsString('Sponsor Rincian', $html);
    }
}
