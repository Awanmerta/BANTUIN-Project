const mitraState = window.BantuinMitraState || {
  verificationStatus: "menunggu",
  canReceiveOrders: false,
  tarif: 0,
  available: false,
  orders: []
};

const MITRA_ROUTES = window.BantuinMitraRoutes || {
  acceptOrderBase: "/mitra/pesanan",
  availability: "/mitra/ketersediaan"
};

let mitraOrders = Array.isArray(mitraState.orders) ? mitraState.orders : [];

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute("content") : "";
}

function syncVerificationUI() {
  const badge = document.getElementById("mitraVerificationBadge");
  const rateLabel = document.getElementById("mitraBaseRateLabel");
  const toggle = document.getElementById("toggleAvailability");
  const label = document.getElementById("availabilityLabel");

  if (rateLabel && mitraState.tarif > 0) {
    rateLabel.textContent = formatRupiah(mitraState.tarif);
  }

  if (mitraState.verificationStatus === "terverifikasi") {
    badge.className = "badge bg-success-subtle text-success";
    badge.innerHTML = `<i class="bi bi-patch-check-fill"></i> Status Verifikasi: Terverifikasi Admin`;
    toggle.disabled = false;
    toggle.checked = Boolean(mitraState.available);
    label.textContent = toggle.checked ? "Tersedia Menerima Pesanan" : "Tidak Tersedia Sementara";
    label.className = toggle.checked ? "form-check-label fw-semibold text-success" : "form-check-label fw-semibold text-danger";
  } else if (mitraState.verificationStatus === "ditolak") {
    badge.className = "badge bg-danger-subtle text-danger";
    badge.innerHTML = `<i class="bi bi-x-circle-fill"></i> Status Verifikasi: Ditolak Admin`;
    toggle.checked = false;
    toggle.disabled = true;
    label.textContent = "Tidak Dapat Menerima Pesanan";
    label.className = "form-check-label fw-semibold text-danger";
  } else {
    badge.className = "badge bg-warning text-dark";
    badge.innerHTML = `<i class="bi bi-hourglass-split"></i> Status Verifikasi: Menunggu Verifikasi Admin`;
    toggle.checked = false;
    toggle.disabled = true;
    label.textContent = "Menunggu Persetujuan Admin";
    label.className = "form-check-label fw-semibold text-muted";
  }
}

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
    case "ditolak":
      return `<span class="badge bg-danger">Ditolak Mitra</span>`;
    case "selesai":
      return `<span class="badge bg-success">Selesai & Bagi Hasil Tercatat</span>`;
    default:
      return `<span class="badge bg-secondary">${escapeHtml(status)}</span>`;
  }
}

