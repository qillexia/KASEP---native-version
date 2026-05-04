// --- Global Sidebar Sync handled by components/sidebar.php ---
document.addEventListener("DOMContentLoaded", () => {
  // --- Global User Info Sync ---
  const userStr = localStorage.getItem("kasep_user");
  if (userStr) {
    const user = JSON.parse(userStr);
    
    // Update Sidebar/Header Display
    const displayUser = document.getElementById("displayUsername");
    if (displayUser) displayUser.textContent = user.nama || user.username;

    const displayRole = document.getElementById("displayRole");
    if (displayRole) {
        const roleNames = {
            'admin': 'Administrator',
            'kades': 'Kepala Desa',
            'kader': 'Kader Posyandu',
            'ortua': 'Orang Tua'
        };
        displayRole.textContent = roleNames[user.role] || user.role;
    }

    // Update Dashboard Welcome Message (if on dashboard)
    const displaySapaan = document.getElementById("displaySapaan");
    if (displaySapaan) displaySapaan.textContent = `Halo, ${user.nama || user.username}!`;
  }
});

// --- Premium Login Logic ---
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;
    
    // UI Elements
    const alertBox = document.getElementById("alertBox");
    const btnText = document.getElementById("btnText");
    const btnLoader = document.getElementById("btnLoader");
    const btnLogin = document.getElementById("btnLogin");

    // Helper to show alert
    const showAlert = (msg, type) => {
      alertBox.textContent = msg;
      alertBox.className = `fresh-alert alert-${type}`;
      alertBox.style.display = "block";
    };

    // Reset UI
    alertBox.style.display = "none";
    btnText.style.display = "none";
    btnLoader.style.display = "block";
    btnLogin.disabled = true;

    try {
      const response = await fetch("../api/login.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ username, password }),
      });
      const data = await response.json();

      if (data.success) {
        showAlert(data.message || "Log masuk berjaya! Mengalihkan...", "success");
        localStorage.setItem("kasep_user", JSON.stringify(data.user));
        
        setTimeout(() => {
          window.location.href = "dashboard.php";
        }, 1200);
      } else {
        showAlert(data.message || "Log masuk gagal", "error");
        btnText.style.display = "block";
        btnLoader.style.display = "none";
        btnLogin.disabled = false;
      }
    } catch (err) {
      showAlert("Gagal menyambung ke pelayan.", "error");
      btnText.style.display = "block";
      btnLoader.style.display = "none";
      btnLogin.disabled = false;
    }
  });
}

// --- Zen Intelligence: Age Calculation ---
/**
 * Calculates age in months from a given date string.
 * Used for Balita growth tracking.
 */
function calculateAgeMonths(birthDateStr) {
  if (!birthDateStr) return 0;
  const birthDate = new Date(birthDateStr);
  const today = new Date();
  
  let months = (today.getFullYear() - birthDate.getFullYear()) * 12;
  months += today.getMonth() - birthDate.getMonth();
  
  // Adjust if day of month hasn't been reached yet
  if (today.getDate() < birthDate.getDate()) {
    months--;
  }
  
  return Math.max(0, months);
}

// Auto-bind to birth date inputs globally (convention: id="tgl_lahir")
document.addEventListener("change", (e) => {
  if (e.target.id === "tgl_lahir" || e.target.classList.contains("birth-date-input")) {
    const ageResultElement = document.getElementById("usia_bulan_display") || document.getElementById("usia_bulan");
    if (ageResultElement) {
      const months = calculateAgeMonths(e.target.value);
      ageResultElement.value = months + " Bulan";
      
      // Visual feedback
      ageResultElement.style.color = "var(--accent-glow)";
      ageResultElement.style.fontWeight = "700";
    }
  }
});

// --- Logout Logic ---
const btnLogout = document.getElementById("btnLogout");
if (btnLogout) {
  btnLogout.addEventListener("click", (e) => {
    e.preventDefault();
    localStorage.removeItem("kasep_user");
    window.location.href = "login.php";
  });
}

// --- Dashboard Logic ---

// Variable global untuk simpan data balita
let balitaData = [];

// Load data balita untuk dropdown
async function loadBalita() {
  try {
    const response = await fetch("../api/balita.php");
    if (response.ok) {
      balitaData = await response.json();
      const select = document.getElementById("balitaSelect");
      if (select) {
        balitaData.forEach((b) => {
          const option = document.createElement("option");
          option.value = b.id_balita;
          option.textContent = b.nama_balita;
          select.appendChild(option);
        });
      }
    }
  } catch (err) {
    console.error("Gagal meload data balita", err);
  }
}

