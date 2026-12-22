// Data dummy teknisi terverifikasi di Kota Palembang (siap diganti fetch API dari back-end)
const techniciansData = [
  {
    id: 1,
    name: "Ahmad Fauzi, S.T.",
    category: "Servis AC",
    district: "Ilir Barat I",
    lat: -2.9831,
    lng: 104.7365,
    rate: 150000,
    rating: 4.9,
    reviewsCount: 38,
    available: true,
    verified: true,
    certificate: "Sertifikat Kompetensi Teknisi Pendingin BNSP",
    portfolioSummary: "Perbaikan & cuci AC split 1/2 PK – 2 PK area Bukit Besar dan Demang Lebar Daun.",
    videoUrl: "https://www.w3schools.com/html/mov_bbb.mp4"
  },
  {
    id: 2,
    name: "Rizky Pratama",
    category: "Instalasi Listrik",
    district: "Ilir Timur I",
    lat: -2.9748,
    lng: 104.7721,
    rate: 200000,
    rating: 4.8,
    reviewsCount: 27,
    available: true,
    verified: true,
    certificate: "Sertifikat Ketenagalistrikan Tegangan Rendah",
    portfolioSummary: "Pemasangan MCB, panel rumah tangga, dan pelacakan korsleting listrik.",
    videoUrl: "https://www.w3schools.com/html/mov_bbb.mp4"
  },
  {
    id: 3,
    name: "Dedi Kurniawan",
    category: "Perbaikan Komputer",
    district: "Kemuning",
    lat: -2.9554,
    lng: 104.7582,
    rate: 125000,
    rating: 4.7,
    reviewsCount: 19,
    available: false,
    verified: true,
    certificate: "Sertifikasi Teknisi Komputer & Jaringan",
    portfolioSummary: "Instal ulang OS, pembersihan thermal paste laptop, dan upgrade SSD.",
    videoUrl: "https://www.w3schools.com/html/mov_bbb.mp4"
  },
  {
    id: 4,
    name: "Hendra Saputra",
    category: "Servis AC",
    district: "Seberang Ulu I",
    lat: -3.0042,
    lng: 104.7855,
    rate: 175000,
    rating: 4.8,
    reviewsCount: 22,
    available: true,
    verified: true,
    certificate: "Sertifikat Teknisi Tata Udara",
    portfolioSummary: "Isi freon R32/R410A dan perbaikan modul indoor AC.",
    videoUrl: "https://www.w3schools.com/html/mov_bbb.mp4"
  }
];

let userCoords = { lat: -2.9856, lng: 104.7327 }; // Default: Ilir Barat I, Palembang
let googleMap = null;
let mapMarkers = [];
let selectedTechForOrder = null;

// Rumus Haversine menghitung jarak (km) antara lokasi pelanggan & teknisi
function calculateDistanceKm(lat1, lon1, lat2, lon2) {
  const R = 6371;
  const dLat = ((lat2 - lat1) * Math.PI) / 180;
  const dLon = ((lon2 - lon1) * Math.PI) / 180;
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos((lat1 * Math.PI) / 180) *
      Math.cos((lat2 * Math.PI) / 180) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);
  return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
}

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(angka);
}

// Ambil teknisi terverifikasi, filter, dan urutkan dari jarak terdekat
function getFilteredTechnicians() {
  const category = document.getElementById("filterCategory").value;
  const availability = document.getElementById("filterAvailability").value;

  return techniciansData
    .filter((t) => t.verified)
    .filter((t) => category === "all" || t.category === category)
    .filter((t) => availability === "all" || t.available)
    .map((t) => ({
      ...t,
      distanceKm: calculateDistanceKm(userCoords.lat, userCoords.lng, t.lat, t.lng)
    }))
    .sort((a, b) => a.distanceKm - b.distanceKm);
}

