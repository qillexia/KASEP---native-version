<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        font-family: 'Inter', sans-serif;
        overflow: hidden;
      }

      /* Background decorative elements */
      .bg-glow {
        position: fixed;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
        z-index: -1;
        filter: blur(60px);
      }

      .login-container {
        width: 100%;
        max-width: 880px; /* Reduced from 950px */
        height: 520px;    /* Reduced from 580px */
        display: flex;
        background: #ffffff;
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid var(--glass-border);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.1);
        margin: 1.5rem;
      }

      /* Left Side: Branding (Teal) */
      .branding-side {
        flex: 1;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2.5rem; /* Reduced from 3rem */
        color: white;
        text-align: center;
        position: relative;
      }

      .branding-side::before {
          content: '';
          position: absolute;
          inset: 0;
          background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2v-4h4v-2H6zM36 4V0h-2v4h-4v2h4v4h2v-4h4v-2h-4z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
          opacity: 0.4;
      }

      .branding-logo {
          background: rgba(255, 255, 255, 0.15);
          padding: 1.25rem; /* Reduced from 1.5rem */
          border-radius: 20px; /* Slightly reduced */
          margin-bottom: 1rem; /* Reduced from 2rem */
          backdrop-filter: blur(10px);
          border: 1px solid rgba(255, 255, 255, 0.2);
          box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
          animation: float 6s ease-in-out infinite;
      }

      .branding-logo svg {
          width: 40px; /* Reduced from 48px */
          height: 40px;
      }

      @keyframes float {
          0% { transform: translateY(0px); }
          50% { transform: translateY(-10px); }
          100% { transform: translateY(0px); }
      }

      .branding-side h1 {
        font-size: 2.5rem; /* Reduced from 3rem */
        font-weight: 900;
        margin: 0;
        letter-spacing: -0.03em;
        text-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }

      .branding-side p {
        font-size: 1rem; /* Reduced from 1.1rem */
        color: rgba(255, 255, 255, 0.9);
        margin-top: 0.75rem; /* Reduced from 1rem */
        line-height: 1.5;
        font-weight: 500;
        max-width: 250px; /* Reduced from 280px */
      }

      /* Right Side: Form (Dark Aesthetic) */
      .form-side {
        flex: 1.1; /* Slightly reduced ratio */
        background: var(--glass-bg);
        padding: 3rem; /* Reduced from 4rem */
        display: flex;
        flex-direction: column;
        justify-content: center;
      }

      .login-header {
        margin-bottom: 2rem; /* Reduced from 2.5rem */
      }

      .login-header h2 {
        font-size: 1.75rem; /* Reduced from 2rem */
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 0.35rem; /* Reduced from 0.5rem */
      }

      .login-header p {
        color: var(--text-secondary);
        font-size: 0.9rem; /* Reduced from 1rem */
      }

      .input-group {
        margin-bottom: 1.25rem; /* Reduced from 1.5rem */
      }

      .input-group label {
        display: block;
        font-size: 0.7rem; /* Reduced from 0.75rem */
        font-weight: 700;
        color: var(--text-secondary);
        margin-bottom: 0.6rem; /* Reduced from 0.75rem */
        text-transform: uppercase;
        letter-spacing: 0.1em;
      }

      .input-wrapper {
        position: relative;
      }

      .input-wrapper .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        transition: all 0.3s ease;
      }

      .glass-input {
        width: 100%;
        height: 3.2rem; /* Reduced from 3.5rem */
        background: #f8fafc !important;
        border: 1px solid var(--glass-border) !important;
        border-radius: 12px !important; /* Slightly reduced */
        padding: 0 1rem 0 3rem !important;
        color: var(--text-primary) !important;
        font-size: 1rem !important; /* Slightly reduced */
        transition: all 0.3s ease !important;
      }

      .glass-input:focus {
        border-color: #10b981 !important;
        background: var(--glass-bg) !important;
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.1) !important;
        outline: none !important;
      }

      .glass-input:focus + .input-icon {
        color: #10b981;
      }

      .btn-submit {
        width: 100%;
        height: 3.2rem; /* Reduced from 3.5rem */
        background: #10b981;
        color: white;
        border: none;
        border-radius: 10px; /* Reduced from 12px */
        font-size: 1rem; /* Reduced from 1rem */
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 0.75rem; /* Reduced from 1rem */
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
      }

      .btn-submit:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 15px 30px -5px rgba(16, 185, 129, 0.4);
      }

      /* Alert System */
      .fresh-alert {
        padding: 0.85rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
        display: none;
        animation: slideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      }

      @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .alert-error {
        background: rgba(239, 68, 68, 0.05);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.1);
      }
      .alert-success {
        background: rgba(16, 185, 129, 0.05);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.1);
      }

      .loader {
        width: 20px;
        height: 20px;
        border: 2px solid rgba(16, 185, 129, 0.2);
        border-radius: 50%;
        border-top-color: #10b981;
        animation: spin 0.8s linear infinite;
        display: none;
      }

      @keyframes spin { to { transform: rotate(360deg); } }

      @media (max-width: 768px) {
        .login-container { height: auto; flex-direction: column; max-width: 450px; }
        .branding-side { padding: 3rem 1.5rem; }
        .form-side { padding: 2.5rem 1.5rem; }
      }
    </style>
  </head>
  <body>
    <div class="bg-glow" style="top: -100px; left: -100px;"></div>
    <div class="bg-glow" style="bottom: -100px; right: -100px;"></div>

    <div class="login-container">
      <!-- Left Side -->
      <div class="branding-side">
        <div class="branding-logo">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12" cy="12" r="11" stroke="white" stroke-width="1.5" />
            <path d="M 10 4.5 C 5 4.5, 3.5 11, 5.5 17 C 6 19.5, 8 22, 8 22" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <path d="M 10 4.5 C 13.5 4.5, 15 8, 13 10.5 C 11 13.5, 8.5 14, 9 17.5 C 9.5 20.5, 12.5 22, 15.5 22 C 18.5 22, 20 18.5, 20 18.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            <circle cx="16.5" cy="11.5" r="2.2" fill="white"/>
            <path d="M 13 15 C 15 12.5, 19.5 13.5, 19.5 17.5 C 19.5 19.5, 17.5 21.5, 17.5 21.5" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
        </div>
        <h1 style="font-family: 'Manrope', 'Inter', sans-serif; font-size: 3rem; letter-spacing: 2px; margin-top: 1rem; color: white; font-weight: 800;">KASEP</h1>
        <p>Kontrol Anak Sehat & Edukasi Posyandu Desa Windusengkahan.</p>
      </div>

      <!-- Right Side -->
      <div class="form-side">
        <div class="login-header">
          <h2>Log In</h2>
          <p>Selamat datang kembali! Sila log masuk.</p>
        </div>

        <div id="alertBox" class="fresh-alert"></div>

        <form id="loginForm">
          <div class="input-group">
            <label for="username">Username</label>
            <div class="input-wrapper">
              <input type="text" id="username" class="glass-input" placeholder="Masukan Username" required autocomplete="off" />
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="input-icon"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
            </div>
          </div>

          <div class="input-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
              <input type="password" id="password" class="glass-input" placeholder="Masukan Password" required />
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="input-icon"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            </div>
          </div>

          <button type="submit" class="btn-submit" id="btnLogin">
            <span id="btnText">Masuk ke Sistem</span>
            <div class="loader" id="btnLoader"></div>
          </button>
        </form>

        <p style="text-align: center; margin-top: 2rem; font-size: 0.75rem; color: var(--text-secondary); font-weight: 500;">
          &copy; 2026 KASEP Digital Ecosystem
        </p>
      </div>
    </div>

    <script src="../public/js/main.js"></script>
  </body>
</html>
