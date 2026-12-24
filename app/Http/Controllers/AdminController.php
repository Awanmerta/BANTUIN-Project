<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Teknisi;
use App\Support\PalembangCoordinates;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminController extends Controller
{
    /**
     * Tarif acuan awal bila suatu kategori belum memiliki teknisi terdaftar.
     *
     * @var array<string, float>
     */
    private const DEFAULT_CATEGORY_RATES = [
        'Instalasi Listrik' => 200000.00,
        'Servis Pendingin Ruangan (AC)' => 150000.00,
        'Perbaikan Perangkat Komputer' => 125000.00,
    ];

    /**
     * Menampilkan dashboard admin dengan data langsung dari database.
     */
    public function index(): View
    {
        $mitraApplications = Teknisi::query()
            ->with(['akun', 'kategori'])
            ->orderByRaw("CASE status_verifikasi WHEN 'menunggu' THEN 0 WHEN 'terverifikasi' THEN 1 ELSE 2 END")
            ->orderBy('id_teknisi')
            ->get()
            ->map(fn (Teknisi $teknisi): array => $this->formatMitraPayload($teknisi))
            ->values()
            ->all();

        $serviceCategories = Kategori::query()
            ->with('teknisi')
            ->orderBy('id_kategori')
            ->get()
            ->map(function (Kategori $kategori): array {
                $minTarif = $kategori->teknisi->min('tarif');
                $defaultRate = self::DEFAULT_CATEGORY_RATES[$kategori->nama_kategori] ?? 150000.00;

                return [
                    'id' => $kategori->id_kategori,
                    'code' => sprintf('KAT-%02d', $kategori->id_kategori),
                    'name' => $kategori->nama_kategori,
                    'baseRate' => $kategori->tarif_acuan !== null
                        ? (float) $kategori->tarif_acuan
                        : ($minTarif !== null ? (float) $minTarif : $defaultRate),
                    'active' => (bool) ($kategori->aktif ?? true),
                ];
            })
            ->values()
            ->all();

        $adminTransactions = Pesanan::query()
            ->with(['akun', 'teknisi.akun', 'pembayaran'])
            ->orderBy('id_pesanan')
            ->get()
            ->map(function (Pesanan $pesanan): array {
                $pembayaran = $pesanan->pembayaran;
                $amount = $pembayaran ? (float) $pembayaran->jumlah : (float) $pesanan->total_tarif;

                $escrowStatus = 'ditahan';
                if ($pembayaran?->status === 'dicairkan') {
                    $escrowStatus = 'dicairkan';
                } elseif ($pembayaran?->status === 'dikembalikan' || $pesanan->status === 'ditolak') {
                    $escrowStatus = 'dikembalikan';
                } elseif ($pesanan->status === 'selesai') {
                    $escrowStatus = 'siap_cair';
                }

                $proofRaw = trim((string) $pesanan->bukti);
                $hasPrivateProof = $proofRaw !== ''
                    && $this->isValidPrivatePath($proofRaw)
                    && Storage::disk('local')->exists($proofRaw);

                return [
                    'dbId' => $pesanan->id_pesanan,
                    'id' => sprintf('ORD-%03d', $pesanan->id_pesanan),
                    'customer' => $pesanan->akun->nama ?? '-',
                    'mitra' => $pesanan->teknisi?->akun?->nama ?? '-',
                    'amount' => $amount,
                    'fee' => $pembayaran ? (float) $pembayaran->komisi : round($amount * 0.1),
                    'share' => $pembayaran ? (float) $pembayaran->pendapatan_mitra : ($amount - round($amount * 0.1)),
                    'escrowStatus' => $escrowStatus,
                    'proofFile' => $proofRaw !== '' ? basename($proofRaw) : '-',
                    'proofUrl' => $hasPrivateProof ? route('pesanan.bukti', ['pesanan' => $pesanan->id_pesanan]) : null,
                ];
            })
            ->values()
            ->all();

        return view('admin.index', [
            'adminData' => [
                'mitraApplications' => $mitraApplications,
                'serviceCategories' => $serviceCategories,
                'adminTransactions' => $adminTransactions,
            ],
        ]);
    }

    /**
     * Menyetujui atau menolak pendaftaran mitra teknisi.
     */
    public function verifyMitra(Request $request, Teknisi $teknisi): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['terverifikasi', 'ditolak'])],
        ], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi hanya boleh terverifikasi atau ditolak.',
        ]);

        $teknisi->status_verifikasi = $validated['status'];
        $teknisi->ketersediaan = $validated['status'] === 'terverifikasi' ? 'tersedia' : 'tidak';
        $teknisi->save();

        $teknisi->load(['akun', 'kategori']);

        $message = $validated['status'] === 'terverifikasi'
            ? "Mitra {$teknisi->akun->nama} berhasil disetujui dan kini dapat tampil di pencarian serta menerima pesanan."
            : "Pendaftaran mitra {$teknisi->akun->nama} telah ditolak.";

        return response()->json([
            'message' => $message,
            'mitra' => $this->formatMitraPayload($teknisi),
        ]);
    }

    /**
     * Menambahkan kategori jasa baru ke database.
     */
    public function storeCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori,nama_kategori'],
            'tarif_acuan' => ['nullable', 'numeric', 'min:25000', 'max:100000000'],
        ], [
            'nama_kategori.required' => 'Nama kategori jasa wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 50 karakter.',
            'nama_kategori.unique' => 'Kategori jasa tersebut sudah ada.',
            'tarif_acuan.numeric' => 'Tarif acuan harus berupa angka.',
            'tarif_acuan.min' => 'Tarif acuan minimal Rp25.000.',
        ]);

        $kategori = Kategori::query()->create([
            'nama_kategori' => trim($validated['nama_kategori']),
            'tarif_acuan' => $validated['tarif_acuan'] ?? 150000.00,
            'aktif' => true,
        ]);

        return response()->json([
            'message' => "Kategori {$kategori->nama_kategori} berhasil ditambahkan.",
            'category' => [
                'id' => $kategori->id_kategori,
                'code' => sprintf('KAT-%02d', $kategori->id_kategori),
                'name' => $kategori->nama_kategori,
                'baseRate' => (float) $kategori->tarif_acuan,
                'active' => (bool) $kategori->aktif,
            ],
        ], 201);
    }

    /**
     * Mengaktifkan atau menonaktifkan kategori jasa di database.
     */
    public function toggleCategory(Kategori $kategori): JsonResponse
    {
        $kategori->aktif = ! (bool) ($kategori->aktif ?? true);
        $kategori->save();
        $kategori->loadMissing('teknisi');

        $minTarif = $kategori->teknisi->min('tarif');
        $defaultRate = self::DEFAULT_CATEGORY_RATES[$kategori->nama_kategori] ?? 150000.00;

        return response()->json([
            'message' => $kategori->aktif
                ? "Kategori {$kategori->nama_kategori} diaktifkan."
                : "Kategori {$kategori->nama_kategori} dinonaktifkan.",
            'category' => [
                'id' => $kategori->id_kategori,
                'code' => sprintf('KAT-%02d', $kategori->id_kategori),
                'name' => $kategori->nama_kategori,
                'baseRate' => $kategori->tarif_acuan !== null
                    ? (float) $kategori->tarif_acuan
                    : ($minTarif !== null ? (float) $minTarif : $defaultRate),
                'active' => (bool) $kategori->aktif,
            ],
        ]);
    }

    /**
     * Mencairkan dana escrow (90% mitra / 10% platform) untuk pesanan yang telah selesai.
     */
    public function releasePayout(Pesanan $pesanan): JsonResponse
    {
        if ($pesanan->status !== 'selesai') {
            return response()->json([
                'message' => 'Dana hanya dapat dicairkan untuk pesanan yang sudah selesai.',
            ], 422);
        }

        $pembayaranCheck = $pesanan->pembayaran()->first();
        if ($pembayaranCheck?->status === 'dikembalikan') {
            return response()->json([
                'message' => 'Dana pesanan yang sudah dikembalikan tidak dapat dicairkan.',
            ], 422);
        }

        $result = DB::transaction(function () use ($pesanan): Pembayaran|JsonResponse {
            $locked = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id_pesanan);
            if ($locked->status !== 'selesai') {
                return response()->json([
                    'message' => 'Dana hanya dapat dicairkan untuk pesanan yang sudah selesai.',
                ], 422);
            }

            $existing = $locked->pembayaran()->lockForUpdate()->first();

            if ($existing) {
                if ($existing->status === 'dikembalikan') {
                    return response()->json([
                        'message' => 'Dana pesanan yang sudah dikembalikan tidak dapat dicairkan.',
                    ], 422);
                }

                if ($existing->status === 'dicairkan') {
                    return $existing;
                }

                $existing->status = 'dicairkan';
                $existing->save();

                return $existing;
            }

            $amount = (float) $locked->total_tarif;
            $fee = round($amount * 0.10, 2);

            return Pembayaran::query()->create([
                'id_pesanan' => $locked->id_pesanan,
                'jumlah' => $amount,
                'komisi' => $fee,
                'pendapatan_mitra' => $amount - $fee,
                'status' => 'dicairkan',
                'tanggal_bayar' => now(),
            ]);
        });

        if ($result instanceof JsonResponse) {
            return $result;
        }

        $pembayaran = $result;

        return response()->json([
            'message' => sprintf('Dana pesanan ORD-%03d berhasil dicairkan ke mitra (90%%).', $pesanan->id_pesanan),
            'transaction' => [
                'dbId' => $pesanan->id_pesanan,
                'id' => sprintf('ORD-%03d', $pesanan->id_pesanan),
                'escrowStatus' => 'dicairkan',
                'fee' => (float) $pembayaran->komisi,
                'share' => (float) $pembayaran->pendapatan_mitra,
            ],
        ]);
    }

    /**
     * Menyajikan file dokumen pribadi mitra dari disk privat khusus untuk admin.
     */
    public function showMitraDocument(Teknisi $teknisi, int $index): BinaryFileResponse
    {
        $paths = $this->parseDocumentPaths($teknisi->dokumen);
        $path = $paths[$index] ?? null;

        if (! $path || ! $this->isValidPrivatePath($path) || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Dokumen mitra tidak ditemukan.');
        }

        return response()->file(
            Storage::disk('local')->path($path),
            ['Content-Disposition' => 'inline; filename="'.basename($path).'"']
        );
    }

    /**
     * Menyajikan file video portofolio mitra dari disk privat khusus untuk admin.
     */
    public function showMitraVideo(Teknisi $teknisi): BinaryFileResponse
    {
        $path = trim((string) $teknisi->video_portofolio);

        if ($path === '' || ! $this->isValidPrivatePath($path) || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Video portofolio mitra tidak ditemukan.');
        }

        return response()->file(
            Storage::disk('local')->path($path),
            ['Content-Disposition' => 'inline; filename="'.basename($path).'"']
        );
    }

    /**
     * Mengubah model Teknisi menjadi payload JSON/array untuk tampilan dashboard admin.
     *
     * @return array<string, mixed>
     */
    private function formatMitraPayload(Teknisi $teknisi): array
    {
        $paths = $this->parseDocumentPaths($teknisi->dokumen);
        $buildDoc = function (int $index) use ($teknisi, $paths): array {
            $raw = $paths[$index] ?? null;

            if (! $raw) {
                return ['name' => '-', 'url' => null];
            }

            $isPrivateFile = $this->isValidPrivatePath($raw) && Storage::disk('local')->exists($raw);

            return [
                'name' => basename($raw),
                'url' => $isPrivateFile
                    ? route('admin.mitra.dokumen', ['teknisi' => $teknisi->id_teknisi, 'index' => $index])
                    : null,
            ];
        };

        $certificate = $buildDoc(0);
        $ktp = $buildDoc(1);
        $ijazah = $buildDoc(2);
        $supporting = $buildDoc(3);

        $videoRaw = trim((string) $teknisi->video_portofolio);
        $videoUrl = null;
        if ($videoRaw !== '') {
            if (str_starts_with($videoRaw, 'http://') || str_starts_with($videoRaw, 'https://')) {
                $videoUrl = $videoRaw;
            } elseif ($this->isValidPrivatePath($videoRaw) && Storage::disk('local')->exists($videoRaw)) {
                $videoUrl = route('admin.mitra.video', ['teknisi' => $teknisi->id_teknisi]);
            }
        }

        return [
            'id' => sprintf('MTR-%02d', $teknisi->id_teknisi),
            'dbId' => $teknisi->id_teknisi,
            'name' => $teknisi->akun->nama ?? '-',
            'category' => $teknisi->kategori->nama_kategori ?? '-',
            'district' => PalembangCoordinates::labelFor($teknisi->lokasi).', Palembang',
            'certificate' => $certificate['name'],
            'certificateUrl' => $certificate['url'],
            'ktp' => $ktp['name'],
            'ktpUrl' => $ktp['url'],
            'ijazah' => $ijazah['name'],
            'ijazahUrl' => $ijazah['url'],
            'supportingDoc' => $supporting['name'],
            'supportingDocUrl' => $supporting['url'],
            'portfolioVideo' => $videoUrl,
            'status' => $teknisi->status_verifikasi,
        ];
    }

    /**
     * Memecah kolom teknisi.dokumen menjadi array path yang sudah dirapikan.
     *
     * @return array<int, string>
     */
    private function parseDocumentPaths(?string $dokumen): array
    {
        if (! $dokumen) {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', explode(',', $dokumen)),
            fn (string $item): bool => $item !== ''
        ));
    }

    /**
     * Memastikan path berada di dalam disk privat tanpa path traversal atau URL eksternal.
     */
    private function isValidPrivatePath(string $path): bool
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return false;
        }

        if (str_contains($path, '..') || str_starts_with($path, '/') || str_starts_with($path, '\\')) {
            return false;
        }

        return true;
    }
}
