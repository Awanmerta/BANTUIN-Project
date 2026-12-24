<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Pesanan;
use App\Models\Teknisi;
use App\Support\PalembangCoordinates;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MitraController extends Controller
{
    /**
     * Menampilkan dashboard teknisi (mitra) beserta status verifikasi dan pesanan dari database.
     */
    public function index(): View
    {
        /** @var Akun $akun */
        $akun = Auth::user();
        $teknisi = $akun->teknisi()->with(['kategori', 'pesanan.akun', 'pesanan.pembayaran'])->first();

        $canReceiveOrders = $teknisi instanceof Teknisi && $teknisi->isTerverifikasi();

        $orders = [];
        if ($canReceiveOrders && $teknisi instanceof Teknisi) {
            $orders = $teknisi->pesanan
                ->sortByDesc('id_pesanan')
                ->map(function (Pesanan $pesanan) use ($teknisi): array {
                    $status = match ($pesanan->status) {
                        'menunggu' => 'menunggu_konfirmasi',
                        'dikerjakan' => 'diproses',
                        default => $pesanan->status,
                    };

                    $proofRaw = trim((string) $pesanan->bukti);
                    $hasPrivateProof = $proofRaw !== ''
                        && ! str_contains($proofRaw, '..')
                        && Storage::disk('local')->exists($proofRaw);

                    $coords = PalembangCoordinates::resolve($pesanan->alamat);
                    $pembayaran = $pesanan->pembayaran;
                    $amount = $pembayaran ? (float) $pembayaran->jumlah : (float) $pesanan->total_tarif;
                    $fee = $pembayaran ? (float) $pembayaran->komisi : round($amount * 0.10, 2);
                    $share = $pembayaran ? (float) $pembayaran->pendapatan_mitra : ($amount - $fee);

                    return [
                        'id' => sprintf('ORD-%03d', $pesanan->id_pesanan),
                        'dbId' => $pesanan->id_pesanan,
                        'customerName' => $pesanan->akun->nama ?? '-',
                        'category' => $teknisi->kategori->nama_kategori ?? '-',
                        'schedule' => $pesanan->jadwal?->format('Y-m-d H:i') ?? '-',
                        'location' => $pesanan->alamat,
                        'lat' => $coords['lat'],
                        'lng' => $coords['lng'],
                        'amount' => $amount,
                        'fee' => $fee,
                        'share' => $share,
                        'escrowStatus' => $pembayaran?->status ?? 'ditampung',
                        'status' => $status,
                        'proofFileName' => $proofRaw !== '' ? basename($proofRaw) : null,
                        'proofUrl' => $hasPrivateProof ? route('pesanan.bukti', ['pesanan' => $pesanan->id_pesanan]) : null,
                    ];
                })
                ->values()
                ->all();
        }

        return view('mitra.index', [
            'mitraState' => [
                'verificationStatus' => $teknisi?->status_verifikasi ?? 'menunggu',
                'canReceiveOrders' => $canReceiveOrders,
                'tarif' => $teknisi ? (float) $teknisi->tarif : 0,
                'available' => $canReceiveOrders && $teknisi?->ketersediaan === 'tersedia',
                'orders' => $orders,
            ],
        ]);
    }

    /**
     * Memperbarui status ketersediaan mitra (tersedia / tidak) di database.
     */
    public function updateAvailability(Request $request): JsonResponse
    {
        /** @var Akun $akun */
        $akun = Auth::user();
        $teknisi = $akun->teknisi()->first();

        if (! $teknisi || ! $teknisi->isTerverifikasi()) {
            return response()->json([
                'message' => 'Akun mitra Anda belum diverifikasi admin sehingga tidak dapat mengubah ketersediaan.',
            ], 403);
        }

        $validated = $request->validate([
            'available' => ['required', 'boolean'],
        ], [
            'available.required' => 'Status ketersediaan wajib dikirim.',
            'available.boolean' => 'Status ketersediaan tidak valid.',
        ]);

        $teknisi->ketersediaan = $validated['available'] ? 'tersedia' : 'tidak';
        $teknisi->save();

        return response()->json([
            'message' => $validated['available']
                ? 'Status ketersediaan diubah menjadi Tersedia Menerima Pesanan.'
                : 'Status ketersediaan diubah menjadi Tidak Tersedia Sementara.',
            'available' => (bool) $validated['available'],
            'ketersediaan' => $teknisi->ketersediaan,
        ]);
    }

    /**
     * Menerima pesanan masuk; ditolak bila mitra belum disetujui admin.
     */
    public function acceptOrder(Pesanan $pesanan): JsonResponse
    {
        $error = $this->guardMitraOrder($pesanan);
        if ($error !== null) {
            return $error;
        }

        $error = DB::transaction(function () use ($pesanan): ?JsonResponse {
            $locked = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id_pesanan);

            if ($locked->status !== 'menunggu') {
                return response()->json([
                    'message' => 'Pesanan tidak dapat diterima pada status saat ini.',
                ], 422);
            }

            $locked->status = 'dikerjakan';
            $locked->save();

            return null;
        });

        if ($error !== null) {
            return $error;
        }

        return response()->json([
            'message' => 'Pesanan berhasil diterima.',
            'status' => 'diproses',
        ]);
    }

    /**
     * Menolak pesanan masuk yang masih berstatus menunggu.
     */
    public function rejectOrder(Pesanan $pesanan): JsonResponse
    {
        $error = $this->guardMitraOrder($pesanan);
        if ($error !== null) {
            return $error;
        }

        $error = DB::transaction(function () use ($pesanan): ?JsonResponse {
            $locked = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id_pesanan);

            if ($locked->status !== 'menunggu') {
                return response()->json([
                    'message' => 'Hanya pesanan berstatus menunggu yang dapat ditolak.',
                ], 422);
            }

            $locked->status = 'ditolak';
            $locked->save();

            $pembayaran = $locked->pembayaran()->lockForUpdate()->first();
            if ($pembayaran && $pembayaran->status === 'ditampung') {
                $pembayaran->status = 'dikembalikan';
                $pembayaran->save();
            }

            return null;
        });

        if ($error !== null) {
            return $error;
        }

        return response()->json([
            'message' => 'Pesanan berhasil ditolak.',
            'status' => 'ditolak',
        ]);
    }

    /**
     * Mengunggah bukti foto/video pengerjaan ke disk privat dan menyimpannya ke kolom pesanan.bukti.
     */
    public function uploadProof(Request $request, Pesanan $pesanan): JsonResponse
    {
        $error = $this->guardMitraOrder($pesanan);
        if ($error !== null) {
            return $error;
        }

        if ($pesanan->status !== 'dikerjakan') {
            return response()->json([
                'message' => 'Bukti hanya dapat diunggah untuk pesanan yang sedang dikerjakan.',
            ], 422);
        }

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,mp4,webm,mov', 'max:20480'],
        ], [
            'bukti.required' => 'File bukti foto atau video wajib dipilih.',
            'bukti.mimes' => 'Bukti harus berupa gambar (JPG/PNG) atau video (MP4/WebM/MOV).',
            'bukti.max' => 'Ukuran file bukti maksimal 20 MB.',
        ]);

        $oldProof = trim((string) $pesanan->bukti);
        $path = $request->file('bukti')->store('bukti', 'local');
        $pesanan->bukti = $path;
        $pesanan->save();

        if (
            $oldProof !== ''
            && $oldProof !== $path
            && str_starts_with($oldProof, 'bukti/')
            && ! str_contains($oldProof, '..')
            && Storage::disk('local')->exists($oldProof)
        ) {
            Storage::disk('local')->delete($oldProof);
        }

        return response()->json([
            'message' => 'Bukti pekerjaan berhasil diunggah. Menunggu konfirmasi selesai dari pelanggan.',
            'proofFileName' => basename($path),
            'proofUrl' => route('pesanan.bukti', ['pesanan' => $pesanan->id_pesanan]),
        ]);
    }

    /**
     * Memastikan pengguna adalah mitra terverifikasi dan pemilik pesanan terkait.
     */
    private function guardMitraOrder(Pesanan $pesanan): ?JsonResponse
    {
        /** @var Akun $akun */
        $akun = Auth::user();
        $teknisi = $akun->teknisi()->first();

        if (! $teknisi || ! $teknisi->isTerverifikasi()) {
            return response()->json([
                'message' => 'Akun mitra Anda belum diverifikasi admin sehingga tidak dapat mengelola pesanan.',
            ], 403);
        }

        if ($pesanan->id_teknisi !== $teknisi->id_teknisi) {
            return response()->json([
                'message' => 'Pesanan ini bukan ditujukan untuk akun mitra Anda.',
            ], 403);
        }

        return null;
    }
}
