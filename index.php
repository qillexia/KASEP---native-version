<?php
// KASEP Landing Page - NATIVE CSS VERSION (CLEAN & FRESH)
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>KASEP - Kontrol Anak Sehat & Edukasi Posyandu</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <style>
        /* CSS NATIVE - Clean & Fresh */
        :root {
            --primary: #10b981;
            --primary-hover: #059669;
            --secondary: #0ea5e9;
            --bg-color: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #475569;
            --glass-border: rgba(203, 213, 225, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: linear-gradient(180deg, #f0fdf4 0%, #f8fafc 100%);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* --- Components --- */
        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .clean-card {
            background: #ffffff;
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.2s ease;
        }

        .clean-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
            transform: translateY(-2px);
            border-color: rgba(16, 185, 129, 0.2);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-outline {
            background: white;
            color: var(--text-main);
            border: 1px solid #cbd5e1;
        }

        .btn-outline:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .text-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- Navbar --- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav-brand {
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-family: 'Manrope', sans-serif;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            font-weight: 600;
            color: var(--text-muted);
            font-size: 0.9rem;
            transition: color 0.2s;
            padding: 0.5rem 0;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        /* --- Hero Section (Centered & Clean) --- */
        .hero {
            padding: 160px 0 100px;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 1rem;
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #059669;
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 1.5rem;
            color: var(--text-main);
            max-width: 800px;
            margin-inline: auto;
        }

        .hero-desc {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            max-width: 600px;
            margin-inline: auto;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        /* --- Features Section --- */
        .section { padding: 5rem 0; }
        .section-header { text-align: center; margin-bottom: 3.5rem; }
        .section-subtitle { font-size: 0.85rem; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; display: block; }
        .section-title { font-size: 2.2rem; font-weight: 900; color: var(--text-main); }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        
        .feature-card {
            padding: 2rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .feature-icon {
            width: 56px; height: 56px; border-radius: 16px; margin-bottom: 1.2rem;
            display: flex; align-items: center; justify-content: center; font-size: 1.8rem;
        }
        
        .icon-blue { background: #f0f9ff; color: #0284c7; }
        .icon-green { background: #ecfdf5; color: #059669; }
        .icon-amber { background: #fffbeb; color: #d97706; }
        
        .feature-card h3 { font-size: 1.2rem; font-weight: 800; margin-bottom: 0.8rem; }
        .feature-card p { color: var(--text-muted); font-size: 0.9rem; line-height: 1.6; }

        /* --- Edukasi Section --- */
        .edukasi-box {
            display: flex; align-items: center; justify-content: space-between; gap: 3rem;
            padding: 3rem 4rem;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        }
        
        .edukasi-content { flex: 1; }
        .edukasi-content h2 { font-size: 2rem; font-weight: 900; margin: 0.5rem 0 1rem; }
        .edukasi-content p { font-size: 1rem; color: var(--text-muted); margin-bottom: 2rem; max-width: 450px;}
        
        .edukasi-cards { flex: 1; display: grid; grid-template-columns: 1fr; gap: 1rem; }
        .edu-mini-card {
            background: #ffffff; padding: 1.2rem; border-radius: 16px; border: 1px solid #e2e8f0;
            display: flex; align-items: flex-start; gap: 1rem; transition: all 0.2s;
        }
        .edu-mini-card:hover { border-color: #cbd5e1; transform: translateX(4px); }
        .edu-mini-card .material-symbols-outlined { font-size: 1.8rem; padding: 0.5rem; border-radius: 12px;}
        .edu-mini-card.c-amber .material-symbols-outlined { background: #fffbeb; color: #f59e0b; }
        .edu-mini-card.c-blue .material-symbols-outlined { background: #f0f9ff; color: #0ea5e9; }
        .edu-text h4 { font-weight: 800; margin-bottom: 0.2rem; font-size: 1rem;}
        .edu-text p { font-size: 0.85rem; color: var(--text-muted); }

        /* --- CTA Section --- */
        .cta-section {
            text-align: center; padding: 5rem 0;
            background: #0f172a;
            color: white;
            border-radius: 32px;
            margin: 4rem 2rem;
        }
        .cta-title { font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem; }
        .cta-desc { font-size: 1rem; color: #94a3b8; margin-bottom: 2.5rem; max-width: 500px; margin-inline: auto; }

        /* --- Footer --- */
        .footer {
            border-top: 1px solid #e2e8f0; padding: 2rem 0; margin-top: auto;
            background: #ffffff;
        }
        .footer-container { display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { color: var(--text-muted); font-size: 0.85rem; font-weight: 600; }
        .footer-links { display: flex; gap: 1.5rem; }
        .footer-links a { color: var(--text-muted); font-size: 0.85rem; font-weight: 600; transition: color 0.2s; }
        .footer-links a:hover { color: var(--primary); }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .features-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .edukasi-box { flex-direction: column; text-align: center; padding: 2rem; }
            .edukasi-content { display: flex; flex-direction: column; align-items: center; }
            .cta-section { margin: 2rem 1rem; padding: 3rem 1rem; }
        }
    </style>
</head>
<body>

    <!-- Navbar Native -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" stroke="#059669" stroke-width="1.5" />
                    <path d="M 10 4.5 C 5 4.5, 3.5 11, 5.5 17 C 6 19.5, 8 22, 8 22" stroke="#059669" stroke-width="2" stroke-linecap="round"/>
                    <path d="M 10 4.5 C 13.5 4.5, 15 8, 13 10.5 C 11 13.5, 8.5 14, 9 17.5 C 9.5 20.5, 12.5 22, 15.5 22 C 18.5 22, 20 18.5, 20 18.5" stroke="#059669" stroke-width="1.8" stroke-linecap="round"/>
                    <circle cx="16.5" cy="11.5" r="2.2" fill="#059669"/>
                    <path d="M 13 15 C 15 12.5, 19.5 13.5, 19.5 17.5 C 19.5 19.5, 17.5 21.5, 17.5 21.5" stroke="#059669" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span style="color: #059669; font-weight: 800; letter-spacing: 1px;">KASEP</span>
            </div>
            <div class="nav-links">
                <a href="#hero">Beranda</a>
                <a href="#fitur">Fitur Utama</a>
                <a href="#edukasi">Pusat Edukasi</a>
            </div>
            <div class="nav-actions">
                <a href="view/login.php" class="btn btn-primary" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">Masuk</a>
            </div>
        </div>
    </nav>

    <!-- Main Wrapper -->
    <div class="container">
        
        <!-- Hero Section -->
        <section class="hero" id="hero">
            <div class="hero-badge">
                <span class="material-symbols-outlined" style="font-size: 16px;">verified</span>
                Platform Posyandu Digital
            </div>
            <h1 class="hero-title">
                Kontrol Anak Sehat <br/> 
                <span class="text-gradient">& Edukasi Posyandu</span>
            </h1>
            <p class="hero-desc">
                Pantau tumbuh kembang balita dengan akurasi Z-Score WHO, akses edukasi gizi cerdas, dan kelola jadwal dengan efisien dalam antarmuka yang bersih dan mudah digunakan.
            </p>
            <div class="hero-actions">
                <a href="view/login.php" class="btn btn-primary">
                    Mulai Sekarang
                </a>
                <a href="#fitur" class="btn btn-outline">
                    Pelajari Fitur
                </a>
            </div>
        </section>

        <!-- Features Section -->
        <section class="section" id="fitur">
            <div class="section-header">
                <span class="section-subtitle">Platform Cerdas</span>
                <h2 class="section-title">Pemantauan Terpadu</h2>
            </div>
            
            <div class="features-grid">
                <div class="feature-card clean-card">
                    <div class="feature-icon icon-blue">
                        <span class="material-symbols-outlined">speed</span>
                    </div>
                    <h3>Kalkulator Z-Score WHO</h3>
                    <p>Perhitungan otomatis status gizi balita dengan akurasi tinggi menggunakan standar WHO terkini. Lebih cepat tanpa hitung manual.</p>
                </div>
                
                <div class="feature-card clean-card">
                    <div class="feature-icon icon-green">
                        <span class="material-symbols-outlined">notifications</span>
                    </div>
                    <h3>Jadwal & Notifikasi</h3>
                    <p>Pengingat pintar untuk jadwal Posyandu, imunisasi, dan penimbangan balita langsung di dashboard untuk kemudahan orang tua.</p>
                </div>
                
                <div class="feature-card clean-card">
                    <div class="feature-icon icon-amber">
                        <span class="material-symbols-outlined">monitoring</span>
                    </div>
                    <h3>Rekam Medis Digital</h3>
                    <p>Pantau riwayat pertumbuhan secara visual melalui grafik interaktif. Data tersimpan aman dan terkelola dengan rapi.</p>
                </div>
            </div>
        </section>

        <!-- Edukasi Section -->
        <section class="section" id="edukasi">
            <div class="edukasi-box clean-card">
                <div class="edukasi-content">
                    <span class="section-subtitle">Pusat Edukasi</span>
                    <h2>Wawasan Pola Asuh & Gizi</h2>
                    <p>KASEP membimbing orang tua dan kader melalui artikel ringkas dan kuis interaktif untuk meningkatkan pemahaman gizi anak.</p>
                </div>
                <div class="edukasi-cards">
                    <div class="edu-mini-card c-amber">
                        <span class="material-symbols-outlined">restaurant_menu</span>
                        <div class="edu-text">
                            <h4>Resep MPASI Lokal</h4>
                            <p>Panduan nutrisi berbahan dasar pangan lokal yang terjangkau.</p>
                        </div>
                    </div>
                    <div class="edu-mini-card c-blue">
                        <span class="material-symbols-outlined">quiz</span>
                        <div class="edu-text">
                            <h4>Kuis Pengetahuan</h4>
                            <p>Uji dan tingkatkan pemahaman gizi melalui kuis interaktif.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- CTA Section -->
    <div class="container" style="max-width: 1000px;">
        <section class="cta-section">
            <h2 class="cta-title">Siap Wujudkan Generasi Bebas Stunting?</h2>
            <p class="cta-desc">Mulai gunakan sistem Posyandu digital yang bersih, efisien, dan fokus pada kesehatan masa depan.</p>
            <a href="view/login.php" class="btn btn-primary" style="background: var(--primary); color: white;">
                Masuk ke Aplikasi
                <span class="material-symbols-outlined" style="font-size: 20px;">arrow_forward</span>
            </a>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-container">
            <div class="nav-brand" style="font-size: 1.2rem;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" stroke="#059669" stroke-width="1.5" />
                    <path d="M 10 4.5 C 5 4.5, 3.5 11, 5.5 17 C 6 19.5, 8 22, 8 22" stroke="#059669" stroke-width="2" stroke-linecap="round"/>
                    <path d="M 10 4.5 C 13.5 4.5, 15 8, 13 10.5 C 11 13.5, 8.5 14, 9 17.5 C 9.5 20.5, 12.5 22, 15.5 22 C 18.5 22, 20 18.5, 20 18.5" stroke="#059669" stroke-width="1.8" stroke-linecap="round"/>
                    <circle cx="16.5" cy="11.5" r="2.2" fill="#059669"/>
                    <path d="M 13 15 C 15 12.5, 19.5 13.5, 19.5 17.5 C 19.5 19.5, 17.5 21.5, 17.5 21.5" stroke="#059669" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span style="color: #059669; font-weight: 800; letter-spacing: 1px;">KASEP</span>
            </div>
            <div class="footer-copy">© 2026 KASEP. Hak Cipta Terpelihara.</div>
            <div class="footer-links">
                <a href="#">Privasi</a>
                <a href="#">Bantuan</a>
            </div>
        </div>
    </footer>

</body>
</html>
