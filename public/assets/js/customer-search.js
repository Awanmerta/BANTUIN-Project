// Data teknisi terverifikasi dari database (hanya status_verifikasi = terverifikasi)
let techniciansData = Array.isArray(window.BantuinCustomerTechnicians)
  ? window.BantuinCustomerTechnicians
  : [];

const CUSTOMER_ROUTES = window.BantuinCustomerRoutes || {
  search: "/customer/teknisi"
};

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

let userCoords = { lat: -2.9856, lng: 104.7327 }; // Default: Ilir Barat I, Palembang
let leafletMap = null;
let mapMarkers = [];
let searchAbortController = null;

// Rumus Haversine fallback saat belum ada respons server
function calculateDistanceKm(lat1, lon1, lat2, lon2) {
  const R = 6371;
  const dLat = ((lat2 - lat1) * Math.PI) / 180;
  const dLon = ((lon2 - lon1) * Math.PI) / 180;
  const rawA =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos((lat1 * Math.PI) / 180) *
      Math.cos((lat2 * Math.PI) / 180) *
      Math.sin(dLon / 2) *
      Math.sin(dLon / 2);
  const a = Math.min(1, Math.max(0, rawA));
  return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)));
}

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(angka);
}

// Ambil teknisi dari server berdasarkan koordinat, kategori, dan ketersediaan
async function fetchTechniciansFromServer() {
  const category = document.getElementById("filterCategory").value;
  const availability = document.getElementById("filterAvailability").value;
  const params = new URLSearchParams({
    lat: String(userCoords.lat),
    lng: String(userCoords.lng),
    category,
    availability
  });

  if (searchAbortController) {
    searchAbortController.abort();
  }
  searchAbortController = new AbortController();

  try {
    const response = await fetch(`${CUSTOMER_ROUTES.search}?${params.toString()}`, {
      credentials: "same-origin",
      signal: searchAbortController.signal,
      headers: {
        "Accept": "application/json"
      }
    });

    if (!response.ok) {
      throw new Error("Gagal memuat daftar teknisi.");
    }

    const payload = await response.json();
    techniciansData = Array.isArray(payload.data) ? payload.data : [];
    renderTechnicianList();
  } catch (err) {
    if (err && err.name === "AbortError") {
      return;
    }
    renderTechnicianList();
  }
}

// Pastikan setiap item memiliki jarak dan terurut dari terdekat
function getPreparedTechnicians() {
  return techniciansData
    .filter((t) => t.verified)
    .map((t) => ({
      ...t,
      distanceKm:
        typeof t.distanceKm === "number"
          ? t.distanceKm
          : calculateDistanceKm(userCoords.lat, userCoords.lng, t.lat, t.lng)
    }))
    .sort((a, b) => a.distanceKm - b.distanceKm);
}

