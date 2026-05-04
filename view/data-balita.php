<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Balita - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
      /* Standardized Input Styling (Shared by all) */
      .glass-input, .zen-dropdown-trigger, .zen-datepicker-trigger {
          background: rgba(255, 255, 255, 0.8) !important;
          border: 1px solid var(--glass-border) !important;
          border-radius: 6px !important;
          padding: 0.6rem 0.8rem !important;
          color: var(--text-primary) !important;
          font-size: 0.9rem !important;
          transition: all 0.3s ease !important;
          width: 100% !important;
          outline: none !important;
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
      }

      /* Hover & Focus Effects */
      .glass-input:hover, .zen-dropdown-trigger:hover, .zen-datepicker-trigger:hover {
          background: rgba(255, 255, 255, 0.8) !important;
          border-color: rgba(16, 185, 129, 0.3) !important;
      }
      .glass-input:focus, .zen-dropdown.active .zen-dropdown-trigger, .zen-datepicker.active .zen-datepicker-trigger {
          border-color: var(--primary) !important;
          box-shadow: 0 0 15px rgba(16, 185, 129, 0.2) !important;
          background: rgba(16, 185, 129, 0.05) !important;
      }

      /* Placeholder & Muted Text */
      ::placeholder, .selected-text.muted {
          color: var(--text-secondary) !important;
          opacity: 1;
      }

      /* Zen Mode Date Picker Custom */
      .zen-datepicker {
          position: relative;
          width: 100%;
          user-select: none;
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
      .zen-datepicker.active .calendar-icon, .zen-datepicker-trigger:hover .calendar-icon {
          color: var(--primary);
      }
      .zen-calendar-popup {
          position: absolute;
          top: calc(100% + 8px);
          left: 0;
          width: 280px;
          background: var(--glass-bg);
          backdrop-filter: blur(16px);
          border: 1px solid var(--glass-border);
          border-radius: 15px;
          padding: 1rem;
          opacity: 0;
          visibility: hidden;
          transform: translateY(-10px);
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
          box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
          z-index: 1000;
      }
      .zen-datepicker.active .zen-calendar-popup {
          opacity: 1;
          visibility: visible;
          transform: translateY(0);
      }
      .calendar-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-bottom: 1rem;
          color: var(--text-primary);
          font-weight: 600;
          font-size: 0.9rem;
      }
      .calendar-grid {
          display: grid;
          grid-template-columns: repeat(7, 1fr);
          gap: 2px;
          text-align: center;
      }
      .calendar-day-name {
          font-size: 0.7rem;
          color: var(--text-secondary);
          font-weight: 700;
          padding-bottom: 0.5rem;
      }
      .calendar-day {
          font-size: 0.85rem;
          padding: 0.5rem 0;
          color: var(--text-secondary);
          cursor: pointer;
          border-radius: 8px;
          transition: all 0.2s ease;
      }
      .calendar-day:hover {
          background: rgba(16, 185, 129, 0.1);
          color: var(--primary);
      }
      .calendar-day.current {
          color: var(--primary);
          font-weight: 700;
          background: rgba(16, 185, 129, 0.05);
      }
      .calendar-day.selected {
          background: var(--primary);
          color: white;
          font-weight: 700;
          box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
      }
      .calendar-day.other-month {
          opacity: 0.2;
          cursor: default;
      }
      .calendar-btn {
          background: transparent;
          border: none;
          color: var(--primary);
          cursor: pointer;
          padding: 5px;
          border-radius: 5px;
          transition: background 0.2s;
      }
      .calendar-btn:hover {
          background: rgba(16, 185, 129, 0.1);
      }

      /* Zen Mode Custom Dropdown */
      .zen-dropdown {
          position: relative;
          width: 100%;
          user-select: none;
          z-index: 100;
      }
      .zen-dropdown-trigger .arrow {
          font-size: 0.7rem;
          transition: all 0.3s ease;
          color: var(--text-secondary);
      }
      .zen-dropdown.active .arrow, .zen-dropdown-trigger:hover .arrow {
          color: var(--primary);
      }
      .zen-dropdown.active .arrow {
          transform: rotate(180deg);
      }
      .zen-dropdown-menu {
          position: absolute;
          top: calc(100% + 8px);
          left: 0;
          width: 100%;
          background: var(--glass-bg);
          backdrop-filter: blur(16px);
          border: 1px solid var(--glass-border);
          border-radius: 6px;
          padding: 0.5rem;
          opacity: 0;
          visibility: hidden;
          transform: translateY(-10px);
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
          max-height: 200px;
          overflow-y: auto;
          z-index: 999;
      }
      .zen-dropdown-menu::-webkit-scrollbar {
          width: 4px;
      }
      .zen-dropdown-menu::-webkit-scrollbar-thumb {
          background: rgba(16, 185, 129, 0.3);
          border-radius: 10px;
      }
      .zen-dropdown.active .zen-dropdown-menu {
          opacity: 1;
          visibility: visible;
          transform: translateY(0);
      }
      .zen-option {
          padding: 0.8rem 1rem;
          border-radius: 10px;
          color: var(--text-secondary);
          cursor: pointer;
          transition: all 0.2s ease;
          font-size: 0.9rem;
          margin-bottom: 2px;
      }
      .zen-option:hover {
          background: rgba(16, 185, 129, 0.1);
          color: #10b981;
      }
      .zen-option.selected {
          background: rgba(16, 185, 129, 0.2);
          color: #10b981;
          font-weight: 600;
      }

      .card-title {
          position: relative;
          font-size: 1rem;
          font-weight: 700;
          margin-bottom: 1rem;
          display: flex;
          align-items: center;
          padding-left: 0.85rem;
          text-transform: uppercase;
          letter-spacing: 0.05em;
          color: var(--text-primary);
      }
      .card-title::before {
          content: "";
          position: absolute;
          left: 0;
          width: 3px;
          height: 16px;
          background: var(--primary);
          border-radius: 2px;
          box-shadow: 0 0 8px var(--primary);
      }
      .glass-panel {
          padding-left: 1.5rem !important;
      }
      .card-title {
          margin-left: -0.85rem; /* Symmetrical left alignment with labels */
      }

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
        max-width: 400px;
        text-align: center;
      }
      .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
      .close-btn { cursor: pointer; color: var(--text-secondary); font-size: 1.5rem; }
      .close-btn:hover { color: var(--danger); }
      #qrcode img { margin: 0 auto; border: 10px solid white; border-radius: 8px; }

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
            <h2 style="font-weight: 600">Data Balita Terdaftar</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">
              Daftar seluruh balita di Posyandu
            </p>
          </div>
        </header>

        <div class="dashboard-layout-main" style="grid-template-columns: 1fr;">
          <!-- Form Tambah / Edit Data -->
          <div class="glass-panel" style="padding: 1.5rem;">
            <h3 class="card-title" id="formTitle">Tambah Data Balita</h3>
            <form id="formBalita">
              <input type="hidden" id="balitaId" />
              <input type="hidden" id="formAction" value="create" />
              
              <div class="form-grid">
                <div class="form-group">
                  <label for="namaBalita">Nama Balita</label>
                  <input type="text" id="namaBalita" class="glass-input" required placeholder="Masukkan nama balita" />
                </div>
                <div class="form-group">
                  <label for="tglLahir">Tanggal Lahir</label>
                  <div class="zen-datepicker" id="datepickerTglLahir">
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
                        <span class="month-year-display"></span>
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
                  <input type="hidden" id="tglLahir" required />
                </div>
                <div class="form-group">
                  <label for="jenisKelamin">Jenis Kelamin</label>
                  <div class="zen-dropdown" id="dropdownJenisKelamin">
                    <div class="zen-dropdown-trigger">
                      <span class="selected-text muted">Pilih</span>
                      <span class="arrow">▼</span>
                    </div>
                    <div class="zen-dropdown-menu">
                      <div class="zen-option" data-value="Laki-laki">Laki-laki</div>
                      <div class="zen-option" data-value="Perempuan">Perempuan</div>
                    </div>
                  </div>
                  <select id="jenisKelamin" style="display: none;" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="namaOrtu">Nama Orang Tua</label>
                  <input type="text" id="namaOrtu" class="glass-input" required placeholder="Masukkan nama ibu/ayah" />
                </div>
                <div class="form-group">
                  <label for="alamat">Alamat (Dusun/Lingkungan)</label>
                  <input type="text" id="alamat" class="glass-input" required placeholder="Masukan nama dusun" />
                </div>
              </div>
              <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan Data</button>
                <button type="button" class="btn" id="btnCancel" style="display: none; background: rgba(255,255,255,0.1); color: white;">Batal Edit</button>
              </div>
            </form>
          </div>

          <!-- Tabel Data Balita -->
          <div class="glass-panel" style="padding: 1.5rem; overflow-x: auto;">
            <h3 class="card-title" style="margin-bottom: 1rem">Tabel Data Balita</h3>
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nama Balita</th>
                  <th>Tgl Lahir</th>
                  <th>L/P</th>
                  <th>Nama Ortu</th>
                  <th>Alamat</th>
                  <th style="text-align: center;">QR</th>
                  <th style="text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="balitaTableBody"></tbody>
            </table>
          </div>
        </div>
      </main>

      <!-- Modal QR -->
      <div class="modal-overlay" id="modalQR">
        <div class="modal-content glass-panel">
          <div class="modal-header">
            <h3 id="qrModalTitle">QR Code Balita</h3>
            <span class="close-btn" onclick="closeQRModal()">&times;</span>
          </div>
          <div id="qrcode" style="margin-bottom: 1rem;"></div>
          <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1rem;">
            QR Code ini berisi ID Balita untuk pemindaian otomatis saat input pemeriksaan.
          </p>
          <button class="btn btn-primary" onclick="downloadQR()" style="width: 100%;">Download QR Image</button>
        </div>
      </div>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      // Zen Mode UI Components
      const zenDropdowns = {};
      function initZenDropdown(dropdownId, selectId, onChange) {
        const dropdown = document.getElementById(dropdownId);
        if(!dropdown) return;
        const trigger = dropdown.querySelector('.zen-dropdown-trigger');
        const options = dropdown.querySelectorAll('.zen-option');
        const nativeSelect = document.getElementById(selectId);
        const selectedText = trigger.querySelector('.selected-text');

        const updateUI = (val) => {
            if(!val) {
                selectedText.textContent = "Pilih";
                selectedText.classList.add('muted');
                options.forEach(o => o.classList.remove('selected'));
                return;
            }
            options.forEach(opt => {
                if(opt.getAttribute('data-value') === val) {
                    opt.classList.add('selected');
                    selectedText.textContent = opt.textContent;
                    selectedText.classList.remove('muted');
                } else {
                    opt.classList.remove('selected');
                }
            });
        };

        trigger.addEventListener('click', (e) => {
          e.stopPropagation();
          dropdown.classList.toggle('active');
        });

        options.forEach(opt => {
          opt.addEventListener('click', (e) => {
            e.stopPropagation();
            const val = opt.getAttribute('data-value');
            updateUI(val);
            dropdown.classList.remove('active');
            nativeSelect.value = val;
            nativeSelect.dispatchEvent(new Event('change'));
            if (onChange) onChange(val);
          });
        });

        document.addEventListener('click', () => dropdown.classList.remove('active'));
        zenDropdowns[selectId] = { updateUI };
      }

      function initZenDatePicker(id, inputId) {
        const container = document.getElementById(id);
        const trigger = container.querySelector('.zen-datepicker-trigger');
        const popup = container.querySelector('.zen-calendar-popup');
        const display = container.querySelector('.month-year-display');
        const grid = container.querySelector('.calendar-grid');
        const selectedText = trigger.querySelector('.selected-text');
        const hiddenInput = document.getElementById(inputId);

        let currentDate = new Date();
        let selectedDate = null;
        const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        const updateUI = (val) => {
            if(!val) {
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

        trigger.addEventListener('click', (e) => { e.stopPropagation(); container.classList.toggle('active'); });
        container.querySelector('.prev-btn').addEventListener('click', (e) => { e.stopPropagation(); currentDate.setMonth(currentDate.getMonth() - 1); render(); });
        container.querySelector('.next-btn').addEventListener('click', (e) => { e.stopPropagation(); currentDate.setMonth(currentDate.getMonth() + 1); render(); });
        document.addEventListener('click', () => container.classList.remove('active'));
        render();
        zenDropdowns[inputId] = { updateUI };
      }

      document.addEventListener("DOMContentLoaded", () => {
        initZenDropdown('dropdownJenisKelamin', 'jenisKelamin');
        initZenDatePicker('datepickerTglLahir', 'tglLahir');
        loadDataBalitaTable();
      });

      async function loadDataBalitaTable() {
        try {
          const response = await fetch("../api/balita.php");
          if (response.ok) {
            const data = await response.json();
            const tbody = document.getElementById("balitaTableBody");
            if (tbody) {
              tbody.innerHTML = "";
              data.forEach((b) => {
                const tr = document.createElement("tr");

                const dateObj = new Date(b.tgl_lahir);
                const tglLahir = `${dateObj.getDate().toString().padStart(2, '0')}/${(dateObj.getMonth() + 1).toString().padStart(2, '0')}/${dateObj.getFullYear()}`;

                // Escape single quotes for JS onclick handlers
                const escapedName = b.nama_balita.replace(/'/g, "\\'");
                const escapedOrtu = b.nama_ortu.replace(/'/g, "\\'");
                const escapedAlamat = (b.alamat || '').replace(/'/g, "\\'");

                tr.innerHTML = `
                  <td>${b.id_balita || '-'}</td>
                  <td style="font-weight: 500;">${b.nama_balita || '-'}</td>
                  <td>${tglLahir}</td>
                  <td>${b.jenis_kelamin === 'Laki-laki' ? 'L' : 'P'}</td>
                  <td>${b.nama_ortu || '-'}</td>
                  <td>${b.alamat || '-'}</td>
                  <td style="text-align: center;">
                    <button class="btn" style="padding: 0.3rem 0.6rem; font-size: 0.75rem; background: rgba(16, 185, 129, 0.2); color: #34d399;" onclick="showQR(${b.id_balita}, '${escapedName}')">
                      QR
                    </button>
                  </td>
                  <td style="text-align: center;">
                    <button class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(59, 130, 246, 0.2); color: #60a5fa;" onclick="editBalita(${b.id_balita}, '${escapedName}', '${b.tgl_lahir}', '${b.jenis_kelamin}', '${escapedOrtu}', '${escapedAlamat}')">Edit</button>
                    <button class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.2); color: #f87171; margin-left: 0.5rem;" onclick="hapusBalita(${b.id_balita}, '${escapedName}')">Hapus</button>
                  </td>
                `;
                tbody.appendChild(tr);
              });
            }
          }
        } catch (err) {
          console.error(err);
        }
      }

      // --- QR Logic ---
      function showQR(id, nama) {
        const qrContainer = document.getElementById("qrcode");
        qrContainer.innerHTML = ""; // Clear old QR
        document.getElementById("qrModalTitle").textContent = "QR Code: " + nama;
        
        new QRCode(qrContainer, {
          text: id.toString(),
          width: 200,
          height: 200,
          colorDark: "#000000",
          colorLight: "#ffffff",
          correctLevel: QRCode.CorrectLevel.H
        });
        
        document.getElementById("modalQR").style.display = "flex";
      }

      function closeQRModal() {
        document.getElementById("modalQR").style.display = "none";
      }

      function downloadQR() {
        const qrImg = document.querySelector("#qrcode img");
        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");
        const margin = 40; // Ukuran margin/padding putih
        
        // Ukuran QR asli + margin
        canvas.width = qrImg.naturalWidth + (margin * 2);
        canvas.height = qrImg.naturalHeight + (margin * 2);
        
        // Background Putih
        ctx.fillStyle = "#ffffff";
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Gambar QR di tengah
        ctx.drawImage(qrImg, margin, margin);
        
        const link = document.createElement("a");
        link.href = canvas.toDataURL("image/png");
        link.download = `QR_Balita_${document.getElementById("qrModalTitle").textContent.split(": ")[1]}.png`;
        link.click();
      }

      // --- CRUD Logic ---
      const formBalita = document.getElementById('formBalita');
      const btnCancel = document.getElementById('btnCancel');
      
      formBalita.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const action = document.getElementById('formAction').value;
        const payload = {
          nama_balita: document.getElementById('namaBalita').value,
          tgl_lahir: document.getElementById('tglLahir').value,
          jenis_kelamin: document.getElementById('jenisKelamin').value,
          nama_ortu: document.getElementById('namaOrtu').value,
          alamat: document.getElementById('alamat').value
        };

        if (action === 'update') {
          payload.action = 'update';
          payload.id_balita = document.getElementById('balitaId').value;
        }

        try {
          const response = await fetch("../api/balita.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload),
          });
          
          const result = await response.json();
          if (result.success) {
            alert(result.message);
            resetForm();
            loadDataBalitaTable();
          } else {
            alert(result.message || "Gagal menyimpan data");
          }
        } catch (err) {
          console.error(err);
          alert("Terjadi kesalahan sistem");
        }
      });

      function editBalita(id, nama, tgl, jk, ortu, alamat) {
        document.getElementById('formTitle').textContent = "Edit Data Balita";
        document.getElementById('formAction').value = "update";
        document.getElementById('balitaId').value = id;
        document.getElementById('namaBalita').value = nama;
        document.getElementById('tglLahir').value = tgl;
        zenDropdowns['tglLahir'].updateUI(tgl);
        document.getElementById('jenisKelamin').value = jk;
        zenDropdowns['jenisKelamin'].updateUI(jk);
        document.getElementById('namaOrtu').value = ortu;
        document.getElementById('alamat').value = alamat;
        
        document.getElementById('btnSubmit').textContent = "Simpan Perubahan";
        btnCancel.style.display = "inline-flex";
        
        // Scroll to top to see the form
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      function resetForm() {
        formBalita.reset();
        document.getElementById('formTitle').textContent = "Tambah Data Balita";
        document.getElementById('formAction').value = "create";
        document.getElementById('balitaId').value = "";
        zenDropdowns['tglLahir'].updateUI("");
        zenDropdowns['jenisKelamin'].updateUI("");
        document.getElementById('btnSubmit').textContent = "Simpan Data";
        btnCancel.style.display = "none";
      }

      btnCancel.addEventListener('click', resetForm);

      async function hapusBalita(id, nama) {
        if(confirm(`Yakin ingin menghapus data balita bernama ${nama}? Semua histori pemeriksaan balita ini juga akan terhapus!`)) {
          try {
            const response = await fetch("../api/balita.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ action: 'delete', id_balita: id }),
            });
            
            const result = await response.json();
            if (result.success) {
              alert(result.message);
              loadDataBalitaTable();
            } else {
              alert(result.message || "Gagal menghapus data");
            }
          } catch (err) {
            console.error(err);
            alert("Terjadi kesalahan sistem");
          }
        }
      }
    </script>
  </body>
</html>
