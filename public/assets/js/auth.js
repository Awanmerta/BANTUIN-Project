const ROLE_ROUTES = window.BantuinRoutes || {
  login: "/login",
  register: "/register",
  logout: "/logout",
  customer: "/customer",
  mitra: "/mitra",
  admin: "/admin"
};

const DEMO_CREDENTIALS = {
  customer: "pengguna01@bantuin.test",
  mitra: "mitra01@bantuin.test",
  admin: "admin@bantuin.test"
};

function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute("content") : "";
}

function extractErrorMessage(payload, fallback) {
  if (payload && payload.errors) {
    const firstKey = Object.keys(payload.errors)[0];
    if (firstKey && Array.isArray(payload.errors[firstKey]) && payload.errors[firstKey].length > 0) {
      return payload.errors[firstKey][0];
    }
  }
  if (payload && payload.message) {
    return payload.message;
  }
  return fallback;
}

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

function revokeVideoPreview() {
  if (currentVideoPreviewUrl) {
    URL.revokeObjectURL(currentVideoPreviewUrl);
    currentVideoPreviewUrl = null;
  }
}

function syncRegisterRoleUI() {
  const isMitra = registerRoleSelect.value === "mitra";
  mitraFields.classList.toggle("d-none", !isMitra);

  if (!isMitra) {
    const player = document.getElementById("regVideoPreview");
    const box = document.getElementById("regVideoPreviewBox");
    if (player) {
      player.pause();
      player.removeAttribute("src");
      player.load();
    }
    if (box) box.classList.add("d-none");
    revokeVideoPreview();
  }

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
let currentVideoPreviewUrl = null;
document.getElementById("regPortfolioVideo").addEventListener("change", function () {
  const file = this.files[0];
  const box = document.getElementById("regVideoPreviewBox");
  const player = document.getElementById("regVideoPreview");
  if (currentVideoPreviewUrl) {
    URL.revokeObjectURL(currentVideoPreviewUrl);
    currentVideoPreviewUrl = null;
  }
  if (!file) {
    player.pause();
    player.removeAttribute("src");
    player.load();
    box.classList.add("d-none");
    return;
  }
  currentVideoPreviewUrl = URL.createObjectURL(file);
  player.src = currentVideoPreviewUrl;
  box.classList.remove("d-none");
});

window.addEventListener("beforeunload", revokeVideoPreview);

// Submit Login Multi-Role ke autentikasi Laravel
document.getElementById("loginForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const submitBtn = this.querySelector('button[type="submit"]');
  const role = document.querySelector('input[name="loginRole"]:checked').value;
  const email = document.getElementById("loginEmail").value.trim();
  const password = document.getElementById("loginPassword").value;

  submitBtn.disabled = true;

  try {
    const response = await fetch(ROLE_ROUTES.login || "/login", {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      },
      body: JSON.stringify({ role, email, password })
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
      showFeedback(extractErrorMessage(data, "Gagal masuk. Periksa kembali data Anda."), "danger");
      return;
    }

    showFeedback(data.message || `Berhasil masuk sebagai ${role.toUpperCase()}. Mengalihkan ke portal...`, "success");
    window.location.href = data.redirect || ROLE_ROUTES[role] || ROLE_ROUTES.customer;
  } catch (err) {
    showFeedback("Terjadi kesalahan koneksi ke server.", "danger");
  } finally {
    submitBtn.disabled = false;
  }
});

// Submit Registrasi (Customer / Mitra) ke Laravel
document.getElementById("registerForm").addEventListener("submit", async function (e) {
  e.preventDefault();
  const role = registerRoleSelect.value;
  const formData = new FormData();

  formData.append("role", role);
  formData.append("nama", document.getElementById("regName").value.trim());
  formData.append("email", document.getElementById("regEmail").value.trim());
  formData.append("no_hp", document.getElementById("regPhone").value.trim());
  formData.append("password", document.getElementById("regPassword").value);
  formData.append("lokasi", document.getElementById("regDistrict").value.trim());

  if (role === "mitra") {
    formData.append("kategori", document.getElementById("regCategory").value);
    formData.append("tarif", document.getElementById("regRate").value);

    const certFile = document.getElementById("regCertificate").files[0];
    const ktpFile = document.getElementById("regKtp").files[0];
    const ijazahFile = document.getElementById("regIjazah").files[0];
    const supportFile = document.getElementById("regSupporting").files[0];
    const videoFile = document.getElementById("regPortfolioVideo").files[0];

    if (certFile) formData.append("sertifikat", certFile);
    if (ktpFile) formData.append("ktp", ktpFile);
    if (ijazahFile) formData.append("ijazah", ijazahFile);
    if (supportFile) formData.append("dokumen_pendukung", supportFile);
    if (videoFile) formData.append("video_portofolio", videoFile);
  }

  btnRegisterSubmit.disabled = true;

  try {
    const response = await fetch(ROLE_ROUTES.register || "/register", {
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
      showFeedback(extractErrorMessage(data, "Pendaftaran gagal. Periksa kembali isian Anda."), "danger");
      return;
    }

    showFeedback(
      data.message || "Pendaftaran berhasil. Mengalihkan ke portal...",
      role === "mitra" ? "warning" : "success"
    );

    setTimeout(() => {
      window.location.href = data.redirect || (role === "mitra" ? ROLE_ROUTES.mitra : ROLE_ROUTES.customer);
    }, role === "mitra" ? 1000 : 500);
  } catch (err) {
    showFeedback("Terjadi kesalahan koneksi ke server.", "danger");
  } finally {
    btnRegisterSubmit.disabled = false;
  }
});