function renderEarningsSummary() {
  let escrowTotal = 0;
  let mitraIncomeTotal = 0;
  let platformFeeTotal = 0;

  mitraOrders.forEach((order) => {
    const platformFee = typeof order.fee === "number" ? order.fee : Math.round(order.amount * 0.1);
    const mitraShare = typeof order.share === "number" ? order.share : (order.amount - platformFee);

    if (order.escrowStatus === "dicairkan") {
      mitraIncomeTotal += mitraShare;
      platformFeeTotal += platformFee;
    } else if (order.status !== "ditolak" && order.escrowStatus !== "dikembalikan") {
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
      const platformFee = typeof order.fee === "number" ? order.fee : Math.round(order.amount * 0.1);
      const mitraShare = typeof order.share === "number" ? order.share : (order.amount - platformFee);

      let actionButtons = "";
      if (order.status === "menunggu_konfirmasi") {
        actionButtons = `
          <button class="btn btn-sm btn-outline-danger" onclick="rejectOrder('${escapeHtml(order.id)}', this)">
            <i class="bi bi-x-lg"></i> Tolak Pesanan
          </button>
          <button class="btn btn-sm btn-success" onclick="acceptOrder('${escapeHtml(order.id)}', this)">
            <i class="bi bi-check-lg"></i> Terima Pesanan
          </button>`;
      } else if (order.status === "diproses") {
        const proofLabel = order.proofFileName
          ? order.proofUrl
            ? `<a href="${escapeHtml(order.proofUrl)}" target="_blank" rel="noopener" class="text-decoration-none text-success">${escapeHtml(order.proofFileName)} <i class="bi bi-box-arrow-up-right small"></i></a>`
            : escapeHtml(order.proofFileName)
          : "";
        const uploadedNote = proofLabel
          ? `<span class="small text-success fw-semibold align-self-center me-2"><i class="bi bi-file-check"></i> Bukti: ${proofLabel}</span>`
          : "";
        actionButtons = `
          ${uploadedNote}
          <button class="btn btn-sm btn-primary" onclick="openProofModal('${escapeHtml(order.id)}')">
            <i class="bi bi-camera-video"></i> Unggah Bukti Foto / Video
          </button>`;
      } else if (order.status === "ditolak") {
        actionButtons = `
          <span class="small text-danger fw-semibold align-self-center">
            <i class="bi bi-x-circle"></i> Pesanan ditolak
          </span>`;
      } else if (order.status === "selesai") {
        const finishedProof = order.proofUrl
          ? `<a href="${escapeHtml(order.proofUrl)}" target="_blank" rel="noopener" class="text-decoration-none text-success">${escapeHtml(order.proofFileName || "bukti_pekerjaan")} <i class="bi bi-box-arrow-up-right small"></i></a>`
          : escapeHtml(order.proofFileName || "bukti_pekerjaan");
        actionButtons = `
          <span class="small text-success fw-semibold align-self-center">
            <i class="bi bi-file-check"></i> Bukti: ${finishedProof}
          </span>`;
      }

      return `
        <div class="order-card p-3 mb-3 bg-white">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
              <div class="fw-bold">${escapeHtml(order.id)} — ${escapeHtml(order.category)} <span class="text-muted fw-normal">(${escapeHtml(order.customerName)})</span></div>
              <div class="small text-muted mt-1">
                <i class="bi bi-calendar-event"></i> Jadwal: <strong>${escapeHtml(order.schedule)}</strong> •
                <i class="bi bi-geo-alt"></i> ${escapeHtml(order.location)}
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

function getActiveTrackableOrders() {
  return mitraOrders.filter((o) => o.status === "menunggu_konfirmasi" || o.status === "diproses");
}

function syncCustomerMapOptions() {
  const select = document.getElementById("customerTrackSelect");
  if (!select) return;
  const activeOrders = getActiveTrackableOrders();
  if (activeOrders.length === 0) {
    select.innerHTML = `<option value="">Belum ada pesanan aktif</option>`;
    return;
  }
  select.innerHTML = activeOrders
    .map((o) => `<option value="${escapeHtml(o.id)}">${escapeHtml(o.id)} — ${escapeHtml(o.customerName)}</option>`)
    .join("");
}

window.initMitraLiveMap = function () {
  const select = document.getElementById("customerTrackSelect");
  const activeOrders = getActiveTrackableOrders();
  const currentOrder = activeOrders.find((o) => o.id === select.value) || activeOrders[0];
  if (!currentOrder) {
    document.getElementById("liveCoordsLabel").textContent = "Koordinat: -";
    return;
  }

  if (typeof window.L === "undefined") {
    renderLiveMapFallback(currentOrder);
    return;
  }

  const mapEl = document.getElementById("customerLiveMap");
  if (!liveMap) {
    liveMap = L.map(mapEl).setView([currentOrder.lat, currentOrder.lng], 14);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(liveMap);

    customerMarker = L.marker([currentOrder.lat, currentOrder.lng])
      .addTo(liveMap)
      .bindPopup(`<strong>${escapeHtml(currentOrder.customerName)}</strong> (${escapeHtml(currentOrder.id)})<br>${escapeHtml(currentOrder.location)}`);
  }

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
        <h6 class="fw-bold mb-1">${escapeHtml(order.customerName)} (${escapeHtml(order.id)})</h6>
        <p class="small text-secondary mb-2">${escapeHtml(order.location)}</p>
        <div class="p-3 bg-white rounded border small">
          <div><strong>Latitude:</strong> ${order.lat.toFixed(5)}</div>
          <div><strong>Longitude:</strong> ${order.lng.toFixed(5)}</div>
          <div><strong>Status Pesanan:</strong> ${escapeHtml(order.status)}</div>
        </div>
      </div>
      <div class="small text-muted">
        Peta interaktif OpenStreetMap (Leaflet) membutuhkan koneksi internet untuk memuat tile peta.
      </div>
    </div>`;
  updateLiveCoordsLabel(order);
}

function syncCustomerMap() {
  const orderId = document.getElementById("customerTrackSelect").value;
  const activeOrders = getActiveTrackableOrders();
  const order = activeOrders.find((o) => o.id === orderId) || activeOrders[0];
  if (!order) {
    document.getElementById("liveCoordsLabel").textContent = "Koordinat: -";
    return;
  }

  if (typeof window.L === "undefined") {
    renderLiveMapFallback(order);
    return;
  }

  if (!liveMap) {
    window.initMitraLiveMap();
  }

  if (liveMap && customerMarker) {
    customerMarker.setLatLng([order.lat, order.lng]);
    customerMarker.setPopupContent(`<strong>${escapeHtml(order.customerName)}</strong> (${escapeHtml(order.id)})<br>${escapeHtml(order.location)}`);
    liveMap.panTo([order.lat, order.lng]);
    updateLiveCoordsLabel(order);
  } else {
    renderLiveMapFallback(order);
  }
}

function stopLiveTracking() {
  const btn = document.getElementById("btnToggleLiveTracking");
  const badge = document.getElementById("liveUpdateBadge");
  isLiveTracking = false;
  if (trackingTimer) {
    clearInterval(trackingTimer);
    trackingTimer = null;
  }
  if (btn) {
    btn.className = "btn btn-sm btn-primary";
    btn.innerHTML = `<i class="bi bi-broadcast"></i> Mulai Live Tracking`;
  }
  if (badge) {
    badge.className = "badge bg-secondary-subtle text-secondary";
    badge.textContent = "Siaga (Polling / Simulasi)";
  }
}

document.getElementById("btnToggleLiveTracking").addEventListener("click", function () {
  const badge = document.getElementById("liveUpdateBadge");

  if (!isLiveTracking) {
    if (getActiveTrackableOrders().length === 0) {
      alert("Belum ada pesanan aktif untuk dilacak.");
      return;
    }
    if (trackingTimer) {
      clearInterval(trackingTimer);
    }
    isLiveTracking = true;
    this.className = "btn btn-sm btn-danger";
    this.innerHTML = `<i class="bi bi-stop-circle"></i> Hentikan Live Tracking`;
    badge.className = "badge bg-success-subtle text-success";
    badge.textContent = "Live Tracking Aktif (tiap 3 detik)";

    trackingTimer = setInterval(() => {
      const activeOrders = getActiveTrackableOrders();
      if (activeOrders.length === 0) {
        stopLiveTracking();
        return;
      }
      const orderId = document.getElementById("customerTrackSelect").value;
      const order = activeOrders.find((o) => o.id === orderId);
      if (!order) return;
      order.lat += (Math.random() - 0.5) * 0.0008;
      order.lng += (Math.random() - 0.5) * 0.0008;
      syncCustomerMap();
    }, 3000);
  } else {
    stopLiveTracking();
  }
});

window.addEventListener("beforeunload", () => {
  if (trackingTimer) {
    clearInterval(trackingTimer);
    trackingTimer = null;
  }
});

document.getElementById("customerTrackSelect").addEventListener("change", syncCustomerMap);

window.acceptOrder = async function (orderId, btnEl) {
  if (!mitraState.canReceiveOrders) {
    alert("Akun mitra Anda belum diverifikasi admin sehingga tidak dapat menerima pesanan.");
    return;
  }

  const target = mitraOrders.find((o) => o.id === orderId);
  if (!target) return;
  if (btnEl) btnEl.disabled = true;

  if (target.dbId) {
    try {
      const response = await fetch(`${MITRA_ROUTES.acceptOrderBase}/${target.dbId}/terima`, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Accept": "application/json",
          "X-CSRF-TOKEN": getCsrfToken()
        }
      });
      const data = await response.json().catch(() => ({}));
      if (!response.ok) {
        alert(data.message || "Gagal menerima pesanan.");
        if (btnEl) btnEl.disabled = false;
        return;
      }
    } catch (err) {
      alert("Terjadi kesalahan koneksi saat menerima pesanan.");
      if (btnEl) btnEl.disabled = false;
      return;
    }
  }

  target.status = "diproses";
  syncCustomerMapOptions();
  renderOrders();
  syncCustomerMap();
};

window.rejectOrder = async function (orderId, btnEl) {
  if (!mitraState.canReceiveOrders) {
    alert("Akun mitra Anda belum diverifikasi admin sehingga tidak dapat mengelola pesanan.");
    return;
  }

  const target = mitraOrders.find((o) => o.id === orderId);
  if (!target || !target.dbId) return;

  if (!confirm(`Tolak pesanan ${target.id} dari ${target.customerName}?`)) return;
  if (btnEl) btnEl.disabled = true;

  try {
    const response = await fetch(`${MITRA_ROUTES.acceptOrderBase}/${target.dbId}/tolak`, {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      }
    });
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      alert(data.message || "Gagal menolak pesanan.");
      if (btnEl) btnEl.disabled = false;
      return;
    }

    target.status = "ditolak";
    target.escrowStatus = "dikembalikan";
    if (getActiveTrackableOrders().length === 0) {
      stopLiveTracking();
    }
    syncCustomerMapOptions();
    renderOrders();
    syncCustomerMap();
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat menolak pesanan.");
    if (btnEl) btnEl.disabled = false;
  }
};

