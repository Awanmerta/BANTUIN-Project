<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Instalasi Listrik',
            'Servis Pendingin Ruangan (AC)',
            'Perbaikan Perangkat Komputer',
        ];

        foreach ($categories as $namaKategori) {
            Kategori::query()->firstOrCreate([
                'nama_kategori' => $namaKategori,
            ]);
        }
    }
}
