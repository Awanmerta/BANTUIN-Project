<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Bantuin! — Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}" />
</head>
<body class="bg-light">

  <!-- HEADER / NAVBAR KHUSUS ADMIN -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('admin.index') }}">
        <i class="bi bi-shield-check text-warning"></i> Bantuin!
        <span class="badge bg-warning text-dark fs-7">Portal Admin</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdmin">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navAdmin">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" href="#verifikasi-mitra">Verifikasi Mitra</a></li>
          <li class="nav-item"><a class="nav-link" href="#kategori-jasa">Kategori Jasa</a></li>
          <li class="nav-item"><a class="nav-link" href="#pantau-transaksi">Transaksi & Bagi Hasil</a></li>
        </ul>
        <div class="d-flex align-items-center gap-2 text-white small">
          <i class="bi bi-geo-alt-fill text-warning"></i>
          <span>Cakupan: <strong>Kota Palembang</strong></span>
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

    <!-- RINGKASAN METRIK SISTEM (KF-14, KF-16) -->
    <section class="row g-3 mb-4">
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Menunggu Verifikasi Mitra</div>
            <div class="fs-4 fw-bold text-warning mt-1" id="statPendingMitra">0</div>
            <small class="text-muted">Dokumen & video portofolio</small>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Dana Ditampung (Escrow)</div>
            <div class="fs-4 fw-bold text-primary mt-1" id="statAdminEscrow">Rp0</div>
            <small class="text-muted">Pesanan aktif / berjalan</small>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Komisi Platform (10%)</div>
            <div class="fs-4 fw-bold text-dark mt-1" id="statAdminFee">Rp0</div>
            <small class="text-muted">Dari transaksi selesai</small>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted">Pencairan Mitra (90%)</div>
            <div class="fs-4 fw-bold text-success mt-1" id="statAdminPayout">Rp0</div>
            <small class="text-muted">Hak pendapatan teknisi</small>
          </div>
        </div>
      </div>
    </section>

    <!-- 1. ANTREAN VERIFIKASI PENDAFTARAN MITRA (KF-12) -->
    <section id="verifikasi-mitra" class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="fw-bold mb-0"><i class="bi bi-person-check text-primary me-1"></i> Verifikasi Pendaftaran Mitra</h5>
          <small class="text-muted">Periksa KTP, ijazah, sertifikat kompetensi, data pendukung, dan video portofolio sebelum mitra tampil di pencarian.</small>
        </div>
        <select id="filterMitraStatus" class="form-select form-select-sm w-auto">
          <option value="all">Semua Status</option>
          <option value="menunggu" selected>Menunggu Verifikasi</option>
          <option value="terverifikasi">Terverifikasi</option>
          <option value="ditolak">Ditolak</option>
        </select>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light small">
            <tr>
              <th>Calon Mitra</th>
              <th>Kategori & Area</th>
              <th>Kelengkapan Berkas</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody id="mitraVerificationBody"></tbody>
        </table>
      </div>
    </section>

    <!-- 2. PENGELOLAAN KATEGORI JASA (KF-15) -->
    <section id="kategori-jasa" class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="fw-bold mb-0"><i class="bi bi-grid-3x3-gap text-primary me-1"></i> Pengelolaan Kategori Jasa</h5>
          <small class="text-muted">Kelola kategori layanan (contoh: instalasi listrik, servis AC, perbaikan komputer) dan tarif acuan.</small>
        </div>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalCategory">
          <i class="bi bi-plus-lg"></i> Tambah Kategori
        </button>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
          <thead class="table-light small">
            <tr>
              <th>Kode</th>
              <th>Nama Kategori Jasa</th>
              <th>Tarif Acuan (Rp)</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody id="categoryTableBody"></tbody>
        </table>
      </div>
    </section>

    <!-- 3. PEMANTAUAN TRANSAKSI & BAGI HASIL (KF-14, KF-16) -->
    <section id="pantau-transaksi" class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="fw-bold mb-0"><i class="bi bi-receipt-cutoff text-primary me-1"></i> Pemantauan Transaksi & Pencairan Dana</h5>
          <small class="text-muted">Skema bagi hasil: 10% komisi platform dan 90% pendapatan mitra setelah dana ditampung sistem.</small>
        </div>
        <span class="badge bg-primary-subtle text-primary" id="txCountBadge">0 Transaksi</span>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead class="table-light small">
            <tr>
              <th>ID Pesanan</th>
              <th>Pelanggan & Mitra</th>
              <th>Tarif Jasa</th>
              <th>Komisi (10%)</th>
              <th>Mitra (90%)</th>
              <th>Status Escrow</th>
              <th class="text-end">Pencairan</th>
            </tr>
          </thead>
          <tbody id="transactionsTableBody"></tbody>
        </table>
      </div>
    </section>

  </main>

  <!-- MODAL INSPEKSI DOKUMEN & VIDEO PORTOFOLIO MITRA -->
  <div class="modal fade" id="modalInspectMitra" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="inspectTitle">Pemeriksaan Berkas Mitra</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="inspectBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-danger" id="btnRejectMitra">Tolak</button>
          <button type="button" class="btn btn-success" id="btnApproveMitra">Setujui & Aktifkan Mitra</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL TAMBAH KATEGORI JASA -->
  <div class="modal fade" id="modalCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form id="categoryForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Tambah Kategori Jasa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Kategori Jasa</label>
            <input type="text" id="catName" class="form-control" maxlength="50" placeholder="Contoh: Perbaikan Pipa / Plumbing" required />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Tarif Acuan Awal (Rp)</label>
            <input type="number" id="catRate" class="form-control" min="25000" step="5000" value="150000" required />
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.BantuinAdminData = @json($adminData);
    window.BantuinAdminRoutes = {
      verifyMitra: @json(url('/admin/mitra')),
      kategoriStore: @json(route('admin.kategori.store')),
      kategoriBase: @json(url('/admin/kategori')),
      transaksiBase: @json(url('/admin/transaksi'))
    };
  </script>
  <script src="{{ asset('assets/js/admin-dashboard.js') }}"></script>
</body>
</html>