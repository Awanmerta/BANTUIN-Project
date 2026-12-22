// 2 opsi pesanan masuk (sesuai tangkapan layar & dana tertampung awal Rp400.000)
let mitraOrders = [
  {
    id: "ORD-101",
    customerName: "Budi Santoso",
    category: "Servis AC",
    schedule: "2026-12-18 10:00",
    location: "Jl. Demang Lebar Daun, Ilir Barat I, Palembang",
    lat: -2.9831,
    lng: 104.7365,
    amount: 200000,
    status: "menunggu_konfirmasi",
    proofFileName: null
  },
  {
    id: "ORD-102",
    customerName: "Siti Rahmawati",
    category: "Instalasi Listrik",
    schedule: "2026-12-19 14:00",
    location: "Jl. R. Sukamto, Kemuning, Palembang",
    lat: -2.9554,
    lng: 104.7582,
    amount: 200000,
    status: "diproses",
    proofFileName: null
  }
];

let liveMap = null;
let customerMarker = null;
let trackingTimer = null;
let isLiveTracking = false;

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(angka);
}

function getStatusBadge(status) {
  switch (status) {
    case "menunggu_konfirmasi":
      return `<span class="badge bg-warning text-dark">Menunggu Persetujuan Teknisi</span>`;
    case "diproses":
      return `<span class="badge bg-primary">Sedang Dikerjakan (Dana Ditampung)</span>`;
    case "selesai":
      return `<span class="badge bg-success">Selesai & Bagi Hasil Tercatat</span>`;
    default:
      return `<span class="badge bg-secondary">${status}</span>`;
  }
}

function renderEarningsSummary() {
  let escrowTotal = 0;
  let mitraIncomeTotal = 0;
  let platformFeeTotal = 0;

  mitraOrders.forEach((order) => {
    const platformFee = Math.round(order.amount * 0.1);
    const mitraShare = order.amount - platformFee;

    if (order.status === "selesai") {
      mitraIncomeTotal += mitraShare;
      platformFeeTotal += platformFee;
    } else {
      escrowTotal += order.amount;
    }
  });

  document.getElementById("statEscrow").textContent = formatRupiah(escrowTotal);
  document.getElementById("statMitraIncome").textContent = formatRupiah(mitraIncomeTotal);
  document.getElementById("statPlatformFee").textContent = formatRupiah(platformFeeTotal);
}

function renderOrders() {
  const container = document.getElementById("ordersContainer");
  const badge = document.getElementById("ordersCountBadge");
  badge.textContent = `${mitraOrders.length} Pesanan`;

  if (mitraOrders.length === 0) {
    container.innerHTML = `<p class="text-muted small mb-0">Belum ada pesanan masuk saat ini.</p>`;
    renderEarningsSummary();
    return;
  }

  container.innerHTML = mitraOrders
    .map((order) => {
      const platformFee = Math.round(order.amount * 0.1);
      const mitraShare = order.amount - platformFee;

      let actionButtons = "";
      if (order.status === "menunggu_konfirmasi") {
        actionButtons = `
          <button class="btn btn-sm btn-success" onclick="acceptOrder('${order.id}')">
            <i class="bi bi-check-lg"></i> Terima Pesanan
          </button>`;
      } else if (order.status === "diproses") {
        actionButtons = `
          <button class="btn btn-sm btn-primary" onclick="openProofModal('${order.id}')">
            <i class="bi bi-camera-video"></i> Unggah Bukti Foto / Video
          </button>`;
      } else if (order.status === "selesai") {
        actionButtons = `
          <span class="small text-success fw-semibold align-self-center">
            <i class="bi bi-file-check"></i> Bukti: ${order.proofFileName || "bukti_pekerjaan"}
          </span>`;
      }

      return `
        <div class="order-card p-3 mb-3 bg-white">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
              <div class="fw-bold">${order.id} — ${order.category} <span class="text-muted fw-normal">(${order.customerName})</span></div>
              <div class="small text-muted mt-1">
                <i class="bi bi-calendar-event"></i> Jadwal: <strong>${order.schedule}</strong> •
                <i class="bi bi-geo-alt"></i> ${order.location}
              </div>
              <div class="small mt-1">
                Tarif Jasa: <strong>${formatRupiah(order.amount)}</strong> |
                Pendapatan Mitra (90%): <strong class="text-success">${formatRupiah(mitraShare)}</strong> |
                Komisi Platform (10%): <span class="text-secondary">${formatRupiah(platformFee)}</span>
              </div>
            </div>
            <div class="text-end">
              ${getStatusBadge(order.status)}
            </div>
          </div>
          <div class="mt-3 pt-2 border-top d-flex flex-wrap justify-content-end gap-2">
            ${actionButtons}
          </div>
        </div>`;
    })
    .join("");

  renderEarningsSummary();
}

