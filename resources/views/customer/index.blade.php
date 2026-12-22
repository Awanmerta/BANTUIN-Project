<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Bantuin! — Cari Teknisi Terdekat di Kota Palembang</title>
  <!-- Bootstrap 5 CSS sesuai stack proposal -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="{{ asset('assets/css/customer.css') }}" />
</head>
<body class="bg-light">

  <!-- NAVBAR KHUSUS PERAN PELANGGAN -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
        <i class="bi bi-tools"></i> Bantuin!
        <span class="badge bg-warning text-dark fs-7">Portal Pelanggan</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navCustomer">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navCustomer">
       <ul class="navbar-nav me-auto mb-2 mb-lg-0">
  <li class="nav-item"><a class="nav-link active" href="{{ route('customer.index') }}">Cari Teknisi</a></li>
  <li class="nav-item"><a class="nav-link" href="{{ route('customer.pesanan') }}">Pesanan & Escrow</a></li>
  <li class="nav-item"><a class="nav-link" href="{{ route('customer.riwayat') }}">Riwayat & Ulasan</a></li>
</ul>
        <div class="d-flex align-items-center gap-2 text-white small">
          <i class="bi bi-geo-alt-fill text-warning"></i>
          <span id="userLocationLabel">Ilir Barat I, Kota Palembang</span>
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

  <!-- PANEL PENCARIAN & FILTER (KF-02, KF-03, KF-04) -->
  <section class="hero-search py-4 bg-white border-bottom">
    <div class="container">
      <div class="row g-3 align-items-end">
        <div class="col-12 col-md-4">
          <label class="form-label fw-semibold small text-secondary">Kategori Jasa</label>
          <select id="filterCategory" class="form-select">
            <option value="all">Semua Kategori Jasa</option>
            <option value="Instalasi Listrik">Instalasi Listrik</option>
            <option value="Servis AC">Servis Pendingin Ruangan (AC)</option>
            <option value="Perbaikan Komputer">Perbaikan Perangkat Komputer</option>
          </select>
        </div>

        <div class="col-12 col-md-3">
          <label class="form-label fw-semibold small text-secondary">Titik Lokasi Anda (Palembang)</label>
          <select id="userAreaSelect" class="form-select">
            <option value="-2.9856,104.7327">Bukit Besar / Ilir Barat I</option>
            <option value="-2.9761,104.7754">Ilir Timur I / Sudirman</option>
            <option value="-2.9522,104.7611">Kemuning / Sekip</option>
            <option value="-3.0019,104.7891">Seberang Ulu I / Jakabaring</option>
            <option value="-2.9317,104.7214">Alang-Alang Lebar / KM 12</option>
          </select>
        </div>

        <div class="col-6 col-md-3">
          <label class="form-label fw-semibold small text-secondary">Ketersediaan</label>
          <select id="filterAvailability" class="form-select">
            <option value="all">Semua Status</option>
            <option value="tersedia">Tersedia Sekarang</option>
          </select>
        </div>

        <div class="col-6 col-md-2 d-grid">
          <button id="btnDetectGPS" type="button" class="btn btn-outline-primary">
            <i class="bi bi-crosshair"></i> GPS Saya
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- KONTEN UTAMA: DAFTAR TEKNISI TERDEKAT & PETA PALEMBANG -->
  <main class="container my-4">
    <div class="row g-4">
      <!-- KOLOM KIRI: DAFTAR TEKNISI TERVERIFIKASI -->
      <div class="col-12 col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">Teknisi Terverifikasi Terdekat</h5>
          <span class="badge bg-primary-subtle text-primary" id="resultCount">0 Teknisi</span>
        </div>

        <div id="technicianList" class="d-flex flex-column gap-3">
          <!-- Kartu teknisi dirender otomatis lewat customer-search.js -->
        </div>
      </div>

      <!-- KOLOM KANAN: PETA LEAFLET OPENSTREETMAP KOTA PALEMBANG -->
      <div class="col-12 col-lg-5">
        <div class="card shadow-sm border-0 sticky-map">
          <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
            <span class="fw-semibold small"><i class="bi bi-map text-primary me-1"></i> Peta Sebaran Teknisi Palembang</span>
            <span class="badge bg-success-subtle text-success small">OpenStreetMap</span>
          </div>
          <div class="card-body p-0">
            <!-- Wadah Peta Leaflet + OpenStreetMap -->
            <div id="palembangMap" class="map-container"></div>
          </div>
          <div class="card-footer bg-white small text-muted">
            Klik penanda teknisi pada peta untuk menyorot profil, tarif jasa, dan jarak dari lokasi Anda.
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- MODAL PROFIL & VIDEO PORTOFOLIO TEKNISI (KF-05) -->
  <div class="modal fade" id="modalProfile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="profileModalTitle">Profil Teknisi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="profileModalBody"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" id="btnProceedOrder">Lanjut Pesan Jadwal</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL PEMESANAN TERJADWAL & ESCROW (KF-04, KF-06, KF-08) -->
  <div class="modal fade" id="modalBooking" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form id="bookingForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Buat Pesanan Terjadwal</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="bookingTechId" />
          <div class="alert alert-info small py-2">
            Dana pembayaran ditampung terlebih dahulu oleh sistem (<strong>Escrow</strong>) sebelum dicairkan ke mitra setelah pekerjaan selesai.
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Teknisi & Tarif Jasa</label>
            <input type="text" id="bookingTechSummary" class="form-control bg-light" readonly />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Tanggal & Jam Layanan</label>
            <input type="datetime-local" id="bookingSchedule" class="form-control" required />
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Keluhan / Detail Pekerjaan</label>
            <textarea id="bookingNotes" class="form-control" rows="2" placeholder="Contoh: AC kamar tidak dingin, perlu cuci & cek freon" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Konfirmasi & Bayar ke Sistem</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.BantuinCustomerTechnicians = @json($technicians);
    window.BantuinCustomerRoutes = {
      search: @json(route('customer.teknisi.search')),
      storeOrder: @json(route('customer.pesanan.store')),
      orders: @json(route('customer.pesanan'))
    };
  </script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="{{ asset('assets/js/customer-search.js') }}"></script>
</body>
</html>