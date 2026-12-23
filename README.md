# Bantuin!

**Bantuin!** adalah aplikasi web penyewaan jasa teknisi dan tenaga bantuan berbasis lokasi di **Kota Palembang**, dibangun dengan Laravel sebagai proyek perancangan sistem (Program Studi Manajemen Informatika, Politeknik Negeri Sriwijaya).

Aplikasi ini menghubungkan tiga peran dalam satu platform: **Pelanggan (Customer)**, **Teknisi (Mitra)**, dan **Admin**.

> **Status Project:** Repositori ini **100% merupakan prototipe kasar** untuk keperluan tugas/demo perancangan sistem dan **tidak akan dilanjutkan pengembangannya** (kecuali dilakukan *overhaul* menyeluruh atau dibuat ulang dari awal). Tidak ditujukan untuk penggunaan produksi.

## Fitur Utama

- **Autentikasi Multi-Role** — Registrasi (pelanggan & mitra dengan unggah berkas), login, dan logout menggunakan tabel `akun` dengan perlindungan middleware per peran.
- **Portal Pelanggan (`/customer`)**
  - Pencarian teknisi terverifikasi berdasarkan **jarak terdekat** (rumus Haversine dari titik area Palembang atau GPS).
  - Peta interaktif **Leaflet + OpenStreetMap** (dengan fallback daftar lokasi saat offline).
  - Filter kategori jasa aktif dan ketersediaan, serta rating/ulasan langsung dari tabel `ulasan`.
  - Pemesanan terjadwal dengan skema **escrow** otomatis (90% pendapatan mitra, 10% komisi platform).
  - Pemantauan pesanan aktif (`/customer/pesanan`), konfirmasi selesai & pencairan dana, serta riwayat + pemberian rating/ulasan (`/customer/riwayat`).
- **Portal Teknisi / Mitra (`/mitra`)**
  - Status verifikasi admin dan toggle ketersediaan tersimpan ke database.
  - Terima atau tolak pesanan masuk (menolak pesanan mengembalikan status pembayaran menjadi `dikembalikan`).
  - Unggah bukti foto/video pekerjaan ke disk privat (`storage/app/private`).
  - Ringkasan bagi hasil (90%/10%) dan peta lokasi pelanggan.
- **Portal Admin (`/admin`)**
  - Verifikasi pendaftaran mitra (setuju/tolak) beserta pratinjau dokumen dan video portofolio privat (khusus admin).
  - Kelola kategori jasa (tambah kategori baru & aktif/nonaktifkan).
  - Pemantauan transaksi, bukti pekerjaan privat, dan pencairan dana escrow (90%/10%).

## Teknologi

- **Backend**: Laravel 13, PHP `^8.3` (dikembangkan pada PHP 8.6), MySQL
- **Frontend**: Blade, Bootstrap 5.3, Bootstrap Icons, Leaflet 1.9.4 + OpenStreetMap
- **Testing & Format**: PHPUnit 12, Laravel Pint

## Struktur Database

Tabel utama sesuai ERD & kamus data (`docs/ERD_Bantuin.png`, `docs/proposal.md`):

`akun` · `kategori` · `teknisi` · `pesanan` · `pembayaran` · `ulasan`

## Instalasi Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database MySQL pada file `.env`, lalu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka aplikasi di `http://127.0.0.1:8000`.

> File unggahan sensitif (KTP, ijazah, sertifikat, video portofolio, dan bukti pekerjaan) disimpan di disk privat `storage/app/private/` dan tidak ikut masuk ke Git.

## Akun Demo (Seeder)

Kata sandi untuk semua akun seed: **`bantuin123`**

| Peran | Email | Keterangan |
| --- | --- | --- |
| Admin | `admin@bantuin.test` | Admin Bantuin! |
| Pelanggan | `pengguna01@bantuin.test` | Budi Santoso |
| Pelanggan | `pengguna02@bantuin.test` | Siti Rahmawati |
| Pelanggan | `pengguna03@bantuin.test` | Nadia Putri |
| Mitra | `mitra01@bantuin.test` | Ahmad Fauzi, S.T. (Terverifikasi, Servis AC) |
| Mitra | `mitra02@bantuin.test` | Rizky Pratama (Terverifikasi, Instalasi Listrik) |
| Mitra | `mitra03@bantuin.test` | Dedi Kurniawan (Terverifikasi, Tidak Tersedia) |
| Mitra | `mitra04@bantuin.test` | Hendra Saputra (Terverifikasi, Servis AC) |
| Mitra | `mitra05@bantuin.test` | Hendra Wijaya (Menunggu Verifikasi) |

## Pengujian

```bash
php artisan test --compact
```

## Dokumentasi Terkait

- `docs/proposal.md` — proposal perancangan sistem dan kamus data
- `docs/ERD_Bantuin.png` — diagram ERD
- `docs/Bantuin_Rekap_vs_Laporan.xlsx` — rekap implementasi vs laporan
