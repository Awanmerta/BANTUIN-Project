<?php

namespace Database\Seeders;

use App\Models\Akun;
use Illuminate\Database\Seeder;

class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'nama' => 'Admin Bantuin!',
                'email' => 'admin@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081270000001',
                'peran' => 'admin',
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'pengguna01@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081271000001',
                'peran' => 'pengguna',
            ],
            [
                'nama' => 'Siti Rahmawati',
                'email' => 'pengguna02@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081271000002',
                'peran' => 'pengguna',
            ],
            [
                'nama' => 'Nadia Putri',
                'email' => 'pengguna03@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081271000003',
                'peran' => 'pengguna',
            ],
            [
                'nama' => 'Ahmad Fauzi, S.T.',
                'email' => 'mitra01@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081272000001',
                'peran' => 'teknisi',
            ],
            [
                'nama' => 'Rizky Pratama',
                'email' => 'mitra02@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081272000002',
                'peran' => 'teknisi',
            ],
            [
                'nama' => 'Dedi Kurniawan',
                'email' => 'mitra03@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081272000003',
                'peran' => 'teknisi',
            ],
            [
                'nama' => 'Hendra Saputra',
                'email' => 'mitra04@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081272000004',
                'peran' => 'teknisi',
            ],
            [
                'nama' => 'Hendra Wijaya',
                'email' => 'mitra05@bantuin.test',
                'password' => 'bantuin123',
                'no_hp' => '081272000005',
                'peran' => 'teknisi',
            ],
        ];

        foreach ($accounts as $account) {
            Akun::query()->updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }
    }
}