// Render daftar kartu teknisi di kolom kiri
function renderTechnicianList() {
  const listEl = document.getElementById("technicianList");
  const countEl = document.getElementById("resultCount");
  const items = getPreparedTechnicians();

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
            <div class="tech-avatar">${escapeHtml(t.name.substring(0, 2).toUpperCase())}</div>
            <div class="flex-grow-1">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-1">
                <div>
                  <h6 class="fw-bold mb-0">${escapeHtml(t.name)} <i class="bi bi-patch-check-fill text-primary" title="Mitra Terverifikasi"></i></h6>
                  <span class="badge bg-secondary-subtle text-secondary">${escapeHtml(t.category)}</span>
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
                <span><i class="bi bi-geo-alt text-danger"></i> ${escapeHtml(t.district)} (<strong>${t.distanceKm.toFixed(1)} km</strong>)</span>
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

// Inisialisasi Leaflet + OpenStreetMap berpusat di Kota Palembang
window.initPalembangMap = function () {
  const mapEl = document.getElementById("palembangMap");
  if (!mapEl) return;

  if (typeof window.L === "undefined") {
    renderFallbackMap(getPreparedTechnicians());
    return;
  }

  if (leafletMap) {
    return;
  }

  leafletMap = L.map(mapEl).setView([userCoords.lat, userCoords.lng], 12);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(leafletMap);
};

function updateMapMarkers(items) {
  if (typeof window.L === "undefined") {
    renderFallbackMap(items);
    return;
  }

  if (!leafletMap) {
    window.initPalembangMap();
  }

  if (!leafletMap) {
    renderFallbackMap(items);
    return;
  }

  mapMarkers.forEach((m) => leafletMap.removeLayer(m));
  mapMarkers = [];

  leafletMap.setView([userCoords.lat, userCoords.lng], 12);

  // Penanda posisi pelanggan (lingkaran biru)
  const userMarker = L.circleMarker([userCoords.lat, userCoords.lng], {
    radius: 8,
    color: "#0d6efd",
    fillColor: "#0d6efd",
    fillOpacity: 0.9,
    weight: 2
  })
    .addTo(leafletMap)
    .bindPopup("<strong>Lokasi Anda (Pelanggan)</strong>");
  mapMarkers.push(userMarker);

  // Penanda teknisi terdekat
  items.forEach((tech) => {
    const marker = L.marker([tech.lat, tech.lng])
      .addTo(leafletMap)
      .bindPopup(
        `<strong>${escapeHtml(tech.name)}</strong><br>` +
          `${escapeHtml(tech.category)}<br>` +
          `${formatRupiah(tech.rate)} &bull; ${tech.distanceKm.toFixed(1)} km`
      );

    marker.on("click", () => {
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

// Mode cadangan saat CDN Leaflet / OpenStreetMap tidak dapat dimuat
function renderFallbackMap(items) {
  const mapEl = document.getElementById("palembangMap");
  mapEl.innerHTML = `
    <div class="fallback-map-box">
      <div>
        <span class="badge bg-primary mb-2">Mode Daftar Lokasi Kota Palembang</span>
        <p class="small text-secondary mb-2">
          Koordinat Pelanggan: <strong>${userCoords.lat.toFixed(4)}, ${userCoords.lng.toFixed(4)}</strong>
        </p>
        <div class="list-group list-group-flush rounded border">
          ${items
            .map(
              (t) => `
            <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center small"
              onclick="openProfileModal(${t.id})">
              <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> ${escapeHtml(t.name)} (${escapeHtml(t.district)})</span>
              <span class="badge bg-primary rounded-pill">${t.distanceKm.toFixed(1)} km</span>
            </button>`
            )
            .join("")}
        </div>
      </div>
      <div class="small text-muted">
        Peta interaktif OpenStreetMap (Leaflet) membutuhkan koneksi internet untuk memuat tile peta.
      </div>
    </div>`;
}

// Modal Detail & Video Portofolio Teknisi (KF-05)
window.openProfileModal = function (techId) {
  const tech = techniciansData.find((t) => t.id === techId);
  if (!tech) return;

  selectedTechForOrder = null;
  document.getElementById("profileModalTitle").textContent = `${tech.name} — ${tech.category}`;
  document.getElementById("profileModalBody").innerHTML = `
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <p class="mb-1 small text-muted">Wilayah Operasi</p>
        <p class="fw-semibold">${escapeHtml(tech.district)}, Kota Palembang</p>
        <p class="mb-1 small text-muted">Tarif Jasa Transparan</p>
        <p class="fw-bold text-primary fs-5">${formatRupiah(tech.rate)}</p>
        <p class="mb-1 small text-muted">Sertifikasi Terverifikasi Admin</p>
        <p class="small"><i class="bi bi-award-fill text-success"></i> ${escapeHtml(tech.certificate)}</p>
        <p class="mb-1 small text-muted">Deskripsi Keahlian</p>
        <p class="small mb-0">${escapeHtml(tech.portfolioSummary)}</p>
      </div>
      <div class="col-12 col-md-6">
        <p class="mb-1 small text-muted fw-semibold">Video Portofolio Hasil Pekerjaan</p>
        ${
          tech.videoUrl
            ? `<video class="w-100 rounded border" controls>
                 <source src="${escapeHtml(tech.videoUrl)}" />
                 Browser Anda tidak mendukung pemutaran video.
               </video>`
            : `<div class="p-3 bg-light rounded border small text-muted">Video portofolio dikelola privat oleh admin.</div>`
        }
      </div>
    </div>`;

  const btnOrder = document.getElementById("btnProceedOrder");
  btnOrder.disabled = !tech.available;
  btnOrder.onclick = () => {
    bootstrap.Modal.getOrCreateInstance(document.getElementById("modalProfile")).hide();
    openBookingModal(tech.id);
  };

  bootstrap.Modal.getOrCreateInstance(document.getElementById("modalProfile")).show();
};

const modalProfileEl = document.getElementById("modalProfile");
if (modalProfileEl) {
  modalProfileEl.addEventListener("hidden.bs.modal", () => {
    modalProfileEl.querySelectorAll("video").forEach((video) => {
      video.pause();
      video.querySelectorAll("source").forEach((source) => source.removeAttribute("src"));
      video.removeAttribute("src");
      video.load();
    });
  });
}

// Format tanggal lokal YYYY-MM-DDTHH:mm agar sesuai zona waktu browser (bukan UTC)
function toLocalDatetimeInputValue(date) {
  const pad = (n) => String(n).padStart(2, "0");
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
}

// Modal Pemesanan Terjadwal & Validasi Waktu (KF-06 & 3.5.5)
window.openBookingModal = function (techId) {
  const tech = techniciansData.find((t) => t.id === techId);
  if (!tech) return;

  document.getElementById("bookingForm").reset();
  document.getElementById("bookingTechId").value = tech.id;
  document.getElementById("bookingTechSummary").value = `${tech.name} (${tech.category}) — ${formatRupiah(tech.rate)}`;

  // Validasi jadwal minimal 1 jam dari sekarang dalam waktu lokal agar tidak memilih waktu lampau
  const minDate = new Date(Date.now() + 60 * 60 * 1000);
  document.getElementById("bookingSchedule").min = toLocalDatetimeInputValue(minDate);

  bootstrap.Modal.getOrCreateInstance(document.getElementById("modalBooking")).show();
};

// Event Listeners Filter & GPS
document.getElementById("filterCategory").addEventListener("change", fetchTechniciansFromServer);
document.getElementById("filterAvailability").addEventListener("change", fetchTechniciansFromServer);

document.getElementById("userAreaSelect").addEventListener("change", function () {
  const [lat, lng] = this.value.split(",").map(Number);
  userCoords = { lat, lng };
  document.getElementById("userLocationLabel").textContent = this.options[this.selectedIndex].text + ", Palembang";
  fetchTechniciansFromServer();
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
      fetchTechniciansFromServer();
    },
    () => alert("Izin lokasi ditolak. Menggunakan titik kecamatan terpilih di Palembang.")
  );
});

document.getElementById("bookingForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const submitBtn = this.querySelector('button[type="submit"]');
  const idTeknisi = Number(document.getElementById("bookingTechId").value);
  const jadwal = document.getElementById("bookingSchedule").value;
  const alamat = document.getElementById("bookingNotes").value.trim();
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  const csrfToken = csrfMeta ? csrfMeta.getAttribute("content") : "";

  submitBtn.disabled = true;

  try {
    const response = await fetch(CUSTOMER_ROUTES.storeOrder || "/customer/pesanan", {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": csrfToken
      },
      body: JSON.stringify({
        id_teknisi: idTeknisi,
        jadwal,
        alamat
      })
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      let message = data.message || "Pesanan gagal disimpan ke server.";
      if (data.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey].length > 0) {
          message = data.errors[firstKey][0];
        }
      }
      alert(message);
      return;
    }

    bootstrap.Modal.getInstance(document.getElementById("modalBooking")).hide();
    this.reset();
    alert(data.message || "Pesanan terjadwal berhasil dibuat!");
  } catch (err) {
    alert("Terjadi kesalahan koneksi. Pesanan belum tersimpan.");
  } finally {
    submitBtn.disabled = false;
  }
});

// Render awal saat halaman dimuat
document.addEventListener("DOMContentLoaded", renderTechnicianList);
