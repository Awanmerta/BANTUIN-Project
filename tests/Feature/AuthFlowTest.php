<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Teknisi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guests_are_redirected_to_auth_page_from_protected_routes(): void
    {
        $this->get('/')->assertOk();

        foreach (['/customer', '/customer/pesanan', '/customer/riwayat', '/mitra', '/admin'] as $path) {
            $this->get($path)->assertRedirect(route('auth'));
        }
    }

    public function test_all_three_roles_can_login_with_correct_role_and_credentials(): void
    {
        $cases = [
            ['role' => 'customer', 'email' => 'pengguna01@bantuin.test', 'redirect' => route('customer.index')],
            ['role' => 'mitra', 'email' => 'mitra01@bantuin.test', 'redirect' => route('mitra.index')],
            ['role' => 'admin', 'email' => 'admin@bantuin.test', 'redirect' => route('admin.index')],
        ];

        foreach ($cases as $case) {
            $response = $this->postJson(route('login'), [
                'role' => $case['role'],
                'email' => $case['email'],
                'password' => 'bantuin123',
            ]);

            $response->assertOk()
                ->assertJson([
                    'redirect' => $case['redirect'],
                    'role' => $case['role'],
                ]);

            $akun = Akun::query()->where('email', $case['email'])->firstOrFail();
            $this->assertAuthenticatedAs($akun);

            $this->post(route('logout'))->assertRedirect(route('auth'));
            $this->assertGuest();
        }
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->postJson(route('login'), [
            'role' => 'customer',
            'email' => 'pengguna01@bantuin.test',
            'password' => 'salah-banget',
        ])->assertStatus(422)
            ->assertJson(['message' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_login_fails_when_selected_role_does_not_match_account_role(): void
    {
        $this->postJson(route('login'), [
            'role' => 'admin',
            'email' => 'pengguna01@bantuin.test',
            'password' => 'bantuin123',
        ])->assertStatus(422)
            ->assertJson(['message' => 'Peran akun tidak sesuai dengan pilihan login.']);

        $this->assertGuest();
    }

    public function test_customer_can_register_and_is_authenticated(): void
    {
        $response = $this->postJson(route('register'), [
            'role' => 'customer',
            'nama' => 'Pelanggan Baru',
            'email' => 'baru@bantuin.test',
            'no_hp' => '081279999999',
            'password' => 'rahasia123',
            'lokasi' => 'Ilir Barat I, Kota Palembang',
        ]);

        $response->assertCreated()
            ->assertJson(['redirect' => route('customer.index')]);

        $akun = Akun::query()->where('email', 'baru@bantuin.test')->firstOrFail();
        $this->assertSame('pengguna', $akun->peran);
        $this->assertTrue(Hash::check('rahasia123', $akun->password));
        $this->assertAuthenticatedAs($akun);
    }

    public function test_mitra_can_register_with_documents_and_portfolio_video(): void
    {
        Storage::fake('local');

        $response = $this->postJson(route('register'), [
            'role' => 'mitra',
            'nama' => 'Teknisi Baru',
            'email' => 'mitra.baru@bantuin.test',
            'no_hp' => '081278888888',
            'password' => 'rahasia123',
            'lokasi' => 'Kemuning, Kota Palembang',
            'kategori' => 'Servis AC',
            'tarif' => 180000,
            'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 120, 'application/pdf'),
            'dokumen_pendukung' => UploadedFile::fake()->create('pendukung.pdf', 80, 'application/pdf'),
            'video_portofolio' => UploadedFile::fake()->create('portofolio.mp4', 500, 'video/mp4'),
        ]);

        $response->assertCreated()
            ->assertJson(['redirect' => route('mitra.index')]);

        $akun = Akun::query()->where('email', 'mitra.baru@bantuin.test')->firstOrFail();
        $this->assertSame('teknisi', $akun->peran);
        $this->assertAuthenticatedAs($akun);

        $teknisi = Teknisi::query()->where('id_akun', $akun->id_akun)->firstOrFail();
        $this->assertSame('menunggu', $teknisi->status_verifikasi);
        $this->assertSame('tidak', $teknisi->ketersediaan);
        $this->assertSame('Servis Pendingin Ruangan (AC)', $teknisi->kategori->nama_kategori);
        $this->assertEquals(180000.00, (float) $teknisi->tarif);

        $dokumenList = explode(',', (string) $teknisi->dokumen);
        $this->assertCount(4, $dokumenList);
        foreach ($dokumenList as $path) {
            Storage::disk('local')->assertExists($path);
        }
        Storage::disk('local')->assertExists((string) $teknisi->video_portofolio);
    }

    public function test_public_registration_rejects_admin_role(): void
    {
        $this->postJson(route('register'), [
            'role' => 'admin',
            'nama' => 'Admin Palsu',
            'email' => 'palsu@bantuin.test',
            'no_hp' => '081270000099',
            'password' => 'rahasia123',
            'lokasi' => 'Kota Palembang',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['role']);

        $this->assertDatabaseMissing('akun', ['email' => 'palsu@bantuin.test']);
    }

    public function test_role_middleware_restricts_access_to_other_roles_pages(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();

        $this->actingAs($customer)->get('/customer')->assertOk();
        $this->actingAs($customer)->get('/customer/pesanan')->assertOk();
        $this->actingAs($customer)->get('/customer/riwayat')->assertOk();
        $this->actingAs($customer)->get('/mitra')->assertForbidden();
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $this->actingAs($mitra)->get('/mitra')->assertOk();
        $this->actingAs($mitra)->get('/customer')->assertForbidden();
        $this->actingAs($mitra)->get('/admin')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/customer')->assertForbidden();
        $this->actingAs($admin)->get('/mitra')->assertForbidden();
    }

    public function test_authenticated_users_visiting_root_redirect_to_their_dashboard(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();

        $this->actingAs($customer)->get('/')->assertRedirect(route('customer.index'));
        $this->actingAs($mitra)->get('/')->assertRedirect(route('mitra.index'));
        $this->actingAs($admin)->get('/')->assertRedirect(route('admin.index'));
    }

    public function test_logout_invalidates_session_and_blocks_protected_pages(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();

        $this->actingAs($customer)->post(route('logout'))->assertRedirect(route('auth'));
        $this->assertGuest();

        $this->get('/customer')->assertRedirect(route('auth'));
    }
}
