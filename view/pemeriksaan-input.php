<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Input Pemeriksaan - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
      :root {
        --primary: var(--accent-glow);
      }

      .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
      }
      .balita-card {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 6px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
      }
      .balita-card:hover {
        transform: translateY(-5px);
        border-color: var(--accent-glow);
        box-shadow: 0 4px 20px rgba(6, 182, 212, 0.2);
      }
      .balita-name { font-weight: 600; font-size: 1rem; margin-bottom: 0.4rem; }
      .balita-info { font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.15rem; }
      
      /* Modal Styles */
      .modal-overlay {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
      }
      .modal-content {
        background: var(--bg-secondary);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 2rem;
        width: 100%;
        max-width: 500px;
      }
      .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
      .close-btn { cursor: pointer; color: var(--text-secondary); font-size: 1.5rem; }
      .close-btn:hover { color: var(--danger); }

      /* QR Scanner UI */
      .search-wrapper {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        margin-bottom: 1rem;
      }
      .btn-scan {
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0 1rem;
        height: 45px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.3s;
      }
      .btn-scan:hover { background: var(--accent); transform: scale(1.05); }
      #reader {
        width: 100%;
        border-radius: 6px;
        overflow: hidden;
        border: none !important;
      }
      #reader__scan_region { background: #000 !important; }
      #reader video {
        transform: scaleX(-1);
        -webkit-transform: scaleX(-1);
      }

      /* Zen Date Picker */
      .zen-datepicker {
        position: relative;
        width: 100%;
        user-select: none;
        z-index: 100;
      }
      .zen-datepicker-trigger {
        background: var(--glass-border);
        border: 1px solid var(--glass-border);
        border-radius: 6px;
        padding: 0.6rem 0.8rem;
        color: var(--text-primary);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
      }
      .zen-datepicker-trigger:hover {
        background: rgba(16, 185, 129, 0.05);
        border-color: rgba(16, 185, 129, 0.3);
      }
      .selected-text.muted {
        color: var(--text-secondary);
      }
      .zen-datepicker.active .zen-datepicker-trigger {
        border-color: var(--primary);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.2);
        background: rgba(16, 185, 129, 0.05);
      }
      .zen-datepicker-trigger .calendar-icon {
        display: flex;
        align-items: center;
        color: var(--text-secondary);
        transition: color 0.3s ease;
      }
      .zen-datepicker-trigger .calendar-icon svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
      }
      .zen-datepicker.active .calendar-icon,
      .zen-datepicker-trigger:hover .calendar-icon {
        color: var(--primary);
      }
      .zen-calendar-popup {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        width: 280px;
        background: #111827;
        border: 1px solid var(--glass-border);
        border-radius: 14px;
        padding: 0.8rem;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.25s ease;
        z-index: 999;
      }
      .zen-datepicker.active .zen-calendar-popup {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
      }
      .calendar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.6rem;
        color: #e2e8f0;
        font-size: 0.9rem;
        font-weight: 600;
      }
      .calendar-btn {
        background: var(--glass-border);
        border: 1px solid var(--glass-border);
        color: var(--text-primary);
        padding: 0.2rem 0.5rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .calendar-btn:hover {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(16, 185, 129, 0.3);
      }
      .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.35rem;
      }
      .calendar-day-name {
        text-align: center;
        font-size: 0.7rem;
        color: var(--text-secondary);
        padding: 0.25rem 0;
      }
      .calendar-day {
        text-align: center;
        padding: 0.4rem 0;
        border-radius: 8px;
        font-size: 0.8rem;
        color: #e2e8f0;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .calendar-day:hover {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
      }
      .calendar-day.other-month {
        opacity: 0.2;
        cursor: default;
      }
      .calendar-day.current {
        border: 1px solid rgba(16, 185, 129, 0.5);
      }
      .calendar-day.selected {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        font-weight: 600;
      }

      .btn-choose {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
        background: #10b981;
        color: #fafafaff;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
      }
      .btn-choose:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.25);
      }
    </style>
  </head>

  <body>
    <div class="dashboard-wrapper">
      <!-- Sidebar -->
      <?php include 'components/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <header class="topbar">
          <div>
            <h2 style="font-weight: 600">Input Pemeriksaan</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">Pilih metode identifikasi balita di bawah ini.</p>
          </div>
        </header>

        <div class="dashboard-layout-main" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
          <!-- Card Kiri: Scan QR -->
          <div class="glass-panel" style="padding: 2rem 1.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: rgba(16, 185, 129, 0.03); border: 1px solid rgba(16, 185, 129, 0.2); transition: all 0.3s ease;">
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #10B981, #059669); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; box-shadow: 0 8px 16px rgba(16, 185, 129, 0.2);">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </div>
            <h3 style="font-size: 1.25rem; color: var(--text-primary); margin-bottom: 0.4rem;">Cepat: Scan QR</h3>
            <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 1rem; line-height: 1.5;">Gunakan kamera untuk mendeteksi ID Balita secara otomatis.</p>
            <button class="btn btn-primary" onclick="openScanner()" style="width: 100%; max-width: 240px; height: 45px; border-radius: 6px; font-weight: 600; font-size: 1rem; box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);">
              Buka Kamera Scan
            </button>
          </div>

          <!-- Card Kanan: Cari Manual -->
          <div class="glass-panel" style="padding: 2rem 1.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; background: rgba(59, 130, 246, 0.03); border: 1px solid rgba(59, 130, 246, 0.2); transition: all 0.3s ease;">
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #3B82F6, #2563EB); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; box-shadow: 0 8px 16px rgba(59, 130, 246, 0.2);">
              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h3 style="font-size: 1.25rem; color: var(--text-primary); margin-bottom: 0.4rem;">Cari Nama Balita</h3>
            <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 1rem; line-height: 1.5;">Cari manual jika QR Code tidak tersedia atau rusak.</p>
            <div style="width: 100%; max-width: 280px;">
              <input type="text" id="searchBalita" class="glass-input" placeholder="Masukkan nama balita..." style="width: 100%; height: 45px; text-align: center; font-size: 1rem; border-radius: 6px; border: 1px solid rgba(59, 130, 246, 0.3);" />
            </div>
          </div>
        </div>

        <!-- Tabel Data Balita -->
        <div class="glass-panel" style="padding: 1.5rem; margin-top: 1.5rem; overflow-x: auto;">
            <h3 style="font-size: 0.9rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.1em;">Tabel Data Balita</h3>
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
              <thead>
                <tr>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border);">ID</th>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border);">Nama Balita</th>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border);">Tgl Lahir</th>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border);">L/P</th>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border);">Nama Ortu</th>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border);">Lingkungan</th>
                  <th style="padding: 0.75rem 1rem; color: var(--text-secondary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid var(--glass-border); text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="balitaTableBody">
                <!-- Rows loaded via JS -->
              </tbody>
            </table>
        </div>
      </main>
    </div>

    <!-- Modal Scanner -->
    <div class="modal-overlay" id="modalScanner">
      <div class="modal-content glass-panel" style="max-width: 600px;">
        <div class="modal-header">
          <h3 style="font-size: 1.5rem;">Kamera Pemindai QR</h3>
          <span class="close-btn" onclick="closeScanner()" style="font-size: 2rem;">&times;</span>
        </div>
        <div id="reader" style="width: 100%; border-radius: 16px;"></div>
        <p style="text-align: center; font-size: 1rem; color: var(--text-secondary); margin-top: 1.5rem;">
          Dekatkan QR Code balita ke area kamera
        </p>
      </div>
    </div>

    <!-- Modal Input Pemeriksaan -->
    <div class="modal-overlay" id="modalInput">
      <div class="modal-content glass-panel">
        <div class="modal-header">
          <h3 id="modalTitle">Input Pemeriksaan</h3>
          <span class="close-btn" onclick="closeModal()">&times;</span>
        </div>
        <form id="formPemeriksaan">
          <input type="hidden" id="idBalita" />
          
          <div class="form-group">
            <label>Tanggal Pengukuran</label>
            <div class="zen-datepicker" id="datepickerTglPeriksa">
              <div class="zen-datepicker-trigger">
                <span class="selected-text muted">Pilih Tanggal</span>
                <span class="calendar-icon">
                  <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                  </svg>
                </span>
              </div>
              <div class="zen-calendar-popup">
                <div class="calendar-header">
                  <button type="button" class="calendar-btn prev-btn">&lt;</button>
                  <span class="month-year-display">April 2026</span>
                  <button type="button" class="calendar-btn next-btn">&gt;</button>
                </div>
                <div class="calendar-grid">
                  <div class="calendar-day-name">Min</div>
                  <div class="calendar-day-name">Sen</div>
                  <div class="calendar-day-name">Sel</div>
                  <div class="calendar-day-name">Rab</div>
                  <div class="calendar-day-name">Kam</div>
                  <div class="calendar-day-name">Jum</div>
                  <div class="calendar-day-name">Sab</div>
                </div>
              </div>
            </div>
            <input type="hidden" id="tglPeriksa" required />
          </div>
          
          <div class="form-grid">
            <div class="form-group">
              <label>Berat Badan (kg)</label>
              <input type="number" step="0.01" id="beratBadan" class="glass-input" required />
            </div>
            <div class="form-group">
              <label>Tinggi Badan (cm)</label>
              <input type="number" step="0.1" id="tinggiBadan" class="glass-input" required />
            </div>
            <div class="form-group">
              <label>Lingkar Lengan (cm)</label>
              <input type="number" step="0.1" id="lingkarLengan" class="glass-input" required />
            </div>
            <div class="form-group">
              <label>Lingkar Perut (cm)</label>
              <input type="number" step="0.1" id="lingkarPerut" class="glass-input" required />
            </div>
          </div>
          
          <div class="form-group">
            <label>Tekanan Darah (Sistole/Diastole)</label>
            <input type="text" id="tekananDarah" class="glass-input" placeholder="Cth: 110/70" />
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Simpan Pemeriksaan</button>
        </form>
      </div>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      let allBalita = [];
      let html5QrCode = null;

      const zenDatePickers = {};

      document.addEventListener("DOMContentLoaded", () => {
        initZenDatePicker('datepickerTglPeriksa', 'tglPeriksa');
        setTanggalPemeriksaanHariIni();
        loadBalitaCards();
      });

      // --- Scanner Logic ---
      function openScanner() {
        document.getElementById('modalScanner').style.display = 'flex';
        
        // Cek jika bukan localhost/https
        if (window.location.protocol !== 'https:' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
          console.warn("Kamera mungkin tidak dapat diakses pada koneksi non-HTTPS/non-localhost.");
        }

        if (!html5QrCode) {
          html5QrCode = new Html5Qrcode("reader");
        }
        
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
          .catch(err => {
            console.error("Gagal start scanner:", err);
            alert("Kamera tidak dapat diakses. Pastikan Anda menggunakan HTTPS atau localhost dan telah memberikan izin kamera.");
            closeScanner();
          });
      }

      function closeScanner() {
        const modal = document.getElementById('modalScanner');
        if (html5QrCode) {
          const state = html5QrCode.getState();
          if (state === 2) { // SCANNING
            html5QrCode.stop().then(() => {
              modal.style.display = 'none';
            }).catch(err => {
              console.warn("Scanner stop failed:", err);
              modal.style.display = 'none';
            });
          } else {
            modal.style.display = 'none';
          }
        } else {
          modal.style.display = 'none';
        }
      }

      function onScanSuccess(decodedText, decodedResult) {
        // Asumsi QR berisi ID Balita (misal: "12")
        const balitaId = decodedText.trim();
        const balita = allBalita.find(b => b.id_balita == balitaId);
        
        if (balita) {
          closeScanner();
          // Auto open modal input data
          openModal(balita.id_balita, balita.nama_balita);
        } else {
          alert("Data balita dengan ID " + balitaId + " tidak ditemukan di database.");
        }
      }

      async function loadBalitaCards() {
        try {
          const response = await fetch("../api/balita.php");
          if (response.ok) {
            allBalita = await response.json();
            renderCards(allBalita);
          }
        } catch (err) {
          console.error(err);
        }
      }

      function renderCards(data) {
        const tbody = document.getElementById("balitaTableBody");
        tbody.innerHTML = "";
        
        // Update Total Count
        const countEl = document.getElementById('totalBalitaCount');
        if (countEl) countEl.textContent = data.length;

        if (data.length === 0) {
          tbody.innerHTML = `<tr><td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-secondary);">Data tidak ditemukan</td></tr>`;
          return;
        }

        data.forEach(b => {
          const tr = document.createElement('tr');
          tr.style.borderBottom = "1px solid rgba(255,255,255,0.05)";
          
          const d = new Date(b.tgl_lahir);
          const tglLahir = `${String(d.getDate()).padStart(2, '0')}/${String(d.getMonth() + 1).padStart(2, '0')}/${d.getFullYear()}`;

          tr.innerHTML = `
            <td style="padding: 1rem; color: var(--text-secondary);">${b.id_balita}</td>
            <td style="padding: 1rem; font-weight: 500; color: var(--text-primary);">${b.nama_balita}</td>
            <td style="padding: 1rem; color: var(--text-secondary);">${tglLahir}</td>
            <td style="padding: 1rem; color: var(--text-secondary);">${b.jenis_kelamin === 'Laki-laki' ? 'L' : 'P'}</td>
            <td style="padding: 1rem; color: var(--text-secondary);">${b.nama_ortu}</td>
            <td style="padding: 1rem; color: var(--text-secondary); font-size: 0.85rem;">${b.lingkungan || '-'}</td>
            <td style="padding: 1rem; text-align: center;">
              <button class="btn-choose" onclick="openModal('${b.id_balita}', '${b.nama_balita}')">
                Pilih
              </button>
            </td>
          `;
          
          tr.onmouseover = () => tr.style.background = "rgba(255,255,255,0.02)";
          tr.onmouseout = () => tr.style.background = "transparent";
          
          tbody.appendChild(tr);
        });
      }

      document.getElementById('searchBalita').addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        const filtered = allBalita.filter(b => b.nama_balita.toLowerCase().includes(query));
        renderCards(filtered);
      });

      // Reset pencarian dengan tombol ESC
      document.getElementById('searchBalita').addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          e.target.value = '';
          renderCards(allBalita);
        }
      });

      function openModal(id, nama) {
        document.getElementById('idBalita').value = id;
        document.getElementById('modalTitle').textContent = `Input Data: ${nama}`;
        document.getElementById('modalInput').style.display = 'flex';
      }

      function closeModal() {
        document.getElementById('modalInput').style.display = 'none';
        document.getElementById('formPemeriksaan').reset();
        setTanggalPemeriksaanHariIni();
      }

      function setTanggalPemeriksaanHariIni() {
        const today = new Date();
        const formatted = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
        const hidden = document.getElementById('tglPeriksa');
        if (hidden) {
          hidden.value = formatted;
          if (zenDatePickers.tglPeriksa?.updateUI) {
            zenDatePickers.tglPeriksa.updateUI(formatted);
          }
        }
      }

      document.getElementById('formPemeriksaan').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const payload = {
          id_balita: document.getElementById('idBalita').value,
          tgl_periksa: document.getElementById('tglPeriksa').value,
          berat_badan: document.getElementById('beratBadan').value,
          tinggi_badan: document.getElementById('tinggiBadan').value,
          lingkar_lengan: document.getElementById('lingkarLengan').value,
          lingkar_perut: document.getElementById('lingkarPerut').value,
          tekanan_darah: document.getElementById('tekananDarah').value,
          status_gizi: "Belum Dievaluasi" // Can be calculated automatically later
        };

        try {
          const response = await fetch("../api/pemeriksaan.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
          });
          const result = await response.json();
          if (result.success) {
            alert("Pemeriksaan berhasil disimpan!");
            closeModal();
          } else {
            alert("Gagal menyimpan data.");
          }
        } catch (err) {
          console.error(err);
          alert("Terjadi kesalahan sistem.");
        }
      });

      function getAgeInMonths(birthDateStr) {
        const birthDate = new Date(birthDateStr);
        const today = new Date();
        const diffTime = today - birthDate;
        const diffDays = diffTime / (1000 * 60 * 60 * 24);
        const months = diffDays / 30.4375;
        return months <= 0 ? 0 : Math.round(months);
      }

      function initZenDatePicker(containerId, inputId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        const trigger = container.querySelector('.zen-datepicker-trigger');
        const display = container.querySelector('.month-year-display');
        const grid = container.querySelector('.calendar-grid');
        const selectedText = trigger.querySelector('.selected-text');
        const hiddenInput = document.getElementById(inputId);

        let currentDate = new Date();
        let selectedDate = null;
        const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        const updateUI = (val) => {
          if (!val) {
            selectedText.textContent = "Pilih Tanggal";
            selectedText.classList.add('muted');
            selectedDate = null;
            render();
            return;
          }
          selectedDate = new Date(val);
          currentDate = new Date(val);
          selectedText.textContent = `${selectedDate.getDate()} ${months[selectedDate.getMonth()]} ${selectedDate.getFullYear()}`;
          selectedText.classList.remove('muted');
          render();
        };

        function render() {
          grid.querySelectorAll('.calendar-day').forEach(d => d.remove());
          const year = currentDate.getFullYear();
          const month = currentDate.getMonth();
          display.textContent = `${months[month]} ${year}`;

          const firstDay = new Date(year, month, 1).getDay();
          const daysInMonth = new Date(year, month + 1, 0).getDate();
          const today = new Date();

          for (let i = 0; i < firstDay; i++) {
            const empty = document.createElement('div');
            empty.className = 'calendar-day other-month';
            grid.appendChild(empty);
          }

          for (let d = 1; d <= daysInMonth; d++) {
            const dayEl = document.createElement('div');
            dayEl.className = 'calendar-day';
            dayEl.textContent = d;

            if (selectedDate && d === selectedDate.getDate() && month === selectedDate.getMonth() && year === selectedDate.getFullYear()) {
              dayEl.classList.add('selected');
            }
            if (d === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
              dayEl.classList.add('current');
            }

            dayEl.addEventListener('click', (e) => {
              e.stopPropagation();
              selectedDate = new Date(year, month, d);
              const formatted = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
              hiddenInput.value = formatted;
              selectedText.textContent = `${d} ${months[month]} ${year}`;
              selectedText.classList.remove('muted');
              container.classList.remove('active');
              hiddenInput.dispatchEvent(new Event('change'));
              render();
            });

            grid.appendChild(dayEl);
          }
        }

        trigger.addEventListener('click', (e) => {
          e.stopPropagation();
          container.classList.toggle('active');
        });

        container.querySelector('.prev-btn').addEventListener('click', (e) => {
          e.stopPropagation();
          currentDate.setMonth(currentDate.getMonth() - 1);
          render();
        });

        container.querySelector('.next-btn').addEventListener('click', (e) => {
          e.stopPropagation();
          currentDate.setMonth(currentDate.getMonth() + 1);
          render();
        });

        document.addEventListener('click', () => container.classList.remove('active'));
        render();
        zenDatePickers[inputId] = { updateUI };
      }
    </script>
  </body>
</html>
