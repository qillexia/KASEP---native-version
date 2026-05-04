<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Pemeriksaan - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
      .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1rem;
        margin-top: 0.5rem;
      }
      
      .balita-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 14px;
        padding: 1.1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
      }
      
      .balita-card:hover {
        background: var(--glass-bg);
        border-color: rgba(16, 185, 129, 0.3);
      }
      
      .balita-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
      }
      
      .avatar-laki { 
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
      }
      
      .avatar-perempuan { 
        background: rgba(236, 72, 153, 0.15);
        color: #f472b6;
      }

      .balita-details { flex: 1; }
      
      .balita-name { 
        font-weight: 600; 
        font-size: 1rem; 
        color: var(--text-primary);
        margin-bottom: 0.1rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      
      .balita-meta { 
        font-size: 0.75rem; 
        color: var(--text-secondary); 
        display: flex; 
        flex-direction: column;
        gap: 0.1rem;
      }
      .balita-meta strong { color: var(--text-secondary); font-weight: 600; }
      
      .gender-pill {
        position: absolute;
        bottom: 0.7rem;
        right: 0.8rem;
        font-size: 0.65rem;
        font-weight: 800;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
      }
      .pill-laki { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.1); }
      .pill-perempuan { background: rgba(236, 72, 153, 0.1); color: #ec4899; border: 1px solid rgba(236, 72, 153, 0.1); }
      
      .search-wrapper {
        position: relative;
        max-width: 400px;
        margin-bottom: 1rem;
      }
      .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        pointer-events: none;
      }
      .premium-search {
        padding-left: 2.8rem !important;
        border-radius: 6px !important;
        height: 48px;
        background: var(--glass-bg) !important;
        border: 1px solid var(--glass-border) !important;
        font-size: 1rem !important;
      }
      .premium-search:focus {
        border-color: #06b6d4 !important;
        background: var(--glass-bg) !important;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.1) !important;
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
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
      }
      .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
      .close-btn { cursor: pointer; color: var(--text-secondary); font-size: 1.5rem; }
      .close-btn:hover { color: var(--danger); }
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
            <h2 style="font-weight: 600">Riwayat & Grafik KMS</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">Pantau pertumbuhan balita melalui grafik KMS digital.</p>
          </div>
        </header>

        <div class="glass-panel" style="padding: 1.5rem; margin-top: 1.5rem; min-height: 500px;">
          <div class="search-wrapper">
             <div class="search-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
             </div>
             <input type="text" id="searchBalita" class="glass-input premium-search" placeholder="Cari nama balita..." />
          </div>
          <div class="cards-container" id="balitaCardsContainer">
            <!-- Cards diload JS -->
          </div>
        </div>
      </main>
    </div>

    <!-- Modal Riwayat -->
    <div class="modal-overlay" id="modalRiwayat">
      <div class="modal-content glass-panel">
        <div class="modal-header">
          <h3 id="modalTitle">Grafik KMS Balita</h3>
          <span class="close-btn" onclick="closeModal()">&times;</span>
        </div>
        <div style="background: white; padding: 1rem; border-radius: 8px;">
            <canvas id="kmsChart" width="400" height="200"></canvas>
        </div>
        <div style="margin-top: 1.5rem; overflow-x: auto;">
          <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
              <tr style="border-bottom: 1px solid var(--glass-border);">
                <th style="padding: 0.5rem;">Tgl Periksa</th>
                <th style="padding: 0.5rem;">Umur (Bln)</th>
                <th style="padding: 0.5rem;">Berat (kg)</th>
                <th style="padding: 0.5rem;">Tinggi (cm)</th>
                <th style="padding: 0.5rem;">Tensi</th>
              </tr>
            </thead>
            <tbody id="tableRiwayatBody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      let allBalita = [];
      let currentChart = null;

      // Mock Data Standar WHO 0-24 Bulan (Simplified)
      // Kita akan extrapolate data ini secara dinamis hingga 60 bulan agar garis tidak terputus.
      const whoBoysBase = {
        sd3neg: [2.1, 2.9, 3.8, 4.4, 4.9, 5.3, 5.7, 5.9, 6.2, 6.4, 6.6, 6.8, 6.9, 7.1, 7.2, 7.4, 7.5, 7.7, 7.8, 8.0, 8.1, 8.2, 8.4, 8.5, 8.6],
        sd2neg: [2.5, 3.4, 4.3, 5.0, 5.6, 6.0, 6.4, 6.7, 6.9, 7.1, 7.4, 7.6, 7.7, 7.9, 8.1, 8.3, 8.4, 8.6, 8.8, 8.9, 9.1, 9.2, 9.4, 9.5, 9.7],
        median: [3.3, 4.5, 5.6, 6.4, 7.0, 7.5, 7.9, 8.3, 8.6, 8.9, 9.2, 9.4, 9.6, 9.9, 10.1, 10.3, 10.5, 10.7, 10.9, 11.1, 11.3, 11.5, 11.8, 12.0, 12.2],
        sd2pos: [4.4, 5.8, 7.1, 8.0, 8.7, 9.3, 9.8, 10.3, 10.7, 11.0, 11.4, 11.7, 12.0, 12.3, 12.6, 12.8, 13.1, 13.4, 13.7, 13.9, 14.2, 14.5, 14.7, 15.0, 15.3],
        sd3pos: [5.0, 6.6, 8.0, 9.0, 9.7, 10.4, 10.9, 11.4, 11.9, 12.3, 12.7, 13.0, 13.3, 13.7, 14.0, 14.3, 14.6, 15.0, 15.3, 15.6, 15.9, 16.2, 16.5, 16.8, 17.1]
      };
      
      const whoGirlsBase = {
        sd3neg: [2.0, 2.7, 3.4, 4.0, 4.4, 4.8, 5.1, 5.3, 5.6, 5.8, 5.9, 6.1, 6.3, 6.4, 6.6, 6.7, 6.9, 7.0, 7.2, 7.3, 7.5, 7.6, 7.8, 7.9, 8.1],
        sd2neg: [2.4, 3.2, 3.9, 4.5, 5.0, 5.4, 5.7, 6.0, 6.3, 6.5, 6.7, 6.9, 7.0, 7.2, 7.4, 7.6, 7.7, 7.9, 8.1, 8.2, 8.4, 8.6, 8.7, 8.9, 9.0],
        median: [3.2, 4.2, 5.1, 5.8, 6.4, 6.9, 7.3, 7.6, 7.9, 8.2, 8.5, 8.7, 8.9, 9.2, 9.4, 9.6, 9.8, 10.0, 10.2, 10.4, 10.6, 10.9, 11.1, 11.3, 11.5],
        sd2pos: [4.2, 5.5, 6.6, 7.5, 8.2, 8.8, 9.3, 9.8, 10.2, 10.5, 10.9, 11.2, 11.5, 11.8, 12.1, 12.4, 12.6, 12.9, 13.2, 13.5, 13.7, 14.0, 14.3, 14.6, 14.8],
        sd3pos: [4.8, 6.2, 7.5, 8.5, 9.3, 10.0, 10.5, 11.0, 11.5, 11.9, 12.3, 12.6, 13.0, 13.3, 13.6, 14.0, 14.3, 14.6, 15.0, 15.3, 15.6, 15.9, 16.2, 16.5, 16.8]
      };

      // Extrapolate helper up to 60 months
      function extrapolateWHO(baseObj) {
        let result = { months: Array.from({length: 61}, (_, i) => i) };
        for (const key in baseObj) {
          let arr = [...baseObj[key]];
          let diff = arr[24] - arr[23]; // avg growth per month at the end
          for (let i = 25; i <= 60; i++) {
            arr.push(parseFloat((arr[i-1] + diff).toFixed(1)));
          }
          result[key] = arr;
        }
        return result;
      }

      const whoBoys = extrapolateWHO(whoBoysBase);
      const whoGirls = extrapolateWHO(whoGirlsBase);

      document.addEventListener("DOMContentLoaded", () => {
        loadBalitaCards();
      });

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
        const container = document.getElementById("balitaCardsContainer");
        container.innerHTML = "";
        data.forEach(b => {
          const card = document.createElement('div');
          card.className = "balita-card";
          
          const ageMonths = hitungUmurBulan(b.tgl_lahir);
          const initial = b.nama_balita.charAt(0);
          const isLaki = b.jenis_kelamin.toLowerCase() === 'laki-laki';
          
          card.innerHTML = `
            <div class="gender-pill ${isLaki ? 'pill-laki' : 'pill-perempuan'}">
                ${isLaki ? 'L' : 'P'}
            </div>
            <div class="balita-avatar ${isLaki ? 'avatar-laki' : 'avatar-perempuan'}">
                ${initial}
            </div>
            <div class="balita-details">
                <div class="balita-name">${b.nama_balita}</div>
                <div class="balita-meta">
                    <span>Usia: <strong>${ageMonths} Bulan</strong></span>
                    <span>Alamat: ${b.alamat || '-'}</span>
                </div>
            </div>
          `;
          
          card.onclick = () => openRiwayat(b.id_balita, b.nama_balita, b.jenis_kelamin, b.tgl_lahir);
          container.appendChild(card);
        });
      }

      document.getElementById('searchBalita').addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        const filtered = allBalita.filter(b => b.nama_balita.toLowerCase().includes(query));
        renderCards(filtered);
      });

      async function openRiwayat(id, nama, jk, tglLahir) {
        document.getElementById('modalTitle').textContent = `Riwayat KMS: ${nama}`;
        document.getElementById('modalRiwayat').style.display = 'flex';

        try {
          const response = await fetch(`../api/pemeriksaan.php?id_balita=${id}`);
          if (response.ok) {
            const data = await response.json();
            renderTable(data, tglLahir);
            renderChart(data, jk, tglLahir);
          }
        } catch (err) {
          console.error(err);
        }
      }

      function closeModal() {
        document.getElementById('modalRiwayat').style.display = 'none';
      }

      function getAgeInMonthsObj(birthDateStr, checkDateStr) {
        const birthDate = new Date(birthDateStr);
        const checkDate = new Date(checkDateStr);
        const diffTime = checkDate - birthDate;
        const diffDays = diffTime / (1000 * 60 * 60 * 24);
        const months = diffDays / 30.4375;
        return months <= 0 ? 0 : Math.round(months);
      }

      function renderTable(data, tglLahir) {
        const tbody = document.getElementById('tableRiwayatBody');
        tbody.innerHTML = '';
        data.forEach(p => {
          const age = getAgeInMonthsObj(tglLahir, p.tgl_periksa);
          const tr = document.createElement('tr');
          tr.style.borderBottom = "1px solid var(--glass-border)";
          tr.innerHTML = `
            <td style="padding: 0.5rem;">${p.tgl_periksa}</td>
            <td style="padding: 0.5rem;">${age}</td>
            <td style="padding: 0.5rem;">${p.berat_badan}</td>
            <td style="padding: 0.5rem;">${p.tinggi_badan}</td>
            <td style="padding: 0.5rem;">${p.tekanan_darah || '-'}</td>
          `;
          tbody.appendChild(tr);
        });
      }

      function renderChart(historyData, jk, tglLahir) {
        if (currentChart) {
          currentChart.destroy();
        }

        const ctx = document.getElementById('kmsChart').getContext('2d');
        const standardData = jk.toLowerCase() === 'laki-laki' ? whoBoys : whoGirls;
        
        // Prepare patient data points
        const patientDataPoints = historyData.map(p => {
          return {
            x: getAgeInMonthsObj(tglLahir, p.tgl_periksa),
            y: parseFloat(p.berat_badan)
          };
        }).sort((a,b) => a.x - b.x); // Sort by age ascending

        // Calculate colors for each point
        let pointColors = [];
        patientDataPoints.forEach(pt => {
            let m = Math.round(pt.x);
            if(m > 60) m = 60;
            if(m < 0) m = 0;
            
            let w = pt.y;
            let sd3p = standardData.sd3pos[m];
            let sd2p = standardData.sd2pos[m];
            let sd2n = standardData.sd2neg[m];
            let sd3n = standardData.sd3neg[m];
            
            if (w > sd3p) {
                pointColors.push('#ef4444'); // Merah (Obesitas)
            } else if (w > sd2p) {
                pointColors.push('#eab308'); // Kuning (Risiko Lebih)
            } else if (w >= sd2n && w <= sd2p) {
                pointColors.push('#22c55e'); // Hijau (Normal)
            } else if (w >= sd3n && w < sd2n) {
                pointColors.push('#eab308'); // Kuning (Gizi Kurang)
            } else {
                pointColors.push('#ef4444'); // Merah (Gizi Buruk)
            }
        });

        // Determine max X for axis (at least 60 months)
        const patientMaxX = patientDataPoints.length > 0 ? Math.max(...patientDataPoints.map(pt => pt.x)) : 0;
        const xAxisMax = Math.max(60, Math.ceil(patientMaxX));

        currentChart = new Chart(ctx, {
          type: 'line',
          data: {
            labels: Array.from({length: xAxisMax + 1}, (_, i) => i),
            datasets: [
              {
                label: 'Pasien (Berat Badan)',
                data: patientDataPoints,
                borderColor: '#0f172a',
                backgroundColor: pointColors,
                pointBorderColor: '#ffffff', // Putih agar lebih kontras
                pointBorderWidth: 2,
                borderWidth: 3,
                pointRadius: 7, // Perbesar sedikit agar terlihat jelas
                pointHoverRadius: 9,
                fill: false,
                tension: 0.1,
                zIndex: 10,
                showLine: true,
                spanGaps: true
              },
              {
                label: '+3 SD (Obesitas)',
                data: standardData.sd3pos,
                borderColor: 'rgba(239, 68, 68, 0.5)',
                borderWidth: 1,
                pointRadius: 0,
                fill: false
              },
              {
                label: '+2 SD',
                data: standardData.sd2pos,
                borderColor: 'rgba(234, 179, 8, 0.5)',
                borderWidth: 1,
                pointRadius: 0,
                fill: false
              },
              {
                label: 'Median (Normal)',
                data: standardData.median,
                borderColor: 'rgba(34, 197, 94, 0.8)',
                borderWidth: 2,
                pointRadius: 0,
                fill: false
              },
              {
                label: '-2 SD',
                data: standardData.sd2neg,
                borderColor: 'rgba(234, 179, 8, 0.5)',
                borderWidth: 1,
                pointRadius: 0,
                fill: false
              },
              {
                label: '-3 SD (Gizi Buruk)',
                data: standardData.sd3neg,
                borderColor: 'rgba(239, 68, 68, 0.5)',
                borderWidth: 1,
                pointRadius: 0,
                fill: false
              }
            ]
          },
          options: {
            responsive: true,
            scales: {
              x: {
                type: 'linear',
                title: { display: true, text: 'Umur (Bulan)' },
                min: 0,
                max: xAxisMax,
                ticks: { stepSize: 1 }
              },
              y: {
                title: { display: true, text: 'Berat Badan (kg)' },
                min: 0,
                max: 20
              }
            },
            plugins: {
              title: {
                display: true,
                text: 'Kurva Pertumbuhan KMS (Berat Badan menurut Umur)'
              }
            }
          }
        });
      }
    </script>
  </body>
</html>