// Hitung umur dalam bulan berdasarkan tanggal lahir
function hitungUmurBulan(tglLahir) {
  const lahir = new Date(tglLahir);
  const sekarang = new Date();
  const bulanUmur =
    (sekarang.getFullYear() - lahir.getFullYear()) * 12 +
    (sekarang.getMonth() - lahir.getMonth());
  return bulanUmur;
}

// Handler saat balita dipilih
const balitaSelect = document.getElementById("balitaSelect");
if (balitaSelect) {
  balitaSelect.addEventListener("change", (e) => {
    const id = e.target.value;
    const balita = balitaData.find((b) => b.id_balita == id);

    if (balita) {
      const umurBulan = hitungUmurBulan(balita.tgl_lahir);
      document.getElementById("usiaBalitaContainer").style.display = "block";
      document.getElementById("usiaBalitaDisplay").value = `${umurBulan} Bulan`;
      hitungStatusGizi(); // trigger perhitungan gizi
    } else {
      document.getElementById("usiaBalitaContainer").style.display = "none";
      document.getElementById("statusGiziIndicator").className =
        "status-indicator";
      document.getElementById("statusGiziIndicator").textContent =
        "Isi data untuk melihat status gizi";
    }
  });
}

// Logic Perhitungan Gizi Sederhana (Contoh: Berdasarkan BB dan Umur)
// Catatan: Ini adalah perhitungan gizi yang disederhanakan untuk contoh aplikasi
function hitungStatusGizi() {
  const id = document.getElementById("balitaSelect")?.value;
  const bb = parseFloat(document.getElementById("beratBadan")?.value);

  if (!id || isNaN(bb)) return;

  const balita = balitaData.find((b) => b.id_balita == id);
  if (!balita) return;

  const umurBulan = hitungUmurBulan(balita.tgl_lahir);
  let status = "Normal";
  let statusClass = "normal";

  // Logika Sederhana:
  // Umur < 12 Bulan: Normal jika BB > 7kg, Kurang jika BB <= 7kg, Buruk jika < 5kg
  // Umur >= 12 Bulan: Normal jika BB > 9kg, Kurang jika BB <= 9kg, Buruk jika < 7kg

  if (umurBulan < 12) {
    if (bb < 5) {
      status = "Gizi Buruk";
      statusClass = "buruk";
    } else if (bb <= 7) {
      status = "Gizi Kurang";
      statusClass = "kurang";
    }
  } else {
    if (bb < 7) {
      status = "Gizi Buruk";
      statusClass = "buruk";
    } else if (bb <= 9) {
      status = "Gizi Kurang";
      statusClass = "kurang";
    }
  }

  const indicator = document.getElementById("statusGiziIndicator");
  indicator.textContent = status;
  indicator.className = `status-indicator ${statusClass}`;

  document.getElementById("statusGiziResult").value = status;
}

// Trigger perhitungan saat BB berubah
const inputBB = document.getElementById("beratBadan");
if (inputBB) {
  inputBB.addEventListener("input", hitungStatusGizi);
}

// Load data tabel pemeriksaan
async function loadPemeriksaan() {
  try {
    const response = await fetch("../api/pemeriksaan.php");
    if (response.ok) {
      const data = await response.json();
      const tbody = document.getElementById("tablePemeriksaan");
      if (tbody) {
        tbody.innerHTML = "";
        data.forEach((p) => {
          const tr = document.createElement("tr");

          // Format tanggal
          const dateObj = new Date(p.tgl_periksa);
          const formattedDate = `${dateObj.getDate().toString().padStart(2, "0")}/${(dateObj.getMonth() + 1).toString().padStart(2, "0")}/${dateObj.getFullYear()}`;

          // Format status badge
          let badgeClass = "normal";
          if (p.status_gizi.toLowerCase().includes("kurang"))
            badgeClass = "kurang";
          if (p.status_gizi.toLowerCase().includes("buruk"))
            badgeClass = "buruk";

          tr.innerHTML = `
                        <td style="font-weight: 500;">${p.nama_balita}</td>
                        <td style="color: var(--text-secondary);">${formattedDate}</td>
                        <td>${parseFloat(p.berat_badan).toFixed(1)}</td>
                        <td>${parseFloat(p.tinggi_badan).toFixed(1)}</td>
                        <td><span class="badge ${badgeClass}">${p.status_gizi}</span></td>
                    `;
          tbody.appendChild(tr);
        });
      }
    }
  } catch (err) {
    console.error("Gagal meload data pemeriksaan", err);
  }
}