window.initMitraLiveMap = function () {
  const select = document.getElementById("customerTrackSelect");
  const currentOrder = mitraOrders.find((o) => o.id === select.value) || mitraOrders[0];
  const coords = { lat: currentOrder.lat, lng: currentOrder.lng };

  if (!window.google || !window.google.maps) {
    renderLiveMapFallback(currentOrder);
    return;
  }

  liveMap = new google.maps.Map(document.getElementById("customerLiveMap"), {
    center: coords,
    zoom: 14
  });

  customerMarker = new google.maps.Marker({
    position: coords,
    map: liveMap,
    title: `Lokasi ${currentOrder.customerName} (${currentOrder.id})`
  });

  updateLiveCoordsLabel(currentOrder);
};

function updateLiveCoordsLabel(order) {
  document.getElementById("liveCoordsLabel").textContent =
    `Customer: ${order.customerName} • Koordinat: ${order.lat.toFixed(4)}, ${order.lng.toFixed(4)}`;
}

function renderLiveMapFallback(order) {
  const mapEl = document.getElementById("customerLiveMap");
  mapEl.innerHTML = `
    <div class="fallback-live-map">
      <div>
        <span class="badge bg-primary mb-2">Simulasi Peta Real-Time Kota Palembang</span>
        <h6 class="fw-bold mb-1">${order.customerName} (${order.id})</h6>
        <p class="small text-secondary mb-2">${order.location}</p>
        <div class="p-3 bg-white rounded border small">
          <div><strong>Latitude:</strong> ${order.lat.toFixed(5)}</div>
          <div><strong>Longitude:</strong> ${order.lng.toFixed(5)}</div>
          <div><strong>Status Pesanan:</strong> ${order.status}</div>
        </div>
      </div>
      <div class="small text-muted">
        Ganti <code>YOUR_GOOGLE_MAPS_API_KEY</code> di <code>mitra/index.html</code> untuk peta Google Maps interaktif.
      </div>
    </div>`;
  updateLiveCoordsLabel(order);
}

function syncCustomerMap() {
  const orderId = document.getElementById("customerTrackSelect").value;
  const order = mitraOrders.find((o) => o.id === orderId) || mitraOrders[0];
  if (!order) return;

  const pos = { lat: order.lat, lng: order.lng };
  if (liveMap && customerMarker && window.google) {
    customerMarker.setPosition(pos);
    customerMarker.setTitle(`Lokasi ${order.customerName} (${order.id})`);
    liveMap.panTo(pos);
    updateLiveCoordsLabel(order);
  } else {
    renderLiveMapFallback(order);
  }
}

document.getElementById("btnToggleLiveTracking").addEventListener("click", function () {
  const badge = document.getElementById("liveUpdateBadge");

  if (!isLiveTracking) {
    isLiveTracking = true;
    this.className = "btn btn-sm btn-danger";
    this.innerHTML = `<i class="bi bi-stop-circle"></i> Hentikan Live Tracking`;
    badge.className = "badge bg-success-subtle text-success";
    badge.textContent = "Live Tracking Aktif (tiap 3 detik)";

    trackingTimer = setInterval(() => {
      const orderId = document.getElementById("customerTrackSelect").value;
      const order = mitraOrders.find((o) => o.id === orderId);
      if (!order) return;
      order.lat += (Math.random() - 0.5) * 0.0008;
      order.lng += (Math.random() - 0.5) * 0.0008;
      syncCustomerMap();
    }, 3000);
  } else {
    isLiveTracking = false;
    clearInterval(trackingTimer);
    this.className = "btn btn-sm btn-primary";
    this.innerHTML = `<i class="bi bi-broadcast"></i> Mulai Live Tracking`;
    badge.className = "badge bg-secondary-subtle text-secondary";
    badge.textContent = "Siaga (Polling / Simulasi)";
  }
});

document.getElementById("customerTrackSelect").addEventListener("change", syncCustomerMap);

window.acceptOrder = function (orderId) {
  const target = mitraOrders.find((o) => o.id === orderId);
  if (!target) return;
  target.status = "diproses";
  renderOrders();
  syncCustomerMap();
};

window.openProofModal = function (orderId) {
  const target = mitraOrders.find((o) => o.id === orderId);
  if (!target) return;
  document.getElementById("proofOrderId").value = target.id;
  document.getElementById("proofOrderInfo").textContent =
    `Pesanan ${target.id} (${target.category}) — Pelanggan: ${target.customerName}`;
  new bootstrap.Modal(document.getElementById("modalProof")).show();
};

document.getElementById("proofForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const orderId = document.getElementById("proofOrderId").value;
  const fileInput = document.getElementById("proofMediaFile");
  const fileName = fileInput.files[0] ? fileInput.files[0].name : "bukti.jpg";

  const target = mitraOrders.find((o) => o.id === orderId);
  if (target) {
    target.status = "selesai";
    target.proofFileName = fileName;
  }

  this.reset();
  bootstrap.Modal.getInstance(document.getElementById("modalProof")).hide();
  renderOrders();
  syncCustomerMap();
});

document.getElementById("toggleAvailability").addEventListener("change", function () {
  const label = document.getElementById("availabilityLabel");
  label.textContent = this.checked ? "Tersedia Menerima Pesanan" : "Tidak Tersedia Sementara";
  label.className = this.checked ? "form-check-label fw-semibold text-success" : "form-check-label fw-semibold text-danger";
});

document.addEventListener("DOMContentLoaded", () => {
  renderOrders();
  syncCustomerMap();
});