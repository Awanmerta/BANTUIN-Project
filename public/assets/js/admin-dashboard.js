const adminData = window.BantuinAdminData || {
  mitraApplications: [],
  serviceCategories: [],
  adminTransactions: []
};

const ADMIN_ROUTES = window.BantuinAdminRoutes || {
  verifyMitra: "/admin/mitra",
  kategoriStore: "/admin/kategori",
  kategoriBase: "/admin/kategori",
  transaksiBase: "/admin/transaksi"
};

let mitraApplications = Array.isArray(adminData.mitraApplications) ? adminData.mitraApplications : [];
let serviceCategories = Array.isArray(adminData.serviceCategories) ? adminData.serviceCategories : [];
let adminTransactions = Array.isArray(adminData.adminTransactions) ? adminData.adminTransactions : [];

let inspectingMitraId = null;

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

function renderDocValue(name, url) {
  const safeName = escapeHtml(name || "-");
  if (!url) {
    return `<strong class="text-truncate doc-value" title="${safeName}">${safeName}</strong>`;
  }
  return `<strong class="doc-value text-end"><a href="${escapeHtml(url)}" target="_blank" rel="noopener" title="${safeName}" class="text-decoration-none d-inline-flex align-items-center justify-content-end gap-1 mw-100"><span class="text-truncate">${safeName}</span><i class="bi bi-box-arrow-up-right small flex-shrink-0"></i></a></strong>`;
}

function renderStats() {
  const pendingCount = mitraApplications.filter((m) => m.status === "menunggu").length;
  document.getElementById("statPendingMitra").textContent = pendingCount;

  let escrow = 0;
  let feeTotal = 0;
  let payoutTotal = 0;

  adminTransactions.forEach((tx) => {
    const fee = typeof tx.fee === "number" ? tx.fee : Math.round(tx.amount * 0.1);
    const share = typeof tx.share === "number" ? tx.share : (tx.amount - fee);

    if (tx.escrowStatus === "ditahan" || tx.escrowStatus === "siap_cair") {
      escrow += tx.amount;
    } else if (tx.escrowStatus === "dicairkan") {
      feeTotal += fee;
      payoutTotal += share;
    }
  });

  document.getElementById("statAdminEscrow").textContent = formatRupiah(escrow);
  document.getElementById("statAdminFee").textContent = formatRupiah(feeTotal);
  document.getElementById("statAdminPayout").textContent = formatRupiah(payoutTotal);
}

function renderMitraTable() {
  const filter = document.getElementById("filterMitraStatus").value;
  const tbody = document.getElementById("mitraVerificationBody");
  const rows = mitraApplications.filter((m) => filter === "all" || m.status === filter);

  if (rows.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted small py-3">Tidak ada data mitra untuk status ini.</td></tr>`;
    renderStats();
    return;
  }

  tbody.innerHTML = rows
    .map((m) => {
      const badge =
        m.status === "terverifikasi"
          ? `<span class="badge bg-success-subtle text-success">Terverifikasi</span>`
          : m.status === "ditolak"
          ? `<span class="badge bg-danger-subtle text-danger">Ditolak</span>`
          : `<span class="badge bg-warning text-dark">Menunggu Verifikasi</span>`;

      return `
        <tr>
          <td>
            <div class="fw-semibold">${escapeHtml(m.name)}</div>
            <div class="small text-muted">${escapeHtml(m.id)}</div>
          </td>
          <td>
            <div>${escapeHtml(m.category)}</div>
            <div class="small text-muted">${escapeHtml(m.district)}</div>
          </td>
          <td>
            <span class="doc-pill"><i class="bi bi-file-earmark-check"></i> Sertifikat</span>
            <span class="doc-pill"><i class="bi bi-card-heading"></i> KTP</span>
            <span class="doc-pill"><i class="bi bi-mortarboard"></i> Ijazah</span>
            <span class="doc-pill"><i class="bi bi-camera-video"></i> Video</span>
          </td>
          <td>${badge}</td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary" onclick="openInspectModal('${escapeHtml(m.id)}')">
              <i class="bi bi-eye"></i> Periksa
            </button>
          </td>
        </tr>`;
    })
    .join("");

  renderStats();
}