// Submit Form Pemeriksaan
const formPemeriksaan = document.getElementById("formPemeriksaan");
if (formPemeriksaan) {
  formPemeriksaan.addEventListener("submit", async (e) => {
    e.preventDefault();

    const payload = {
      id_balita: document.getElementById("balitaSelect").value,
      berat_badan: document.getElementById("beratBadan").value,
      tinggi_badan: document.getElementById("tinggiBadan").value,
      status_gizi:
        document.getElementById("statusGiziResult").value || "Normal",
      tgl_periksa: document.getElementById("tglPeriksa").value,
    };

    try {
      const response = await fetch("../api/pemeriksaan.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      });

      const data = await response.json();
      if (data.success) {
        alert("Data berhasil disimpan!");
        formPemeriksaan.reset();
        document.getElementById("tglPeriksa").valueAsDate = new Date();
        document.getElementById("usiaBalitaContainer").style.display = "none";
        document.getElementById("statusGiziIndicator").className =
          "status-indicator";
        document.getElementById("statusGiziIndicator").textContent =
          "Isi data untuk melihat status gizi";
        loadPemeriksaan(); // reload tabel
      } else {
        alert("Gagal menyimpan data");
      }
    } catch (err) {
      console.error("Error saving data", err);
      alert("Terjadi kesalahan sistem saat menyimpan");
    }
  });
}

// --- AI Chat Logic ---
const chatForm = document.getElementById("chatForm");
if (chatForm) {
  const chatMessages = document.getElementById("chatMessages");
  const chatInput = document.getElementById("chatInput");
  const typingIndicator = document.getElementById("typingIndicator");

  const scrollToBottom = () => {
    chatMessages.scrollTop = chatMessages.scrollHeight;
  };

  function appendMessage(text, isUser) {
    const bubble = document.createElement("div");
    bubble.className = `chat-bubble ${isUser ? "chat-user" : "chat-ai"}`;

    // Simple Markdown formatter for bold & newlines
    let formattedText = text.replace(/\n/g, "<br>");
    formattedText = formattedText.replace(
      /\*\*(.*?)\*\*/g,
      "<strong>$1</strong>",
    );
    bubble.innerHTML = formattedText;

    chatMessages.appendChild(bubble);
    scrollToBottom();
  }

  // Get user ID from local storage
  let currentUserId = 0;
  try {
      const userStr = localStorage.getItem("kasep_user");
      if(userStr) {
          const userObj = JSON.parse(userStr);
          // Jika tidak ada ID, pakai 0. (Di API login saat ini belum ada id_user, jadi asumsikan username sebagai fallback atau ID default)
          // Sebaiknya di API login diupdate juga untuk me-return id_user. 
          currentUserId = userObj.id_user || 1; // Default 1 for safety if id_user not present in current cached object
      }
  } catch(e) {}

  // Load chat history from DB
  async function loadChatHistory() {
      try {
          const res = await fetch(`../api/ai-chat.php?id_user=${currentUserId}`);
          if(res.ok) {
              const data = await res.json();
              if(data.success && data.history.length > 0) {
                  chatMessages.innerHTML = ''; // Clear default welcome msg
                  data.history.forEach(chat => {
                      appendMessage(chat.message, chat.role === 'user');
                  });
              }
          }
      } catch(err) {
          console.error("Gagal load history:", err);
      }
  }
  loadChatHistory();

  chatForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const msg = chatInput.value.trim();
    if (!msg) return;

    // User Message
    appendMessage(msg, true);
    chatInput.value = "";

    // Show Typing Indicator
    typingIndicator.style.display = "block";
    scrollToBottom();

    try {
      const response = await fetch("../api/ai-chat.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: msg, id_user: currentUserId }),
      });
      const data = await response.json();

      typingIndicator.style.display = "none";
      if (data.success) {
        appendMessage(data.reply, false);
      } else {
        appendMessage(data.error || "Terjadi kesalahan sistem.", false);
      }
    } catch (err) {
      typingIndicator.style.display = "none";
      appendMessage(
        "Gagal terhubung ke AI server. Periksa koneksi Anda.",
        false,
      );
    }
  });
}

// --- Global UX: Close Modals (Esc Key & Click Outside) ---
window.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    // 1. Close all Modal Overlays
    const modals = document.querySelectorAll('.modal-overlay, [id*="modal"]');
    modals.forEach(modal => {
      if (modal.style.display === "flex" || modal.style.display === "block") {
        modal.style.display = "none";
      }
    });

    // 2. Close Custom Zen Date Pickers
    const zenPickers = document.querySelectorAll('.zen-datepicker.active');
    zenPickers.forEach(picker => picker.classList.remove('active'));

    // 3. Close Zen Dropdowns
    const zenDropdowns = document.querySelectorAll('.zen-dropdown.open');
    zenDropdowns.forEach(dropdown => dropdown.classList.remove('open'));
  }
});

// Click Outside to Close Modal
window.addEventListener("click", (e) => {
  // Check if click is directly on the modal overlay background (not its content)
  if (e.target.classList && e.target.classList.contains("modal-overlay")) {
    e.target.style.display = "none";
  }
});
