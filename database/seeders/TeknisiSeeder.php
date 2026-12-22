<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Kategori;
use App\Models\Teknisi;
use Illuminate\Database\Seeder;

class TeknisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technicians = [
            [
                'email' => 'mitra01@bantuin.test',
                'nama_kategori' => 'Servis Pendingin Ruangan (AC)',
                'keahlian' => 'Sertifikat Kompetensi Teknisi Pendingin BNSP - Perbaikan & cuci AC split 1/2 PK – 2 PK area Bukit Besar dan Demang Lebar Daun.',
                'tarif' => 150000.00,
                'lokasi' => '-2.9831,104.7365',
                'ketersediaan' => 'tersedia',
                'dokumen' => 'sertifikat_ac_2025.pdf,ktp_ahmad.jpg,ijazah_s1.pdf',
                'video_portofolio' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'email' => 'mitra02@bantuin.test',
                'nama_kategori' => 'Instalasi Listrik',
                'keahlian' => 'Sertifikat Ketenagalistrikan Tegangan Rendah - Pemasangan MCB, panel rumah tangga, dan pelacakan korsleting listrik.',
                'tarif' => 200000.00,
                'lokasi' => '-2.9748,104.7721',
                'ketersediaan' => 'tersedia',
                'dokumen' => 'sertifikat_k3_listrik.pdf,ktp_rizky.jpg,ijazah_d3.pdf,portofolio_panel.pdf',
                'video_portofolio' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'email' => 'mitra03@bantuin.test',
                'nama_kategori' => 'Perbaikan Perangkat Komputer',
                'keahlian' => 'Sertifikasi Teknisi Komputer & Jaringan - Instal ulang OS, pembersihan thermal paste laptop, dan upgrade SSD.',
                'tarif' => 125000.00,
                'lokasi' => '-2.9554,104.7582',
                'ketersediaan' => 'tidak',
                'dokumen' => 'sertifikat_komputer.pdf,ktp_dedi.jpg,ijazah_dedi.pdf',
                'video_portofolio' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'email' => 'mitra04@bantuin.test',
                'nama_kategori' => 'Servis Pendingin Ruangan (AC)',
                'keahlian' => 'Sertifikat Teknisi Tata Udara - Isi freon R32/R410A dan perbaikan modul indoor AC.',
                'tarif' => 175000.00,
                'lokasi' => '-3.0042,104.7855',
                'ketersediaan' => 'tersedia',
                'dokumen' => 'sertifikat_tata_udara.pdf,ktp_hendra_s.jpg,ijazah_hendra_s.pdf',
                'video_portofolio' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'status_verifikasi' => 'terverifikasi',
            ],
            [
                'email' => 'mitra05@bantuin.test',
                'nama_kategori' => 'Servis Pendingin Ruangan (AC)',
                'keahlian' => 'Sertifikat Pendingin BNSP - Servis AC area Ilir Timur I, Palembang.',
                'tarif' => 150000.00,
                'lokasi' => '-2.9761,104.7754',
                'ketersediaan' => 'tidak',
                'dokumen' => 'sertifikat_pendingin_bnsp.pdf,ktp_hendra_blur.jpg,ijazah_smk_teknik.pdf,surat_pengalaman_kerja.pdf',
                'video_portofolio' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'status_verifikasi' => 'menunggu',
            ],
        ];

        foreach ($technicians as $item) {
            $akun = Akun::query()->where('email', $item['email'])->firstOrFail();
            $kategori = Kategori::query()->where('nama_kategori', $item['nama_kategori'])->firstOrFail();

            Teknisi::query()->updateOrCreate(
                ['id_akun' => $akun->id_akun],
                [
                    'id_kategori' => $kategori->id_kategori,
                    'keahlian' => $item['keahlian'],
                    'tarif' => $item['tarif'],
                    'lokasi' => $item['lokasi'],
                    'ketersediaan' => $item['ketersediaan'],
                    'dokumen' => $item['dokumen'],
                    'video_portofolio' => $item['video_portofolio'],
                    'status_verifikasi' => $item['status_verifikasi'],
                ]
            );
        }
    }
}
