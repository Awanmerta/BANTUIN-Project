<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Bantuin! — Masuk & Daftar Akun Multi-Role</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}" />
</head>
<body class="bg-light">

  <!-- HEADER BIRU KONSISTEN DENGAN PORTAL BANTUIN! -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('customer.index') }}">
        <i class="bi bi-tools text-warning"></i> Bantuin!
        <span class="badge bg-warning text-dark fs-7">Autentikasi</span>
      </a>
      <span class="text-white small d-none d-md-inline">
        <i class="bi bi-geo-alt-fill text-warning"></i> Kota Palembang
      </span>
    </div>
  </nav>

  <main class="container py-4 py-md-5">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8">

        <div class="card border-0 shadow-sm auth-card overflow-hidden">
          <div class="card-header bg-white pt-4 pb-0 px-4 border-0">
            <div class="text-center mb-3">
              <h4 class="fw-bold mb-1">Portal Akses Bantuin!</h4>
              <p class="text-muted small mb-0">
                Masuk atau daftar sesuai peran: <strong>Customer</strong>, <strong>Mitra (Teknisi)</strong>, atau <strong>Admin</strong>.
              </p>
            </div>

            <!-- TAB LOGIN / REGISTRASI -->
            <ul class="nav nav-pills nav-fill bg-light p-1 rounded-3 mb-3" id="authModeTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold" id="tab-login" data-bs-toggle="pill" data-bs-target="#pane-login" type="button" role="tab">
                  <i class="bi bi-box-arrow-in-right me-1"></i> Masuk (Login)
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" id="tab-register" data-bs-toggle="pill" data-bs-target="#pane-register" type="button" role="tab">
                  <i class="bi bi-person-plus me-1"></i> Daftar Akun Baru
                </button>
              </li>
            </ul>
          </div>

          <div class="card-body p-4">
            <div id="authFeedback" class="alert d-none small" role="alert"></div>

            <div class="tab-content">
              <!-- ==================== PANE LOGIN ==================== -->
              <div class="tab-pane fade show active" id="pane-login" role="tabpanel">
                <form id="loginForm" class="row g-3">
                  <div class="col-12">
                    <label class="form-label small fw-semibold">Pilih Peran Akun (Role)</label>
                    <div class="row g-2" id="loginRoleSelector">
                      <div class="col-4">
                        <input type="radio" class="btn-check" name="loginRole" id="roleCustomer" value="customer" checked />
                        <label class="btn btn-outline-primary w-100 py-2 small fw-semibold" for="roleCustomer">
                          <i class="bi bi-person d-block fs-5 mb-1"></i> Customer
                        </label>
                      </div>
                      <div class="col-4">
                        <input type="radio" class="btn-check" name="loginRole" id="roleMitra" value="mitra" />
                        <label class="btn btn-outline-primary w-100 py-2 small fw-semibold" for="roleMitra">
                          <i class="bi bi-wrench-adjustable d-block fs-5 mb-1"></i> Mitra
                        </label>
                      </div>
                      <div class="col-4">
                        <input type="radio" class="btn-check" name="loginRole" id="roleAdmin" value="admin" />
                        <label class="btn btn-outline-primary w-100 py-2 small fw-semibold" for="roleAdmin">
                          <i class="bi bi-shield-lock d-block fs-5 mb-1"></i> Admin
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" id="loginEmail" class="form-control" value="pengguna01@bantuin.test" required />
                  </div>

                  <div class="col-12">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" id="loginPassword" class="form-control" value="bantuin123" required />
                  </div>

                  <div class="col-12 d-flex justify-content-between align-items-center small">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="rememberSession" checked />
                      <label class="form-check-label" for="rememberSession">Simpan sesi lokal (dummy)</label>
                    </div>
                    <span class="text-muted">Redirect otomatis ke portal role</span>
                  </div>

                  <div class="col-12 d-grid mt-2">
                    <button type="submit" class="btn btn-primary fw-semibold py-2">
                      Masuk ke Dashboard
                    </button>
                  </div>
                </form>
              </div>

              <!-- ==================== PANE REGISTRASI ==================== -->
              <div class="tab-pane fade" id="pane-register" role="tabpanel">
                <form id="registerForm" class="row g-3">
                  <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">Daftar Sebagai</label>
                    <select id="registerRole" class="form-select" required>
                      <option value="customer" selected>Pengguna / Customer</option>
                      <option value="mitra">Teknisi / Mitra (Perlu Verifikasi Admin)</option>
                    </select>
                    <div class="form-text small">
                      Akun Admin dikelola internal oleh pengelola sistem (tidak dibuka pada registrasi publik).
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" id="regName" class="form-control" placeholder="Contoh: M. Hafizh" required />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" id="regEmail" class="form-control" placeholder="nama@email.com" required />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                    <input type="tel" id="regPhone" class="form-control" placeholder="0812xxxxxxxx" required />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" id="regPassword" class="form-control" minlength="6" required />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">Kecamatan / Area (Kota Palembang)</label>
                    <input type="text" id="regDistrict" class="form-control" placeholder="Contoh: Ilir Barat I, Kota Palembang" required />
                  </div>

                  <!-- FIELD KHUSUS REGISTRASI MITRA (DOKUMEN & VIDEO PORTOFOLIO) -->
                  <div id="mitraRegisterFields" class="col-12 d-none">
                    <div class="border rounded-3 p-3 bg-light">
                      <h6 class="fw-bold mb-2">
                        <i class="bi bi-file-earmark-check text-primary me-1"></i> Persyaratan Dokumen & Portofolio Mitra
                      </h6>
                      <div class="row g-3">
                        <div class="col-12 col-md-6">
                          <label class="form-label small fw-semibold">Kategori Keahlian Utama</label>
                          <select id="regCategory" class="form-select">
                            <option value="Instalasi Listrik">Instalasi Listrik</option>
                            <option value="Servis AC">Servis Pendingin Ruangan (AC)</option>
                            <option value="Perbaikan Komputer">Perbaikan Perangkat Komputer</option>
                          </select>
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label small fw-semibold">Tarif Dasar Jasa (Rp)</label>
                          <input type="number" id="regRate" class="form-control" min="25000" step="5000" value="200000" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label small fw-semibold">Sertifikat Kompetensi</label>
                          <input type="file" id="regCertificate" class="form-control" accept=".pdf,image/*" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label small fw-semibold">KTP</label>
                          <input type="file" id="regKtp" class="form-control" accept=".pdf,image/*" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label small fw-semibold">Ijazah</label>
                          <input type="file" id="regIjazah" class="form-control" accept=".pdf,image/*" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label small fw-semibold">Data Pendukung Lain (Opsional)</label>
                          <input type="file" id="regSupporting" class="form-control" accept=".pdf,.zip,image/*" />
                        </div>
                        <div class="col-12">
                          <label class="form-label small fw-semibold">Video Portofolio Hasil Pekerjaan (MP4 / WebM)</label>
                          <input type="file" id="regPortfolioVideo" class="form-control" accept="video/mp4,video/webm,video/*" />
                          <div id="regVideoPreviewBox" class="mt-2 d-none">
                            <video id="regVideoPreview" class="rounded border reg-video" controls></video>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 d-grid mt-2">
                    <button type="submit" id="btnRegisterSubmit" class="btn btn-success fw-semibold py-2">
                      Daftar Akun Customer
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.BantuinRoutes = {
      login: @json(route('login')),
      register: @json(route('register')),
      logout: @json(route('logout')),
      customer: @json(route('customer.index')),
      mitra: @json(route('mitra.index')),
      admin: @json(route('admin.index'))
    };
  </script>
  <script src="{{ asset('assets/js/auth.js') }}"></script>
</body>
</html>