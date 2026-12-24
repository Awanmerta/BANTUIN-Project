<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Teknisi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_full_order_lifecycle_persists_to_database_and_syncs_across_portals(): void
    {
        Storage::fake('local');

        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();
        $otherCustomer = Akun::query()->where('email', 'pengguna02@bantuin.test')->firstOrFail();
        $ahmad = $mitra->teknisi;

        // 1. Pelanggan memesan Ahmad Fauzi untuk jadwal mendatang.
        $createRes = $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $ahmad->id_teknisi,
                'jadwal' => now()->addDays(2)->format('Y-m-d 18:17'),
                'alamat' => 'Cuci AC ruang keluarga, Ilir Barat I',
            ])
            ->assertCreated();

        $orderId = (int) $createRes->json('order.dbId');
        $pesanan = Pesanan::query()->findOrFail($orderId);
        $pembayaran = Pembayaran::query()->where('id_pesanan', $orderId)->firstOrFail();

        $this->assertSame('menunggu', $pesanan->status);
        $this->assertEquals(150000.00, (float) $pesanan->total_tarif);
        $this->assertEquals(150000.00, (float) $pembayaran->jumlah);
        $this->assertEquals(15000.00, (float) $pembayaran->komisi);
        $this->assertEquals(135000.00, (float) $pembayaran->pendapatan_mitra);
        $this->assertSame('ditampung', $pembayaran->status);

        // Muncul di dashboard mitra01 setelah refresh dan di /customer/pesanan.
        $this->actingAs($mitra)
            ->get(route('mitra.index'))
            ->assertOk()
            ->assertViewHas('mitraState', fn (array $state): bool => collect($state['orders'])->contains('dbId', $orderId));

        $this->actingAs($customer)
            ->get(route('customer.pesanan'))
            ->assertOk()
            ->assertViewHas('ordersData', fn (array $orders): bool => collect($orders)->contains('dbId', $orderId));

        // 2. Mitra menerima pesanan.
        $this->actingAs($mitra)
            ->postJson(route('mitra.pesanan.terima', $pesanan))
            ->assertOk()
            ->assertJson(['status' => 'diproses']);
        $this->assertSame('dikerjakan', $pesanan->fresh()->status);

        // 3. Mitra mengunggah bukti pekerjaan ke disk privat.
        $proofRes = $this->actingAs($mitra)
            ->postJson(route('mitra.pesanan.bukti', $pesanan), [
                'bukti' => UploadedFile::fake()->create('bukti_selesai.mp4', 250, 'video/mp4'),
            ])
            ->assertOk();

        $pesanan->refresh();
        $this->assertNotNull($pesanan->bukti);
        Storage::disk('local')->assertExists($pesanan->bukti);
        $this->assertNotEmpty($proofRes->json('proofUrl'));

        // Akses bukti privat dibatasi hanya pemilik pelanggan, pemilik mitra, dan admin.
        $proofUrl = route('pesanan.bukti', $pesanan);
        $this->actingAs($otherCustomer)->get($proofUrl)->assertForbidden();
        $this->actingAs($customer)->get($proofUrl)->assertOk();
        $this->actingAs($mitra)->get($proofUrl)->assertOk();
        $this->actingAs($admin)->get($proofUrl)->assertOk();

        // 4. Pelanggan lain tidak boleh menyelesaikan pesanan orang lain.
        $this->actingAs($otherCustomer)
            ->postJson(route('customer.pesanan.selesai', $pesanan))
            ->assertForbidden();

        // 5. Pelanggan mengonfirmasi selesai -> status selesai & dana dicairkan.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.selesai', $pesanan))
            ->assertOk()
            ->assertJsonPath('order.status', 'selesai');

        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->assertSame('dicairkan', $pembayaran->fresh()->status);

        // Berpindah dari /customer/pesanan ke /customer/riwayat.
        $this->actingAs($customer)
            ->get(route('customer.pesanan'))
            ->assertOk()
            ->assertViewHas('ordersData', fn (array $orders): bool => ! collect($orders)->contains('dbId', $orderId));

        $this->actingAs($customer)
            ->get(route('customer.riwayat'))
            ->assertOk()
            ->assertViewHas('ordersData', fn (array $orders): bool => collect($orders)->contains('dbId', $orderId));
    }

    public function test_mitra_can_reject_pending_order_and_refund_escrow(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();

        $createRes = $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $mitra->teknisi->id_teknisi,
                'jadwal' => now()->addDays(3)->format('Y-m-d 10:00'),
                'alamat' => 'Cek freon AC, Ilir Barat I',
            ])
            ->assertCreated();

        $pesanan = Pesanan::query()->findOrFail((int) $createRes->json('order.dbId'));

        $this->actingAs($mitra)
            ->postJson(route('mitra.pesanan.tolak', $pesanan))
            ->assertOk()
            ->assertJson(['status' => 'ditolak']);

        $this->assertSame('ditolak', $pesanan->fresh()->status);
        $this->assertSame('dikembalikan', $pesanan->pembayaran->fresh()->status);
    }

    public function test_booking_validates_schedule_verification_and_availability(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $pendingTeknisi = Akun::query()->where('email', 'mitra05@bantuin.test')->firstOrFail()->teknisi;
        $unavailableTeknisi = Akun::query()->where('email', 'mitra03@bantuin.test')->firstOrFail()->teknisi;
        $verifiedTeknisi = Teknisi::query()->terverifikasi()->where('ketersediaan', 'tersedia')->firstOrFail();

        // Jadwal lampau ditolak.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $verifiedTeknisi->id_teknisi,
                'jadwal' => '2020-01-01 08:00',
                'alamat' => 'Tes jadwal lampau',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['jadwal']);

        // Mitra belum terverifikasi ditolak.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $pendingTeknisi->id_teknisi,
                'jadwal' => now()->addDays(4)->format('Y-m-d 09:00'),
                'alamat' => 'Tes mitra pending',
            ])
            ->assertForbidden();

        // Mitra sedang tidak tersedia ditolak.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $unavailableTeknisi->id_teknisi,
                'jadwal' => now()->addDays(4)->format('Y-m-d 09:00'),
                'alamat' => 'Tes mitra sibuk',
            ])
            ->assertStatus(422);
    }

    public function test_customer_can_submit_review_for_completed_order_and_updates_rating(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $otherCustomer = Akun::query()->where('email', 'pengguna02@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();

        $createRes = $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $mitra->teknisi->id_teknisi,
                'jadwal' => now()->addDays(5)->format('Y-m-d 14:00'),
                'alamat' => 'Kemuning, Palembang',
            ])
            ->assertCreated();

        $pesanan = Pesanan::query()->findOrFail((int) $createRes->json('order.dbId'));

        // Belum selesai -> tidak bisa diulas.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.ulasan', $pesanan), [
                'rating' => 5,
                'komentar' => 'Belum selesai',
            ])
            ->assertStatus(422);

        // Selesaikan pesanan.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.selesai', $pesanan))
            ->assertOk();

        // Pelanggan lain ditolak.
        $this->actingAs($otherCustomer)
            ->postJson(route('customer.pesanan.ulasan', $pesanan), [
                'rating' => 4,
                'komentar' => 'Bukan pesanan saya',
            ])
            ->assertForbidden();

        // Simpan ulasan berhasil.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.ulasan', $pesanan), [
                'rating' => 3,
                'komentar' => 'Pekerjaan rapi dan cukup cepat.',
            ])
            ->assertCreated()
            ->assertJsonPath('order.rating', 3)
            ->assertJsonPath('order.review', 'Pekerjaan rapi dan cukup cepat.');

        $this->assertDatabaseHas('ulasan', [
            'id_pesanan' => $pesanan->id_pesanan,
            'rating' => 3,
            'komentar' => 'Pekerjaan rapi dan cukup cepat.',
        ]);

        // Ulasan ganda ditolak.
        $this->actingAs($customer)
            ->postJson(route('customer.pesanan.ulasan', $pesanan), [
                'rating' => 5,
                'komentar' => 'Ulasan kedua',
            ])
            ->assertStatus(422);
    }

    public function test_mitra_availability_toggle_persists_and_dashboard_resolves_customer_location(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();
        $pendingMitra = Akun::query()->where('email', 'mitra05@bantuin.test')->firstOrFail();

        // Mitra belum terverifikasi ditolak.
        $this->actingAs($pendingMitra)
            ->patchJson(route('mitra.ketersediaan'), ['available' => true])
            ->assertForbidden();

        // Mitra terverifikasi bisa ubah menjadi tidak tersedia.
        $this->actingAs($mitra)
            ->patchJson(route('mitra.ketersediaan'), ['available' => false])
            ->assertOk()
            ->assertJson(['available' => false, 'ketersediaan' => 'tidak']);

        $this->assertSame('tidak', $mitra->teknisi->fresh()->ketersediaan);

        // Tidak muncul pada filter tersedia di pencarian pelanggan.
        $availableRes = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', ['availability' => 'tersedia']))
            ->assertOk();
        $this->assertNotContains('Ahmad Fauzi, S.T.', array_column($availableRes->json('data'), 'name'));

        // Ubah kembali menjadi tersedia.
        $this->actingAs($mitra)
            ->patchJson(route('mitra.ketersediaan'), ['available' => true])
            ->assertOk()
            ->assertJson(['available' => true, 'ketersediaan' => 'tersedia']);

        // Pesanan dengan alamat Kemuning -> koordinat Kemuning, bukan hardcoded Ilir Barat I.
        $orderRes = $this->actingAs($customer)
            ->postJson(route('customer.pesanan.store'), [
                'id_teknisi' => $mitra->teknisi->id_teknisi,
                'jadwal' => now()->addDays(6)->format('Y-m-d 09:00'),
                'alamat' => 'Jl. Basuki Rahmat, Kemuning',
            ])
            ->assertCreated();

        $orderId = (int) $orderRes->json('order.dbId');

        $this->actingAs($mitra)
            ->get(route('mitra.index'))
            ->assertOk()
            ->assertSee('unpkg.com/leaflet@1.9.4/dist/leaflet.js', false)
            ->assertDontSee('maps.googleapis.com/maps/api/js')
            ->assertViewHas('mitraState', function (array $state) use ($orderId): bool {
                $order = collect($state['orders'])->firstWhere('dbId', $orderId);

                return $order !== null
                    && abs($order['lat'] - (-2.9554)) < 0.001
                    && abs($order['lng'] - 104.7582) < 0.001
                    && $order['fee'] === 15000.0
                    && $order['share'] === 135000.0;
            });
    }
}
