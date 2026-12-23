<?php

namespace Database\Seeders;

use App\Models\Pesanan;
use App\Models\Ulasan;
use Illuminate\Database\Seeder;

class UlasanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pesanan = Pesanan::query()
            ->where('alamat', 'Cuci AC split kamar tidur dan pembersihan filter — Ilir Barat I, Kota Palembang')
            ->where('jadwal', '2026-12-16 09:00:00')
            ->firstOrFail();

        Ulasan::query()->updateOrCreate(
            ['id_pesanan' => $pesanan->id_pesanan],
            [
                'rating' => 5,
                'komentar' => 'Pengerjaan cuci AC sangat rapi, cepat, dan unit kembali dingin.',
                'tanggal' => '2026-12-16 13:00:00',
            ]
        );
    }
}
