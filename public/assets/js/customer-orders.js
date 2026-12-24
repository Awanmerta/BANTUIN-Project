let customerOrders = Array.isArray(window.BantuinCustomerOrders)
  ? window.BantuinCustomerOrders
  : [];

const ORDER_ROUTES = window.BantuinRoutes || {
  customer: "/customer",
  completeBase: "/customer/pesanan"
};

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute("content") : "";
}

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(angka);
}

// Render Halaman Pesanan & Escrow dari database
function renderActiveOrders() {
  const container = document.getElementById("activeOrdersList");
  if (!container) return;

  const orders = customerOrders.filter((o) => o.status !== "selesai" && o.status !== "ditolak");
  const totalHeld = orders.reduce((sum, o) => sum + Number(o.rate || 0), 0);

  document.getElementById("totalEscrowHeld").textContent = formatRupiah(totalHeld);
  document.getElementById("activeOrdersCount").textContent = `${orders.length} Pesanan`;

  if (orders.length === 0) {
    const customerHome = ORDER_ROUTES.customer || "/customer";
    container.innerHTML = `<div class="alert alert-light border text-center py-4">Tidak ada pesanan aktif saat ini. <a href="${escapeHtml(customerHome)}">Cari teknisi sekarang</a>.</div>`;
    return;
  }

  container.innerHTML = orders
    .map((o) => {
      const rate = Number(o.rate || 0);
      const mitraShare = rate * 0.9;
      const platformFee = rate * 0.1;
      const statusBadge =
        o.status === "dikerjakan"
          ? `<span class="badge bg-info-subtle text-info-emphasis mb-1">Sedang Dikerjakan</span>`
          : `<span class="badge bg-secondary-subtle text-secondary mb-1">Menunggu Konfirmasi</span>`;
      return `
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
              <span class="badge bg-primary-subtle text-primary mb-1">${escapeHtml(o.id)}</span>
              ${statusBadge}
              <span class="badge bg-warning text-dark mb-1"><i class="bi bi-shield-lock"></i> ${escapeHtml(o.escrowStatus)}</span>
              <h6 class="fw-bold mb-0">${escapeHtml(o.techName)} — ${escapeHtml(o.category)}</h6>
              <small class="text-muted"><i class="bi bi-calendar-event"></i> ${escapeHtml(o.schedule)} &bull; <i class="bi bi-geo-alt"></i> ${escapeHtml(o.district)}</small>
            </div>
            <div class="text-end">
              <div class="fw-bold text-primary fs-5">${formatRupiah(rate)}</div>
              <small class="text-muted d-block">Mitra 90%: ${formatRupiah(mitraShare)}</small>
              <small class="text-muted d-block">Komisi 10%: ${formatRupiah(platformFee)}</small>
            </div>
          </div>
          <p class="small bg-light p-2 rounded mt-3 mb-3"><strong>Keluhan:</strong> ${escapeHtml(o.notes)}</p>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick="showProofModal('${escapeHtml(o.id)}')">
              <i class="bi bi-camera"></i> Lihat Bukti & Escrow
            </button>
            <button class="btn btn-sm btn-success" onclick="completeOrder(${Number(o.dbId)}, this)">
              <i class="bi bi-check-circle"></i> Konfirmasi Selesai & Cairkan Dana
            </button>
          </div>
        </div>
      </div>`;
    })
    .join("");
}

window.showProofModal = function (orderId) {
  const o = customerOrders.find((item) => item.id === orderId);
  if (!o) return;
  const proofLink = o.proofUrl
    ? `<div class="mt-2"><a href="${escapeHtml(o.proofUrl)}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-up-right"></i> Buka File Bukti</a></div>`
    : "";

  document.getElementById("modalOrderProofBody").innerHTML = `
    <p class="small mb-1"><strong>ID Pesanan:</strong> ${escapeHtml(o.id)}</p>
    <p class="small mb-1"><strong>Status Escrow:</strong> ${escapeHtml(o.escrowStatus)}</p>
    <p class="small mb-2"><strong>Total Pembayaran:</strong> ${formatRupiah(o.rate)} (Mitra ${formatRupiah(o.rate * 0.9)} | Platform ${formatRupiah(o.rate * 0.1)})</p>
    <div class="p-3 rounded bg-light border small">
      <i class="bi bi-file-earmark-image text-primary me-1"></i> ${escapeHtml(o.proofNote)}
      ${proofLink}
    </div>`;
  bootstrap.Modal.getOrCreateInstance(document.getElementById("modalOrderProof")).show();
};

window.completeOrder = async function (dbId, btnEl) {
  if (!confirm("Konfirmasi pekerjaan selesai? Dana Escrow akan langsung dicairkan 90% ke mitra dan 10% komisi platform.")) return;
  if (btnEl) btnEl.disabled = true;

  try {
    const response = await fetch(`${ORDER_ROUTES.completeBase || "/customer/pesanan"}/${dbId}/selesai`, {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      }
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      alert(data.message || "Gagal menyelesaikan pesanan.");
      if (btnEl) btnEl.disabled = false;
      return;
    }

    if (data.order) {
      const idx = customerOrders.findIndex((o) => Number(o.dbId) === Number(dbId));
      if (idx !== -1) {
        customerOrders[idx] = data.order;
      }
    }

    renderActiveOrders();
    alert(data.message || "Terima kasih! Dana Escrow berhasil dicairkan.");
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat mengonfirmasi pesanan.");
    if (btnEl) btnEl.disabled = false;
  }
};

