// Data simulasi pendaftaran mitra (sesuai persyaratan PRD: KTP, ijazah, sertifikat, data pendukung, video portofolio)
let mitraApplications = [
  {
    id: "MTR-01",
    name: "Hendra Wijaya",
    category: "Servis AC",
    district: "Ilir Timur I, Palembang",
    certificate: "sertifikat_pendingin_bnsp.pdf",
    ktp: "ktp_hendra_blur.jpg",
    ijazah: "ijazah_smk_teknik.pdf",
    supportingDoc: "surat_pengalaman_kerja.pdf",
    portfolioVideo: "https://www.w3schools.com/html/mov_bbb.mp4",
    status: "menunggu"
  },
  {
    id: "MTR-02",
    name: "Ahmad Fauzi, S.T.",
    category: "Servis AC",
    district: "Ilir Barat I, Palembang",
    certificate: "sertifikat_ac_2025.pdf",
    ktp: "ktp_ahmad.jpg",
    ijazah: "ijazah_s1.pdf",
    supportingDoc: "-",
    portfolioVideo: "https://www.w3schools.com/html/mov_bbb.mp4",
    status: "terverifikasi"
  },
  {
    id: "MTR-03",
    name: "Rizky Pratama",
    category: "Instalasi Listrik",
    district: "Ilir Timur I, Palembang",
    certificate: "sertifikat_k3_listrik.pdf",
    ktp: "ktp_rizky.jpg",
    ijazah: "ijazah_d3.pdf",
    supportingDoc: "portofolio_panel.pdf",
    portfolioVideo: "https://www.w3schools.com/html/mov_bbb.mp4",
    status: "terverifikasi"
  }
];

// Data kategori jasa (KF-15)
let serviceCategories = [
  { code: "KAT-01", name: "Instalasi Listrik", baseRate: 200000, active: true },
  { code: "KAT-02", name: "Servis Pendingin Ruangan (AC)", baseRate: 150000, active: true },
  { code: "KAT-03", name: "Perbaikan Perangkat Komputer", baseRate: 125000, active: true }
];

// Data transaksi & escrow (KF-14, KF-16)
let adminTransactions = [
  {
    id: "ORD-101",
    customer: "Budi Santoso",
    mitra: "Ahmad Fauzi, S.T.",
    amount: 200000,
    escrowStatus: "ditahan", // ditahan | siap_cair | dicairkan
    proofFile: "bukti_ac_101.jpg"
  },
  {
    id: "ORD-102",
    customer: "Siti Rahmawati",
    mitra: "Rizky Pratama",
    amount: 200000,
    escrowStatus: "siap_cair",
    proofFile: "video_panel_102.mp4"
  },
  {
    id: "ORD-103",
    customer: "Nadia Putri",
    mitra: "Ahmad Fauzi, S.T.",
    amount: 150000,
    escrowStatus: "dicairkan",
    proofFile: "bukti_cuci_ac_103.jpg"
  }
];

let inspectingMitraId = null;

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0
  }).format(angka);
}

