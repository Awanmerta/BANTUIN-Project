<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Bantuin! — Pesanan & Escrow</title>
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
          <li class="nav-item"><a class="nav-link active" href="{{ route('customer.pesanan') }}">Pesanan & Escrow</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('customer.riwayat') }}">Riwayat & Ulasan</a></li>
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
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <h4 class="fw-bold mb-0">Pesanan Aktif & Dana Escrow</h4>
        <small class="text-muted">Pembayaran ditampung sementara oleh sistem Bantuin! hingga pekerjaan selesai.</small>
      </div>
      <a href="{{ route('customer.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Buat Pesanan Baru
      </a>
    </div>

    <!-- RINGKASAN ESCROW -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Dana Ditampung (Escrow)</div>
            <h4 class="fw-bold text-primary mb-0" id="totalEscrowHeld">Rp 0</h4>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Pesanan Sedang Berjalan</div>
            <h4 class="fw-bold text-warning mb-0" id="activeOrdersCount">0 Pesanan</h4>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Skema Bagi Hasil Otomatis</div>
            <div class="fw-semibold text-success mt-1">90% Mitra &bull; 10% Platform</div>
          </div>
        </div>
      </div>
    </div>

    <!-- DAFTAR PESANAN AKTIF -->
    <div id="activeOrdersList" class="d-flex flex-column gap-3">
      <!-- Dirender otomatis oleh customer-orders.js -->
    </div>
  </main>

  <!-- MODAL BUKTI PEKERJAAN & DETAIL ESCROW -->
  <div class="modal fade" id="modalOrderProof" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Bukti Pekerjaan & Rincian Escrow</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="modalOrderProofBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.BantuinCustomerOrders = @json($ordersData);
    window.BantuinRoutes = {
      customer: @json(route('customer.index')),
      completeBase: @json(url('/customer/pesanan'))
    };
  </script>
  <script src="{{ asset('assets/js/customer-orders.js') }}"></script>
</body>
</html>