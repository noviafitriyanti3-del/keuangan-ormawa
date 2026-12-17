<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Skenario pengujian modul Anggota (AnggotaController).
 * Simpan di: tests/Feature/AnggotaTest.php
 * Jalankan : php artisan test --filter=AnggotaTest
 *
 * Catatan: pengujian ber-tanda [TEMUAN] memeriksa perilaku yang SEHARUSNYA
 * (hak akses, status aktif, route). Jika kodenya belum diperbaiki, tes ini
 * akan gagal, dan itu memang bukti bug yang dilaporkan.
 */
class AnggotaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $attrs = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'admin',
            'status_aktif' => true,
        ], $attrs));
    }

    private function dataValid(array $override = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@ormawa.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'anggota',
        ], $override);
    }

    class AnggotaTest extends TestCase
    {
        // Pengujian-pengujian yang sudah ada...

        public function test_pengguna_nonaktif_yang_sudah_login_dikeluarkan_dari_dashboard(): void
        {
            $user = User::factory()->create([
                'role' => 'anggota',
                'status_aktif' => false,
            ]);

            $response = $this->actingAs($user)
                ->get(route('dashboard'));

            $response->assertRedirect(route('login'));
            $response->assertSessionHasErrors('email');

            $this->assertGuest();
        }
    }

    // ---------------- Daftar ----------------

    public function test_admin_dapat_melihat_daftar_anggota(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/anggota')
            ->assertOk()
            ->assertSee($admin->name);
    }

    public function test_guest_diarahkan_ke_login(): void
    {
        $this->get('/anggota')->assertRedirect('/login');
    }

    // ---------------- Tambah ----------------

    public function test_admin_dapat_menambah_pengguna_valid(): void
    {
        $this->actingAs($this->admin())
            ->post('/anggota', $this->dataValid())
            ->assertRedirect(route('anggota.index'))
            ->assertSessionHas('success', 'Pengguna berhasil ditambahkan.');

        $user = User::where('email', 'budi@ormawa.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue((bool) $user->status_aktif);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    /** @dataProvider roleValid */
    public function test_tambah_pengguna_untuk_setiap_role_valid(string $role): void
    {
        $this->actingAs($this->admin())
            ->post('/anggota', $this->dataValid(['role' => $role]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['email' => 'budi@ormawa.test', 'role' => $role]);
    }

    public static function roleValid(): array
    {
        return [['admin'], ['bendahara'], ['anggota']];
    }

    /** @dataProvider inputTidakValid */
    public function test_tambah_pengguna_gagal_jika_input_tidak_valid(array $override, string $fieldError): void
    {
        $this->actingAs($this->admin())
            ->post('/anggota', $this->dataValid($override))
            ->assertSessionHasErrors($fieldError);

        $this->assertDatabaseMissing('users', ['email' => 'budi@ormawa.test']);
    }

    public static function inputTidakValid(): array
    {
        return [
            'nama kosong'            => [['name' => ''], 'name'],
            'nama lebih 255'         => [['name' => str_repeat('a', 256)], 'name'],
            'email kosong'           => [['email' => ''], 'email'],
            'format email salah'     => [['email' => 'budi.ormawa.test'], 'email'],
            'password kosong'        => [['password' => '', 'password_confirmation' => ''], 'password'],
            'password < 8 karakter'  => [['password' => 'abc123', 'password_confirmation' => 'abc123'], 'password'],
            'konfirmasi tidak cocok' => [['password_confirmation' => 'beda12345'], 'password'],
            'role tidak valid'       => [['role' => 'superadmin'], 'role'],
        ];
    }

    public function test_tambah_pengguna_gagal_jika_email_sudah_terdaftar(): void
    {
        User::factory()->create(['email' => 'budi@ormawa.test']);

        $this->actingAs($this->admin())
            ->post('/anggota', $this->dataValid())
            ->assertSessionHasErrors('email');
    }

    // ---------------- Edit / Update ----------------

    public function test_form_edit_menampilkan_data_pengguna(): void
    {
        $target = User::factory()->create(['name' => 'Siti Aminah', 'role' => 'anggota']);

        $this->actingAs($this->admin())->get("/anggota/{$target->id}/edit")
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee($target->email);
    }

    public function test_edit_id_tidak_ada_menghasilkan_404(): void
    {
        $this->actingAs($this->admin())->get('/anggota/9999/edit')->assertNotFound();
    }

    public function test_update_data_valid_tanpa_mengubah_password(): void
    {
        $target = User::factory()->create(['role' => 'anggota']);
        $passwordLama = $target->password;

        $this->actingAs($this->admin())
            ->put("/anggota/{$target->id}", [
                'name' => 'Budi S.',
                'email' => $target->email,
                'role' => 'bendahara',
                'password' => '',
            ])
            ->assertRedirect(route('anggota.index'))
            ->assertSessionHas('success', 'Data pengguna berhasil diperbarui.');

        $target->refresh();
        $this->assertSame('Budi S.', $target->name);
        $this->assertSame('bendahara', $target->role);
        $this->assertSame($passwordLama, $target->password);
    }

    public function test_update_dengan_password_baru(): void
    {
        $target = User::factory()->create();

        $this->actingAs($this->admin())->put("/anggota/{$target->id}", [
            'name' => $target->name,
            'email' => $target->email,
            'role' => 'anggota',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('baru12345', $target->fresh()->password));
    }

    public function test_update_gagal_jika_password_baru_tidak_valid(): void
    {
        $target = User::factory()->create();

        $this->actingAs($this->admin())->put("/anggota/{$target->id}", [
            'name' => $target->name,
            'email' => $target->email,
            'role' => 'anggota',
            'password' => 'abc123',
            'password_confirmation' => 'abc123',
        ])->assertSessionHasErrors('password');
    }

    public function test_update_gagal_jika_email_milik_pengguna_lain(): void
    {
        $lain = User::factory()->create(['email' => 'lain@ormawa.test']);
        $target = User::factory()->create();

        $this->actingAs($this->admin())->put("/anggota/{$target->id}", [
            'name' => $target->name,
            'email' => $lain->email,
            'role' => 'anggota',
        ])->assertSessionHasErrors('email');
    }

    public function test_update_boleh_memakai_email_sendiri(): void
    {
        $target = User::factory()->create();

        $this->actingAs($this->admin())->put("/anggota/{$target->id}", [
            'name' => 'Nama Baru',
            'email' => $target->email,
            'role' => 'anggota',
        ])->assertSessionHasNoErrors();
    }

    // ---------------- Status aktif ----------------
    // [TEMUAN T-01] gagal jika route 'anggota.status' belum didefinisikan.

    public function test_admin_dapat_menonaktifkan_dan_mengaktifkan_pengguna_lain(): void
    {
        $target = User::factory()->create(['status_aktif' => true]);
        $admin = $this->admin();

        $this->actingAs($admin)->patch("/anggota/{$target->id}/status")
            ->assertSessionHas('success');
        $this->assertFalse((bool) $target->fresh()->status_aktif);

        $this->actingAs($admin)->patch("/anggota/{$target->id}/status");
        $this->assertTrue((bool) $target->fresh()->status_aktif);
    }

    public function test_admin_tidak_dapat_menonaktifkan_akun_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->patch("/anggota/{$admin->id}/status")
            ->assertSessionHas('error', 'Anda tidak dapat menonaktifkan akun sendiri.');

        $this->assertTrue((bool) $admin->fresh()->status_aktif);
    }

    // [TEMUAN T-03]
    public function test_pengguna_nonaktif_tidak_dapat_login(): void
    {
        $user = User::factory()->create(['status_aktif' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertGuest();
    }

    // ---------------- Hak akses ----------------
    // [TEMUAN T-02] gagal jika route anggota belum dibatasi middleware role:admin.

    /** @dataProvider roleNonAdmin */
    public function test_non_admin_tidak_boleh_mengakses_manajemen_anggota(string $role): void
    {
        $user = User::factory()->create(['role' => $role, 'status_aktif' => true]);

        $this->actingAs($user)->get('/anggota')->assertForbidden();
    }

    /** @dataProvider roleNonAdmin */
    public function test_non_admin_tidak_boleh_membuat_pengguna(string $role): void
    {
        $user = User::factory()->create(['role' => $role, 'status_aktif' => true]);

        $this->actingAs($user)
            ->post('/anggota', $this->dataValid(['role' => 'admin']))
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'budi@ormawa.test']);
    }

    public static function roleNonAdmin(): array
    {
        return [['anggota'], ['bendahara']];
    }

    // [TEMUAN T-04]
    public function test_delete_pengguna_tidak_menimbulkan_error_server(): void
    {
        $target = User::factory()->create();

        $response = $this->actingAs($this->admin())->delete("/anggota/{$target->id}");

        $this->assertContains($response->getStatusCode(), [403, 404, 405]);
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

        public function test_pengguna_nonaktif_yang_sudah_login_dikeluarkan_dari_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'anggota',
            'status_aktif' => false,
        ]);

        $response = $this->actingAs($user)
            ->get(route('dashboard'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');

               $this->assertGuest();
    }

    public function test_admin_dapat_mencari_anggota_berdasarkan_nama_email_dan_role(): void
    {
        $admin = $this->admin();

        User::factory()->create([
            'name' => 'Anggota Ormawa',
            'email' => 'anggota@ormawa.test',
            'role' => 'anggota',
        ]);

        User::factory()->create([
            'name' => 'Bendahara Ormawa',
            'email' => 'bendahara@ormawa.test',
            'role' => 'bendahara',
        ]);

        $this->actingAs($admin)
            ->get('/anggota?search=Anggota')
            ->assertOk()
            ->assertSee('Anggota Ormawa')
            ->assertDontSee('Bendahara Ormawa');

        $this->actingAs($admin)
            ->get('/anggota?search=bendahara@ormawa.test')
            ->assertOk()
            ->assertSee('Bendahara Ormawa')
            ->assertDontSee('Anggota Ormawa');

        $this->actingAs($admin)
            ->get('/anggota?search=bendahara')
            ->assertOk()
            ->assertSee('Bendahara Ormawa')
            ->assertDontSee('Anggota Ormawa');
    }
}
