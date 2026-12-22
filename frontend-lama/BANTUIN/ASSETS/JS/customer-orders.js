const STORAGE_KEY = "bantuin_customer_orders_v1";

// Data simulasi awal (aktif & selesai)
const defaultOrders = [
  {
    id: "BNT-20261220-001",
    techName: "Ahmad Fauzi, S.T.",
    category: "Servis AC",
    district: "Ilir Barat I, Palembang",
    schedule: "20 Des 2026, 15:00 WIB",
    rate: 150000,
    status: "dikerjakan", // menunggu | dikerjakan | selesai
    escrowStatus: "Ditampung Sistem",
    notes: "Cuci AC split kamar tidur utama dan cek tekanan freon.",
    proofNote: "Teknisi telah mengunggah foto proses pencucian unit indoor & outdoor.",
    rating: null,
    review: null
  },
  {
    id: "BNT-20261218-004",
    techName: "Rizky Pratama",
    category: "Instalasi Listrik",
    district: "Ilir Timur I, Palembang",
    schedule: "18 Des 2026, 10:00 WIB",
    rate: 200000,
    status: "selesai",
    escrowStatus: "Dicairkan ke Mitra (90%)",
    notes: "Perbaikan jalur stop kontak ruang tamu yang sering trip.",
    proofNote: "Foto panel MCB baru dan pengujian arus selesai.",
    rating: null,
    review: null
  }
];

function loadOrders() {
  const saved = localStorage.getItem(STORAGE_KEY);
  if (!saved) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(defaultOrders));
    return [...defaultOrders];
  }
  return JSON.parse(saved);
}

function saveOrders(orders) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(orders));
}

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(angka);
}

// Render Halaman Pesanan & Escrow
function renderActiveOrders() {
  const container = document.getElementById("activeOrdersList");
  if (!container) return;

  const orders = loadOrders().filter((o) => o.status !== "selesai");
  const totalHeld = orders.reduce((sum, o) => sum + o.rate, 0);

  document.getElementById("totalEscrowHeld").textContent = formatRupiah(totalHeld);
  document.getElementById("activeOrdersCount").textContent = `${orders.length} Pesanan`;

  if (orders.length === 0) {
    container.innerHTML = `<div class="alert alert-light border text-center py-4">Tidak ada pesanan aktif saat ini. <a href="index.html">Cari teknisi sekarang</a>.</div>`;
    return;
  }

  container.innerHTML = orders
    .map((o) => {
      const mitraShare = o.rate * 0.9;
      const platformFee = o.rate * 0.1;
      return `
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
              <span class="badge bg-primary-subtle text-primary mb-1">${o.id}</span>
              <span class="badge bg-warning text-dark mb-1"><i class="bi bi-shield-lock"></i> ${o.escrowStatus}</span>
              <h6 class="fw-bold mb-0">${o.techName} — ${o.category}</h6>
              <small class="text-muted"><i class="bi bi-calendar-event"></i> ${o.schedule} &bull; <i class="bi bi-geo-alt"></i> ${o.district}</small>
            </div>
            <div class="text-end">
              <div class="fw-bold text-primary fs-5">${formatRupiah(o.rate)}</div>
              <small class="text-muted d-block">Mitra 90%: ${formatRupiah(mitraShare)}</small>
              <small class="text-muted d-block">Komisi 10%: ${formatRupiah(platformFee)}</small>
            </div>
          </div>
          <p class="small bg-light p-2 rounded mt-3 mb-3"><strong>Keluhan:</strong> ${o.notes}</p>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick="showProofModal('${o.id}')">
              <i class="bi bi-camera"></i> Lihat Bukti & Escrow
            </button>
            <button class="btn btn-sm btn-success" onclick="completeOrder('${o.id}')">
              <i class="bi bi-check-circle"></i> Konfirmasi Selesai & Cairkan Dana
            </button>
          </div>
        </div>
      </div>`;
    })
    .join("");
}

