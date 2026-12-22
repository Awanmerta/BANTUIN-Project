const ROLE_ROUTES = {
  customer: "../customer/index.html",
  mitra: "../mitra/index.html",
  admin: "../admin/index.html"
};

const DEMO_CREDENTIALS = {
  customer: "pengguna01@bantuin.test",
  mitra: "mitra01@bantuin.test",
  admin: "admin@bantuin.test"
};

function showFeedback(message, type = "info") {
  const box = document.getElementById("authFeedback");
  box.className = `alert alert-${type} small`;
  box.textContent = message;
  box.classList.remove("d-none");
}

// Isi contoh email dummy saat role dipilih di form login
document.querySelectorAll('input[name="loginRole"]').forEach((radio) => {
  radio.addEventListener("change", () => {
    const emailInput = document.getElementById("loginEmail");
    emailInput.value = DEMO_CREDENTIALS[radio.value] || "";
  });
});

// Toggle field dokumen & video portofolio saat memilih role Mitra di registrasi
const registerRoleSelect = document.getElementById("registerRole");
const mitraFields = document.getElementById("mitraRegisterFields");
const btnRegisterSubmit = document.getElementById("btnRegisterSubmit");

function syncRegisterRoleUI() {
  const isMitra = registerRoleSelect.value === "mitra";
  mitraFields.classList.toggle("d-none", !isMitra);

  ["regCategory", "regRate", "regCertificate", "regKtp", "regIjazah", "regPortfolioVideo"].forEach((id) => {
    const el = document.getElementById(id);
    if (el) el.required = isMitra;
  });

  btnRegisterSubmit.textContent = isMitra
    ? "Daftar Mitra & Kirim Berkas Verifikasi"
    : "Daftar Akun Customer";
}

registerRoleSelect.addEventListener("change", syncRegisterRoleUI);
syncRegisterRoleUI();

// Pratinjau video portofolio pada registrasi mitra
document.getElementById("regPortfolioVideo").addEventListener("change", function () {
  const file = this.files[0];
  const box = document.getElementById("regVideoPreviewBox");
  const player = document.getElementById("regVideoPreview");
  if (!file) {
    box.classList.add("d-none");
    return;
  }
  player.src = URL.createObjectURL(file);
  box.classList.remove("d-none");
});

// Submit Login Multi-Role (simulasi sesi lokal sebelum tersambung API/Laravel)
document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const role = document.querySelector('input[name="loginRole"]:checked').value;
  const email = document.getElementById("loginEmail").value.trim();

  localStorage.setItem("bantuin_session", JSON.stringify({ role, email, loggedAt: new Date().toISOString() }));
  showFeedback(`Berhasil masuk sebagai ${role.toUpperCase()}. Mengalihkan ke portal...`, "success");

  setTimeout(() => {
    window.location.href = ROLE_ROUTES[role] || ROLE_ROUTES.customer;
  }, 500);
});

// Submit Registrasi (Customer / Mitra)
document.getElementById("registerForm").addEventListener("submit", function (e) {
  e.preventDefault();
  const role = registerRoleSelect.value;
  const name = document.getElementById("regName").value.trim();
  const email = document.getElementById("regEmail").value.trim();

  if (role === "mitra") {
    showFeedback(
      `Pendaftaran mitra atas nama ${name} (${email}) terkirim dengan status Menunggu Verifikasi Admin. Dokumen & video portofolio akan diperiksa sebelum tampil di pencarian.`,
      "warning"
    );
    setTimeout(() => {
      window.location.href = ROLE_ROUTES.mitra;
    }, 1200);
  } else {
    localStorage.setItem("bantuin_session", JSON.stringify({ role: "customer", email, name }));
    showFeedback(`Akun customer ${name} berhasil didaftarkan. Mengalihkan ke portal pelanggan...`, "success");
    setTimeout(() => {
      window.location.href = ROLE_ROUTES.customer;
    }, 700);
  }
});