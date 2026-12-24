<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Kategori;
use App\Models\Teknisi;
use App\Support\PalembangCoordinates;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class AuthController extends Controller
{
    /**
     * Pemetaan peran dari antarmuka ke nilai kolom akun.peran.
     *
     * @var array<string, string>
     */
    private const ROLE_TO_PERAN = [
        'customer' => 'pengguna',
        'mitra' => 'teknisi',
        'admin' => 'admin',
    ];

    /**
     * Pemetaan nilai opsi kategori dari form registrasi ke kategori.nama_kategori.
     *
     * @var array<string, string>
     */
    private const CATEGORY_MAP = [
        'Instalasi Listrik' => 'Instalasi Listrik',
        'Servis AC' => 'Servis Pendingin Ruangan (AC)',
        'Perbaikan Komputer' => 'Perbaikan Perangkat Komputer',
    ];

    /**
     * Menampilkan halaman login dan registrasi atau mengarahkan pengguna yang sudah masuk.
     */
    public function showAuth(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to($this->dashboardUrlForPeran((string) Auth::user()->peran));
        }

        $categories = Kategori::query()
            ->where('aktif', true)
            ->orderBy('id_kategori')
            ->get();

        return view('auth.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Memproses autentikasi multi-role terhadap tabel akun.
     */
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['customer', 'mitra', 'admin'])],
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Pilih peran akun terlebih dahulu.',
            'role.in' => 'Peran akun tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $expectedPeran = self::ROLE_TO_PERAN[$validated['role']];

        if (! Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']], false)) {
            $message = 'Email atau kata sandi salah.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['email' => $message])->onlyInput('email');
        }

        /** @var Akun $akun */
        $akun = Auth::user();

        if ($akun->peran !== $expectedPeran) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Peran akun tidak sesuai dengan pilihan login.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['role' => $message])->onlyInput('email');
        }

        $request->session()->regenerate();

        $redirectUrl = $this->dashboardUrlForPeran($akun->peran);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berhasil masuk sebagai '.strtoupper($validated['role']).'. Mengalihkan ke portal...',
                'redirect' => $redirectUrl,
                'role' => $validated['role'],
            ]);
        }

        return redirect()->intended($redirectUrl);
    }

    /**
     * Mendaftarkan akun pelanggan atau mitra baru beserta dokumen persyaratan mitra.
     */
    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $isMitra = $request->input('role') === 'mitra';

        $rules = [
            'role' => ['required', Rule::in(['customer', 'mitra'])],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:akun,email'],
            'no_hp' => ['required', 'string', 'max:15'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'lokasi' => ['required', 'string', 'max:100'],
        ];

        if ($isMitra) {
            $rules['kategori'] = ['required', 'string', 'max:50'];
            $rules['tarif'] = ['required', 'numeric', 'min:25000'];
            $rules['sertifikat'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            $rules['ktp'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            $rules['ijazah'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            $rules['dokumen_pendukung'] = ['nullable', 'file', 'mimes:pdf,zip,jpg,jpeg,png', 'max:10240'];
            $rules['video_portofolio'] = ['required', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo', 'max:51200'];
        }

        $validated = $request->validate($rules, [
            'role.in' => 'Registrasi hanya tersedia untuk pelanggan atau mitra.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_hp.required' => 'No. HP / WhatsApp wajib diisi.',
            'no_hp.max' => 'No. HP maksimal 15 karakter.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'lokasi.required' => 'Kecamatan / Area wajib diisi.',
            'kategori.required' => 'Kategori keahlian wajib dipilih.',
            'tarif.required' => 'Tarif dasar jasa wajib diisi.',
            'tarif.min' => 'Tarif dasar jasa minimal Rp25.000.',
            'sertifikat.required' => 'Sertifikat kompetensi wajib diunggah.',
            'ktp.required' => 'KTP wajib diunggah.',
            'ijazah.required' => 'Ijazah wajib diunggah.',
            'video_portofolio.required' => 'Video portofolio wajib diunggah.',
        ]);

        $kategori = null;
        if ($isMitra) {
            $mappedName = self::CATEGORY_MAP[$validated['kategori']] ?? $validated['kategori'];
            $kategori = Kategori::query()
                ->where('nama_kategori', $mappedName)
                ->where('aktif', true)
                ->first();

            if (! $kategori) {
                $message = 'Kategori keahlian tidak ditemukan atau sedang nonaktif.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 422);
                }

                return back()->withErrors(['kategori' => $message])->withInput();
            }
        }

        $storedPaths = [];

        try {
            $akun = DB::transaction(function () use ($request, $validated, $isMitra, $kategori, &$storedPaths): Akun {
                $akun = Akun::query()->create([
                    'nama' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'no_hp' => $validated['no_hp'],
                    'peran' => self::ROLE_TO_PERAN[$validated['role']],
                ]);

                if ($isMitra && $kategori instanceof Kategori) {
                    $sertifikatPath = $request->file('sertifikat')->store('dokumen', 'local');
                    $storedPaths[] = $sertifikatPath;
                    $ktpPath = $request->file('ktp')->store('dokumen', 'local');
                    $storedPaths[] = $ktpPath;
                    $ijazahPath = $request->file('ijazah')->store('dokumen', 'local');
                    $storedPaths[] = $ijazahPath;

                    $dokumenPaths = [$sertifikatPath, $ktpPath, $ijazahPath];

                    if ($request->hasFile('dokumen_pendukung')) {
                        $pendukungPath = $request->file('dokumen_pendukung')->store('dokumen', 'local');
                        $storedPaths[] = $pendukungPath;
                        $dokumenPaths[] = $pendukungPath;
                    }

                    $videoPath = $request->file('video_portofolio')->store('video', 'local');
                    $storedPaths[] = $videoPath;

                    Teknisi::query()->create([
                        'id_akun' => $akun->id_akun,
                        'id_kategori' => $kategori->id_kategori,
                        'keahlian' => $kategori->nama_kategori,
                        'tarif' => $validated['tarif'],
                        'lokasi' => PalembangCoordinates::resolveToString($validated['lokasi']),
                        'ketersediaan' => 'tidak',
                        'dokumen' => implode(',', $dokumenPaths),
                        'video_portofolio' => $videoPath,
                        'status_verifikasi' => 'menunggu',
                    ]);
                }

                return $akun;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                if (is_string($path) && $path !== '') {
                    Storage::disk('local')->delete($path);
                }
            }

            throw $exception;
        }

        Auth::login($akun);
        $request->session()->regenerate();

        $redirectUrl = $this->dashboardUrlForPeran($akun->peran);
        $message = $isMitra
            ? "Pendaftaran mitra atas nama {$akun->nama} ({$akun->email}) terkirim dengan status Menunggu Verifikasi Admin. Dokumen & video portofolio akan diperiksa sebelum tampil di pencarian."
            : "Akun customer {$akun->nama} berhasil didaftarkan. Mengalihkan ke portal pelanggan...";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'redirect' => $redirectUrl,
                'role' => $validated['role'],
            ], 201);
        }

        return redirect()->to($redirectUrl);
    }

    /**
     * Mengakhiri sesi pengguna saat ini.
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berhasil keluar dari akun.',
                'redirect' => route('auth'),
            ]);
        }

        return redirect()->route('auth');
    }

    /**
     * Menentukan URL dashboard berdasarkan peran pada tabel akun.
     */
    private function dashboardUrlForPeran(string $peran): string
    {
        return match ($peran) {
            'teknisi' => route('mitra.index'),
            'admin' => route('admin.index'),
            default => route('customer.index'),
        };
    }
}
