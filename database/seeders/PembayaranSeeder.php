<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payments = [
            [
                'alamat' => 'AC ruang tamu tidak dingin, perlu cuci & cek freon — Jl. Demang Lebar Daun, Ilir Barat I, Palembang',
                'jadwal' => '2026-12-18 10:00:00',
                'status' => 'ditampung',
                'tanggal_bayar' => '2026-12-17 14:00:00',
            ],
            [
                'alamat' => 'MCB sering turun dan instalasi panel listrik perlu dicek — Jl. R. Sukamto, Kemuning, Palembang',
                'jadwal' => '2026-12-19 14:00:00',
                'status' => 'ditampung',
                'tanggal_bayar' => '2026-12-18 09:30:00',
            ],
            [
                'alamat' => 'Cuci AC split kamar tidur dan pembersihan filter — Ilir Barat I, Kota Palembang',
                'jadwal' => '2026-12-16 09:00:00',
                'status' => 'dicairkan',
                'tanggal_bayar' => '2026-12-15 16:45:00',
            ],
            [
                'alamat' => 'Cuci AC split kamar tidur utama dan cek tekanan freon — Ilir Barat I, Palembang',
                'jadwal' => '2026-12-20 15:00:00',
                'status' => 'ditampung',
                'tanggal_bayar' => '2026-12-20 08:15:00',
            ],
            [
                'alamat' => 'Perbaikan jalur stop kontak ruang tamu yang sering trip — Ilir Timur I, Palembang',
                'jadwal' => '2026-12-18 10:00:00',
                'status' => 'dicairkan',
                'tanggal_bayar' => '2026-12-17 19:00:00',
            ],
        ];

        foreach ($payments as $payment) {
            $pesanan = Pesanan::query()
                ->where('alamat', $payment['alamat'])
                ->where('jadwal', $payment['jadwal'])
                ->firstOrFail();

            $jumlah = (float) $pesanan->total_tarif;
            $komisi = round($jumlah * 0.10, 2);
            $pendapatanMitra = $jumlah - $komisi;

            Pembayaran::query()->updateOrCreate(
                ['id_pesanan' => $pesanan->id_pesanan],
                [
                    'jumlah' => $jumlah,
                    'komisi' => $komisi,
                    'pendapatan_mitra' => $pendapatanMitra,
                    'status' => $payment['status'],
                    'tanggal_bayar' => $payment['tanggal_bayar'],
                ]
            );
        }
    }
}
