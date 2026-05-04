<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mulai Kuis - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      .breadcrumbs {
          margin-bottom: 2rem;
          color: var(--text-secondary);
          font-size: 0.85rem;
          text-transform: uppercase;
          letter-spacing: 0.05em;
      }
      .breadcrumbs span {
          cursor: pointer;
          transition: color 0.2s;
      }
      .breadcrumbs span:hover {
          color: var(--accent-glow);
      }
      
      /* Optimized Paket Card - More Compact */
      .paket-card {
          background: linear-gradient(145deg, var(--glass-border) 0%, var(--glass-border) 100%);
          border: 1px solid var(--glass-border);
          border-radius: 16px;
          padding: 1.1rem 1.5rem;
          margin-bottom: 0.85rem;
          display: flex;
          justify-content: space-between;
          align-items: center;
          transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
          cursor: pointer;
          position: relative;
          overflow: hidden;
      }
      .paket-card:hover {
          transform: translateX(6px);
          background: var(--glass-border);
          border-color: var(--accent-glow);
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      }
      .paket-card h4 {
          font-size: 1.05rem;
          font-weight: 700;
          color: var(--text-primary);
          margin-bottom: 0.25rem;
      }
      .paket-card p {
          color: var(--text-secondary);
          font-size: 0.8rem;
          max-width: 85%;
          line-height: 1.4;
      }
      .arrow-circle {
          width: 34px;
          height: 34px;
          background: rgba(6, 182, 212, 0.1);
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          color: var(--accent-glow);
          transition: all 0.3s ease;
          border: 1px solid rgba(6, 182, 212, 0.2);
      }
      .paket-card:hover .arrow-circle {
          background: var(--accent-glow);
          color: white;
          transform: translateX(5px);
      }

      /* Premium Kuis Card - Scaled Down */
      .kuis-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 2rem;
        max-width: 720px;
        margin: 0 auto;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
      }
      .progress-bar {
        height: 6px;
        background: rgba(255,255,255,0.05);
        border-radius: 20px;
        margin-bottom: 2rem;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
      }
      .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--accent-glow), #06b6d4);
        width: 0%;
        transition: width 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 0 10px var(--accent-glow);
      }
      .soal-text {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 1rem;
        line-height: 1.5;
        color: var(--text-primary);
      }
      .soal-gambar {
        max-width: 100%;
        max-height: 220px;
        border-radius: 6px;
        margin-bottom: 1rem;
        border: 1px solid rgba(255,255,255,0.1);
      }
      .opsi-btn {
        display: flex;
        align-items: center;
        width: 100%;
        text-align: left;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.08);
        padding: 0.9rem 1.25rem;
        border-radius: 6px;
        margin-bottom: 0.75rem;
        color: #cbd5e1;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
      }
      .opsi-btn:hover {
        background: var(--glass-border);
        border-color: rgba(6, 182, 212, 0.3);
        transform: scale(1.005);
      }
      .opsi-btn.selected {
        background: linear-gradient(135deg, var(--accent-glow), #0891b2);
        color: white;
        border-color: transparent;
        box-shadow: 0 6px 15px rgba(6, 182, 212, 0.2);
      }
      .opsi-prefix {
        width: 28px;
        height: 28px;
        background: rgba(255,255,255,0.05);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--accent-glow);
      }
      .opsi-btn.selected .opsi-prefix {
        background: rgba(255,255,255,0.2);
        color: white;
      }
      
      /* Result Screen - Compact */
      .score-board {
        text-align: center;
        padding: 1rem 0;
      }
      .score-container {
        position: relative;
        width: 160px;
        height: 160px;
        margin: 0 auto 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .score-circle-outer {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 2px dashed rgba(6, 182, 212, 0.2);
        animation: spin 20s linear infinite;
      }
      @keyframes spin { 100% { transform: rotate(360deg); } }
      .score-circle {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0f172a, #1e293b);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 3.2rem;
        font-weight: 800;
        border: 3px solid var(--accent-glow);
        box-shadow: 0 0 30px rgba(6, 182, 212, 0.4);
        color: white;
        z-index: 2;
      }
      .score-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        color: var(--accent-glow);
        margin-top: -3px;
      }
      .btn-glow {
        background: var(--accent-glow);
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
      }
      .btn-glow:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(6, 182, 212, 0.5);
        filter: brightness(1.1);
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
            <h2 style="font-weight: 600">Kuis Edukasi Orang Tua</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">
              Pilih paket kuis dan uji pemahaman Anda seputar gizi dan kesehatan balita!
            </p>
          </div>
        </header>

        <div style="margin-top: 2rem;">
          
          <div class="breadcrumbs" id="breadcrumbs">
              <span style="color: var(--accent-glow); font-weight: 600;">Daftar Paket Kuis</span>
          </div>

          <!-- State: Package Selection -->
          <div id="paketScreen" class="glass-panel" style="padding: 1.5rem;">
            <h3 class="card-title" style="margin-bottom: 1rem">Pilih Modul Kuis</h3>
            <div id="listPaketContainer">
                <!-- Diload lewat JS -->
            </div>
          </div>

          <!-- State: Loading / Start Kuis -->
          <div id="startScreen" class="kuis-card" style="text-align: center; display: none; padding: 3rem 2rem;">
            <div style="margin-bottom: 1rem; display: inline-flex; width: 60px; height: 60px; background: rgba(6, 182, 212, 0.1); border-radius: 16px; align-items: center; justify-content: center; color: var(--accent-glow); border: 1px solid rgba(6, 182, 212, 0.2);">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            </div>
            <h3 id="startTitle" style="font-size: 1.6rem; font-weight: 800; margin-bottom: 0.75rem; color: var(--text-primary); letter-spacing: -0.02em;">Siap untuk Bermain?</h3>
            <p style="color: var(--text-secondary); margin-bottom: 2.5rem; line-height: 1.6; font-size: 1rem; max-width: 480px; margin-left: auto; margin-right: auto;">
                Uji pengetahuan Anda seputar kesehatan balita melalui paket kuis pilihan Kader Posyandu. Jawab setiap pertanyaan dengan teliti!
            </p>
            <button class="btn btn-glow" style="min-width: 200px;" onclick="startKuis()">Mulai Kuis Sekarang</button>
          </div>

          <!-- State: Playing -->
          <div id="playScreen" class="kuis-card" style="display: none;">
            <div class="progress-bar">
              <div class="progress-fill" id="progressBar"></div>
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem; color: var(--text-secondary); font-size: 0.9rem;">
              <span id="soalCounter">Soal 1 / 10</span>
              <span class="badge" id="tipeBadge">PG</span>
            </div>

            <div id="soalContent">
              <!-- Render by JS -->
            </div>

            <div class="btn-nav-kuis">
              <button class="btn btn-primary" id="btnNext" onclick="nextSoal()">Selanjutnya ➔</button>
            </div>
          </div>

          <!-- State: Result -->
          <div id="resultScreen" class="kuis-card score-board" style="display: none;">
            <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.4rem; color: var(--text-primary);">Kuis Selesai!</h3>
            <p style="color: var(--text-secondary); margin-bottom: 2rem; font-size: 0.9rem;">Terima kasih telah berpartisipasi untuk kesehatan balita.</p>
            
            <div class="score-container">
                <div class="score-circle-outer"></div>
                <div class="score-circle">
                    <span id="finalScore">100</span>
                    <span class="score-label">Skor</span>
                </div>
            </div>

            <h4 id="scoreMessage" style="font-size: 1.15rem; font-weight: 700; margin-bottom: 2rem;">Luar Biasa! Pemahaman Anda sangat baik.</h4>
            
            <button class="btn btn-glow" onclick="backToMenu()">Kembali ke Menu Utama</button>
          </div>

        </div>
      </main>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      let soalList = [];
      let currentIndex = 0;
      let userAnswers = [];
      let activePaketId = null;
      let activePaketTitle = "";

      document.addEventListener("DOMContentLoaded", () => {
        loadDataPaket();
      });

      function backToMenu() {
          activePaketId = null;
          document.getElementById('paketScreen').style.display = 'block';
          document.getElementById('startScreen').style.display = 'none';
          document.getElementById('playScreen').style.display = 'none';
          document.getElementById('resultScreen').style.display = 'none';
          document.getElementById('breadcrumbs').innerHTML = `<span style="color: var(--accent-glow); font-weight: 600;">Daftar Paket Kuis</span>`;
          loadDataPaket();
      }

      async function loadDataPaket() {
        try {
          const res = await fetch("../api/kuis.php?type=paket");
          if (res.ok) {
            const data = await res.json();
            const container = document.getElementById('listPaketContainer');
            container.innerHTML = "";
            if(data.length === 0) {
                container.innerHTML = "<p style='color: var(--text-secondary)'>Belum ada paket kuis. Silakan tunggu update dari Kader.</p>";
            }
            data.forEach((p) => {
              const div = document.createElement("div");
              div.className = "paket-card";
              div.onclick = () => selectPaket(p.id_paket, p.judul, p.total_soal);
              div.innerHTML = `
                <div style="flex: 1;">
                    <h4 style="margin: 0 0 0.5rem 0;">${p.judul}</h4>
                    <p>${p.deskripsi || 'Tidak ada deskripsi'}</p>
                    <div style="margin-top: 1rem; display: flex; align-items: center; gap: 0.75rem;">
                        <span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #34d399; font-weight: 700; border: 1px solid rgba(16, 185, 129, 0.2);">${p.total_soal} Soal</span>
                        <span style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 600;">Modul Edukasi</span>
                    </div>
                </div>
                <div class="arrow-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </div>
              `;
              container.appendChild(div);
            });
          }
        } catch (err) {
          console.error(err);
        }
      }

      async function selectPaket(id_paket, judul, total_soal) {
          if(total_soal == 0) {
              alert("Mohon maaf, paket kuis ini belum memiliki soal.");
              return;
          }
          activePaketId = id_paket;
          activePaketTitle = judul;
          
          document.getElementById('paketScreen').style.display = 'none';
          document.getElementById('startScreen').style.display = 'block';
          document.getElementById('startTitle').textContent = judul;
          
          document.getElementById('breadcrumbs').innerHTML = `
            <span onclick="backToMenu()">Daftar Paket Kuis</span> 
            <span style="margin: 0 0.5rem;">&rsaquo;</span> 
            <span style="color: var(--accent-glow); font-weight: 600;">${judul}</span>
          `;
      }

      async function fetchSoal() {
        try {
          const res = await fetch(`../api/kuis.php?type=soal&id_paket=${activePaketId}`);
          if(res.ok) {
            const data = await res.json();
            // You can randomly shuffle array here if needed
            soalList = data; 
          }
        } catch(e) {
          console.error(e);
        }
      }

      async function startKuis() {
        await fetchSoal();
        if(soalList.length === 0) {
          alert("Gagal memuat soal. Silakan coba lagi.");
          return;
        }
        document.getElementById('startScreen').style.display = 'none';
        document.getElementById('playScreen').style.display = 'block';
        currentIndex = 0;
        userAnswers = new Array(soalList.length).fill(null);
        renderSoal();
      }

      function renderSoal() {
        const soal = soalList[currentIndex];
        const contentDiv = document.getElementById('soalContent');
        
        // Update Progress
        const progressPercent = ((currentIndex) / soalList.length) * 100;
        document.getElementById('progressBar').style.width = progressPercent + '%';
        document.getElementById('soalCounter').textContent = `Soal ${currentIndex + 1} dari ${soalList.length}`;
        document.getElementById('tipeBadge').textContent = soal.tipe_soal === 'pg' ? 'Pilihan Ganda' : 'Essay';
        
        // Build Content
        let html = '';
        if(soal.gambar) {
          html += `<div style="text-align: center;"><img src="../${soal.gambar}" class="soal-gambar" alt="Gambar Soal" /></div>`;
        }
        html += `<div class="soal-text">${soal.pertanyaan}</div>`;

        if(soal.tipe_soal === 'pg') {
          html += `
            <button class="opsi-btn" onclick="selectOpsi('a', this)">
                <div class="opsi-prefix">A</div>
                <span>${soal.opsi_a}</span>
            </button>
            <button class="opsi-btn" onclick="selectOpsi('b', this)">
                <div class="opsi-prefix">B</div>
                <span>${soal.opsi_b}</span>
            </button>
            <button class="opsi-btn" onclick="selectOpsi('c', this)">
                <div class="opsi-prefix">C</div>
                <span>${soal.opsi_c}</span>
            </button>
            <button class="opsi-btn" onclick="selectOpsi('d', this)">
                <div class="opsi-prefix">D</div>
                <span>${soal.opsi_d}</span>
            </button>
          `;
        } else {
          html += `
            <textarea id="essayAnswer" class="glass-input" rows="4" placeholder="Ketikkan jawaban Anda di sini..." style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 14px; padding: 1.5rem; color: white; width: 100%; font-size: 1.05rem;"></textarea>
          `;
        }

        contentDiv.innerHTML = html;

        // Change button text if last question
        if(currentIndex === soalList.length - 1) {
          document.getElementById('btnNext').textContent = "Selesaikan Kuis ✔";
          document.getElementById('btnNext').style.backgroundColor = "var(--success)";
        } else {
          document.getElementById('btnNext').textContent = "Selanjutnya ➔";
          document.getElementById('btnNext').style.backgroundColor = "var(--accent-glow)";
        }
      }

      function selectOpsi(val, el) {
        userAnswers[currentIndex] = val;
        const btns = document.querySelectorAll('.opsi-btn');
        btns.forEach(b => b.classList.remove('selected'));
        el.classList.add('selected');
      }

      function nextSoal() {
        // Save essay answer
        if(soalList[currentIndex].tipe_soal === 'essay') {
          const val = document.getElementById('essayAnswer').value.trim();
          userAnswers[currentIndex] = val;
        }

        // Validate
        if(!userAnswers[currentIndex]) {
          alert("Silakan isi jawaban terlebih dahulu!");
          return;
        }

        if(currentIndex < soalList.length - 1) {
          currentIndex++;
          renderSoal();
        } else {
          finishKuis();
        }
      }

      function finishKuis() {
        document.getElementById('playScreen').style.display = 'none';
        
        let correctCount = 0;
        
        for(let i=0; i<soalList.length; i++) {
          const soal = soalList[i];
          const userAns = userAnswers[i] ? userAnswers[i].toLowerCase() : '';
          
          if(soal.tipe_soal === 'pg') {
            if(userAns === soal.jawaban_benar.toLowerCase()) {
              correctCount++;
            }
          } else {
            const keywords = soal.jawaban_benar.toLowerCase().split(',').map(k => k.trim());
            let isCorrect = false;
            for(let key of keywords) {
              if(key && userAns.includes(key)) {
                isCorrect = true;
                break;
              }
            }
            if(isCorrect) correctCount++;
          }
        }

        const score = Math.round((correctCount / soalList.length) * 100);
        
        document.getElementById('finalScore').textContent = score;
        document.getElementById('resultScreen').style.display = 'block';

        const msgEl = document.getElementById('scoreMessage');
        if(score >= 80) {
          msgEl.textContent = "Luar Biasa! Pemahaman Anda sangat baik.";
          msgEl.style.color = "var(--success)";
        } else if (score >= 60) {
          msgEl.textContent = "Cukup Bagus! Mari tingkatkan lagi pengetahuan tentang kesehatan balita.";
          msgEl.style.color = "var(--warning)";
        } else {
          msgEl.textContent = "Tetap Semangat! Jangan ragu untuk berkonsultasi dengan Kader Posyandu.";
          msgEl.style.color = "var(--danger)";
        }

        // Save to Database
        const userStr = localStorage.getItem('kasep_user');
        if (userStr && activePaketId) {
            const user = JSON.parse(userStr);
            fetch('../api/kuis.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    type: 'hasil',
                    id_user: user.id_user,
                    id_paket: activePaketId,
                    skor: score
                })
            }).catch(err => console.error("Gagal menyimpan hasil", err));
        }
      }
    </script>
  </body>
</html>