// Render daftar kartu teknisi di kolom kiri
function renderTechnicianList() {
  const listEl = document.getElementById("technicianList");
  const countEl = document.getElementById("resultCount");
  const items = getFilteredTechnicians();

  countEl.textContent = `${items.length} Teknisi`;

  if (items.length === 0) {
    listEl.innerHTML = `<div class="alert alert-warning">Tidak ada teknisi yang sesuai dengan filter pencarian saat ini.</div>`;
    updateMapMarkers([]);
    return;
  }

  listEl.innerHTML = items
    .map(
      (t) => `
      <div class="card tech-card shadow-sm" id="tech-card-${t.id}">
        <div class="card-body">
          <div class="d-flex gap-3">
            <div class="tech-avatar">${t.name.substring(0, 2).toUpperCase()}</div>
            <div class="flex-grow-1">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-1">
                <div>
                  <h6 class="fw-bold mb-0">${t.name} <i class="bi bi-patch-check-fill text-primary" title="Mitra Terverifikasi"></i></h6>
                  <span class="badge bg-secondary-subtle text-secondary">${t.category}</span>
                  <span class="badge ${t.available ? "bg-success-subtle text-success" : "bg-danger-subtle text-danger"}">
                    ${t.available ? "Tersedia" : "Sedang Bertugas"}
                  </span>
                </div>
                <div class="text-end">
                  <div class="fw-bold text-primary">${formatRupiah(t.rate)}</div>
                  <small class="text-muted">Tarif jasa awal</small>
                </div>
              </div>

              <div class="d-flex flex-wrap gap-3 small text-muted mt-2">
                <span><i class="bi bi-geo-alt text-danger"></i> ${t.district} (<strong>${t.distanceKm.toFixed(1)} km</strong>)</span>
                <span><i class="bi bi-star-fill text-warning"></i> ${t.rating} (${t.reviewsCount} ulasan)</span>
              </div>

              <div class="d-flex flex-wrap gap-2 mt-3">
                <button class="btn btn-sm btn-outline-primary" onclick="openProfileModal(${t.id})">
                  <i class="bi bi-play-circle"></i> Profil & Video Portofolio
                </button>
                <button class="btn btn-sm btn-primary" ${!t.available ? "disabled" : ""} onclick="openBookingModal(${t.id})">
                  <i class="bi bi-calendar-check"></i> Pesan Sekarang
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>`
    )
    .join("");

  updateMapMarkers(items);
}

// Inisialisasi Google Maps API berpusat di Kota Palembang
window.initPalembangMap = function () {
  const mapEl = document.getElementById("palembangMap");
  if (!window.google || !window.google.maps) {
    renderFallbackMap(getFilteredTechnicians());
    return;
  }

  googleMap = new google.maps.Map(mapEl, {
    center: userCoords,
    zoom: 12
  });

  renderTechnicianList();
};

