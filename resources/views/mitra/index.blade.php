<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Bantuin! — Portal Teknisi (Mitra)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="{{ asset('assets/css/mitra.css') }}" />
</head>
<body class="bg-light">

  <!-- NAVBAR / HEADER BIRU KHUSUS PERAN TEKNISI (MITRA) -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
        <i class="bi bi-wrench-adjustable-circle text-warning"></i> Bantuin!
        <span class="badge bg-warning text-dark fs-7">Portal Teknisi (Mitra)</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMitra">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMitra">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="#dashboard-pekerjaan">Dashboard Pekerjaan</a></li>
          <li class="nav-item"><a class="nav-link" href="#peta-pelanggan">Lokasi Pelanggan</a></li>
          <li class="nav-item"><a class="nav-link" href="#pendapatan-mitra">Pendapatan (90%)</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2 text-white small">
          <span>Wilayah Layanan: <strong>Kota Palembang</strong></span>
          <form method="POST" action="{{ route('logout') }}" class="d-inline ms-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light py-0 px-2">
              <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
          </form>
        </div>
      </div>
    </div>
  </nav>

  <main class="container my-4">

    <!-- RINGKASAN STATUS & KETERSEDIAAN TEKNISI -->
    <section id="dashboard-pekerjaan" class="mb-4">
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div>
            <h5 class="fw-bold mb-1">Dashboard Pekerjaan Teknisi</h5>
            <div class="d-flex flex-wrap align-items-center gap-2 small">
              <span id="mitraVerificationBadge" class="badge bg-success-subtle text-success">
                <i class="bi bi-patch-check-fill"></i> Status Verifikasi: Terverifikasi Admin
              </span>
              <span class="text-muted">•</span>
              <span class="text-muted">Tarif Dasar Jasa: <strong id="mitraBaseRateLabel">Rp200.000</strong></span>
            </div>
          </div>

          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="toggleAvailability" checked />
            <label class="form-check-label fw-semibold text-success" for="toggleAvailability" id="availabilityLabel">
              Tersedia Menerima Pesanan
            </label>
          </div>
        </div>
      </div>

      <!-- KARTU METRIK PENDAPATAN & SKEMA BAGI HASIL (90% MITRA / 10% PLATFORM) -->
      <div id="pendapatan-mitra" class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-muted">Dana Ditampung Sistem (Escrow)</div>
              <div class="fs-5 fw-bold text-primary mt-1" id="statEscrow">Rp 400.000</div>
              <small class="text-muted">Menunggu penyelesaian & konfirmasi</small>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-muted">Pendapatan Mitra (90%)</div>
              <div class="fs-5 fw-bold text-success mt-1" id="statMitraIncome">Rp 0</div>
              <small class="text-muted">Siap / sudah dicairkan ke mitra</small>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="small text-muted">Komisi Platform (10%)</div>
              <div class="fs-5 fw-bold text-secondary mt-1" id="statPlatformFee">Rp 0</div>
              <small class="text-muted">Potongan komisi sistem Bantuin!</small>
            </div>
          </div>
        </div>
      </div>

      <!-- DAFTAR PESANAN MASUK & JADWAL LAYANAN (2 OPSI PESANAN MASUK) -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
          <h6 class="fw-bold mb-0"><i class="bi bi-list-task text-primary me-1"></i> Pesanan Masuk & Jadwal Layanan</h6>
          <span class="badge bg-dark" id="ordersCountBadge">2 Pesanan</span>
        </div>
        <div class="card-body" id="ordersContainer">
          <!-- Dirender lewat mitra-dashboard.js -->
        </div>
      </div>
    </section>

    <!-- PETA LOKASI CUSTOMER REAL-TIME -->
    <section id="peta-pelanggan">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <h5 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Peta Lokasi Customer Real-Time</h5>
            <p class="small text-muted mb-0 mt-1">
              Pantau titik lokasi pelanggan aktif di Kota Palembang untuk navigasi pekerjaan.
            </p>
          </div>
          <div class="d-flex flex-wrap align-items-center gap-2">
            <select id="customerTrackSelect" class="form-select form-select-sm" style="width: auto;">
              <option value="ORD-101">ORD-101 — Budi Santoso (Ilir Barat I)</option>
              <option value="ORD-102">ORD-102 — Siti Rahmawati (Kemuning)</option>
            </select>
            <button id="btnToggleLiveTracking" type="button" class="btn btn-sm btn-primary">
              <i class="bi bi-broadcast"></i> Mulai Live Tracking
            </button>
          </div>
        </div>
        <div class="card-body p-0">
          <div id="customerLiveMap" class="live-map-container"></div>
        </div>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 small">
          <span id="liveCoordsLabel" class="text-muted">Koordinat: -2.9831, 104.7365</span>
          <span id="liveUpdateBadge" class="badge bg-secondary-subtle text-secondary">Siaga (Polling / Simulasi)</span>
        </div>
      </div>
    </section>

  </main>

  <!-- MODAL UNGGAH BUKTI FOTO / VIDEO PEKERJAAN -->
  <div class="modal fade" id="modalProof" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form id="proofForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Unggah Bukti Penyelesaian Pesanan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="proofOrderId" />
          <p class="small text-muted" id="proofOrderInfo"></p>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Bukti Foto atau Video Hasil Pekerjaan</label>
            <input type="file" id="proofMediaFile" class="form-control" accept="image/*,video/*" required />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Catatan Pekerjaan</label>
            <textarea id="proofNotes" class="form-control" rows="2" placeholder="Contoh: Unit AC sudah dibersihkan, tekanan freon normal, dan berfungsi baik."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Bukti & Selesaikan</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.BantuinMitraState = @json($mitraState);
    window.BantuinMitraRoutes = {
      acceptOrderBase: @json(url('/mitra/pesanan')),
      availability: @json(route('mitra.ketersediaan'))
    };
  </script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="{{ asset('assets/js/mitra-dashboard.js') }}"></script>
</body>
</html>