<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kelola Kuis Edukatif - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
        .breadcrumbs {
            margin-bottom: 1rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        .breadcrumbs span {
            cursor: pointer;
            transition: color 0.2s;
        }
        .breadcrumbs span:hover {
            color: var(--accent-glow);
        }
        .paket-card {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 18px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
        }
        .paket-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .paket-card:hover {
            transform: translateX(8px);
            background: #ffffff;
            border-color: rgba(16, 185, 129, 0.5);
            box-shadow: 0 12px 30px rgba(16, 185, 129, 0.1);
        }
        .paket-card:hover::before {
            opacity: 1;
        }
        .paket-info {
            flex: 1;
        }
        .paket-info h4 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0 0 0.35rem 0;
            letter-spacing: -0.01em;
        }
        .paket-info p {
            color: var(--text-secondary);
            font-size: 0.85rem;
            line-height: 1.5;
            margin: 0 0 0.85rem 0;
            max-width: 500px;
        }
        .paket-stats {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .stat-tag {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        .paket-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: fit-content;
        }
        .btn-group-main {
            display: flex;
            gap: 0.5rem;
        }
        .btn-action-minimal {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--glass-border);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-action-minimal:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .btn-action-minimal.edit:hover {
            color: #60a5fa;
            border-color: rgba(59, 130, 246, 0.4);
            background: rgba(59, 130, 246, 0.1);
        }
        .btn-action-minimal.delete:hover {
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.4);
            background: rgba(239, 68, 68, 0.1);
        }
        @media (max-width: 992px) {
            .paket-card {
                flex-direction: column;
                align-items: stretch;
                gap: 1.5rem;
            }
            .paket-actions {
                justify-content: space-between;
            }
        }
        /* Zen Mode Custom Dropdown */
        .zen-dropdown {
            position: relative;
            width: 100%;
            user-select: none;
            z-index: 100;
        }
        .zen-dropdown-trigger {
            background: white;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(189, 204, 199, 0.74);
            border-radius: 6px;
            padding: 0.6rem 0.8rem;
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
            border-radius: 6px;
            padding: 0.5rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            max-height: 180px; /* Internal scroll */
            overflow-y: auto;
            z-index: 999; /* Ensure it stays on top */
        }
        
        /* Custom Slim Scrollbar for Zen Mode */
        .zen-dropdown-menu::-webkit-scrollbar {
            width: 4px;
        }
        .zen-dropdown-menu::-webkit-scrollbar-track {
            background: transparent;
        }
        .zen-dropdown-menu::-webkit-scrollbar-thumb {
            background: rgba(16, 185, 129, 0.3);
            border-radius: 10px;
        }
        .zen-dropdown-menu::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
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
        .zen-option:last-child { margin-bottom: 0; }
        .zen-option:hover {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }
        .zen-option.selected {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            font-weight: 600;
        }

        /* Form Labels & Titles */
        .form-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-secondary);
            margin-bottom: 0.6rem;
        }
        .section-title-custom {
            position: relative;
            margin-bottom: 1rem;
            padding-left: 0.85rem; /* Space for the bar */
            display: flex;
            align-items: center;
        }
        .section-title-custom .bar {
            position: absolute;
            left: 0;
            width: 3px;
            height: 16px;
            background: var(--primary);
            border-radius: 2px;
            box-shadow: 0 0 8px var(--primary);
        }
        .section-title-custom h4 {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        /* Align text content with labels by offsetting the wrapper slightly */
        #pgWrapper, #essayWrapper {
            padding-left: 1.5rem;
        }
        .section-title-custom {
            margin-left: -0.85rem; /* Pull back so the text aligns with inputs */
        }

        /* Modern Table Styling */
        .glass-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            margin-top: 1rem;
        }
        .glass-table th {
            text-align: left;
            padding: 1rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-secondary);
            font-weight: 600;
        }
        .glass-table tr {
            transition: all 0.3s ease;
        }
        .glass-table td {
            padding: 1.2rem 1rem;
            background: rgba(255, 255, 255, 0.8);
            border-top: 1px solid var(--glass-border);
            border-bottom: 1px solid var(--glass-border);
            color: var(--text-primary);
        }
        .glass-table td:first-child {
            border-left: 1px solid var(--glass-border);
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }
        .glass-table td:last-child {
            border-right: 1px solid var(--glass-border);
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        .glass-table tr:hover td {
            background: #ffffff;
            border-color: rgba(16, 185, 129, 0.3);
            transform: scale(1.005);
        }

        /* Glow Buttons */
        .btn-glow-primary, .btn-upload-custom {
            background: linear-gradient(135deg, var(--accent-glow), #059669) !important;
            color: white !important; /* Changed to white for better contrast with green bg */
            border: none !important;
            padding: 0.8rem 1.6rem; 
            border-radius: 6px; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center;
            gap: 0.75rem; 
            font-weight: 700; 
            transition: all 0.3s ease;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.85rem;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.2);
        }
        .btn-glow-primary:hover, .btn-upload-custom:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
        }
        .btn-glow-secondary {
            background: rgba(255, 255, 255, 0.8) !important;
            color: var(--text-secondary) !important;
            border: 1px solid var(--glass-border) !important;
            padding: 0.8rem 1.6rem;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-glow-secondary:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            transform: translateY(-2px);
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
            <h2 style="font-weight: 600">Kelola Kuis Edukatif</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem">
              Buat dan kelola modul paket kuis beserta soal-soalnya
            </p>
          </div>
        </header>

        <div class="breadcrumbs" id="breadcrumbs">
            <!-- Breadcrumbs diisi oleh JS -->
        </div>

        <!-- ========================================== -->
        <!-- VIEW 1: MANAJEMEN PAKET KUIS               -->
        <!-- ========================================== -->
        <div id="viewPaket" class="dashboard-layout-main" style="grid-template-columns: 1fr;">
          <!-- Form Tambah / Edit Paket -->
          <div class="glass-panel" style="padding: 1.5rem;">
            <h3 class="card-title" id="formPaketTitle">Buat Paket Kuis Baru</h3>
            <form id="formPaket">
              <input type="hidden" id="paketId" />
              <input type="hidden" id="formPaketAction" value="create" />
              
              <div class="form-grid">
                <div class="form-group">
                  <label for="judulPaket">Judul Paket Kuis</label>
                  <input type="text" id="judulPaket" class="glass-input" required placeholder="Contoh: Kuis Gizi Balita Bulan Januari" />
                </div>
                <div class="form-group full">
                  <label for="deskripsiPaket">Deskripsi Singkat</label>
                  <textarea id="deskripsiPaket" class="glass-input" rows="2" placeholder="Jelaskan secara singkat tujuan paket kuis ini..."></textarea>
                </div>
              </div>
              <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-glow-primary" id="btnSubmitPaket">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                  Simpan Paket
                </button>
                <button type="button" class="btn btn-glow-secondary" id="btnCancelPaket" style="display: none;">Batal Edit</button>
              </div>
            </form>
          </div>

          <!-- Daftar Paket -->
          <div class="glass-panel" style="padding: 1.5rem;">
            <h3 class="card-title" style="margin-bottom: 1rem">Daftar Paket Kuis</h3>
            <div id="listPaketContainer">
                <!-- Data diload lewat JS -->
            </div>
          </div>
        </div>

        <!-- ========================================== -->
        <!-- VIEW 2: MANAJEMEN SOAL DALAM PAKET         -->
        <!-- ========================================== -->
        <div id="viewSoal" class="dashboard-layout-main" style="grid-template-columns: 1fr; display: none;">
          <!-- Form Tambah / Edit Soal -->
          <div class="glass-panel" style="padding: 1.5rem;">
            <h3 class="card-title" id="formSoalTitle">Tambah Soal Baru</h3>
            <form id="formSoal" enctype="multipart/form-data">
              <input type="hidden" id="soalId" />
              <input type="hidden" id="formSoalAction" value="create" />
              <input type="hidden" id="gambarLama" />
              
              <div class="form-grid">
                <div class="form-group full">
                  <label for="pertanyaan">Pertanyaan Soal</label>
                  <textarea id="pertanyaan" class="glass-input" rows="3" required placeholder="Tuliskan pertanyaan Anda di sini..."></textarea>
                </div>
                
                <div class="form-group">
                  <label for="tipeSoal">Tipe Soal</label>
                  <div class="zen-dropdown" id="dropdownTipeSoal">
                    <div class="zen-dropdown-trigger">
                      <span class="selected-text">Pilihan Ganda (PG)</span>
                      <span class="arrow">▼</span>
                    </div>
                    <div class="zen-dropdown-menu">
                      <div class="zen-option selected" data-value="pg">Pilihan Ganda (PG)</div>
                      <div class="zen-option" data-value="essay">Essay / Isian Singkat</div>
                    </div>
                  </div>
                  <!-- Hidden native select for form data -->
                  <select id="tipeSoal" style="display: none;">
                    <option value="pg" selected>Pilihan Ganda (PG)</option>
                    <option value="essay">Essay / Isian Singkat</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Gambar Pendukung (Opsional)</label>
                  <div style="display: flex; align-items: center; gap: 1rem; margin-top: 0.5rem;">
                    <button type="button" class="btn btn-upload-custom" onclick="document.getElementById('gambar').click()">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                      Pilih Foto
                    </button>
                    <span id="fileNameDisplay" style="font-size: 0.85rem; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 200px;">Belum ada file</span>
                    <input type="file" id="gambar" style="display: none;" accept="image/*" onchange="handleFileSelect(this)" />
                  </div>
                  
                  <!-- Container Preview dengan Tombol Hapus -->
                  <div id="previewContainer" style="display: none; margin-top: 1.25rem; position: relative; width: fit-content;">
                    <div style="position: absolute; top: -10px; right: -10px; background: var(--danger); color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid #1e293b; box-shadow: 0 2px 8px rgba(0,0,0,0.4); z-index: 10;" onclick="removeSelectedFile()">
                      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </div>
                    <img id="gambarPreview" src="" alt="Preview" style="max-height: 120px; border-radius: 6px; border: 1px solid var(--glass-border); box-shadow: 0 8px 20px rgba(0,0,0,0.2);" />
                  </div>
                </div>
              </div>

              <!-- Wrapper Opsi PG -->
              <div id="pgWrapper" style="margin-top: 2rem; padding: 1.5rem; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px solid var(--glass-border);">
                <div class="section-title-custom">
                   <div class="bar"></div>
                   <h4>Konfigurasi Pilihan Ganda</h4>
                </div>
                <div class="form-grid">
                  <div class="form-group">
                    <label for="opsiA">Pilihan A</label>
                    <input type="text" id="opsiA" class="glass-input" placeholder="Masukkan jawaban A..." />
                  </div>
                  <div class="form-group">
                    <label for="opsiB">Pilihan B</label>
                    <input type="text" id="opsiB" class="glass-input" placeholder="Masukkan jawaban B..." />
                  </div>
                  <div class="form-group">
                    <label for="opsiC">Pilihan C</label>
                    <input type="text" id="opsiC" class="glass-input" placeholder="Masukkan jawaban C..." />
                  </div>
                  <div class="form-group">
                    <label for="opsiD">Pilihan D</label>
                    <input type="text" id="opsiD" class="glass-input" placeholder="Masukkan jawaban D..." />
                  </div>
                </div>
                <div class="form-group" style="margin-top: 1.5rem; max-width: 320px;">
                  <label for="kunciPg">Kunci Jawaban Benar</label>
                  <div class="zen-dropdown" id="dropdownKunciPg">
                    <div class="zen-dropdown-trigger">
                      <span class="selected-text">Pilihan A</span>
                      <span class="arrow">▼</span>
                    </div>
                    <div class="zen-dropdown-menu">
                      <div class="zen-option selected" data-value="a">Pilihan A</div>
                      <div class="zen-option" data-value="b">Pilihan B</div>
                      <div class="zen-option" data-value="c">Pilihan C</div>
                      <div class="zen-option" data-value="d">Pilihan D</div>
                    </div>
                  </div>
                  <!-- Hidden native select -->
                  <select id="kunciPg" style="display: none;">
                    <option value="a" selected>Pilihan A</option>
                    <option value="b">Pilihan B</option>
                    <option value="c">Pilihan C</option>
                    <option value="d">Pilihan D</option>
                  </select>
                </div>
              </div>

              <!-- Wrapper Opsi Essay -->
              <div id="essayWrapper" style="display: none; margin-top: 2rem; padding: 1.5rem; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px solid var(--glass-border); box-shadow: inset 0 0 20px rgba(0,0,0,0.2);">
                <div class="section-title-custom">
                   <div class="bar"></div>
                   <h4>Konfigurasi Kunci Essay</h4>
                </div>
                <div class="form-group full">
                  <label for="kunciEssay">Kata Kunci Benar (Gunakan koma sebagai pemisah)</label>
                  <input type="text" id="kunciEssay" class="glass-input" placeholder="Contoh: protein, gizi, sehat" />
                </div>
              </div>

              <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-glow-primary" id="btnSubmitSoal">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                  Simpan Soal
                </button>
                <button type="button" class="btn btn-glow-secondary" id="btnCancelSoal" style="display: none;">Batal Edit</button>
              </div>
            </form>
          </div>

          <!-- Tabel Daftar Soal -->
          <div class="glass-panel" style="padding: 1.5rem; overflow-x: auto;">
            <h3 class="card-title" style="margin-bottom: 1rem">Daftar Soal dalam Paket Ini</h3>
            <table class="glass-table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tipe</th>
                  <th>Pertanyaan</th>
                  <th>Gambar</th>
                  <th>Kunci</th>
                  <th style="text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="tableSoal">
                <!-- Data diload lewat JS -->
              </tbody>
            </table>
          </div>
        </div>

        <!-- ========================================== -->
        <!-- VIEW 3: LIHAT HASIL PENGERJAAN KUIS        -->
        <!-- ========================================== -->
        <div id="viewHasil" class="dashboard-layout-main" style="grid-template-columns: 1fr; display: none;">
          <div class="glass-panel" style="padding: 1.5rem; overflow-x: auto;">
            <div class="section-title-custom">
               <div class="bar"></div>
               <h4 id="hasilTitle">Hasil Pengerjaan Kuis</h4>
            </div>
            <table class="glass-table">
              <thead>
                <tr>
                  <th>Nama Pengguna</th>
                  <th>Paket Kuis</th>
                  <th>Skor</th>
                  <th>Tanggal Pengerjaan</th>
                </tr>
              </thead>
              <tbody id="tableHasil">
                <!-- Data diload lewat JS -->
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>
      </main>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      let currentPaketData = [];
      let currentSoalData = [];
      let activePaketId = null;
      let activePaketTitle = "";

      document.addEventListener("DOMContentLoaded", () => {
        showViewPaket();
      });

      function renderBreadcrumbs() {
          const container = document.getElementById('breadcrumbs');
          if(!activePaketId) {
              container.innerHTML = `<span style="color: var(--accent-glow); font-weight: 600;">Modul Kuis Utama</span>`;
          } else {
              const currentView = document.getElementById('viewHasil').style.display === 'grid' ? 'Hasil Kuis' : activePaketTitle;
              container.innerHTML = `
                <span onclick="showViewPaket()">Modul Kuis Utama</span> 
                <span style="margin: 0 0.5rem;">&rsaquo;</span> 
                <span style="color: var(--accent-glow); font-weight: 600;">${currentView}</span>
              `;
          }
      }

      function showViewPaket() {
          activePaketId = null;
          document.getElementById('viewPaket').style.display = 'grid';
          document.getElementById('viewSoal').style.display = 'none';
          document.getElementById('viewHasil').style.display = 'none';
          renderBreadcrumbs();
          loadDataPaket();
      }

      function showViewSoal(paketId, paketTitle) {
          activePaketId = paketId;
          activePaketTitle = paketTitle;
          document.getElementById('viewPaket').style.display = 'none';
          document.getElementById('viewSoal').style.display = 'grid';
          document.getElementById('viewHasil').style.display = 'none';
          renderBreadcrumbs();
          resetFormSoal();
          loadDataSoal();
      }

      async function showViewHasil(paketId = null, paketTitle = "Semua Hasil") {
          activePaketId = paketId;
          activePaketTitle = paketTitle;
          document.getElementById('viewPaket').style.display = 'none';
          document.getElementById('viewSoal').style.display = 'none';
          document.getElementById('viewHasil').style.display = 'grid';
          document.getElementById('hasilTitle').textContent = `Hasil Pengerjaan: ${paketTitle}`;
          renderBreadcrumbs();
          loadDataHasil(paketId);
      }

      async function loadDataHasil(paketId) {
          try {
              const url = paketId ? `../api/kuis.php?type=hasil&id_paket=${paketId}` : `../api/kuis.php?type=hasil`;
              const res = await fetch(url);
              if (res.ok) {
                  const data = await res.json();
                  const tbody = document.getElementById('tableHasil');
                  tbody.innerHTML = "";
                  if (data.length === 0) {
                      tbody.innerHTML = "<tr><td colspan='4' style='text-align:center;'>Belum ada yang mengerjakan kuis ini.</td></tr>";
                      return;
                  }
                  data.forEach(h => {
                      const tr = document.createElement('tr');
                      tr.innerHTML = `
                          <td>${h.username}</td>
                          <td>${h.paket_judul || activePaketTitle}</td>
                          <td><span class="badge ${h.skor >= 70 ? 'normal' : 'kurang'}">${h.skor}</span></td>
                          <td>${new Date(h.tgl_kuis).toLocaleString('id-ID')}</td>
                      `;
                      tbody.appendChild(tr);
                  });
              }
          } catch (err) {
              console.error(err);
          }
      }

      // ==========================================
      // LOGIKA PAKET KUIS
      // ==========================================
      async function loadDataPaket() {
        try {
          const res = await fetch("../api/kuis.php?type=paket");
          if (res.ok) {
            currentPaketData = await res.json();
            const container = document.getElementById('listPaketContainer');
            container.innerHTML = "";
            if(currentPaketData.length === 0) {
                container.innerHTML = "<p style='color: var(--text-secondary)'>Belum ada paket kuis. Silakan buat satu.</p>";
            }
            currentPaketData.forEach((p) => {
              const div = document.createElement("div");
              div.className = "paket-card";
              div.innerHTML = `
                <div class="paket-info">
                    <h4>${p.judul}</h4>
                    <p>${p.deskripsi || 'Tidak ada deskripsi.'}</p>
                    <div class="paket-stats">
                        <span class="stat-tag">${p.total_soal} Pertanyaan</span>
                    </div>
                </div>
                <div class="paket-actions">
                    <div class="btn-group-main">
                        <button class="btn btn-primary" style="height: 38px; padding: 0 1.25rem; font-size: 0.8rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;" onclick="showViewSoal(${p.id_paket}, '${p.judul.replace(/'/g, "\\'")}')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            <span>Soal</span>
                        </button>
                        <button class="btn" style="height: 38px; padding: 0 1.25rem; font-size: 0.8rem; font-weight: 700; background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; gap: 0.5rem;" onclick="showViewHasil(${p.id_paket}, '${p.judul.replace(/'/g, "\\'")}')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                            <span>Hasil</span>
                        </button>
                    </div>
                    <div style="display: flex; gap: 0.4rem; border-left: 1px solid rgba(255,255,255,0.1); padding-left: 0.75rem;">
                        <button class="btn-action-minimal edit" title="Edit Paket" onclick="editPaket(${p.id_paket})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        </button>
                        <button class="btn-action-minimal delete" title="Hapus Paket" onclick="hapusPaket(${p.id_paket})">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    </div>
                </div>
              `;
              container.appendChild(div);
            });
          }
        } catch (err) {
          console.error(err);
        }
      }

      const formPaket = document.getElementById('formPaket');
      const btnCancelPaket = document.getElementById('btnCancelPaket');

      formPaket.addEventListener('submit', async (e) => {
        e.preventDefault();
        const action = document.getElementById('formPaketAction').value;
        const payload = {
            type: 'paket',
            action: action,
            judul: document.getElementById('judulPaket').value,
            deskripsi: document.getElementById('deskripsiPaket').value
        };
        if(action === 'update') payload.id_paket = document.getElementById('paketId').value;

        try {
            const res = await fetch("../api/kuis.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            const result = await res.json();
            if(result.success) {
                alert(result.message);
                resetFormPaket();
                loadDataPaket();
            } else {
                alert(result.message);
            }
        } catch(err) {
            console.error(err);
            alert("Kesalahan sistem menyimpan paket.");
        }
      });

      function editPaket(id) {
          const p = currentPaketData.find(x => x.id_paket == id);
          if(!p) return;
          document.getElementById('formPaketTitle').textContent = "Edit Paket Kuis";
          document.getElementById('formPaketAction').value = "update";
          document.getElementById('paketId').value = p.id_paket;
          document.getElementById('judulPaket').value = p.judul;
          document.getElementById('deskripsiPaket').value = p.deskripsi;
          document.getElementById('btnSubmitPaket').textContent = "Simpan Perubahan";
          btnCancelPaket.style.display = "inline-flex";
          window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      function resetFormPaket() {
          formPaket.reset();
          document.getElementById('formPaketTitle').textContent = "Buat Paket Kuis Baru";
          document.getElementById('formPaketAction').value = "create";
          document.getElementById('paketId').value = "";
          document.getElementById('btnSubmitPaket').textContent = "Simpan Paket";
          btnCancelPaket.style.display = "none";
      }
      btnCancelPaket.addEventListener('click', resetFormPaket);

      async function hapusPaket(id) {
          if(confirm("Yakin ingin menghapus paket kuis ini beserta SELURUH soal di dalamnya? Tindakan ini tidak bisa dibatalkan!")) {
            try {
                const res = await fetch("../api/kuis.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ type: 'paket', action: 'delete', id_paket: id })
                });
                const result = await res.json();
                if(result.success) {
                    alert(result.message);
                    loadDataPaket();
                } else {
                    alert(result.message);
                }
            } catch(err) {
                console.error(err);
                alert("Kesalahan sistem menghapus paket.");
            }
          }
      }

      // ==========================================
      // LOGIKA SOAL DALAM PAKET
      // ==========================================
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

        // Store for external updates
        zenDropdowns[selectId] = { updateUI };
      }

      // Initialize Tipe Soal
      initZenDropdown('dropdownTipeSoal', 'tipeSoal', (val) => {
        if (val === 'pg') {
          pgWrapper.style.display = 'block';
          essayWrapper.style.display = 'none';
        } else {
          pgWrapper.style.display = 'none';
          essayWrapper.style.display = 'block';
        }
      });

      // Initialize Kunci PG
      initZenDropdown('dropdownKunciPg', 'kunciPg');
 
      function handleFileSelect(input) {
        const file = input.files[0];
        const display = document.getElementById('fileNameDisplay');
        const preview = document.getElementById('gambarPreview');
        const container = document.getElementById('previewContainer');
        
        if (file) {
          display.textContent = file.name;
          const reader = new FileReader();
          reader.onload = (e) => {
            preview.src = e.target.result;
            container.style.display = 'block';
          };
          reader.readAsDataURL(file);
        } else {
          display.textContent = "Belum ada file";
          container.style.display = 'none';
        }
      }

      function removeSelectedFile() {
        const input = document.getElementById('gambar');
        input.value = ""; 
        handleFileSelect(input); 
      }

      async function loadDataSoal() {
        if(!activePaketId) return;
        try {
          const res = await fetch(`../api/kuis.php?type=soal&id_paket=${activePaketId}`);
          if (res.ok) {
            currentSoalData = await res.json();
            const tbody = document.getElementById("tableSoal");
            tbody.innerHTML = "";
            currentSoalData.forEach((s, index) => {
              const tr = document.createElement("tr");
              
              let tipeBadge = s.tipe_soal === 'pg' ? '<span class="badge normal">PG</span>' : '<span class="badge kurang">Essay</span>';
              let gambarTeks = s.gambar ? `<a href="../${s.gambar}" target="_blank" style="color:var(--accent-glow);">Lihat</a>` : '-';
              
              let kunciPreview = s.tipe_soal === 'pg' ? s.jawaban_benar.toUpperCase() : s.jawaban_benar;
              if(kunciPreview.length > 20) kunciPreview = kunciPreview.substring(0, 20) + '...';

              let pertanyaanPendek = s.pertanyaan.length > 50 ? s.pertanyaan.substring(0, 50) + '...' : s.pertanyaan;

              tr.innerHTML = `
                <td>${index + 1}</td>
                <td>${tipeBadge}</td>
                <td style="font-weight: 500;">${pertanyaanPendek}</td>
                <td>${gambarTeks}</td>
                <td>${kunciPreview}</td>
                <td style="text-align: center;">
                  <button class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(59, 130, 246, 0.2); color: #60a5fa;" onclick="editSoal(${s.id_soal})">Edit</button>
                  <button class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.2); color: #f87171; margin-left: 0.5rem;" onclick="hapusSoal(${s.id_soal})">Hapus</button>
                </td>
              `;
              tbody.appendChild(tr);
            });
          }
        } catch (err) {
          console.error(err);
        }
      }

      const formSoal = document.getElementById('formSoal');
      const btnCancelSoal = document.getElementById('btnCancelSoal');

      formSoal.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const action = document.getElementById('formSoalAction').value;
        const tipe = tipeSoalSelect.value;
        const pertanyaan = document.getElementById('pertanyaan').value;
        
        const formData = new FormData();
        formData.append('type', 'soal');
        formData.append('action', action);
        formData.append('id_paket', activePaketId);
        formData.append('tipe_soal', tipe);
        formData.append('pertanyaan', pertanyaan);
        
        if (action === 'update') {
          formData.append('id_soal', document.getElementById('soalId').value);
          formData.append('gambar_lama', document.getElementById('gambarLama').value);
        }

        if (tipe === 'pg') {
          formData.append('opsi_a', document.getElementById('opsiA').value);
          formData.append('opsi_b', document.getElementById('opsiB').value);
          formData.append('opsi_c', document.getElementById('opsiC').value);
          formData.append('opsi_d', document.getElementById('opsiD').value);
          formData.append('jawaban_benar', document.getElementById('kunciPg').value);
        } else {
          formData.append('jawaban_benar', document.getElementById('kunciEssay').value);
        }

        const gambarFile = document.getElementById('gambar').files[0];
        if (gambarFile) {
          formData.append('gambar', gambarFile);
        }

        try {
          const response = await fetch("../api/kuis.php", {
            method: "POST",
            body: formData, // FormData doesn't need Content-Type header
          });
          
          const result = await response.json();
          if (result.success) {
            alert(result.message);
            resetFormSoal();
            loadDataSoal();
          } else {
            alert(result.message || "Gagal menyimpan soal");
          }
        } catch (err) {
          console.error(err);
          alert("Terjadi kesalahan sistem saat menyimpan soal.");
        }
      });

      function editSoal(id) {
        const soal = currentSoalData.find(s => s.id_soal == id);
        if(!soal) return;

        document.getElementById('formSoalTitle').textContent = "Edit Soal";
        document.getElementById('formSoalAction').value = "update";
        document.getElementById('soalId').value = soal.id_soal;
        document.getElementById('pertanyaan').value = soal.pertanyaan;
        
        document.getElementById('gambarLama').value = soal.gambar || '';
        
        document.getElementById('tipeSoal').value = soal.tipe_soal;
        zenDropdowns['tipeSoal'].updateUI(soal.tipe_soal);
        document.getElementById('tipeSoal').dispatchEvent(new Event('change'));

        if(soal.tipe_soal === 'pg') {
          document.getElementById('opsiA').value = soal.opsi_a;
          document.getElementById('opsiB').value = soal.opsi_b;
          document.getElementById('opsiC').value = soal.opsi_c;
          document.getElementById('opsiD').value = soal.opsi_d;
          document.getElementById('kunciPg').value = soal.jawaban_benar;
          zenDropdowns['kunciPg'].updateUI(soal.jawaban_benar);
        } else {
          document.getElementById('kunciEssay').value = soal.jawaban_benar;
        }

        const previewContainer = document.getElementById('previewContainer');
        const gambarPreview = document.getElementById('gambarPreview');
        if(soal.gambar) {
          gambarPreview.src = "../" + soal.gambar;
          previewContainer.style.display = "block";
        } else {
          previewContainer.style.display = "none";
        }
        
        document.getElementById('btnSubmitSoal').textContent = "Simpan Perubahan";
        btnCancelSoal.style.display = "inline-flex";
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      function resetFormSoal() {
        formSoal.reset();
        document.getElementById('formSoalTitle').textContent = "Tambah Soal Baru";
        document.getElementById('formSoalAction').value = "create";
        document.getElementById('soalId').value = "";
        document.getElementById('gambarLama').value = "";
        document.getElementById('fileNameDisplay').textContent = "Belum ada file";
        document.getElementById('previewContainer').style.display = "none";
        document.getElementById('btnSubmitSoal').textContent = "Simpan Soal";
        btnCancelSoal.style.display = "none";
        document.getElementById('tipeSoal').value = "pg";
        zenDropdowns['tipeSoal'].updateUI("pg");
        document.getElementById('kunciPg').value = "a";
        zenDropdowns['kunciPg'].updateUI("a");
        document.getElementById('tipeSoal').dispatchEvent(new Event('change'));
      }

      btnCancelSoal.addEventListener('click', resetFormSoal);

      async function hapusSoal(id) {
        if(confirm(`Yakin ingin menghapus soal ini?`)) {
          try {
            const response = await fetch("../api/kuis.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ type: 'soal', action: 'delete', id_soal: id }),
            });
            
            const result = await response.json();
            if (result.success) {
              alert(result.message);
              loadDataSoal();
            } else {
              alert(result.message || "Gagal menghapus soal");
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