function renderStats() {
  const pendingCount = mitraApplications.filter((m) => m.status === "menunggu").length;
  document.getElementById("statPendingMitra").textContent = pendingCount;

  let escrow = 0;
  let feeTotal = 0;
  let payoutTotal = 0;

  adminTransactions.forEach((tx) => {
    const fee = Math.round(tx.amount * 0.1);
    const share = tx.amount - fee;

    if (tx.escrowStatus === "ditahan") {
      escrow += tx.amount;
    } else {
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
            <div class="fw-semibold">${m.name}</div>
            <div class="small text-muted">${m.id}</div>
          </td>
          <td>
            <div>${m.category}</div>
            <div class="small text-muted">${m.district}</div>
          </td>
          <td>
            <span class="doc-pill"><i class="bi bi-file-earmark-check"></i> Sertifikat</span>
            <span class="doc-pill"><i class="bi bi-card-heading"></i> KTP</span>
            <span class="doc-pill"><i class="bi bi-mortarboard"></i> Ijazah</span>
            <span class="doc-pill"><i class="bi bi-camera-video"></i> Video</span>
          </td>
          <td>${badge}</td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary" onclick="openInspectModal('${m.id}')">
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

  document.getElementById("inspectTitle").textContent = `Verifikasi Mitra: ${m.name} (${m.id})`;
  document.getElementById("inspectBody").innerHTML = `
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <p class="small text-muted mb-1">Kategori & Wilayah</p>
        <p class="fw-semibold">${m.category} — ${m.district}</p>
        <ul class="list-group small">
          <li class="list-group-item d-flex justify-content-between"><span>Sertifikat Kompetensi</span><strong>${m.certificate}</strong></li>
          <li class="list-group-item d-flex justify-content-between"><span>KTP</span><strong>${m.ktp}</strong></li>
          <li class="list-group-item d-flex justify-content-between"><span>Ijazah</span><strong>${m.ijazah}</strong></li>
          <li class="list-group-item d-flex justify-content-between"><span>Data Pendukung</span><strong>${m.supportingDoc}</strong></li>
        </ul>
      </div>
      <div class="col-12 col-md-6">
        <p class="small text-muted mb-1">Video Portofolio Hasil Pekerjaan</p>
        <video class="inspect-video" controls>
          <source src="${m.portfolioVideo}" type="video/mp4" />
        </video>
      </div>
    </div>`;

  new bootstrap.Modal(document.getElementById("modalInspectMitra")).show();
};

function updateMitraStatus(status) {
  const target = mitraApplications.find((m) => m.id === inspectingMitraId);
  if (!target) return;
  target.status = status;
  bootstrap.Modal.getInstance(document.getElementById("modalInspectMitra")).hide();
  renderMitraTable();
}

document.getElementById("btnApproveMitra").addEventListener("click", () => updateMitraStatus("terverifikasi"));
document.getElementById("btnRejectMitra").addEventListener("click", () => updateMitraStatus("ditolak"));
document.getElementById("filterMitraStatus").addEventListener("change", renderMitraTable);

function renderCategoriesTable() {
  const tbody = document.getElementById("categoryTableBody");
  tbody.innerHTML = serviceCategories
    .map(
      (cat, idx) => `
      <tr>
        <td><code>${cat.code}</code></td>
        <td class="fw-semibold">${cat.name}</td>
        <td>${formatRupiah(cat.baseRate)}</td>
        <td>
          <span class="badge ${cat.active ? "bg-success-subtle text-success" : "bg-secondary-subtle text-secondary"}">
            ${cat.active ? "Aktif" : "Nonaktif"}
          </span>
        </td>
        <td class="text-end">
          <button class="btn btn-sm btn-outline-secondary" onclick="toggleCategory(${idx})">
            ${cat.active ? "Nonaktifkan" : "Aktifkan"}
          </button>
        </td>
      </tr>`
    )
    .join("");
}

window.toggleCategory = function (index) {
  serviceCategories[index].active = !serviceCategories[index].active;
  renderCategoriesTable();
};

document.getElementById("categoryForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const name = document.getElementById("catName").value.trim();
  const baseRate = Number(document.getElementById("catRate").value || 0);
  const nextCode = `KAT-0${serviceCategories.length + 1}`;

  serviceCategories.push({ code: nextCode, name, baseRate, active: true });
  this.reset();
  bootstrap.Modal.getInstance(document.getElementById("modalCategory")).hide();
  renderCategoriesTable();
});

function renderTransactionsTable() {
  const tbody = document.getElementById("transactionsTableBody");
  document.getElementById("txCountBadge").textContent = `${adminTransactions.length} Transaksi`;

  tbody.innerHTML = adminTransactions
    .map((tx) => {
      const fee = Math.round(tx.amount * 0.1);
      const share = tx.amount - fee;

      let statusBadge = `<span class="badge bg-warning text-dark">Dana Ditahan</span>`;
      let actionBtn = `<span class="small text-muted">Menunggu selesai</span>`;

      if (tx.escrowStatus === "siap_cair") {
        statusBadge = `<span class="badge bg-info text-dark">Siap Dicairkan</span>`;
        actionBtn = `<button class="btn btn-sm btn-success" onclick="releasePayout('${tx.id}')">Cairkan 90%</button>`;
      } else if (tx.escrowStatus === "dicairkan") {
        statusBadge = `<span class="badge bg-success">Sudah Dicairkan</span>`;
        actionBtn = `<span class="small text-success"><i class="bi bi-check-circle"></i> Selesai</span>`;
      }

      return `
        <tr>
          <td>
            <div class="fw-semibold">${tx.id}</div>
            <div class="small text-muted">Bukti: ${tx.proofFile}</div>
          </td>
          <td>
            <div>${tx.customer} <i class="bi bi-arrow-right text-muted"></i> ${tx.mitra}</div>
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

window.releasePayout = function (txId) {
  const tx = adminTransactions.find((item) => item.id === txId);
  if (!tx) return;
  tx.escrowStatus = "dicairkan";
  renderTransactionsTable();
};

document.addEventListener("DOMContentLoaded", () => {
  renderMitraTable();
  renderCategoriesTable();
  renderTransactionsTable();
});