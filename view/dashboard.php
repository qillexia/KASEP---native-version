<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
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
        <style>
          .dashboard-header {
            margin-bottom: 1rem;
          }
          .dashboard-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
            letter-spacing: -0.01em;
          }
          .dashboard-header p {
            font-size: 0.85rem;
            color: var(--text-secondary);
          }
          
          .quick-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
          }
          .stat-card-compact {
            padding: 1.2rem 1rem;
            border-radius: 6px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
          }
          .stat-card-compact:hover {
            border-color: rgba(16, 185, 129, 0.3);
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
          }
          .stat-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
          }
          .stat-value-compact {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-primary);
          }
          .stat-value-alert {
            color: #fb923c; 
          }
          
          .main-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1rem;
          }
          
          .panel-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
          }
          .panel-title::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 14px;
            background: #10b981;
            border-radius: 2px;
          }
          
          .chart-placeholder {
            height: 280px;
            border: 1px dashed var(--glass-border);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.5);
          }
          
          .jadwal-list {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
          }
          .jadwal-item {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid var(--glass-border);
            border-left: 3px solid #10b981;
            transition: all 0.2s;
          }
          .jadwal-item:hover {
            background: rgba(255, 255, 255, 0.9);
          }
          .jadwal-item h4 {
            font-size: 0.85rem;
            color: var(--text-primary);
            margin-bottom: 0.2rem;
            font-weight: 600;
          }
          .jadwal-item p {
            font-size: 0.75rem;
            color: var(--text-secondary);
          }
          
          @media (max-width: 1024px) {
            .quick-stats { grid-template-columns: repeat(2, 1fr); }
            .main-grid { grid-template-columns: 1fr; }
          }
        </style>

        <header class="dashboard-header">
          <h2 id="displaySapaan">Halo, Kader!</h2>
          <p>Monitoring Kesehatan Balita - Kelurahan Windusengkahan</p>
        </header>

        <div class="quick-stats">
          <div class="stat-card-compact">
            <div class="stat-label">Total Balita</div>
            <div class="stat-value-compact" id="statTotalBalita">- Anak</div>
          </div>
          <div class="stat-card-compact" style="border-left: 2px solid rgba(251, 146, 60, 0.5);">
            <div class="stat-label">Status Waspada</div>
            <div class="stat-value-compact stat-value-alert" id="statWaspada">- Anak</div>
          </div>
          <div class="stat-card-compact">
            <div class="stat-label">Timbangan Bulan Ini</div>
            <div class="stat-value-compact" id="statTimbangan">-%</div>
          </div>
          <div class="stat-card-compact">
            <div class="stat-label">Jadwal Terdekat</div>
            <div class="stat-value-compact" id="statJadwal" style="font-size: 0.9rem; line-height: 1.3;">
              Memuat...<br>
              <span style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 400;">-</span>
            </div>
          </div>
        </div>

        <div class="main-grid">
          <div class="glass-panel" style="padding: 1.2rem;">
            <div class="panel-title">Tren Kehadiran Balita (%)</div>
            <div class="chart-placeholder">
              <canvas id="dashboardChart" width="400" height="200" style="width: 100%; height: 100%;"></canvas>
            </div>
            
            <div style="margin-top: 1.5rem;">
                <div class="panel-title">Hasil Kuis Terakhir</div>
                <div id="recentQuizzesList" style="display: flex; flex-direction: column; gap: 0.6rem;">
                    <!-- Data diload lewat JS -->
                </div>
            </div>
          </div>

          <div class="glass-panel" style="padding: 1.2rem;">
            <div class="panel-title">Jadwal Posyandu Mendatang</div>
            <div class="jadwal-list" id="jadwalMendatangList">
              <div style="color: var(--text-secondary); font-size: 0.85rem;">Memuat jadwal...</div>
            </div>
            
            <div style="margin-top: 2rem; padding: 1.2rem; background: rgba(16, 185, 129, 0.05); border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.1);">
                <h4 style="font-size: 0.85rem; color: #10b981; margin-bottom: 0.5rem; font-weight: 700;">💡 Tips Sehat Kader</h4>
                <p style="font-size: 0.75rem; color: var(--text-secondary); line-height: 1.5;">Pastikan orang tua selalu membawa Buku KIA saat pemeriksaan untuk pencatatan gizi yang akurat.</p>
            </div>
          </div>
        </div>
      </main>
    </div>

    <script src="../public/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        loadDashboardStats();
        loadJadwalMendatang();
      });

      async function loadDashboardStats() {
        try {
          // Robust path detection
          const apiPath = window.location.pathname.includes('view/') 
                          ? '../api/dashboard-stats.php' 
                          : 'api/dashboard-stats.php';
          
          console.log("Fetching stats from:", apiPath);
          const response = await fetch(apiPath);
          
          if (!response.ok) {
              throw new Error(`HTTP Error: ${response.status}`);
          }
          
          const text = await response.text();
          console.log("Raw API Response:", text);
          
          let data;
          try {
              data = JSON.parse(text);
          } catch (e) {
              throw new Error("Invalid JSON response from server");
          }

          if (data.error) {
              throw new Error(data.error);
          }

          // Update UI
          document.getElementById("statTotalBalita").textContent = `${data.total_balita} Anak`;
          document.getElementById("statWaspada").textContent = `${data.status_waspada} Anak`;
          document.getElementById("statTimbangan").textContent = `${data.timbangan_persen}%`;
          
          if (data.jadwal_terdekat) {
             document.getElementById("statJadwal").innerHTML = `${data.jadwal_terdekat.nama_posyandu}<br><span style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 400;">${data.jadwal_terdekat.lingkungan}</span>`;
          } else {
             document.getElementById("statJadwal").innerHTML = `Belum Ada<br><span style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 400;">-</span>`;
          }

          // Render Real Chart
          if(data.chart_data && data.chart_data.length > 0) {
              renderRealChart(data.chart_data);
          }

          // Render Recent Quizzes
          const quizList = document.getElementById("recentQuizzesList");
          if(quizList) {
              quizList.innerHTML = "";
              if(!data.recent_quizzes || data.recent_quizzes.length === 0) {
                  quizList.innerHTML = "<p style='color: var(--text-secondary); font-size: 0.8rem;'>Belum ada aktivitas kuis.</p>";
              } else {
                  data.recent_quizzes.forEach(q => {
                      const div = document.createElement("div");
                      div.style = "display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0.8rem; background: rgba(255,255,255,0.02); border-radius: 8px; border: 1px solid rgba(255,255,255,0.04);";
                      div.innerHTML = `
                          <div style="font-size: 0.85rem; color: var(--text-primary);">
                              <strong>${q.username}</strong> <span style="color: var(--text-secondary); font-size: 0.75rem;">di ${q.judul}</span>
                          </div>
                          <div style="color: #10b981; font-weight: 700; font-size: 0.85rem;">${q.skor}</div>
                      `;
                      quizList.appendChild(div);
                  });
              }
          }
        } catch (err) {
          console.error("Dashboard Load Error:", err);
          // Temporary alert for debugging on user side
          // alert("Gagal sinkron data: " + err.message);
        }
      }

      async function loadJadwalMendatang() {
        try {
          const response = await fetch("../api/jadwal.php");
          if (response.ok) {
            const data = await response.json();
            const list = document.getElementById("jadwalMendatangList");
            list.innerHTML = "";
            data.slice(0, 3).forEach((j, index) => {
               const dateObj = new Date(j.tgl_pelaksanaan);
               const tglStr = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
               const div = document.createElement("div");
               div.className = "jadwal-item";
               if(index > 0) div.style.borderLeftColor = "rgba(255, 255, 255, 0.1)";
               div.innerHTML = `<h4>${j.nama_posyandu}</h4><p>${j.lingkungan} &bull; ${tglStr}</p>`;
               list.appendChild(div);
            });
          }
        } catch(err) {
           console.error("Gagal load jadwal:", err);
        }
      }

      function renderRealChart(data) {
         const ctx = document.getElementById('dashboardChart');
         if(!ctx) return;
         
         const labels = data.map(d => d.label);
         const values = data.map(d => d.value);

         new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
               labels: labels,
               datasets: [{
                  label: 'Kehadiran (%)',
                  data: values,
                  borderColor: '#10b981',
                  backgroundColor: 'rgba(16, 185, 129, 0.1)',
                  fill: true,
                  tension: 0.4,
                  pointRadius: 4,
                  pointBackgroundColor: '#10b981'
               }]
            },
            options: {
               responsive: true,
               maintainAspectRatio: false,
               plugins: { legend: { display: false } },
               scales: {
                  y: { 
                      beginAtZero: true, 
                      max: 100,
                      grid: { color: 'rgba(255,255,255,0.05)' },
                      ticks: { color: 'var(--text-secondary)', font: { size: 10 } }
                  },
                  x: { 
                      grid: { display: false },
                      ticks: { color: 'var(--text-secondary)', font: { size: 10 } }
                  }
               }
            }
         });
      }
    </script>
  </body>
</html>
