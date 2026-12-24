<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Pesanan;
use App\Models\Teknisi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_dashboard_loads_real_data_from_database(): void
    {
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertOk();
        $response->assertViewHas('adminData', function (array $adminData): bool {
            return count($adminData['mitraApplications']) === 5
                && count($adminData['serviceCategories']) === 3
                && count($adminData['adminTransactions']) === 5;
        });
    }

    public function test_only_admin_can_access_private_mitra_documents_and_video(): void
    {
        Storage::fake('local');

        $this->postJson(route('register'), [
            'role' => 'mitra',
            'nama' => 'Mitra Berkas Privat',
            'email' => 'privat@bantuin.test',
            'no_hp' => '081277777777',
            'password' => 'rahasia123',
            'lokasi' => 'Ilir Barat I, Kota Palembang',
            'kategori' => 'Servis AC',
            'tarif' => 175000,
            'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 100, 'application/pdf'),
            'video_portofolio' => UploadedFile::fake()->create('portofolio.mp4', 300, 'video/mp4'),
        ])->assertCreated();

        $mitraAkun = Akun::query()->where('email', 'privat@bantuin.test')->firstOrFail();
        $teknisi = Teknisi::query()->where('id_akun', $mitraAkun->id_akun)->firstOrFail();
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();

        $docUrl = route('admin.mitra.dokumen', ['teknisi' => $teknisi->id_teknisi, 'index' => 0]);
        $videoUrl = route('admin.mitra.video', ['teknisi' => $teknisi->id_teknisi]);

        auth()->logout();
        $this->get($docUrl)->assertRedirect(route('auth'));
        $this->get($videoUrl)->assertRedirect(route('auth'));

        $this->actingAs($customer)->get($docUrl)->assertForbidden();
        $this->actingAs($customer)->get($videoUrl)->assertForbidden();

        $this->actingAs($mitraAkun)->get($docUrl)->assertForbidden();
        $this->actingAs($mitraAkun)->get($videoUrl)->assertForbidden();

        $this->actingAs($admin)->get($docUrl)
            ->assertOk()
            ->assertHeader('Content-Disposition');

        $this->actingAs($admin)->get($videoUrl)
            ->assertOk()
            ->assertHeader('Content-Disposition');

        $this->actingAs($admin)
            ->get(route('admin.mitra.dokumen', ['teknisi' => $teknisi->id_teknisi, 'index' => 9]))
            ->assertNotFound();
    }

    public function test_admin_can_approve_and_reject_mitra_and_visibility_updates(): void
    {
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $pendingAkun = Akun::query()->where('email', 'mitra05@bantuin.test')->firstOrFail();
        $pendingTeknisi = Teknisi::query()->where('id_akun', $pendingAkun->id_akun)->firstOrFail();

        // Sebelum disetujui: tidak boleh muncul di pencarian pelanggan.
        $this->actingAs($customer)
            ->get(route('customer.index'))
            ->assertOk()
            ->assertViewHas('technicians', function (array $technicians): bool {
                $names = array_column($technicians, 'name');

                return count($technicians) === 4 && ! in_array('Hendra Wijaya', $names, true);
            });

        // Non-admin tidak boleh memverifikasi mitra.
        $this->actingAs($customer)
            ->patchJson(route('admin.mitra.verifikasi', $pendingTeknisi), ['status' => 'terverifikasi'])
            ->assertForbidden();

        // Admin menyetujui mitra.
        $this->actingAs($admin)
            ->patchJson(route('admin.mitra.verifikasi', $pendingTeknisi), ['status' => 'terverifikasi'])
            ->assertOk()
            ->assertJsonPath('mitra.status', 'terverifikasi');

        $pendingTeknisi->refresh();
        $this->assertSame('terverifikasi', $pendingTeknisi->status_verifikasi);
        $this->assertSame('tersedia', $pendingTeknisi->ketersediaan);

        // Setelah disetujui: langsung muncul di pencarian pelanggan.
        $this->actingAs($customer)
            ->get(route('customer.index'))
            ->assertOk()
            ->assertViewHas('technicians', function (array $technicians): bool {
                $names = array_column($technicians, 'name');

                return count($technicians) === 5 && in_array('Hendra Wijaya', $names, true);
            });

        // Admin menolak mitra.
        $this->actingAs($admin)
            ->patchJson(route('admin.mitra.verifikasi', $pendingTeknisi), ['status' => 'ditolak'])
            ->assertOk()
            ->assertJsonPath('mitra.status', 'ditolak');

        $pendingTeknisi->refresh();
        $this->assertSame('ditolak', $pendingTeknisi->status_verifikasi);
        $this->assertSame('tidak', $pendingTeknisi->ketersediaan);

        // Setelah ditolak: kembali tidak muncul di pencarian pelanggan.
        $this->actingAs($customer)
            ->get(route('customer.index'))
            ->assertOk()
            ->assertViewHas('technicians', function (array $technicians): bool {
                $names = array_column($technicians, 'name');

                return count($technicians) === 4 && ! in_array('Hendra Wijaya', $names, true);
            });
    }

    public function test_unverified_mitra_cannot_receive_orders_while_verified_mitra_can(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $pendingAkun = Akun::query()->where('email', 'mitra05@bantuin.test')->firstOrFail();
        $pendingTeknisi = Teknisi::query()->where('id_akun', $pendingAkun->id_akun)->firstOrFail();

        $pendingOrder = Pesanan::query()->create([
            'id_akun' => $customer->id_akun,
            'id_teknisi' => $pendingTeknisi->id_teknisi,
            'jadwal' => '2026-12-22 10:00:00',
            'alamat' => 'Ilir Timur I, Palembang',
            'total_tarif' => 150000.00,
            'status' => 'menunggu',
            'bukti' => null,
        ]);

        // Mitra menunggu: dashboard tidak menampilkan pesanan dan API menolak penerimaan.
        $this->actingAs($pendingAkun)
            ->get(route('mitra.index'))
            ->assertOk()
            ->assertViewHas('mitraState', fn (array $state): bool => $state['canReceiveOrders'] === false
                && $state['verificationStatus'] === 'menunggu'
                && count($state['orders']) === 0);

        $this->actingAs($pendingAkun)
            ->postJson(route('mitra.pesanan.terima', $pendingOrder))
            ->assertForbidden();

        // Mitra terverifikasi dapat menerima pesanannya sendiri yang berstatus menunggu.
        $verifiedAkun = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();
        $verifiedOrder = Pesanan::query()
            ->where('id_teknisi', $verifiedAkun->teknisi->id_teknisi)
            ->where('status', 'menunggu')
            ->firstOrFail();

        $this->actingAs($verifiedAkun)
            ->postJson(route('mitra.pesanan.terima', $verifiedOrder))
            ->assertOk()
            ->assertJson(['status' => 'diproses']);

        $this->assertSame('dikerjakan', $verifiedOrder->fresh()->status);
    }

    public function test_admin_can_create_and_toggle_service_categories(): void
    {
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();

        $this->actingAs($customer)
            ->postJson(route('admin.kategori.store'), [
                'nama_kategori' => 'Perbaikan Pipa',
                'tarif_acuan' => 175000,
            ])
            ->assertForbidden();

        $createRes = $this->actingAs($admin)
            ->postJson(route('admin.kategori.store'), [
                'nama_kategori' => 'Perbaikan Pipa',
                'tarif_acuan' => 175000,
            ])
            ->assertCreated()
            ->assertJsonPath('category.name', 'Perbaikan Pipa')
            ->assertJsonPath('category.baseRate', 175000)
            ->assertJsonPath('category.active', true);

        $kategoriId = (int) $createRes->json('category.id');

        $this->assertDatabaseHas('kategori', [
            'id_kategori' => $kategoriId,
            'nama_kategori' => 'Perbaikan Pipa',
            'aktif' => true,
        ]);

        // Toggle nonaktif.
        $this->actingAs($admin)
            ->patchJson(route('admin.kategori.toggle', $kategoriId))
            ->assertOk()
            ->assertJsonPath('category.active', false);

        $this->assertDatabaseHas('kategori', [
            'id_kategori' => $kategoriId,
            'aktif' => false,
        ]);
    }

    public function test_admin_can_release_payout_for_completed_order(): void
    {
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();

        $createRes = $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $mitra->teknisi->id_teknisi,
                'jadwal' => now()->addDays(7)->format('Y-m-d 10:00'),
                'alamat' => 'Ilir Barat I, Palembang',
            ])
            ->assertCreated();

        $pesanan = Pesanan::query()->findOrFail((int) $createRes->json('order.dbId'));

        // Belum selesai -> tidak boleh dicairkan.
        $this->actingAs($admin)
            ->postJson(route('admin.transaksi.cairkan', $pesanan))
            ->assertStatus(422);

        // Tandai selesai tanpa dicairkan terlebih dahulu (simulasi siap_cair).
        $pesanan->status = 'selesai';
        $pesanan->save();

        $this->actingAs($admin)
            ->postJson(route('admin.transaksi.cairkan', $pesanan))
            ->assertOk()
            ->assertJsonPath('transaction.escrowStatus', 'dicairkan')
            ->assertJsonPath('transaction.fee', 15000)
            ->assertJsonPath('transaction.share', 135000);

        $this->assertSame('dicairkan', $pesanan->pembayaran->fresh()->status);
    }

    public function test_rejected_order_shows_dikembalikan_in_admin_and_inactive_category_is_hidden_everywhere(): void
    {
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();

        // Buat pesanan lalu tolak oleh mitra -> pembayaran menjadi dikembalikan.
        $createRes = $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $mitra->teknisi->id_teknisi,
                'jadwal' => now()->addDays(8)->format('Y-m-d 10:00'),
                'alamat' => 'Ilir Barat I, Palembang',
            ])
            ->assertCreated();

        $orderId = (int) $createRes->json('order.dbId');
        $pesanan = Pesanan::query()->findOrFail($orderId);

        $this->actingAs($mitra)
            ->postJson(route('mitra.pesanan.tolak', $pesanan))
            ->assertOk();

        // Admin harus melihat escrowStatus = dikembalikan (bukan ditahan).
        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertViewHas('adminData', function (array $adminData) use ($orderId): bool {
                $tx = collect($adminData['adminTransactions'])->firstWhere('dbId', $orderId);

                return $tx !== null && $tx['escrowStatus'] === 'dikembalikan';
            });

        // Nonaktifkan kategori Servis Pendingin Ruangan (AC).
        $acCategoryId = $mitra->teknisi->id_kategori;
        $this->actingAs($admin)
            ->patchJson(route('admin.kategori.toggle', $acCategoryId))
            ->assertOk()
            ->assertJsonPath('category.active', false);

        // Pencarian pelanggan tidak lagi menampilkan teknisi AC atau opsi kategori AC.
        $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search'))
            ->assertOk()
            ->assertJsonPath('count', 2);

        $this->actingAs($customer)
            ->get(route('customer.index'))
            ->assertOk()
            ->assertViewHas('categories', fn (array $cats): bool => ! collect($cats)->contains('label', 'Servis Pendingin Ruangan (AC)'));

        // Halaman daftar tidak lagi menampilkan kategori nonaktif.
        auth()->logout();
        $this->get(route('auth'))
            ->assertOk()
            ->assertViewHas('categories', fn ($cats): bool => ! $cats->contains('nama_kategori', 'Servis Pendingin Ruangan (AC)'));
    }
}