window.showProofModal = function (orderId) {
  const o = loadOrders().find((item) => item.id === orderId);
  if (!o) return;
  document.getElementById("modalOrderProofBody").innerHTML = `
    <p class="small mb-1"><strong>ID Pesanan:</strong> ${o.id}</p>
    <p class="small mb-1"><strong>Status Escrow:</strong> ${o.escrowStatus}</p>
    <p class="small mb-2"><strong>Total Pembayaran:</strong> ${formatRupiah(o.rate)} (Mitra ${formatRupiah(o.rate * 0.9)} | Platform ${formatRupiah(o.rate * 0.1)})</p>
    <div class="p-3 rounded bg-light border small">
      <i class="bi bi-file-earmark-image text-primary me-1"></i> ${o.proofNote}
    </div>`;
  new bootstrap.Modal(document.getElementById("modalOrderProof")).show();
};

window.completeOrder = function (orderId) {
  if (!confirm("Konfirmasi pekerjaan selesai? Dana Escrow akan langsung dicairkan 90% ke mitra dan 10% komisi platform.")) return;
  const orders = loadOrders().map((o) =>
    o.id === orderId
      ? { ...o, status: "selesai", escrowStatus: "Dicairkan ke Mitra (90%)" }
      : o
  );
  saveOrders(orders);
  renderActiveOrders();
  alert("Terima kasih! Dana Escrow berhasil dicairkan. Silakan beri ulasan di halaman Riwayat & Ulasan.");
};

// Render Halaman Riwayat & Ulasan
function renderHistoryOrders() {
  const container = document.getElementById("historyOrdersList");
  if (!container) return;

  const orders = loadOrders().filter((o) => o.status === "selesai");
  if (orders.length === 0) {
    container.innerHTML = `<div class="alert alert-light border text-center py-4">Belum ada riwayat pesanan selesai.</div>`;
    return;
  }

  container.innerHTML = orders
    .map(
      (o) => `
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
              <span class="badge bg-success-subtle text-success mb-1"><i class="bi bi-check2-all"></i> Selesai</span>
              <span class="badge bg-light text-dark border mb-1">${o.id}</span>
              <h6 class="fw-bold mb-0">${o.techName} — ${o.category}</h6>
              <small class="text-muted"><i class="bi bi-calendar-check"></i> ${o.schedule} &bull; ${o.district}</small>
            </div>
            <div class="text-end">
              <div class="fw-bold text-dark">${formatRupiah(o.rate)}</div>
              <small class="text-success">${o.escrowStatus}</small>
            </div>
          </div>

          <div class="mt-3 pt-3 border-top">
            ${
              o.rating
                ? `<div class="small">
                     <span class="text-warning fw-bold">${"★".repeat(o.rating)}${"☆".repeat(5 - o.rating)}</span>
                     <span class="text-muted ms-1">(${o.rating}/5)</span>
                     <p class="mb-0 mt-1 text-secondary">"${o.review}"</p>
                   </div>`
                : `<button class="btn btn-sm btn-outline-warning text-dark" onclick="openReviewModal('${o.id}')">
                     <i class="bi bi-star"></i> Beri Rating & Ulasan
                   </button>`
            }
          </div>
        </div>
      </div>`
    )
    .join("");
}

window.openReviewModal = function (orderId) {
  const o = loadOrders().find((item) => item.id === orderId);
  if (!o) return;
  document.getElementById("reviewOrderId").value = o.id;
  document.getElementById("reviewTechName").value = `${o.techName} (${o.category})`;
  document.getElementById("reviewComment").value = "";
  new bootstrap.Modal(document.getElementById("modalReview")).show();
};

const reviewForm = document.getElementById("reviewForm");
if (reviewForm) {
  reviewForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const id = document.getElementById("reviewOrderId").value;
    const rating = Number(document.getElementById("reviewRating").value);
    const comment = document.getElementById("reviewComment").value.trim();

    const orders = loadOrders().map((o) =>
      o.id === id ? { ...o, rating, review: comment } : o
    );
    saveOrders(orders);
    bootstrap.Modal.getInstance(document.getElementById("modalReview")).hide();
    renderHistoryOrders();
  });
}

document.addEventListener("DOMContentLoaded", () => {
  renderActiveOrders();
  renderHistoryOrders();
});