<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Teknisi;
use App\Models\Ulasan;
use App\Support\PalembangCoordinates;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CustomerController extends Controller
{
    /**
     * Titik lokasi default pelanggan (Bukit Besar / Ilir Barat I).
     */
    private const DEFAULT_USER_LAT = -2.9856;

    private const DEFAULT_USER_LNG = 104.7327;

    /**
     * Pemetaan nama kategori database ke nilai opsi filter pada antarmuka pelanggan.
     *
     * @var array<string, string>
     */
    private const CATEGORY_TO_FILTER = [
        'Instalasi Listrik' => 'Instalasi Listrik',
        'Servis Pendingin Ruangan (AC)' => 'Servis AC',
        'Perbaikan Perangkat Komputer' => 'Perbaikan Komputer',
    ];

    /**
     * Pemetaan balik nilai opsi filter ke kategori.nama_kategori di database.
     *
     * @var array<string, string>
     */
    private const FILTER_TO_CATEGORY = [
        'Instalasi Listrik' => 'Instalasi Listrik',
        'Servis AC' => 'Servis Pendingin Ruangan (AC)',
        'Perbaikan Komputer' => 'Perbaikan Perangkat Komputer',
    ];

    /**
     * Menampilkan halaman pencarian teknisi yang sudah terverifikasi admin.
     */
    public function index(): View
    {
        $technicians = $this->queryNearestTechnicians(
            self::DEFAULT_USER_LAT,
            self::DEFAULT_USER_LNG,
            'all',
            'all'
        );

        $categories = Kategori::query()
            ->where('aktif', true)
            ->orderBy('id_kategori')
            ->get()
            ->map(fn (Kategori $kategori): array => [
                'value' => self::CATEGORY_TO_FILTER[$kategori->nama_kategori] ?? $kategori->nama_kategori,
                'label' => $kategori->nama_kategori,
            ])
            ->values()
            ->all();

        return view('customer.index', [
            'technicians' => $technicians,
            'categories' => $categories,
        ]);
    }

    /**
     * Mengembalikan daftar teknisi terverifikasi yang difilter dan diurutkan dari jarak terdekat.
     */
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'category' => ['nullable', 'string', 'max:50'],
            'availability' => ['nullable', 'string', 'max:20'],
        ]);

        $userLat = isset($validated['lat']) ? (float) $validated['lat'] : self::DEFAULT_USER_LAT;
        $userLng = isset($validated['lng']) ? (float) $validated['lng'] : self::DEFAULT_USER_LNG;
        $category = $validated['category'] ?? 'all';
        $availability = $validated['availability'] ?? 'all';

        $items = $this->queryNearestTechnicians($userLat, $userLng, $category, $availability);

        return response()->json([
            'origin' => ['lat' => $userLat, 'lng' => $userLng],
            'count' => count($items),
            'data' => $items,
        ]);
    }

    /**
     * Menyimpan pesanan terjadwal dan pembayaran escrow (10% komisi / 90% mitra) ke database.
     */
    public function storeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_teknisi' => ['required', 'integer', 'exists:teknisi,id_teknisi'],
            'jadwal' => ['required', 'date', 'after:now'],
            'alamat' => ['required', 'string', 'max:255'],
        ], [
            'id_teknisi.required' => 'Teknisi wajib dipilih.',
            'id_teknisi.exists' => 'Teknisi tidak ditemukan.',
            'jadwal.required' => 'Tanggal dan jam layanan wajib diisi.',
            'jadwal.date' => 'Format jadwal tidak valid.',
            'jadwal.after' => 'Jadwal layanan harus di waktu mendatang.',
            'alamat.required' => 'Keluhan atau alamat pengerjaan wajib diisi.',
            'alamat.max' => 'Alamat atau detail pekerjaan maksimal 255 karakter.',
        ]);

        $teknisi = Teknisi::query()->with('akun')->findOrFail($validated['id_teknisi']);

        if (! $teknisi->isTerverifikasi()) {
            return response()->json([
                'message' => 'Teknisi belum terverifikasi admin dan tidak dapat dipesan.',
            ], 403);
        }

        if ($teknisi->ketersediaan !== 'tersedia') {
            return response()->json([
                'message' => 'Teknisi sedang tidak tersedia untuk menerima pesanan.',
            ], 422);
        }

        /** @var Akun $customer */
        $customer = Auth::user();

        $result = DB::transaction(function () use ($customer, $teknisi, $validated): array {
            $totalTarif = (float) $teknisi->tarif;
            $komisi = round($totalTarif * 0.10, 2);
            $pendapatanMitra = $totalTarif - $komisi;

            $pesanan = Pesanan::query()->create([
                'id_akun' => $customer->id_akun,
                'id_teknisi' => $teknisi->id_teknisi,
                'jadwal' => $validated['jadwal'],
                'alamat' => $validated['alamat'],
                'total_tarif' => $totalTarif,
                'status' => 'menunggu',
                'bukti' => null,
            ]);

            $pembayaran = Pembayaran::query()->create([
                'id_pesanan' => $pesanan->id_pesanan,
                'jumlah' => $totalTarif,
                'komisi' => $komisi,
                'pendapatan_mitra' => $pendapatanMitra,
                'status' => 'ditampung',
                'tanggal_bayar' => now(),
            ]);

            return compact('pesanan', 'pembayaran');
        });

        return response()->json([
            'message' => 'Pesanan terjadwal berhasil dibuat! Dana pembayaran kini ditampung sementara oleh sistem Bantuin! (Escrow).',
            'order' => $this->formatOrderPayload(
                $result['pesanan']->load(['teknisi.akun', 'teknisi.kategori', 'pembayaran', 'ulasan'])
            ),
            'redirect' => route('customer.pesanan'),
        ], 201);
    }

    /**
     * Menampilkan halaman pesanan aktif dan dana escrow dari database.
     */
    public function orders(): View
    {
        /** @var Akun $customer */
        $customer = Auth::user();

        $orders = Pesanan::query()
            ->where('id_akun', $customer->id_akun)
            ->whereIn('status', ['menunggu', 'dikerjakan'])
            ->with(['teknisi.akun', 'teknisi.kategori', 'pembayaran', 'ulasan'])
            ->orderByDesc('id_pesanan')
            ->get()
            ->map(fn (Pesanan $pesanan): array => $this->formatOrderPayload($pesanan))
            ->values()
            ->all();

        return view('customer.pesanan', [
            'ordersData' => $orders,
        ]);
    }

    /**
     * Menampilkan halaman riwayat layanan selesai/ditolak dari database.
     */
    public function history(): View
    {
        /** @var Akun $customer */
        $customer = Auth::user();

        $orders = Pesanan::query()
            ->where('id_akun', $customer->id_akun)
            ->whereIn('status', ['selesai', 'ditolak'])
            ->with(['teknisi.akun', 'teknisi.kategori', 'pembayaran', 'ulasan'])
            ->orderByDesc('id_pesanan')
            ->get()
            ->map(fn (Pesanan $pesanan): array => $this->formatOrderPayload($pesanan))
            ->values()
            ->all();

        return view('customer.riwayat', [
            'ordersData' => $orders,
        ]);
    }

    /**
     * Mengonfirmasi pekerjaan selesai dan mencairkan dana escrow (90% mitra / 10% platform).
     */
    public function completeOrder(Pesanan $pesanan): JsonResponse
    {
        /** @var Akun $customer */
        $customer = Auth::user();

        if ($pesanan->id_akun !== $customer->id_akun) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        $error = DB::transaction(function () use ($pesanan): ?JsonResponse {
            $locked = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id_pesanan);

            if ($locked->status === 'selesai') {
                return response()->json([
                    'message' => 'Pesanan ini sudah dikonfirmasi selesai sebelumnya.',
                ], 422);
            }

            if ($locked->status === 'ditolak') {
                return response()->json([
                    'message' => 'Pesanan yang ditolak tidak dapat diselesaikan.',
                ], 422);
            }

            $locked->status = 'selesai';
            $locked->save();

            $pembayaran = $locked->pembayaran()->lockForUpdate()->first();
            if ($pembayaran) {
                $pembayaran->status = 'dicairkan';
                $pembayaran->save();
            } else {
                $totalTarif = (float) $locked->total_tarif;
                $komisi = round($totalTarif * 0.10, 2);

                Pembayaran::query()->create([
                    'id_pesanan' => $locked->id_pesanan,
                    'jumlah' => $totalTarif,
                    'komisi' => $komisi,
                    'pendapatan_mitra' => $totalTarif - $komisi,
                    'status' => 'dicairkan',
                    'tanggal_bayar' => now(),
                ]);
            }

            return null;
        });

        if ($error !== null) {
            return $error;
        }

        $pesanan->refresh();
        $pesanan->load(['teknisi.akun', 'teknisi.kategori', 'pembayaran', 'ulasan']);

        return response()->json([
            'message' => 'Terima kasih! Dana Escrow berhasil dicairkan. Silakan beri ulasan di halaman Riwayat & Ulasan.',
            'order' => $this->formatOrderPayload($pesanan),
        ]);
    }

    /**
     * Menyimpan rating (1-5) dan ulasan pelanggan untuk pesanan yang telah selesai.
     */
    public function storeReview(Request $request, Pesanan $pesanan): JsonResponse
    {
        /** @var Akun $customer */
        $customer = Auth::user();

        if ($pesanan->id_akun !== $customer->id_akun) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        if ($pesanan->status !== 'selesai') {
            return response()->json([
                'message' => 'Rating dan ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.',
            ], 422);
        }

        if ($pesanan->ulasan()->exists()) {
            return response()->json([
                'message' => 'Pesanan ini sudah pernah diberi ulasan.',
            ], 422);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Rating wajib dipilih.',
            'rating.integer' => 'Rating harus berupa angka 1 sampai 5.',
            'rating.between' => 'Rating harus bernilai antara 1 sampai 5.',
            'komentar.required' => 'Ulasan wajib diisi.',
            'komentar.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        $reviewError = DB::transaction(function () use ($pesanan, $validated): ?JsonResponse {
            $locked = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id_pesanan);

            if ($locked->status !== 'selesai') {
                return response()->json([
                    'message' => 'Rating dan ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.',
                ], 422);
            }

            if ($locked->ulasan()->exists()) {
                return response()->json([
                    'message' => 'Pesanan ini sudah pernah diberi ulasan.',
                ], 422);
            }

            Ulasan::query()->create([
                'id_pesanan' => $locked->id_pesanan,
                'rating' => $validated['rating'],
                'komentar' => $validated['komentar'],
                'tanggal' => now(),
            ]);

            return null;
        });

        if ($reviewError !== null) {
            return $reviewError;
        }

        $pesanan->refresh();
        $pesanan->load(['teknisi.akun', 'teknisi.kategori', 'pembayaran', 'ulasan']);

        return response()->json([
            'message' => 'Terima kasih! Rating dan ulasan Anda berhasil disimpan.',
            'order' => $this->formatOrderPayload($pesanan),
        ], 201);
    }

    /**
     * Menyajikan file bukti pekerjaan privat kepada pelanggan pemilik, mitra pemilik, atau admin.
     */
    public function showOrderProof(Pesanan $pesanan): BinaryFileResponse
    {
        /** @var Akun $akun */
        $akun = Auth::user();
        $pesanan->loadMissing('teknisi');

        $isOwnerCustomer = $pesanan->id_akun === $akun->id_akun;
        $isOwnerMitra = $pesanan->teknisi?->id_akun === $akun->id_akun;
        $isAdmin = $akun->peran === 'admin';

        if (! $isOwnerCustomer && ! $isOwnerMitra && ! $isAdmin) {
            abort(403, 'Anda tidak memiliki akses ke bukti pesanan ini.');
        }

        $path = trim((string) $pesanan->bukti);
        if (
            $path === ''
            || str_contains($path, '..')
            || str_starts_with($path, '/')
            || str_starts_with($path, '\\')
            || ! Storage::disk('local')->exists($path)
        ) {
            abort(404, 'Bukti pesanan tidak ditemukan.');
        }

        return response()->file(
            Storage::disk('local')->path($path),
            ['Content-Disposition' => 'inline; filename="'.basename($path).'"']
        );
    }

    /**
     * Mengubah model Pesanan menjadi struktur data antarmuka pelanggan.
     *
     * @return array<string, mixed>
     */
    private function formatOrderPayload(Pesanan $pesanan): array
    {
        $pembayaran = $pesanan->pembayaran;
        $escrowStatus = match ($pembayaran?->status) {
            'dicairkan' => 'Dicairkan ke Mitra (90%)',
            'dikembalikan' => 'Dana Dikembalikan',
            default => 'Ditampung Sistem',
        };

        $proofRaw = trim((string) $pesanan->bukti);
        $hasPrivateProof = $proofRaw !== ''
            && ! str_contains($proofRaw, '..')
            && Storage::disk('local')->exists($proofRaw);

        $proofNote = $proofRaw !== ''
            ? 'Bukti tersimpan: '.basename($proofRaw)
            : 'Teknisi belum mengunggah bukti pekerjaan.';

        $parts = explode(' — ', $pesanan->alamat, 2);
        $notes = $parts[0];
        $district = $parts[1] ?? $pesanan->alamat;

        return [
            'dbId' => $pesanan->id_pesanan,
            'id' => sprintf('ORD-%03d', $pesanan->id_pesanan),
            'techName' => $pesanan->teknisi?->akun?->nama ?? '-',
            'category' => $pesanan->teknisi?->kategori?->nama_kategori ?? '-',
            'district' => $district,
            'schedule' => $pesanan->jadwal?->format('d M Y, H:i').' WIB',
            'rate' => (float) ($pembayaran?->jumlah ?? $pesanan->total_tarif),
            'status' => $pesanan->status,
            'escrowStatus' => $escrowStatus,
            'notes' => $notes,
            'proofNote' => $proofNote,
            'proofUrl' => $hasPrivateProof ? route('pesanan.bukti', ['pesanan' => $pesanan->id_pesanan]) : null,
            'rating' => $pesanan->ulasan?->rating,
            'review' => $pesanan->ulasan?->komentar,
        ];
    }

    /**
     * Mengambil teknisi terverifikasi dari database, menghitung rating/ulasan serta jarak Haversine, lalu mengurutkan terdekat.
     *
     * @return array<int, array<string, mixed>>
     */
    private function queryNearestTechnicians(
        float $userLat,
        float $userLng,
        string $category,
        string $availability
    ): array {
        $query = Teknisi::query()
            ->terverifikasi()
            ->with(['akun', 'kategori'])
            ->whereHas('kategori', function ($q): void {
                $q->where('aktif', true);
            })
            ->withCount('ulasan')
            ->withAvg('ulasan', 'rating');

        if ($category !== '' && $category !== 'all') {
            $mappedCategory = self::FILTER_TO_CATEGORY[$category] ?? $category;
            $query->whereHas('kategori', function ($q) use ($mappedCategory): void {
                $q->where('nama_kategori', $mappedCategory);
            });
        }

        if ($availability === 'tersedia') {
            $query->where('ketersediaan', 'tersedia');
        }

        return $query->get()
            ->map(function (Teknisi $teknisi) use ($userLat, $userLng): array {
                $coords = PalembangCoordinates::resolve($teknisi->lokasi);
                $distanceKm = PalembangCoordinates::distanceKm($userLat, $userLng, $coords['lat'], $coords['lng']);

                $kategoriName = $teknisi->kategori->nama_kategori ?? 'Umum';
                $filterCategory = self::CATEGORY_TO_FILTER[$kategoriName] ?? $kategoriName;

                $keahlianParts = array_map('trim', explode(' - ', $teknisi->keahlian, 2));
                $certificate = $keahlianParts[0] !== '' ? $keahlianParts[0] : 'Terverifikasi Admin';
                $portfolioSummary = $keahlianParts[1] ?? $teknisi->keahlian;

                $videoRaw = trim((string) $teknisi->video_portofolio);
                $videoUrl = str_starts_with($videoRaw, 'http://') || str_starts_with($videoRaw, 'https://')
                    ? $videoRaw
                    : '';

                $reviewsCount = (int) ($teknisi->ulasan_count ?? 0);
                $avgRating = $reviewsCount > 0 && $teknisi->ulasan_avg_rating !== null
                    ? round((float) $teknisi->ulasan_avg_rating, 1)
                    : 0.0;

                return [
                    'id' => $teknisi->id_teknisi,
                    'name' => $teknisi->akun->nama ?? '-',
                    'category' => $filterCategory,
                    'district' => PalembangCoordinates::labelFor($teknisi->lokasi),
                    'lat' => $coords['lat'],
                    'lng' => $coords['lng'],
                    'distanceKm' => round($distanceKm, 2),
                    'rate' => (float) $teknisi->tarif,
                    'rating' => $avgRating,
                    'reviewsCount' => $reviewsCount,
                    'available' => $teknisi->ketersediaan === 'tersedia',
                    'verified' => $teknisi->isTerverifikasi(),
                    'certificate' => $certificate,
                    'portfolioSummary' => $portfolioSummary,
                    'videoUrl' => $videoUrl,
                ];
            })
            ->sortBy('distanceKm')
            ->values()
            ->all();
    }
}
