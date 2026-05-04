<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jadwal Posyandu - KASEP Zen</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <!-- Flatpickr for Premium Date Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

  </head>

  <body>
    <div class="dashboard-wrapper">
      <!-- Sidebar -->
      <?php include 'components/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <header class="topbar">
          <div>
            <h2 style="font-weight: 600">Jadwal & Notifikasi Posyandu</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">
              Kelurahan Windusengkahan
            </p>
          </div>
        </header>

        <!-- Notification Bar (Visual Alert) -->
        <div id="notifCenter"></div>

        <section style="margin-top: 2rem;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h3 class="card-title" style="margin-bottom: 0">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              Manajemen Jadwal Posyandu
            </h3>
            <button id="btnAddJadwal" class="btn btn-primary" style="display: none; font-size: 0.85rem; padding: 0.6rem 1.2rem;">
              + Tambah Jadwal Baru
            </button>
          </div>

          <div class="schedule-grid" id="scheduleContainer">
            <div class="glass-schedule-card">
               <div style="height: 150px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">
                  Memuat jadwal...
               </div>
            </div>
          </div>
        </section>

      </main>
    </div>

    <!-- Modal CRUD Jadwal -->
    <div id="modalJadwal" class="modal-overlay" style="display: none;">
      <div class="glass-panel modal-content" style="max-width: 500px; width: 90%; padding: 2rem;">
        <h3 id="modalTitle" class="card-title">Tambah Jadwal Posyandu</h3>
        <form id="formJadwal">
          <input type="hidden" id="id_jadwal" />
          
          <div class="form-group" style="margin-bottom: 1rem; position: relative;">
            <label>Pilih Posyandu</label>
            <div class="zen-dropdown" id="posyanduDropdown">
              <div class="zen-select-trigger">
                <span id="selectedPosyandu">Posyandu Mawar (Lingk. Subur)</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
              </div>
              <div class="zen-options-list">
                <div class="zen-option active" data-value="Posyandu Mawar" data-lingkungan="Lingk. Subur">Posyandu Mawar (Lingk. Subur)</div>
                <div class="zen-option" data-value="Posyandu Anggrek" data-lingkungan="Lingk. Mukti">Posyandu Anggrek (Lingk. Mukti)</div>
              </div>
            </div>
            <input type="hidden" id="nama_posyandu" value="Posyandu Mawar" />
          </div>

          <div class="form-group" style="margin-bottom: 1rem;">
            <label>Lokasi Lingkungan</label>
            <input type="text" id="lingkungan" class="glass-input" readonly value="Lingk. Subur" />
          </div>

          <div class="form-group" style="margin-bottom: 1rem;">
            <label>Tanggal & Waktu Pelaksanaan</label>
            <div class="zen-datepicker" id="jadwalDatePicker">
              <div class="zen-datepicker-trigger">
                <span class="selected-text muted" id="selectedDateTimeText">Pilih Tanggal & Jam</span>
                <span class="calendar-icon">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                </span>
              </div>
              
              <!-- Double-Card Popup -->
              <div class="zen-calendar-popup">
                <!-- Left Card: Date -->
                <div class="calendar-card">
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
                    <!-- Days injected here -->
                  </div>
                </div>

                <!-- Right Card: Time -->
                <div class="time-card">
                  <div class="time-header">Pilih Jam</div>
                  <div class="time-selector-container">
                    <div class="time-part">
                      <button type="button" class="time-btn up" data-unit="hour">▲</button>
                      <div class="time-val" id="displayHour">08</div>
                      <button type="button" class="time-btn down" data-unit="hour">▼</button>
                    </div>
                    <div class="time-sep">:</div>
                    <div class="time-part">
                      <button type="button" class="time-btn up" data-unit="min">▲</button>
                      <div class="time-val" id="displayMin">00</div>
                      <button type="button" class="time-btn down" data-unit="min">▼</button>
                    </div>
                  </div>
                  <button type="button" class="btn-done" id="btnDoneTime">Selesai</button>
                </div>
              </div>
            </div>
            <input type="hidden" id="tgl_pelaksanaan" required />
          </div>

          <div class="form-group" style="margin-bottom: 2rem;">
            <label>Jenis Kegiatan</label>
            <input type="text" id="jenis_kegiatan" class="glass-input" placeholder="Contoh: Penimbangan & Vitamin A" required />
          </div>

          <div style="display: flex; gap: 1rem;">
            <button type="button" id="btnCancel" class="btn" style="flex: 1; background: transparent; border: 1px solid var(--glass-border); color: var(--text-secondary);">Batal</button>
            <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Jadwal</button>
          </div>
        </form>
      </div>
    </div>

    <style>
      .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        animation: fadeIn 0.3s ease;
      }
      @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
      
      /* --- ZEN SCHEDULE CARD --- */
      .schedule-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.25rem;
      }
      .glass-schedule-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 1.25rem;
        position: relative;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        overflow: hidden;
      }
      .glass-schedule-card:hover {
        background: var(--glass-bg);
        border-color: rgba(16, 185, 129, 0.4);
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
      }
      
      .schedule-posyandu {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 0.2rem;
        padding-right: 65px;
      }
      .schedule-location {
        font-size: 0.8rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 1.2rem;
      }
      
      .schedule-info {
        background: var(--glass-bg);
        padding: 0.9rem;
        border-radius: 15px;
        border: 1px solid var(--glass-border);
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
      }
      .info-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        font-size: 0.8rem;
        color: var(--text-secondary);
      }
      .info-item strong { color: #10b981; font-weight: 700; }
      .info-item svg { color: var(--text-secondary); flex-shrink: 0; }
      
      .card-actions {
        position: absolute;
        top: 1.1rem;
        right: 1.1rem;
        display: flex;
        gap: 0.4rem;
        z-index: 20;
      }
      .btn-icon {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid rgba(255,255,255,0.06);
        background: rgba(255,255,255,0.03);
      }
      .btn-edit { color: #3b82f6; }
      .btn-edit:hover { background: #3b82f6; color: white; }
      .btn-delete { color: #ef4444; }
      .btn-delete:hover { background: #ef4444; color: white; }

      .schedule-badge {
        position: absolute !important;
        bottom: 1.1rem !important;
        right: 1.1rem !important;
        top: auto !important;
        left: auto !important;
        width: auto !important;
        height: auto !important;
        padding: 0.40rem 0.6rem !important;
        background: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border-radius: 15px !important;
        font-size: 0.65rem !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.06em !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
        z-index: 10 !important;
        line-height: 1 !important;
      }
      
      /* Tambah ruang di bawah info supaya tak kena badge */
      .schedule-info { margin-bottom: 2rem; }
      
      /* --- Zen Dropdown Premium Styles --- */
      .zen-dropdown {
        position: relative;
        cursor: pointer;
        user-select: none;
        width: 100%;
      }
      .zen-select-trigger {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.6rem 1rem; /* Scaled down */
        background: rgba(255, 255, 255, 0.8);
        border: 1px solid var(--glass-border);
        border-radius: 8px; /* Scaled down */
        color: var(--text-primary);
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
      }
      .zen-dropdown:hover .zen-select-trigger {
        border-color: rgba(16, 185, 129, 0.3);
        background: var(--glass-border);
      }
      .zen-dropdown.open .zen-select-trigger {
        border-color: #10b981;
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.1);
      }
      .zen-options-list {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        background: #ffffff;
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 6px;
        z-index: 1100;
        display: none;
        max-height: 200px;
        overflow-y: auto;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        padding: 0.5rem;
        animation: zenDropdownFade 0.3s ease;
      }
      @keyframes zenDropdownFade { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
      .zen-dropdown.open .zen-options-list { display: block; }
      .zen-option {
        padding: 0.6rem 0.8rem; /* Scaled down */
        border-radius: 6px; /* Scaled down */
        color: var(--text-secondary);
        transition: all 0.2s ease;
        font-size: 0.85rem; /* Scaled down */
      }
      .zen-option:hover {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
      }
      .zen-option.active {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        font-weight: 600;
      }

      /* Custom Scrollbar for Zen Dropdown */
      .zen-options-list::-webkit-scrollbar { width: 4px; }
      .zen-options-list::-webkit-scrollbar-track { background: transparent; }
      .zen-options-list::-webkit-scrollbar-thumb { background: rgba(16, 185, 129, 0.4); border-radius: 10px; }

      .glass-input, .zen-dropdown-trigger, .zen-datepicker-trigger {
          background: rgba(255, 255, 255, 0.8) !important;
          border: 1px solid var(--glass-border) !important;
          border-radius: 6px !important; /* Scaled down */
          padding: 0.6rem 0.8rem !important; /* Scaled down */
          color: var(--text-primary) !important;
          font-size: 0.85rem !important; /* Scaled down */
          transition: all 0.3s ease !important;
          width: 100% !important;
          outline: none !important;
          display: flex !important;
          align-items: center !important;
          justify-content: space-between !important;
          cursor: pointer;
      }
      .glass-input:hover, .zen-dropdown-trigger:hover, .zen-datepicker-trigger:hover {
          background: rgba(255, 255, 255, 0.8) !important;
          border-color: rgba(16, 185, 129, 0.3) !important;
      }
      .zen-datepicker.active .zen-datepicker-trigger {
          border-color: #10b981 !important;
          box-shadow: 0 0 15px rgba(16, 185, 129, 0.2) !important;
          background: rgba(16, 185, 129, 0.05) !important;
      }

      .zen-datepicker { position: relative; width: 100%; }
      .zen-calendar-popup {
          position: fixed;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          display: none;
          gap: 20px;
          z-index: 9999;
          animation: zenFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      }
      .zen-datepicker.active .zen-calendar-popup { display: flex; }
      @keyframes zenFadeIn { from { opacity: 0; transform: translate(-50%, -45%) scale(0.95); } to { opacity: 1; transform: translate(-50%, -50%) scale(1); } }

      /* Card Styling */
      .calendar-card, .time-card {
          background: #ffffff;
          border: 1px solid var(--glass-border);
          border-radius: 12px; /* Scaled down */
          padding: 20px; /* Scaled down */
          box-shadow: 0 15px 45px rgba(0, 0, 0, 0.1);
      }
      .calendar-card { width: 300px; } /* Scaled down */
      .time-card { width: 180px; display: flex; flex-direction: column; align-items: center; } /* Scaled down */

      /* Calendar Grid */
      .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; color: var(--text-primary); font-weight: 700; }
      .calendar-btn { background: none; border: none; color: var(--text-secondary); cursor: pointer; font-size: 1.2rem; padding: 5px 10px; border-radius: 8px; }
      .calendar-btn:hover { background: rgba(255,255,255,0.05); color: #10b981; }
      
      .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; }
      .calendar-day-name { text-align: center; font-size: 0.7rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; padding: 5px 0; }
      .calendar-day { 
          text-align: center; padding: 8px 0; cursor: pointer; border-radius: 8px; font-size: 0.85rem; color: var(--text-primary); 
          transition: all 0.2s ease; border: 1px solid transparent; 
      }
      .calendar-day:hover { background: rgba(16, 185, 129, 0.1); color: #10b981; }
      .calendar-day.other-month { color: #cbd5e1; pointer-events: none; }
      .calendar-day.current { background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); color: #10b981; font-weight: 700; }
      .calendar-day.selected { background: #10b981 !important; color: #fff !important; font-weight: 700; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }

      /* Time Card Specifics */
      .time-header { color: var(--text-primary); font-weight: 700; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.8rem; }
      .time-selector-container { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
      .time-part { display: flex; flex-direction: column; align-items: center; }
      .time-btn { background: none; border: none; color: var(--text-secondary); cursor: pointer; font-size: 0.9rem; padding: 5px; transition: color 0.2s; }
      .time-btn:hover { color: #10b981; }
      .time-val { font-size: 1.8rem; font-weight: 800; color: #10b981; min-width: 50px; text-align: center; }
      .time-sep { font-size: 1.5rem; color: var(--text-secondary); font-weight: 700; padding-bottom: 5px; }
      .btn-done { 
          width: 100%; padding: 8px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); 
          color: #10b981; border-radius: 8px; cursor: pointer; font-weight: 700; transition: all 0.3s;
      }
      .btn-done:hover { background: #10b981; color: #fff; }

      /* Backdrop for custom picker */
      .zen-datepicker-backdrop { 
          position: fixed; inset: 0; background: rgba(0,0,0,0.2); backdrop-filter: blur(2px); 
          z-index: 9998; display: none; 
      }
      .zen-datepicker.active .zen-datepicker-backdrop { display: block; }



      .numInputWrapper span.arrowUp::after { border-bottom-color: var(--text-secondary) !important; }
      .numInputWrapper span.arrowDown::after { border-top-color: var(--text-secondary) !important; }



      
      #btnCancel:hover {
        background: rgba(0,0,0,0.02) !important;
        color: var(--text-primary) !important;
        border-color: var(--glass-border) !important;
      }
    </style>

    <script src="../public/js/main.js"></script>
    <script>
      let currentUser = null;

      document.addEventListener("DOMContentLoaded", () => {
        // --- Custom Zen Double-Card Picker Logic ---
        function initZenJadwalPicker(containerId) {
          const container = document.getElementById(containerId);
          const trigger = container.querySelector('.zen-datepicker-trigger');
          const popup = container.querySelector('.zen-calendar-popup');
          const displayText = document.getElementById('selectedDateTimeText');
          const hiddenInput = document.getElementById('tgl_pelaksanaan');
          
          // Add backdrop overlay
          const backdrop = document.createElement('div');
          backdrop.className = 'zen-datepicker-backdrop';
          container.appendChild(backdrop);

          let selectedDate = null;
          let currentHour = 8;
          let currentMin = 0;
          let viewDate = new Date(); // Date being viewed in calendar

          const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

          function updateDisplay() {
            if (!selectedDate) return;
            const dateStr = `${selectedDate.getDate()} ${months[selectedDate.getMonth()]} ${selectedDate.getFullYear()}`;
            const timeStr = `${String(currentHour).padStart(2, '0')}:${String(currentMin).padStart(2, '0')}`;
            displayText.textContent = `${dateStr}, ${timeStr}`;
            displayText.classList.remove('muted');
            
            // Format for hidden input: YYYY-MM-DD HH:mm
            const iso = `${selectedDate.getFullYear()}-${String(selectedDate.getMonth()+1).padStart(2, '0')}-${String(selectedDate.getDate()).padStart(2, '0')} ${timeStr}`;
            hiddenInput.value = iso;
          }

          function renderCalendar() {
            const grid = container.querySelector('.calendar-grid');
            const display = container.querySelector('.month-year-display');
            
            // Clear existing days (keep headers)
            const dayEls = grid.querySelectorAll('.calendar-day');
            dayEls.forEach(el => el.remove());

            const year = viewDate.getFullYear();
            const month = viewDate.getMonth();
            display.textContent = `${months[month]} ${year}`;

            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            // Empty slots for previous month
            for (let i = 0; i < firstDay; i++) {
              const div = document.createElement('div');
              div.className = 'calendar-day other-month';
              grid.appendChild(div);
            }

            // Days of current month
            for (let d = 1; d <= daysInMonth; d++) {
              const div = document.createElement('div');
              div.className = 'calendar-day';
              div.textContent = d;

              // Highlight if today
              if (d === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                div.classList.add('current');
              }

              // Highlight if selected
              if (selectedDate && d === selectedDate.getDate() && month === selectedDate.getMonth() && year === selectedDate.getFullYear()) {
                div.classList.add('selected');
              }

              div.onclick = (e) => {
                e.stopPropagation();
                selectedDate = new Date(year, month, d);
                renderCalendar();
                updateDisplay();
              };

              grid.appendChild(div);
            }
          }

          // Trigger logic
          trigger.onclick = () => container.classList.add('active');
          backdrop.onclick = () => container.classList.remove('active');
          container.querySelector('#btnDoneTime').onclick = () => container.classList.remove('active');

          // Month Navigation
          container.querySelector('.prev-btn').onclick = (e) => {
            e.stopPropagation();
            viewDate.setMonth(viewDate.getMonth() - 1);
            renderCalendar();
          };
          container.querySelector('.next-btn').onclick = (e) => {
            e.stopPropagation();
            viewDate.setMonth(viewDate.getMonth() + 1);
            renderCalendar();
          };

          // Time Selection
          const hourEl = container.querySelector('#displayHour');
          const minEl = container.querySelector('#displayMin');

          container.querySelectorAll('.time-btn').forEach(btn => {
            btn.onclick = (e) => {
              e.stopPropagation();
              const unit = btn.dataset.unit;
              const isUp = btn.classList.contains('up');

              if (unit === 'hour') {
                currentHour = isUp ? (currentHour + 1) % 24 : (currentHour - 1 + 24) % 24;
                hourEl.textContent = String(currentHour).padStart(2, '0');
              } else {
                currentMin = isUp ? (currentMin + 5) % 60 : (currentMin - 5 + 60) % 60;
                minEl.textContent = String(currentMin).padStart(2, '0');
              }
              updateDisplay();
            };
          });

          // Expose setter for edit mode
          window.setZenValue = (isoStr) => {
            if (!isoStr) {
              selectedDate = null;
              currentHour = 8;
              currentMin = 0;
              displayText.textContent = "Pilih Tanggal & Jam";
              displayText.classList.add('muted');
              hiddenInput.value = "";
              return;
            }
            const [d, t] = isoStr.split(' ');
            selectedDate = new Date(d);
            const [h, m] = t.split(':');
            currentHour = parseInt(h);
            currentMin = parseInt(m);
            hourEl.textContent = h;
            minEl.textContent = m;
            viewDate = new Date(selectedDate);
            renderCalendar();
            updateDisplay();
          };

          renderCalendar();
        }

        initZenJadwalPicker('jadwalDatePicker');

        const userStr = localStorage.getItem("kasep_user");
        if (userStr) {
          currentUser = JSON.parse(userStr);
          
          if (currentUser.role === 'kader' || currentUser.role === 'admin') {
            document.getElementById("btnAddJadwal").style.display = "block";
          } else {
             loadNotifications(currentUser.username);
          }
        }
        loadSchedules();

        // --- Zen Dropdown Logic ---
        const dropdown = document.getElementById("posyanduDropdown");
        const trigger = dropdown.querySelector(".zen-select-trigger");
        const options = dropdown.querySelectorAll(".zen-option");
        const hiddenInput = document.getElementById("nama_posyandu");
        const selectedText = document.getElementById("selectedPosyandu");
        const lingkInput = document.getElementById("lingkungan");

        trigger.addEventListener("click", (e) => {
          e.stopPropagation();
          dropdown.classList.toggle("open");
        });

        options.forEach(opt => {
          opt.addEventListener("click", () => {
            const val = opt.getAttribute("data-value");
            const lingk = opt.getAttribute("data-lingkungan");
            
            // UI Update
            selectedText.textContent = opt.textContent;
            options.forEach(o => o.classList.remove("active"));
            opt.classList.add("active");
            
            // Data Update
            hiddenInput.value = val;
            lingkInput.value = lingk;
            
            dropdown.classList.remove("open");
          });
        });

        // Close dropdown when clicking outside
        window.addEventListener("click", () => dropdown.classList.remove("open"));

        // Init first value
        document.getElementById("lingkungan").value = "Lingk. Subur";

        // Modal Logic
        const modal = document.getElementById("modalJadwal");
        document.getElementById("btnAddJadwal").onclick = () => {
          document.getElementById("id_jadwal").value = "";
          document.getElementById("modalTitle").textContent = "Tambah Jadwal Posyandu";
          document.getElementById("formJadwal").reset();
          
          // Reset Dropdown UI
          selectedText.textContent = "Posyandu Mawar (Lingk. Subur)";
          hiddenInput.value = "Posyandu Mawar";
          lingkInput.value = "Lingk. Subur";
          options.forEach(o => o.classList.remove("active"));
          options[0].classList.add("active");

          window.setZenValue("");
          modal.style.display = "flex";
        };
        document.getElementById("btnCancel").onclick = () => modal.style.display = "none";

        // CRUD: Create / Update
        document.getElementById("formJadwal").onsubmit = async (e) => {
          e.preventDefault();
          const data = {
            id_jadwal: document.getElementById("id_jadwal").value,
            nama_posyandu: document.getElementById("nama_posyandu").value,
            lingkungan: document.getElementById("lingkungan").value,
            tgl_pelaksanaan: document.getElementById("tgl_pelaksanaan").value,
            jenis_kegiatan: document.getElementById("jenis_kegiatan").value,
          };

          if (!data.tgl_pelaksanaan) {
            alert("Sila pilih tarikh!");
            return;
          }

          const res = await fetch("../api/jadwal.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
          });
          const result = await res.json();
          if (result.success) {
            modal.style.display = "none";
            loadSchedules();
          } else {
            alert("Gagal menyimpan: " + result.message);
          }
        };
      });

      async function loadSchedules() {
        try {
          const response = await fetch("../api/jadwal.php");
          const data = await response.json();
          const container = document.getElementById("scheduleContainer");
          container.innerHTML = "";

          if (data.length === 0) {
            container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: var(--text-secondary);">Belum ada jadwal tersimpan.</div>';
            return;
          }

          data.forEach(j => {
            const dateObj = new Date(j.tgl_pelaksanaan);
            const tglStr = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            const jamStr = dateObj.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            const badgeText = dateObj > new Date() ? 'Upcoming' : 'Selesai';

            const card = document.createElement("div");
            card.className = "glass-schedule-card";
            
            card.innerHTML = `
              ${currentUser && currentUser.role === 'kader' ? `
                <div class="card-actions">
                  <button class="btn-icon btn-edit" onclick='editJadwal(${JSON.stringify(j)})'>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                  </button>
                  <button class="btn-icon btn-delete" onclick="deleteJadwal(${j.id_jadwal})">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                  </button>
                </div>
              ` : ''}
              <div class="schedule-badge">${badgeText}</div>
              <div class="schedule-posyandu">${j.nama_posyandu}</div>
              <div class="schedule-location">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                ${j.lingkungan}
              </div>
              <div class="schedule-info">
                <div class="info-item">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  <span>${tglStr}</span>
                </div>
                <div class="info-item">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                  <span>${jamStr} WIB</span>
                </div>
                <div class="info-item">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                  <strong>${j.jenis_kegiatan}</strong>
                </div>
              </div>
            `;
            container.appendChild(card);
          });
        } catch (err) {
          console.error(err);
        }
      }

      // Global functions for Kader actions
      window.editJadwal = (item) => {
        document.getElementById("id_jadwal").value = item.id_jadwal;
        document.getElementById("nama_posyandu").value = item.nama_posyandu;
        document.getElementById("jenis_kegiatan").value = item.jenis_kegiatan;
        document.getElementById("lingkungan").value = item.lingkungan;
        
        // Update custom dropdown UI
        const selectedText = document.getElementById("selectedPosyandu");
        selectedText.textContent = item.nama_posyandu + " (" + item.lingkungan + ")";
        
        const options = document.querySelectorAll("#posyanduDropdown .zen-option");
        options.forEach(opt => {
          opt.classList.remove("active");
          if (opt.getAttribute("data-value") === item.nama_posyandu) {
            opt.classList.add("active");
          }
        });

        // Update custom Zen Date & Time Picker
        if (window.setZenValue) {
          window.setZenValue(item.tgl_pelaksanaan);
        }
        
        document.getElementById("modalTitle").textContent = "Edit Jadwal Posyandu";
        document.getElementById("modalJadwal").style.display = "flex";
      };

      window.deleteJadwal = async (id) => {
        if (!confirm("Adakah anda pasti mahu memadam jadual ini?")) return;
        const res = await fetch(`../api/jadwal.php?id=${id}`, { method: "DELETE" });
        const result = await res.json();
        if (result.success) loadSchedules();
        else alert("Gagal padam: " + result.message);
      };

      async function loadNotifications(username) {
        try {
          const response = await fetch("../api/jadwal.php");
          const data = await response.json();
          const upcoming = data.filter(i => new Date(i.tgl_pelaksanaan) > new Date());
          const next = upcoming[0]; 
          
          if (next) {
            const notifCenter = document.getElementById("notifCenter");
            notifCenter.innerHTML = `
              <div class="user-notification-bar">
                <div class="notif-text">
                  <span style="font-size: 1.2rem; margin-right: 0.5rem;">🔔</span>
                  Halo <strong>${username}</strong>! Jadwal Posyandu terdekat adalah <strong>${next.nama_posyandu}</strong> di <strong>${next.lingkungan}</strong> pada ${new Date(next.tgl_pelaksanaan).toLocaleDateString('id-ID', { day: 'numeric', month: 'long' })}.
                </div>
                <button class="btn" style="background: rgba(255,255,255,0.1); font-size: 0.75rem; padding: 0.5rem 1rem;" onclick="this.parentElement.style.display='none'">Tandai Dibaca</button>
              </div>
            `;
          }
        } catch (err) {
          console.error(err);
        }
      }
    </script>
  </body>
</html>