window.openProofModal = function (orderId) {
  const target = mitraOrders.find((o) => o.id === orderId);
  if (!target) return;
  document.getElementById("proofForm").reset();
  document.getElementById("proofOrderId").value = target.id;
  document.getElementById("proofOrderInfo").textContent =
    `Pesanan ${target.id} (${target.category}) — Pelanggan: ${target.customerName}`;
  bootstrap.Modal.getOrCreateInstance(document.getElementById("modalProof")).show();
};

document.getElementById("proofForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const orderId = document.getElementById("proofOrderId").value;
  const fileInput = document.getElementById("proofMediaFile");
  const file = fileInput.files[0];
  const submitBtn = this.querySelector('button[type="submit"]');

  const target = mitraOrders.find((o) => o.id === orderId);
  if (!target || !target.dbId || !file) {
    alert("Pilih file bukti foto atau video terlebih dahulu.");
    return;
  }

  const formData = new FormData();
  formData.append("bukti", file);
  submitBtn.disabled = true;

  try {
    const response = await fetch(`${MITRA_ROUTES.acceptOrderBase}/${target.dbId}/bukti`, {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      },
      body: formData
    });

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      let message = data.message || "Gagal mengunggah bukti pekerjaan.";
      if (data.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey].length > 0) {
          message = data.errors[firstKey][0];
        }
      }
      alert(message);
      return;
    }

    target.proofFileName = data.proofFileName || file.name;
    target.proofUrl = data.proofUrl || null;

    this.reset();
    bootstrap.Modal.getInstance(document.getElementById("modalProof")).hide();
    renderOrders();
    syncCustomerMap();
    alert(data.message || "Bukti pekerjaan berhasil diunggah.");
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat mengunggah bukti pekerjaan.");
  } finally {
    submitBtn.disabled = false;
  }
});

document.getElementById("toggleAvailability").addEventListener("change", async function () {
  const toggle = this;
  const label = document.getElementById("availabilityLabel");
  const nextValue = toggle.checked;
  toggle.disabled = true;

  try {
    const response = await fetch(MITRA_ROUTES.availability || "/mitra/ketersediaan", {
      method: "PATCH",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      },
      body: JSON.stringify({ available: nextValue })
    });

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      toggle.checked = !nextValue;
      alert(data.message || "Gagal memperbarui status ketersediaan.");
    } else {
      mitraState.available = Boolean(data.available);
      toggle.checked = Boolean(data.available);
    }
  } catch (err) {
    toggle.checked = !nextValue;
    alert("Terjadi kesalahan koneksi saat memperbarui status ketersediaan.");
  } finally {
    toggle.disabled = !mitraState.canReceiveOrders;
    label.textContent = toggle.checked ? "Tersedia Menerima Pesanan" : "Tidak Tersedia Sementara";
    label.className = toggle.checked ? "form-check-label fw-semibold text-success" : "form-check-label fw-semibold text-danger";
  }
});

document.addEventListener("DOMContentLoaded", () => {
  syncVerificationUI();
  syncCustomerMapOptions();
  renderOrders();
  syncCustomerMap();
});