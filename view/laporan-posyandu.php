<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Laporan Posyandu - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      .laporan-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 2rem;
      }
      
      .filter-group {
        display: flex;
        gap: 1rem;
        align-items: center;
      }
      
      .filter-item {
        min-width: 160px;
      }

      .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
      }

      .report-card {
        padding: 1.5rem;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid var(--glass-border);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
      }

      .report-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
      }

      .card-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(16, 185, 129, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        margin-bottom: 1.25rem;
      }

      .card-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
      }

      .card-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--text-secondary);
      }

      .table-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
      }

      .btn-export-group {
        display: flex;
        gap: 0.75rem;
      }

      .btn-export {
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
      }

      .btn-pdf { background: rgba(16, 185, 129, 0.1); color: var(--primary); border: 1px solid rgba(16, 185, 129, 0.2); }
      .btn-excel { background: #10b981; color: white; }

      .btn-pdf:hover { background: var(--primary); color: white; }
      .btn-excel:hover { background: #059669; }

      /* Animations */
      @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .report-card {
        animation: fadeInUp 0.5s ease backwards;
      }
      .report-card:nth-child(1) { animation-delay: 0.1s; }
      .report-card:nth-child(2) { animation-delay: 0.2s; }
      .report-card:nth-child(3) { animation-delay: 0.3s; }

      .glass-panel {
        animation: fadeInUp 0.6s ease backwards;
        animation-delay: 0.4s;
      }

      #tableLaporan {
        opacity: 0;
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        transform: translateY(15px);
      }

      #tableLaporan.loaded {
        opacity: 1;
        transform: translateY(0);
      }
      
      .glass-table tr {
        transition: all 0.2s ease;
      }
      
      .glass-table tr:hover {
        background: rgba(16, 185, 129, 0.03) !important;
        transform: scale(1.002);
      }
      
      /* Zen Dropdown Fix & Polish */
      .zen-dropdown { position: relative; width: 100%; cursor: pointer; user-select: none; }
      .zen-dropdown-trigger {
        display: flex; justify-content: space-between; align-items: center;
        padding: 0.75rem 1rem; background: #fff; border: 1px solid var(--glass-border);
        border-radius: 12px; color: var(--text-primary); font-size: 0.85rem; font-weight: 500;
        transition: all 0.3s ease;
      }
      .zen-dropdown-trigger:hover { border-color: var(--primary); background: rgba(16, 185, 129, 0.02); }
      
      .zen-dropdown-menu {
        position: absolute; top: calc(100% + 12px); left: 0; width: 100%; 
        background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border); border-radius: 14px; padding: 0.5rem;
        z-index: 1000; box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        
        /* Smooth Animation Setup */
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px) scale(0.95);
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        pointer-events: none;
      }
      
      .zen-dropdown.active .zen-dropdown-menu { 
        opacity: 1; 
        visibility: visible; 
        transform: translateY(0) scale(1);
        pointer-events: all;
      }
      
      .zen-option {
        padding: 0.7rem 1rem; border-radius: 8px; font-size: 0.85rem; color: var(--text-secondary);
        transition: all 0.2s;
      }
      .zen-option:hover { background: rgba(16, 185, 129, 0.08); color: var(--primary); }
      .zen-option.selected { background: rgba(16, 185, 129, 0.1); color: var(--primary); font-weight: 700; }
      
      .filter-item { min-width: 180px; }
      .filter-group { align-items: flex-end; }

      @media (max-width: 1024px) {
        .summary-grid, .charts-grid { grid-template-columns: 1fr; }
      }

      @media print {
        @page { size: portrait; margin: 1.5cm; }
        body { background: white !important; color: black !important; }
        .sidebar, .laporan-header, .btn-export-group, .summary-grid { display: none !important; }
        .main-content { padding: 0 !important; margin: 0 !important; width: 100% !important; background: white !important; }
        .dashboard-wrapper { display: block !important; }
        .glass-panel { box-shadow: none !important; border: none !important; padding: 0 !important; }
        .glass-table { width: 100% !important; border-collapse: collapse !important; border: 1px solid #000 !important; margin-top: 1rem; }
        .glass-table th, .glass-table td { border: 1px solid #000 !important; color: #000 !important; padding: 6px 10px !important; font-size: 10pt !important; }
        .glass-table th { background: #f0f0f0 !important; -webkit-print-color-adjust: exact; }
        
        .print-only { display: block !important; }
        .no-print { display: none !important; }
        
        .status-badge, .stunting-badge { background: none !important; color: black !important; padding: 0 !important; border: none !important; font-weight: normal !important; }
      }

      .print-only { display: none; }
      
      .print-header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 1.5rem; padding-bottom: 0.5rem; }
      .print-header h1 { font-size: 1.5rem; margin-bottom: 0.2rem; text-transform: uppercase; }
      .print-header p { font-size: 0.9rem; margin-bottom: 0.2rem; }
      
      .print-summary { display: flex; justify-content: space-between; margin-bottom: 1rem; font-weight: bold; border: 1px solid #000; padding: 0.75rem; }
      
      .print-signature { margin-top: 3rem; display: flex; justify-content: flex-end; }
      .signature-box { text-align: center; width: 250px; }
    </style>
  </head>

  <body>
    <div class="dashboard-wrapper">
      <!-- Sidebar -->
      <?php include 'components/sidebar.php'; ?>

      <!-- Main Content -->
      <main class="main-content">
        <!-- PRINT ONLY SECTION -->
        <div class="print-only">
          <div class="print-header">
            <h1>Laporan Bulanan Posyandu</h1>
            <p>Desa Windusengkahan, Kecamatan Kuningan, Kabupaten Kuningan</p>
            <p id="printPeriodDisplay">Periode: -</p>
          </div>
          
          <div class="print-summary">
            <div>Wilayah: <span id="printLingkungan">Semua Wilayah</span></div>
            <div>Balita Ditimbang: <span id="printDitimbang">0</span></div>
            <div>Status Waspada: <span id="printWaspada">0</span></div>
          </div>
        </div>

        <header class="laporan-header">
          <div>
            <h2 style="font-weight: 800; color: var(--text-primary); font-size: 1.8rem; letter-spacing: -0.02em;">Analisis Gizi Posyandu</h2>
            <p style="color: var(--text-secondary); margin-top: 0.25rem;">Monitor perkembangan balita secara visual dan akurat</p>
          </div>
          
          <div class="filter-group">
            <div class="filter-item">
                <label style="display:block; font-size: 0.65rem; font-weight:800; color:var(--text-secondary); text-transform:uppercase; margin-bottom:0.4rem; letter-spacing: 0.05em;">Lingkungan</label>
                <div class="zen-dropdown" id="filterLingkungan">
                  <div class="zen-dropdown-trigger">
                    <span class="selected-text">Semua Wilayah</span>
                    <span class="arrow">▼</span>
                  </div>
                  <div class="zen-dropdown-menu">
                    <div class="zen-option selected" data-value="all">Semua Wilayah</div>
                    <div class="zen-option" data-value="Lingkungan Subur">Lingkungan Subur</div>
                    <div class="zen-option" data-value="Lingkungan Mukti">Lingkungan Mukti</div>
                  </div>
                </div>
            </div>

            <div class="filter-item">
                <label style="display:block; font-size: 0.65rem; font-weight:800; color:var(--text-secondary); text-transform:uppercase; margin-bottom:0.4rem; letter-spacing: 0.05em;">Bulan</label>
                <div class="zen-dropdown" id="filterBulan">
                  <div class="zen-dropdown-trigger">
                    <span class="selected-text"><?php echo date('F'); ?></span>
                    <span class="arrow">▼</span>
                  </div>
                  <div class="zen-dropdown-menu">
                    <?php
                    $months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                    foreach($months as $i => $m) {
                        $val = str_pad($i + 1, 2, "0", STR_PAD_LEFT);
                        $sel = ($val == date('m')) ? 'selected' : '';
                        echo "<div class='zen-option $sel' data-value='$val'>$m</div>";
                    }
                    ?>
                  </div>
                </div>
            </div>

            <div class="filter-item">
                <label style="display:block; font-size: 0.65rem; font-weight:800; color:var(--text-secondary); text-transform:uppercase; margin-bottom:0.4rem; letter-spacing: 0.05em;">Tahun</label>
                <div class="zen-dropdown" id="filterTahun">
                  <div class="zen-dropdown-trigger">
                    <span class="selected-text"><?php echo date('Y'); ?></span>
                    <span class="arrow">▼</span>
                  </div>
                  <div class="zen-dropdown-menu">
                    <div class="zen-option selected" data-value="2026">2026</div>
                    <div class="zen-option" data-value="2025">2025</div>
                    <div class="zen-option" data-value="2024">2024</div>
                  </div>
                </div>
            </div>

            <button class="btn-export btn-excel" style="align-self: flex-end; height: 42px; padding: 0 1.5rem; background: var(--primary); color: white;" onclick="loadLaporanData()">
               Cari Data
            </button>
          </div>
        </header>

        <!-- Summary Cards -->
        <div class="summary-grid">
          <div class="report-card">
            <div class="card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div class="card-value" id="countDitimbang">0</div>
            <div class="card-label">Balita Ditimbang</div>
          </div>
          
          <div class="report-card">
            <div class="card-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            </div>
            <div class="card-value" id="countBermasalah" style="color: #ef4444;">0</div>
            <div class="card-label">Status Waspada</div>
          </div>

          <div class="report-card">
            <div class="card-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="card-value" id="cakupanLayanan" style="color: #3b82f6;">0%</div>
            <div class="card-label">Cakupan Layanan</div>
          </div>
        </div>

        <!-- Table -->
        <div class="glass-panel" style="padding: 1.5rem;">
          <div class="table-actions">
            <div>
              <h3 class="card-title" style="margin-bottom: 0.5rem">Tabel Rekapitulasi Balita</h3>
              <p style="font-size: 0.8rem; color: var(--text-secondary); padding-left: 1.25rem;">Detail status gizi setiap anak</p>
            </div>
            <div class="btn-export-group">
              <button class="btn-export btn-pdf" onclick="window.print()">
                Cetak PDF
              </button>
              <button class="btn-export btn-excel" onclick="exportExcel()">
                Export Excel
              </button>
            </div>
          </div>

          <table class="glass-table" id="tableLaporan">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Balita</th>
                <th>Umur (Bln)</th>
                <th>BB (kg)</th>
                <th>TB (cm)</th>
                <th>Status Gizi</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody id="laporanTableBody">
                <!-- Data populated by JS -->
            </tbody>
          </table>
          
          <!-- PRINT ONLY SIGNATURE -->
          <div class="print-only">
            <div class="print-signature">
              <div class="signature-box">
                <p>Windusengkahan, <span id="printDateNow"></span></p>
                <p style="margin-bottom: 5rem">Ketua Posyandu,</p>
                <p><strong>( __________________________ )</strong></p>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        initZenDropdowns();
        loadLaporanData();
      });

      function initZenDropdowns() {
        document.querySelectorAll('.zen-dropdown').forEach(dropdown => {
          const trigger = dropdown.querySelector('.zen-dropdown-trigger');
          const options = dropdown.querySelectorAll('.zen-option');

          trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            document.querySelectorAll('.zen-dropdown').forEach(d => { if(d !== dropdown) d.classList.remove('active'); });
            dropdown.classList.toggle('active');
          });

          options.forEach(opt => {
            opt.addEventListener('click', () => {
              options.forEach(o => o.classList.remove('selected'));
              opt.classList.add('selected');
              trigger.querySelector('.selected-text').innerText = opt.innerText;
              dropdown.classList.remove('active');
              loadLaporanData();
            });
          });
        });

        document.addEventListener('click', () => {
          document.querySelectorAll('.zen-dropdown').forEach(d => d.classList.remove('active'));
        });
      }

      async function loadLaporanData() {
        const table = document.getElementById("tableLaporan");
        table.classList.remove('loaded');

        const bln = document.querySelector("#filterBulan .zen-option.selected").dataset.value;
        const thn = document.querySelector("#filterTahun .zen-option.selected").dataset.value;
        const ling = document.querySelector("#filterLingkungan .zen-option.selected").dataset.value;

        // Update print fields
        const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        document.getElementById("printPeriodDisplay").textContent = `Periode: ${months[parseInt(bln) - 1]} ${thn}`;
        document.getElementById("printLingkungan").textContent = ling === 'all' ? 'Semua Wilayah' : ling;
        const now = new Date();
        document.getElementById("printDateNow").textContent = `${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

        try {
          const response = await fetch(`../api/laporan-stats.php?bulan=${bln}&tahun=${thn}&lingkungan=${ling}`);
          const res = await response.json();

          // Summary Stats
          document.getElementById("countDitimbang").textContent = res.count_ditimbang;
          document.getElementById("countBermasalah").textContent = res.count_bermasalah;
          document.getElementById("cakupanLayanan").textContent = res.cakupan_layanan + "%";
          
          // Also for print
          document.getElementById("printDitimbang").textContent = res.count_ditimbang;
          document.getElementById("printWaspada").textContent = res.count_bermasalah;

          // Table Data
          const tbody = document.getElementById("laporanTableBody");
          if (res.table_data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding: 3rem; color: var(--text-secondary);">Tidak ada data ditemukan untuk periode ini</td></tr>';
          } else {
            tbody.innerHTML = res.table_data.map((d, i) => {
              const statusText = (d.status_gizi === '0' || !d.status_gizi) ? 'Belum Diisi' : d.status_gizi;
              const statusClass = statusText === 'Belum Diisi' ? 'status-warning' : (statusText.includes('Normal') ? 'status-normal' : 'status-danger');
              
              return `
                <tr style="animation: fadeInUp 0.4s ease backwards; animation-delay: ${0.1 + (i * 0.05)}s">
                  <td>${i + 1}</td>
                  <td style="font-weight: 700;">${d.nama_balita}</td>
                  <td>${d.umur_bulan} bln</td>
                  <td style="font-weight: 700;">${d.berat_badan}</td>
                  <td style="font-weight: 700;">${d.tinggi_badan}</td>
                  <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                  <td><span class="stunting-badge ${d.stunting === 'Ya' ? 'stunting-ya' : 'stunting-tidak'}">${d.stunting === 'Ya' ? 'Perhatian Khusus' : 'Sehat'}</span></td>
                </tr>
              `;
            }).join('');
          }
          
          table.classList.add('loaded');
        } catch (error) {
          console.error('Failed to load data:', error);
          table.classList.add('loaded');
        }
      }

      function exportExcel() {
        alert('Fitur Excel sedang dijana...');
      }
    </script>
    <style>
      .status-badge { padding: 0.35rem 0.75rem; border-radius: 8px; font-weight: 600; font-size: 0.75rem; display: inline-block; }
      .status-normal { background: rgba(16, 185, 129, 0.1); color: #10b981; }
      .status-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
      .status-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
      .stunting-badge { padding: 0.35rem 0.75rem; border-radius: 8px; font-weight: 700; font-size: 0.75rem; display: inline-block; }
      .stunting-ya { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
      .stunting-tidak { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    </style>
  </body>
</html>