window.openInspectModal = function (mitraId) {
  const m = mitraApplications.find((item) => item.id === mitraId);
  if (!m) return;
  inspectingMitraId = m.id;

  const videoHtml = m.portfolioVideo
    ? `<video class="inspect-video" controls>
         <source src="${escapeHtml(m.portfolioVideo)}" />
         Browser Anda tidak mendukung pemutaran video.
       </video>`
    : `<div class="p-3 bg-light border rounded small text-muted">Video portofolio belum tersedia.</div>`;

  document.getElementById("inspectTitle").textContent = `Verifikasi Mitra: ${m.name} (${m.id})`;
  document.getElementById("inspectBody").innerHTML = `
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <p class="small text-muted mb-1">Kategori & Wilayah</p>
        <p class="fw-semibold">${escapeHtml(m.category)} — ${escapeHtml(m.district)}</p>
        <ul class="list-group small">
          <li class="list-group-item d-flex justify-content-between align-items-center gap-2"><span class="flex-shrink-0">Sertifikat Kompetensi</span>${renderDocValue(m.certificate, m.certificateUrl)}</li>
          <li class="list-group-item d-flex justify-content-between align-items-center gap-2"><span class="flex-shrink-0">KTP</span>${renderDocValue(m.ktp, m.ktpUrl)}</li>
          <li class="list-group-item d-flex justify-content-between align-items-center gap-2"><span class="flex-shrink-0">Ijazah</span>${renderDocValue(m.ijazah, m.ijazahUrl)}</li>
          <li class="list-group-item d-flex justify-content-between align-items-center gap-2"><span class="flex-shrink-0">Data Pendukung</span>${renderDocValue(m.supportingDoc, m.supportingDocUrl)}</li>
        </ul>
      </div>
      <div class="col-12 col-md-6">
        <p class="small text-muted mb-1">Video Portofolio Hasil Pekerjaan</p>
        ${videoHtml}
      </div>
    </div>`;

  bootstrap.Modal.getOrCreateInstance(document.getElementById("modalInspectMitra")).show();
};

const modalInspectMitraEl = document.getElementById("modalInspectMitra");
if (modalInspectMitraEl) {
  modalInspectMitraEl.addEventListener("hidden.bs.modal", () => {
    modalInspectMitraEl.querySelectorAll("video").forEach((video) => {
      video.pause();
      video.querySelectorAll("source").forEach((source) => source.removeAttribute("src"));
      video.removeAttribute("src");
      video.load();
    });
  });
}

async function updateMitraStatus(status) {
  const target = mitraApplications.find((m) => m.id === inspectingMitraId);
  if (!target || !target.dbId) return;

  const btnApprove = document.getElementById("btnApproveMitra");
  const btnReject = document.getElementById("btnRejectMitra");
  btnApprove.disabled = true;
  btnReject.disabled = true;

  try {
    const response = await fetch(`${ADMIN_ROUTES.verifyMitra}/${target.dbId}/verifikasi`, {
      method: "PATCH",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      },
      body: JSON.stringify({ status })
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      alert(data.message || "Gagal memperbarui status verifikasi mitra.");
      return;
    }

    if (data.mitra) {
      const idx = mitraApplications.findIndex((m) => m.dbId === data.mitra.dbId);
      if (idx !== -1) {
        mitraApplications[idx] = data.mitra;
      }
    } else {
      target.status = status;
    }

    bootstrap.Modal.getInstance(document.getElementById("modalInspectMitra")).hide();
    renderMitraTable();
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat menyimpan status verifikasi.");
  } finally {
    btnApprove.disabled = false;
    btnReject.disabled = false;
  }
}

document.getElementById("btnApproveMitra").addEventListener("click", () => updateMitraStatus("terverifikasi"));
document.getElementById("btnRejectMitra").addEventListener("click", () => updateMitraStatus("ditolak"));
document.getElementById("filterMitraStatus").addEventListener("change", renderMitraTable);

function renderCategoriesTable() {
  const tbody = document.getElementById("categoryTableBody");
  if (serviceCategories.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted small py-3">Belum ada kategori jasa.</td></tr>`;
    return;
  }

  tbody.innerHTML = serviceCategories
    .map(
      (cat, idx) => `
      <tr>
        <td><code>${escapeHtml(cat.code)}</code></td>
        <td class="fw-semibold">${escapeHtml(cat.name)}</td>
        <td>${formatRupiah(cat.baseRate)}</td>
        <td>
          <span class="badge ${cat.active ? "bg-success-subtle text-success" : "bg-secondary-subtle text-secondary"}">
            ${cat.active ? "Aktif" : "Nonaktif"}
          </span>
        </td>
        <td class="text-end">
          <button class="btn btn-sm btn-outline-secondary" onclick="toggleCategory(${Number(cat.id)}, this)">
            ${cat.active ? "Nonaktifkan" : "Aktifkan"}
          </button>
        </td>
      </tr>`
    )
    .join("");
}

window.toggleCategory = async function (kategoriId, btnEl) {
  const target = serviceCategories.find((c) => Number(c.id) === Number(kategoriId));
  if (!target) return;
  if (btnEl) btnEl.disabled = true;

  try {
    const response = await fetch(`${ADMIN_ROUTES.kategoriBase || "/admin/kategori"}/${kategoriId}/toggle`, {
      method: "PATCH",
      credentials: "same-origin",
      headers: {
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      }
    });

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      alert(data.message || "Gagal memperbarui status kategori.");
      if (btnEl) btnEl.disabled = false;
      return;
    }

    if (data.category) {
      const idx = serviceCategories.findIndex((c) => Number(c.id) === Number(kategoriId));
      if (idx !== -1) {
        serviceCategories[idx] = data.category;
      }
    } else {
      target.active = !target.active;
    }

    renderCategoriesTable();
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat mengubah status kategori.");
    if (btnEl) btnEl.disabled = false;
  }
};

