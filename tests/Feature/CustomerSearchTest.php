<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Pesanan;
use App\Models\Teknisi;
use App\Models\Ulasan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_search_sorts_technicians_by_nearest_distance_from_selected_coordinates(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();

        // Dari Bukit Besar / Ilir Barat I: Ahmad Fauzi terdekat.
        $ib1 = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', [
                'lat' => -2.9856,
                'lng' => 104.7327,
            ]))
            ->assertOk()
            ->assertJsonPath('count', 4);

        $ib1Names = array_column($ib1->json('data'), 'name');
        $this->assertSame('Ahmad Fauzi, S.T.', $ib1Names[0]);

        $ib1Distances = array_column($ib1->json('data'), 'distanceKm');
        $sortedIb1 = $ib1Distances;
        sort($sortedIb1);
        $this->assertSame($sortedIb1, $ib1Distances);

        // Dari Seberang Ulu I / Jakabaring: Hendra Saputra terdekat.
        $su1 = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', [
                'lat' => -3.0019,
                'lng' => 104.7891,
            ]))
            ->assertOk()
            ->assertJsonPath('count', 4);

        $this->assertSame('Hendra Saputra', $su1->json('data.0.name'));

        // Pastikan mitra menunggu (Hendra Wijaya) tidak pernah muncul.
        $su1Names = array_column($su1->json('data'), 'name');
        $this->assertNotContains('Hendra Wijaya', $su1Names);
    }

    public function test_category_and_availability_filters_work(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();

        $acResponse = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', ['category' => 'Servis AC']))
            ->assertOk()
            ->assertJsonPath('count', 2);

        $this->assertEqualsCanonicalizing(
            ['Ahmad Fauzi, S.T.', 'Hendra Saputra'],
            array_column($acResponse->json('data'), 'name')
        );

        $availableResponse = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', ['availability' => 'tersedia']))
            ->assertOk()
            ->assertJsonPath('count', 3);

        $this->assertNotContains('Dedi Kurniawan', array_column($availableResponse->json('data'), 'name'));

        $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', [
                'category' => 'Perbaikan Komputer',
                'availability' => 'tersedia',
            ]))
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_rating_and_review_count_are_calculated_from_ulasan_table(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();
        $ahmad = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail()->teknisi;

        // Seed awal: Ahmad Fauzi memiliki 1 ulasan rating 5.
        $initial = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', ['category' => 'Servis AC']))
            ->assertOk();

        $ahmadRow = collect($initial->json('data'))->firstWhere('id', $ahmad->id_teknisi);
        $this->assertSame(5, $ahmadRow['rating']);
        $this->assertSame(1, $ahmadRow['reviewsCount']);

        // Tambah ulasan rating 3 pada pesanan selesai/lain milik Ahmad Fauzi.
        $order = Pesanan::query()
            ->where('id_teknisi', $ahmad->id_teknisi)
            ->whereDoesntHave('ulasan')
            ->firstOrFail();

        Ulasan::query()->create([
            'id_pesanan' => $order->id_pesanan,
            'rating' => 3,
            'komentar' => 'Cukup baik dan tepat waktu.',
            'tanggal' => '2026-12-21 10:00:00',
        ]);

        $updated = $this->actingAs($customer)
            ->getJson(route('customer.teknisi.search', ['category' => 'Servis AC']))
            ->assertOk();

        $ahmadUpdated = collect($updated->json('data'))->firstWhere('id', $ahmad->id_teknisi);
        $this->assertSame(4, $ahmadUpdated['rating']);
        $this->assertSame(2, $ahmadUpdated['reviewsCount']);
    }

    public function test_newly_registered_mitra_automatically_receives_coordinates(): void
    {
        Storage::fake('local');

        $this->postJson(route('register'), [
            'role' => 'mitra',
            'nama' => 'Mitra Ilir Barat II',
            'email' => 'ib2@bantuin.test',
            'no_hp' => '081276543210',
            'password' => 'rahasia123',
            'lokasi' => 'Ilir Barat II, Kota Palembang',
            'kategori' => 'Instalasi Listrik',
            'tarif' => 190000,
            'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 100, 'application/pdf'),
            'video_portofolio' => UploadedFile::fake()->create('portofolio.mp4', 200, 'video/mp4'),
        ])->assertCreated();

        $akun = Akun::query()->where('email', 'ib2@bantuin.test')->firstOrFail();
        $teknisi = Teknisi::query()->where('id_akun', $akun->id_akun)->firstOrFail();

        $this->assertSame('-2.9912,104.7495', $teknisi->lokasi);

        // Uji area tidak dikenal -> fallback pusat Kota Palembang.
        $this->postJson(route('register'), [
            'role' => 'mitra',
            'nama' => 'Mitra Area Lain',
            'email' => 'arealain@bantuin.test',
            'no_hp' => '081276543211',
            'password' => 'rahasia123',
            'lokasi' => 'Perumahan Contoh, Palembang',
            'kategori' => 'Instalasi Listrik',
            'tarif' => 190000,
            'sertifikat' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'ijazah' => UploadedFile::fake()->create('ijazah.pdf', 100, 'application/pdf'),
            'video_portofolio' => UploadedFile::fake()->create('portofolio.mp4', 200, 'video/mp4'),
        ])->assertCreated();

        $otherAkun = Akun::query()->where('email', 'arealain@bantuin.test')->firstOrFail();
        $otherTeknisi = Teknisi::query()->where('id_akun', $otherAkun->id_akun)->firstOrFail();

        $this->assertSame('-2.9761,104.7754', $otherTeknisi->lokasi);
    }

    public function test_customer_page_uses_leaflet_openstreetmap_instead_of_google_maps(): void
    {
        $customer = Akun::query()->where('email', 'pengguna01@bantuin.test')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('customer.index'))
            ->assertOk()
            ->assertDontSee('maps.googleapis.com/maps/api/js')
            ->assertSee('unpkg.com/leaflet@1.9.4/dist/leaflet.js', false)
            ->assertSee('OpenStreetMap', false)
            ->assertViewHas('technicians', fn (array $items): bool => count($items) === 4);
    }

    public function test_search_endpoint_is_protected_by_customer_role_middleware(): void
    {
        $this->getJson(route('customer.teknisi.search'))->assertUnauthorized();

        $mitra = Akun::query()->where('email', 'mitra01@bantuin.test')->firstOrFail();
        $admin = Akun::query()->where('email', 'admin@bantuin.test')->firstOrFail();

        $this->actingAs($mitra)->getJson(route('customer.teknisi.search'))->assertForbidden();
        $this->actingAs($admin)->getJson(route('customer.teknisi.search'))->assertForbidden();
    }
}
