<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kalkulator Z-Score - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <style>
      /* Force hide spinners */
      input[type=number]::-webkit-inner-spin-button, 
      input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
      }
      input[type=number] {
        -moz-appearance: textfield;
      }

      /* Premium Date Picker Styling */
      input[type="date"] {
          color-scheme: dark;
          position: relative;
      }
      input[type="date"]::-webkit-calendar-picker-indicator {
          background: transparent;
          bottom: 0;
          color: transparent;
          cursor: pointer;
          height: auto;
          left: 0;
          position: absolute;
          right: 0;
          top: 0;
          width: auto;
      }
      .date-input-wrapper {
          position: relative;
          display: flex;
          align-items: center;
      }
      .date-input-wrapper::after {
          content: '📅';
          position: absolute;
          right: 1rem;
          font-size: 0.9rem;
          color: var(--primary);
          pointer-events: none;
          opacity: 0.7;
      }

      /* Zen Mode Custom Dropdown */
      .zen-dropdown {
          position: relative;
          width: 100%;
          user-select: none;
          z-index: 100;
      }
      .zen-dropdown-trigger {
          background: var(--glass-border);
          backdrop-filter: blur(12px);
          border: 1px solid rgba(16, 185, 129, 0.3);
          border-radius: 12px;
          padding: 0.8rem 1.2rem;
          color: var(--text-primary);
          cursor: pointer;
          display: flex;
          align-items: center;
          justify-content: space-between;
          transition: all 0.3s ease;
      }
      .zen-dropdown-trigger:hover {
          background: rgba(16, 185, 129, 0.05);
          border-color: var(--primary);
      }
      .zen-dropdown-trigger .arrow {
          font-size: 0.7rem;
          transition: transform 0.3s ease;
          color: var(--primary);
          opacity: 0.8;
      }
      .zen-dropdown.active .zen-dropdown-trigger .arrow {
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
          border-radius: 12px;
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
          font-size: 0.95rem;
          font-weight: 700;
          margin-bottom: 1.5rem;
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
      }      /* Standardized Input Styling (Shared by all) */
      .glass-input, .zen-dropdown-trigger, .zen-datepicker-trigger {
          background: rgba(255, 255, 255, 0.8) !important;
          border: 1px solid var(--glass-border) !important;
          border-radius: 12px !important;
          padding: 0.8rem 1.2rem !important;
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
          box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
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
          border-radius: 12px;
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


      /* Results Overhaul Styles */
      .z-hero-section {
          text-align: center;
          padding: 1rem 0; /* Reduced from 1.5rem */
      }
      #zscoreValue {
          font-size: 3rem; /* Reduced from 4rem */
          font-weight: 800;
          line-height: 1;
          margin-bottom: 0.4rem;
          transition: all 0.5s ease;
      }
      .z-score-glow-success { text-shadow: 0 0 15px rgba(16, 185, 129, 0.4); color: #10b981; }
      .z-score-glow-warning { text-shadow: 0 0 15px rgba(245, 158, 11, 0.4); color: #f59e0b; }
      .z-score-glow-danger { text-shadow: 0 0 15px rgba(239, 68, 68, 0.4); color: #ef4444; }

      .status-pill {
          display: inline-flex;
          align-items: center;
          gap: 0.4rem;
          padding: 0.4rem 1rem; /* Reduced from 0.6rem 1.2rem */
          border-radius: 50px;
          font-weight: 700;
          font-size: 0.75rem; /* Reduced from 0.8rem */
          text-transform: uppercase;
          letter-spacing: 0.05em;
          box-shadow: 0 4px 15px rgba(0,0,0,0.2);
          backdrop-filter: blur(10px);
          border: 1px solid rgba(255,255,255,0.1);
      }

      .z-gauge-wrapper {
          padding: 0 1.5rem;
          margin-bottom: 1.5rem; /* Reduced from 2.5rem */
      }
      .z-gauge-container {
          width: 100%;
          height: 6px; /* Reduced from 8px */
          background: linear-gradient(to right, 
              #ef4444 0%, 
              #f59e0b 25%, 
              #10b981 50%, 
              #f59e0b 75%, 
              #ef4444 100%
          );
          border-radius: 10px;
          position: relative;
          box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
      }
      .z-gauge-needle {
          position: absolute;
          top: -8px;
          left: 50%;
          width: 3px;
          height: 22px; /* Reduced from 28px */
          background: white;
          border-radius: 4px;
          box-shadow: 0 0 12px rgba(255,255,255,0.8);
          transition: left 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
          z-index: 2;
      }
      .z-gauge-labels {
          display: flex;
          justify-content: space-between;
          margin-top: 1rem; /* Reduced from 1.5rem */
          font-size: 0.65rem; /* Reduced from 0.7rem */
          color: var(--text-secondary);
          font-weight: 600;
      }

      .rujukan-grid {
          display: grid;
          grid-template-columns: repeat(2, 1fr);
          gap: 0.6rem; /* Reduced gap */
          margin-top: 0.8rem;
      }
      .rujukan-card {
          background: rgba(255, 255, 255, 0.8);
          border: 1px solid rgba(16, 185, 129, 0.2);
          padding: 0.6rem 0.8rem; /* More compact padding */
          border-radius: 10px;
          transition: transform 0.3s ease;
      }
      .rujukan-card:hover {
          background: #ffffff;
          border-color: rgba(16, 185, 129, 0.5);
          box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
          transform: translateY(-2px);
      }
      .rujukan-label {
          font-size: 0.7rem;
          color: var(--text-secondary);
          text-transform: uppercase;
          letter-spacing: 0.05em;
          margin-bottom: 0.2rem;
      }
      .rujukan-value {
          font-size: 0.9rem; /* Reduced from 1rem */
          font-weight: 700;
          color: var(--text-primary);
      }

    </style>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <div class="dashboard-wrapper">
      <?php include 'components/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <header class="topbar">
          <div>
            <h2 style="font-weight: 600">Kalkulator Z-Score</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">
              Hitung status gizi anak berdasarkan standar deviasi rujukan
            </p>
          </div>
        </header>

        <div class="dashboard-layout-main">
          <div class="col-left">
            <div class="glass-panel" style="padding: 1.5rem">
              <h3 class="card-title">Parameter Perhitungan</h3>
              <form id="zscoreForm">
                <div class="form-group">
                  <label for="indikator">Indikator</label>
                  <div class="zen-dropdown" id="dropdownIndikator">
                    <div class="zen-dropdown-trigger">
                      <span class="selected-text">Berat Badan menurut Umur (BB/U)</span>
                      <span class="arrow">▼</span>
                    </div>
                    <div class="zen-dropdown-menu">
                      <div class="zen-option selected" data-value="bbu">Berat Badan menurut Umur (BB/U)</div>
                      <div class="zen-option" data-value="tbu">Tinggi Badan menurut Umur (TB/U)</div>
                    </div>
                  </div>
                  <select id="indikator" style="display: none;">
                    <option value="bbu" selected>Berat Badan menurut Umur (BB/U)</option>
                    <option value="tbu">Tinggi Badan menurut Umur (TB/U)</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="tglLahir">Tanggal Lahir (Opsional)</label>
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
                        <!-- Days will be injected here -->
                      </div>
                    </div>
                  </div>
                  <input type="hidden" id="tglLahir" />
                </div>

                <div class="form-grid">
                  <div class="form-group">
                    <label for="umur">Umur (Bulan)</label>
                    <input type="number" id="umur" class="glass-input" required placeholder="Cth: 11" />
                  </div>
                  <div class="form-group">
                    <label for="nilaiAktual">Nilai Aktual (kg/cm)</label>
                    <input type="number" step="0.1" id="nilaiAktual" class="glass-input" required placeholder="Cth: 5.0" />
                  </div>
                </div>

                <div class="form-group" style="margin-top: 1rem;">
                  <button type="submit" class="btn btn-primary" style="width: 100%">Hitung Z-Score</button>
                </div>
              </form>
            </div>
          </div>

          <div class="col-right">
            <div class="glass-panel" style="padding: 1.5rem">
              <h3 class="card-title">Hasil Analisis</h3>
              <div id="hasilPerhitungan" style="display: none; margin-top: 1rem;">
                <div class="z-hero-section">
                  <div id="zscoreValue" class="z-score-glow-success">-4.40</div>
                  <div id="statusBadgeContainer">
                    <!-- Status Badge injected here -->
                  </div>
                </div>

                <div class="z-gauge-wrapper">
                  <div class="z-gauge-container">
                    <div id="zGaugeNeedle" class="z-gauge-needle"></div>
                  </div>
                  <div class="z-gauge-labels">
                    <span>BURUK (-3)</span>
                    <span>NORMAL (0)</span>
                    <span>OBESITAS (+3)</span>
                  </div>
                </div>

                <div style="margin-top: 2rem;">
                  <h4 style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    Detail Rujukan Standar
                  </h4>
                  <div class="rujukan-grid">
                    <div class="rujukan-card">
                      <div class="rujukan-label">Median Baku</div>
                      <div id="valMedian" class="rujukan-value">-</div>
                    </div>
                    <div class="rujukan-card">
                      <div class="rujukan-label">Nilai -1 SD</div>
                      <div id="valMinus1" class="rujukan-value">-</div>
                    </div>
                    <div class="rujukan-card">
                      <div class="rujukan-label">Nilai +1 SD</div>
                      <div id="valPlus1" class="rujukan-value">-</div>
                    </div>
                    <div class="rujukan-card">
                      <div class="rujukan-label">Simpang Baku</div>
                      <div id="valSimpangBaku" class="rujukan-value">-</div>
                    </div>
                  </div>
                </div>
              </div>
              <div id="belumAdaHasil" style="color: var(--text-secondary); font-size: 0.9rem; text-align: center; padding: 2rem 0;">
                Silakan isi form di samping untuk melihat hasil.
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      // Zen Mode Custom Dropdown Logic
      const zenDropdowns = {};
      function initZenDropdown(dropdownId, selectId, onChange) {
        const dropdown = document.getElementById(dropdownId);
        if(!dropdown) return;
        const trigger = dropdown.querySelector('.zen-dropdown-trigger');
        const options = dropdown.querySelectorAll('.zen-option');
        const nativeSelect = document.getElementById(selectId);
        const selectedText = trigger.querySelector('.selected-text');

        const updateUI = (val) => {
            options.forEach(opt => {
                if(opt.getAttribute('data-value') === val) {
                    opt.classList.add('selected');
                    selectedText.textContent = opt.textContent;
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

      // Initialize dropdown
      initZenDropdown('dropdownIndikator', 'indikator');

      // Data Mock Standar Rujukan (Sampling representatif 0-60 bulan)
      const dataRujukan = {
        'bbu': {
          0:  { '-1': 2.9,  'median': 3.3,  '1': 3.9 },
          6:  { '-1': 7.1,  'median': 7.9,  '1': 8.8 },
          11: { '-1': 8.4,  'median': 9.4,  '1': 10.5 },
          26: { '-1': 11.2, 'median': 12.5, '1': 14.1 },
          40: { '-1': 12.7, 'median': 14.3, '1': 16.2 },
          60: { '-1': 16.0, 'median': 18.3, '1': 21.0 }
        },
        'tbu': {
          0:  { '-1': 48.0, 'median': 49.9, '1': 51.8 },
          6:  { '-1': 65.5, 'median': 67.6, '1': 69.8 },
          11: { '-1': 72.2, 'median': 74.5, '1': 76.9 },
          26: { '-1': 85.6, 'median': 88.8, '1': 92.0 },
          40: { '-1': 94.9, 'median': 98.4, '1': 101.8 },
          60: { '-1': 105.3,'median': 110.0,'1': 114.6 }
        }
      };

      // Zen Mode Custom DatePicker Logic
      function initZenDatePicker(id) {
        const container = document.getElementById(id);
        const trigger = container.querySelector('.zen-datepicker-trigger');
        const popup = container.querySelector('.zen-calendar-popup');
        const display = container.querySelector('.month-year-display');
        const grid = container.querySelector('.calendar-grid');
        const selectedText = trigger.querySelector('.selected-text');
        const hiddenInput = document.getElementById('tglLahir');

        let currentDate = new Date();
        let selectedDate = null;

        const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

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
              
              // Trigger change event for age calculation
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
      }

      initZenDatePicker('datepickerTglLahir');

      document.getElementById('tglLahir').addEventListener('change', function() {
        const tgl = this.value;
        if (!tgl) return;
        
        const birthDate = new Date(tgl);
        const today = new Date();
        const diffTime = today - birthDate;
        const diffDays = diffTime / (1000 * 60 * 60 * 24);
        const months = diffDays / 30.4375;
        
        document.getElementById('umur').value = months <= 0 ? 0 : Math.round(months);
      });

      document.getElementById('zscoreForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const indikator = document.getElementById('indikator').value;
        const umur = parseInt(document.getElementById('umur').value);
        const aktual = parseFloat(document.getElementById('nilaiAktual').value);

        const rujukan = dataRujukan[indikator];
        let dataUmur = rujukan[umur];

        // Jika umur tidak ada di tabel, gunakan Interpolasi Linear
        if (!dataUmur) {
          const keys = Object.keys(rujukan).map(Number).sort((a,b) => a - b);
          let lower = keys[0];
          let upper = keys[keys.length - 1];
          
          if (umur < lower || umur > upper) {
            alert("Maaf, rentang umur yang diukur terbatas untuk Balita (0 - 60 bulan).");
            return;
          }
          
          for(let i=0; i<keys.length-1; i++) {
            if (umur > keys[i] && umur < keys[i+1]) {
              lower = keys[i];
              upper = keys[i+1];
              break;
            }
          }
          
          const range = upper - lower;
          const fraction = (umur - lower) / range;
          const dL = rujukan[lower];
          const dU = rujukan[upper];
          
          dataUmur = {
            '-1': dL['-1'] + (dU['-1'] - dL['-1']) * fraction,
            'median': dL['median'] + (dU['median'] - dL['median']) * fraction,
            '1': dL['1'] + (dU['1'] - dL['1']) * fraction
          };
        }

        const median = dataUmur.median;
        const sdMinus1 = dataUmur['-1'];
        const sdPlus1 = dataUmur['1'];

        let simpangBakuRujukan = 0;
        if (aktual > median) {
          simpangBakuRujukan = sdPlus1 - median;
        } else if (aktual < median) {
          simpangBakuRujukan = median - sdMinus1;
        } else {
          simpangBakuRujukan = 1; // jika sama, zscore 0
        }

        const zscore = (aktual - median) / simpangBakuRujukan;

        
        // Penentuan Status Gizi
        let status = "";
        let color = "";
        
        if (indikator === 'bbu') {
          if (zscore < -3) { status = "Gizi Buruk"; color = "var(--danger)"; }
          else if (zscore >= -3 && zscore < -2) { status = "Gizi Kurang"; color = "var(--warning)"; }
          else if (zscore >= -2 && zscore <= 1) { status = "Gizi Baik (Normal)"; color = "var(--success)"; }
          else if (zscore > 1 && zscore <= 3) { status = "Risiko Berat Badan Lebih"; color = "var(--warning)"; }
          else { status = "Sangat Gemuk / Obesitas (Abnormal)"; color = "var(--danger)"; }
        } else if (indikator === 'tbu') {
          if (zscore < -3) { status = "Sangat Pendek (Severely Stunted)"; color = "var(--danger)"; }
          else if (zscore >= -3 && zscore < -2) { status = "Pendek (Stunted)"; color = "var(--warning)"; }
          else if (zscore >= -2 && zscore <= 3) { status = "Normal"; color = "var(--success)"; }
          else { status = "Tinggi Abnormal (Indikasi Kesalahan Input / Gangguan Medis)"; color = "var(--danger)"; }
        }

        // Tampilkan Hasil
        document.getElementById('belumAdaHasil').style.display = 'none';
        const panelHasil = document.getElementById('hasilPerhitungan');
        panelHasil.style.display = 'block';

        const valEl = document.getElementById('zscoreValue');
        valEl.textContent = zscore.toFixed(2);
        
        // Remove old glow classes
        valEl.classList.remove('z-score-glow-success', 'z-score-glow-warning', 'z-score-glow-danger');
        
        let glowClass = "z-score-glow-success";
        let icon = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`;
        
        if (Math.abs(zscore) > 3) {
            glowClass = "z-score-glow-danger";
            icon = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`;
        } else if (Math.abs(zscore) > 2) {
            glowClass = "z-score-glow-warning";
            icon = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>`;
        }
        
        valEl.classList.add(glowClass);

        // Render Pill Badge
        const badgeContainer = document.getElementById('statusBadgeContainer');
        badgeContainer.innerHTML = `
          <div class="status-pill" style="background: ${color}20; color: ${color}; border-color: ${color}40;">
            ${icon}
            <span>${status}</span>
          </div>
        `;

        // Update Gauge
        // Map zscore from -4 to +4 into 0% to 100%
        let percent = ((zscore + 4) / 8) * 100;
        if (percent < 0) percent = 0;
        if (percent > 100) percent = 100;
        document.getElementById('zGaugeNeedle').style.left = `${percent}%`;

        document.getElementById('valMedian').textContent = median.toFixed(2);
        document.getElementById('valMinus1').textContent = sdMinus1.toFixed(2);
        document.getElementById('valPlus1').textContent = sdPlus1.toFixed(2);
        document.getElementById('valSimpangBaku').textContent = simpangBakuRujukan.toFixed(2);
      });
    </script>
  </body>
</html>