document.getElementById("categoryForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const name = document.getElementById("catName").value.trim();
  const baseRate = Number(document.getElementById("catRate").value || 0);
  const submitBtn = this.querySelector('button[type="submit"]');

  if (!name) {
    alert("Nama kategori jasa wajib diisi.");
    return;
  }

  submitBtn.disabled = true;

  try {
    const response = await fetch(ADMIN_ROUTES.kategoriStore || "/admin/kategori", {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      },
      body: JSON.stringify({
        nama_kategori: name,
        tarif_acuan: baseRate
      })
    });

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      let message = data.message || "Gagal menambahkan kategori jasa.";
      if (data.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey].length > 0) {
          message = data.errors[firstKey][0];
        }
      }
      alert(message);
      return;
    }

    if (data.category) {
      serviceCategories.push(data.category);
    }

    this.reset();
    bootstrap.Modal.getInstance(document.getElementById("modalCategory")).hide();
    renderCategoriesTable();
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat menyimpan kategori jasa.");
  } finally {
    submitBtn.disabled = false;
  }
});

function renderTransactionsTable() {
  const tbody = document.getElementById("transactionsTableBody");
  document.getElementById("txCountBadge").textContent = `${adminTransactions.length} Transaksi`;

  if (adminTransactions.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted small py-3">Belum ada transaksi.</td></tr>`;
    renderStats();
    return;
  }

  tbody.innerHTML = adminTransactions
    .map((tx) => {
      const fee = typeof tx.fee === "number" ? tx.fee : Math.round(tx.amount * 0.1);
      const share = typeof tx.share === "number" ? tx.share : (tx.amount - fee);

      let statusBadge = `<span class="badge bg-warning text-dark">Dana Ditahan</span>`;
      let actionBtn = `<span class="small text-muted">Menunggu selesai</span>`;

      if (tx.escrowStatus === "siap_cair") {
        statusBadge = `<span class="badge bg-info text-dark">Siap Dicairkan</span>`;
        actionBtn = `<button class="btn btn-sm btn-success" onclick="releasePayout(${Number(tx.dbId)}, this)">Cairkan 90%</button>`;
      } else if (tx.escrowStatus === "dicairkan") {
        statusBadge = `<span class="badge bg-success">Sudah Dicairkan</span>`;
        actionBtn = `<span class="small text-success"><i class="bi bi-check-circle"></i> Selesai</span>`;
      } else if (tx.escrowStatus === "dikembalikan") {
        statusBadge = `<span class="badge bg-danger-subtle text-danger">Dana Dikembalikan</span>`;
        actionBtn = `<span class="small text-muted">Ditolak mitra</span>`;
      }

      const proofHtml = tx.proofUrl
        ? `<a href="${escapeHtml(tx.proofUrl)}" target="_blank" rel="noopener" class="text-decoration-none">${escapeHtml(tx.proofFile)} <i class="bi bi-box-arrow-up-right small"></i></a>`
        : escapeHtml(tx.proofFile);

      return `
        <tr>
          <td>
            <div class="fw-semibold">${escapeHtml(tx.id)}</div>
            <div class="small text-muted">Bukti: ${proofHtml}</div>
          </td>
          <td>
            <div>${escapeHtml(tx.customer)} <i class="bi bi-arrow-right text-muted"></i> ${escapeHtml(tx.mitra)}</div>
          </td>
          <td class="fw-semibold">${formatRupiah(tx.amount)}</td>
          <td class="text-secondary">${formatRupiah(fee)}</td>
          <td class="text-success fw-semibold">${formatRupiah(share)}</td>
          <td>${statusBadge}</td>
          <td class="text-end">${actionBtn}</td>
        </tr>`;
    })
    .join("");

  renderStats();
}

window.releasePayout = async function (dbId, btnEl) {
  const tx = adminTransactions.find((item) => Number(item.dbId) === Number(dbId));
  if (!tx) return;

  if (!confirm(`Cairkan dana pesanan ${tx.id} (90% ke mitra, 10% komisi platform)?`)) return;
  if (btnEl) btnEl.disabled = true;

  try {
    const response = await fetch(`${ADMIN_ROUTES.transaksiBase || "/admin/transaksi"}/${dbId}/cairkan`, {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      }
    });

    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      alert(data.message || "Gagal mencairkan dana ke mitra.");
      if (btnEl) btnEl.disabled = false;
      return;
    }

    tx.escrowStatus = "dicairkan";
    if (data.transaction) {
      tx.fee = data.transaction.fee;
      tx.share = data.transaction.share;
    }
    renderTransactionsTable();
    alert(data.message || "Dana berhasil dicairkan ke mitra (90%).");
  } catch (err) {
    alert("Terjadi kesalahan koneksi saat mencairkan dana.");
    if (btnEl) btnEl.disabled = false;
  }
};

document.addEventListener("DOMContentLoaded", () => {
  renderMitraTable();
  renderCategoriesTable();
  renderTransactionsTable();
});