function updateMapMarkers(items) {
  if (!googleMap || !window.google) {
    renderFallbackMap(items);
    return;
  }

  mapMarkers.forEach((m) => m.setMap(null));
  mapMarkers = [];

  googleMap.setCenter(userCoords);

  // Penanda posisi pelanggan
  const userMarker = new google.maps.Marker({
    position: userCoords,
    map: googleMap,
    title: "Lokasi Anda (Pelanggan)",
    icon: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
  });
  mapMarkers.push(userMarker);

  // Penanda teknisi terdekat
  items.forEach((tech) => {
    const marker = new google.maps.Marker({
      position: { lat: tech.lat, lng: tech.lng },
      map: googleMap,
      title: `${tech.name} - ${formatRupiah(tech.rate)}`
    });

    marker.addListener("click", () => {
      document.querySelectorAll(".tech-card").forEach((c) => c.classList.remove("active-highlight"));
      const card = document.getElementById(`tech-card-${tech.id}`);
      if (card) {
        card.classList.add("active-highlight");
        card.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });

    mapMarkers.push(marker);
  });
}

// Mode cadangan saat API Key Google Maps belum diisi di lokal
function renderFallbackMap(items) {
  const mapEl = document.getElementById("palembangMap");
  mapEl.innerHTML = `
    <div class="fallback-map-box">
      <div>
        <span class="badge bg-primary mb-2">Mode Simulasi Peta Kota Palembang</span>
        <p class="small text-secondary mb-2">
          Koordinat Pelanggan: <strong>${userCoords.lat.toFixed(4)}, ${userCoords.lng.toFixed(4)}</strong>
        </p>
        <div class="list-group list-group-flush rounded border">
          ${items
            .map(
              (t) => `
            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center small"
              onclick="openProfileModal(${t.id})">
              <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> ${t.name} (${t.district})</span>
              <span class="badge bg-primary rounded-pill">${t.distanceKm.toFixed(1)} km</span>
            </button>`
            )
            .join("")}
        </div>
      </div>
      <div class="small text-muted">
        Masukkan <code>YOUR_GOOGLE_MAPS_API_KEY</code> di <code>index.html</code> untuk menampilkan peta interaktif penuh.
      </div>
    </div>`;
}

// Modal Detail & Video Portofolio Teknisi (KF-05)
window.openProfileModal = function (techId) {
  const tech = techniciansData.find((t) => t.id === techId);
  if (!tech) return;

  selectedTechForOrder = tech;
  document.getElementById("profileModalTitle").textContent = `${tech.name} — ${tech.category}`;
  document.getElementById("profileModalBody").innerHTML = `
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <p class="mb-1 small text-muted">Wilayah Operasi</p>
        <p class="fw-semibold">${tech.district}, Kota Palembang</p>
        <p class="mb-1 small text-muted">Tarif Jasa Transparan</p>
        <p class="fw-bold text-primary fs-5">${formatRupiah(tech.rate)}</p>
        <p class="mb-1 small text-muted">Sertifikasi Terverifikasi Admin</p>
        <p class="small"><i class="bi bi-award-fill text-success"></i> ${tech.certificate}</p>
        <p class="mb-1 small text-muted">Deskripsi Keahlian</p>
        <p class="small mb-0">${tech.portfolioSummary}</p>
      </div>
      <div class="col-12 col-md-6">
        <p class="mb-1 small text-muted fw-semibold">Video Portofolio Hasil Pekerjaan</p>
        <video class="w-100 rounded border" controls>
          <source src="${tech.videoUrl}" type="video/mp4" />
          Browser Anda tidak mendukung pemutaran video.
        </video>
      </div>
    </div>`;

  const btnOrder = document.getElementById("btnProceedOrder");
  btnOrder.disabled = !tech.available;
  btnOrder.onclick = () => {
    bootstrap.Modal.getInstance(document.getElementById("modalProfile")).hide();
    openBookingModal(tech.id);
  };

  new bootstrap.Modal(document.getElementById("modalProfile")).show();
};

// Modal Pemesanan Terjadwal & Validasi Waktu (KF-06 & 3.5.5)
window.openBookingModal = function (techId) {
  const tech = techniciansData.find((t) => t.id === techId);
  if (!tech) return;

  document.getElementById("bookingTechId").value = tech.id;
  document.getElementById("bookingTechSummary").value = `${tech.name} (${tech.category}) — ${formatRupiah(tech.rate)}`;

  // Validasi jadwal minimal 1 jam dari sekarang agar tidak memilih waktu lampau
  const minDate = new Date(Date.now() + 60 * 60 * 1000);
  document.getElementById("bookingSchedule").min = minDate.toISOString().slice(0, 16);

  new bootstrap.Modal(document.getElementById("modalBooking")).show();
};

// Event Listeners Filter & GPS
document.getElementById("filterCategory").addEventListener("change", renderTechnicianList);
document.getElementById("filterAvailability").addEventListener("change", renderTechnicianList);

document.getElementById("userAreaSelect").addEventListener("change", function () {
  const [lat, lng] = this.value.split(",").map(Number);
  userCoords = { lat, lng };
  document.getElementById("userLocationLabel").textContent = this.options[this.selectedIndex].text + ", Palembang";
  renderTechnicianList();
});

document.getElementById("btnDetectGPS").addEventListener("click", () => {
  if (!navigator.geolocation) {
    alert("Browser tidak mendukung Geolocation.");
    return;
  }
  navigator.geolocation.getCurrentPosition(
    (pos) => {
      userCoords = { lat: pos.coords.latitude, lng: pos.coords.longitude };
      document.getElementById("userLocationLabel").textContent = "Lokasi GPS Saat Ini (Palembang)";
      renderTechnicianList();
    },
    () => alert("Izin lokasi ditolak. Menggunakan titik kecamatan terpilih di Palembang.")
  );
});

document.getElementById("bookingForm").addEventListener("submit", function (e) {
  e.preventDefault();
  bootstrap.Modal.getInstance(document.getElementById("modalBooking")).hide();
  alert("Pesanan terjadwal berhasil dibuat! Dana pembayaran kini ditampung sementara oleh sistem Bantuin! (Escrow).");
});

// Render awal saat halaman dimuat
document.addEventListener("DOMContentLoaded", renderTechnicianList);