// Render Halaman Riwayat & Ulasan dari database
function renderHistoryOrders() {
  const container = document.getElementById("historyOrdersList");
  if (!container) return;

  const orders = customerOrders.filter((o) => o.status === "selesai" || o.status === "ditolak");
  if (orders.length === 0) {
    container.innerHTML = `<div class="alert alert-light border text-center py-4">Belum ada riwayat pesanan selesai.</div>`;
    return;
  }

  container.innerHTML = orders
    .map((o) => {
      const statusBadge =
        o.status === "ditolak"
          ? `<span class="badge bg-danger-subtle text-danger mb-1"><i class="bi bi-x-circle"></i> Ditolak Mitra</span>`
          : `<span class="badge bg-success-subtle text-success mb-1"><i class="bi bi-check2-all"></i> Selesai</span>`;

      const reviewBlock =
        o.status === "ditolak"
          ? `<div class="small text-muted">Pesanan ditolak oleh mitra.</div>`
          : o.rating
          ? `<div class="small">
               <span class="text-warning fw-bold">${"★".repeat(o.rating)}${"☆".repeat(5 - o.rating)}</span>
               <span class="text-muted ms-1">(${o.rating}/5)</span>
               <p class="mb-0 mt-1 text-secondary">"${escapeHtml(o.review)}"</p>
             </div>`
          : `<button class="btn btn-sm btn-outline-warning text-dark" onclick="openReviewModal('${escapeHtml(o.id)}')">
               <i class="bi bi-star"></i> Beri Rating & Ulasan
             </button>`;

      return `
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
              ${statusBadge}
              <span class="badge bg-light text-dark border mb-1">${escapeHtml(o.id)}</span>
              <h6 class="fw-bold mb-0">${escapeHtml(o.techName)} — ${escapeHtml(o.category)}</h6>
              <small class="text-muted"><i class="bi bi-calendar-check"></i> ${escapeHtml(o.schedule)} &bull; ${escapeHtml(o.district)}</small>
            </div>
            <div class="text-end">
              <div class="fw-bold text-dark">${formatRupiah(o.rate)}</div>
              <small class="${o.status === "ditolak" ? "text-danger" : "text-success"}">${escapeHtml(o.escrowStatus)}</small>
            </div>
          </div>

          <div class="mt-3 pt-3 border-top">
            ${reviewBlock}
          </div>
        </div>
      </div>`;
    })
    .join("");
}

window.openReviewModal = function (orderId) {
  const o = customerOrders.find((item) => item.id === orderId);
  if (!o) return;
  document.getElementById("reviewOrderId").value = o.id;
  document.getElementById("reviewTechName").value = `${o.techName} (${o.category})`;
  document.getElementById("reviewRating").value = "5";
  document.getElementById("reviewComment").value = "";
  bootstrap.Modal.getOrCreateInstance(document.getElementById("modalReview")).show();
};

const reviewForm = document.getElementById("reviewForm");
if (reviewForm) {
  reviewForm.addEventListener("submit", async function (e) {
    e.preventDefault();
    const orderCode = document.getElementById("reviewOrderId").value;
    const order = customerOrders.find((item) => item.id === orderCode);
    const submitBtn = this.querySelector('button[type="submit"]');

    if (!order || !order.dbId) {
      alert("Pesanan tidak ditemukan.");
      return;
    }

    const rating = Number(document.getElementById("reviewRating").value);
    const komentar = document.getElementById("reviewComment").value.trim();

    if (!komentar) {
      alert("Ulasan wajib diisi.");
      return;
    }

    submitBtn.disabled = true;

    try {
      const base = ORDER_ROUTES.reviewBase || ORDER_ROUTES.completeBase || "/customer/pesanan";
      const response = await fetch(`${base}/${order.dbId}/ulasan`, {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          "Accept": "application/json",
          "X-CSRF-TOKEN": getCsrfToken()
        },
        body: JSON.stringify({ rating, komentar })
      });

      const data = await response.json().catch(() => ({}));
      if (!response.ok) {
        let message = data.message || "Gagal menyimpan ulasan.";
        if (data.errors) {
          const firstKey = Object.keys(data.errors)[0];
          if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey].length > 0) {
            message = data.errors[firstKey][0];
          }
        }
        alert(message);
        return;
      }

      if (data.order) {
        const idx = customerOrders.findIndex((o) => Number(o.dbId) === Number(order.dbId));
        if (idx !== -1) {
          customerOrders[idx] = data.order;
        }
      } else {
        order.rating = rating;
        order.review = komentar;
      }

      this.reset();
      bootstrap.Modal.getInstance(document.getElementById("modalReview")).hide();
      renderHistoryOrders();
      alert(data.message || "Terima kasih! Rating dan ulasan Anda berhasil disimpan.");
    } catch (err) {
      alert("Terjadi kesalahan koneksi saat mengirim ulasan.");
    } finally {
      submitBtn.disabled = false;
    }
  });
}

document.addEventListener("DOMContentLoaded", () => {
  renderActiveOrders();
  renderHistoryOrders();
});
