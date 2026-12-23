<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Pesanan;
use App\Models\Teknisi;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = [
            [
                'customer_email' => 'pengguna01@bantuin.test',
                'mitra_email' => 'mitra01@bantuin.test',
                'jadwal' => '2026-12-18 10:00:00',
                'alamat' => 'AC ruang tamu tidak dingin, perlu cuci & cek freon — Jl. Demang Lebar Daun, Ilir Barat I, Palembang',
                'total_tarif' => 200000.00,
                'status' => 'menunggu',
                'bukti' => 'bukti_ac_101.jpg',
            ],
            [
                'customer_email' => 'pengguna02@bantuin.test',
                'mitra_email' => 'mitra02@bantuin.test',
                'jadwal' => '2026-12-19 14:00:00',
                'alamat' => 'MCB sering turun dan instalasi panel listrik perlu dicek — Jl. R. Sukamto, Kemuning, Palembang',
                'total_tarif' => 200000.00,
                'status' => 'dikerjakan',
                'bukti' => 'video_panel_102.mp4',
            ],
            [
                'customer_email' => 'pengguna03@bantuin.test',
                'mitra_email' => 'mitra01@bantuin.test',
                'jadwal' => '2026-12-16 09:00:00',
                'alamat' => 'Cuci AC split kamar tidur dan pembersihan filter — Ilir Barat I, Kota Palembang',
                'total_tarif' => 150000.00,
                'status' => 'selesai',
                'bukti' => 'bukti_cuci_ac_103.jpg',
            ],
            [
                'customer_email' => 'pengguna01@bantuin.test',
                'mitra_email' => 'mitra01@bantuin.test',
                'jadwal' => '2026-12-20 15:00:00',
                'alamat' => 'Cuci AC split kamar tidur utama dan cek tekanan freon — Ilir Barat I, Palembang',
                'total_tarif' => 150000.00,
                'status' => 'dikerjakan',
                'bukti' => 'bukti_cuci_ac_bnt001.jpg',
            ],
            [
                'customer_email' => 'pengguna01@bantuin.test',
                'mitra_email' => 'mitra02@bantuin.test',
                'jadwal' => '2026-12-18 10:00:00',
                'alamat' => 'Perbaikan jalur stop kontak ruang tamu yang sering trip — Ilir Timur I, Palembang',
                'total_tarif' => 200000.00,
                'status' => 'selesai',
                'bukti' => 'bukti_panel_mcb_bnt004.jpg',
            ],
        ];

        foreach ($orders as $order) {
            $customer = Akun::query()->where('email', $order['customer_email'])->firstOrFail();
            $mitraAkun = Akun::query()->where('email', $order['mitra_email'])->firstOrFail();
            $teknisi = Teknisi::query()->where('id_akun', $mitraAkun->id_akun)->firstOrFail();

            Pesanan::query()->updateOrCreate(
                [
                    'id_akun' => $customer->id_akun,
                    'id_teknisi' => $teknisi->id_teknisi,
                    'jadwal' => $order['jadwal'],
                    'alamat' => $order['alamat'],
                ],
                [
                    'total_tarif' => $order['total_tarif'],
                    'status' => $order['status'],
                    'bukti' => $order['bukti'],
                ]
            );
        }
    }
}
