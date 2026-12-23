<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Bantuin! — Riwayat & Ulasan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/customer.css') }}" />
</head>
<body class="bg-light">

  <!-- NAVBAR KHUSUS PERAN PELANGGAN -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('customer.index') }}">
        <i class="bi bi-tools"></i> Bantuin!
        <span class="badge bg-warning text-dark fs-7">Portal Pelanggan</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCustomer">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navCustomer">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="{{ route('customer.index') }}">Cari Teknisi</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('customer.pesanan') }}">Pesanan & Escrow</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('customer.riwayat') }}">Riwayat & Ulasan</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2 text-white small">
          <i class="bi bi-geo-alt-fill text-warning"></i>
          <span>Ilir Barat I, Kota Palembang</span>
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

  <!-- KONTEN UTAMA -->
  <main class="container my-4">
    <div class="mb-3">
      <h4 class="fw-bold mb-0">Riwayat Layanan & Ulasan Saya</h4>
      <small class="text-muted">Arsip digital transaksi selesai, bukti pekerjaan, serta penilaian untuk mitra teknisi.</small>
    </div>

    <div id="historyOrdersList" class="d-flex flex-column gap-3">
      <!-- Dirender otomatis oleh customer-orders.js -->
    </div>
  </main>

  <!-- MODAL BERI RATING & ULASAN -->
  <div class="modal fade" id="modalReview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form id="reviewForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Beri Rating & Ulasan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="reviewOrderId" />
          <div class="mb-3">
            <label class="form-label small fw-semibold">Teknisi</label>
            <input type="text" id="reviewTechName" class="form-control bg-light" readonly />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Rating Pelayanan</label>
            <select id="reviewRating" class="form-select" required>
              <option value="5">⭐⭐⭐⭐⭐ (5) Sangat Memuaskan</option>
              <option value="4">⭐⭐⭐⭐ (4) Memuaskan</option>
              <option value="3">⭐⭐⭐ (3) Cukup Baik</option>
              <option value="2">⭐⭐ (2) Kurang Memuaskan</option>
              <option value="1">⭐ (1) Tidak Memuaskan</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Ulasan Anda</label>
            <textarea id="reviewComment" class="form-control" rows="3" maxlength="1000" placeholder="Ceritakan pengalaman layanan teknisi ini..." required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.BantuinCustomerOrders = @json($ordersData);
    window.BantuinRoutes = {
      reviewBase: @json(url('/customer/pesanan'))
    };
  </script>
  <script src="{{ asset('assets/js/customer-orders.js') }}"></script>
</body>
</html>