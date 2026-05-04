<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AI Assistant Gizi - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
      <?php include 'components/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content" style="
          overflow-y: hidden;
          display: flex;
          flex-direction: column;
          padding-bottom: 0;
          padding-right: 2rem;
        ">
            <header class="topbar" style="margin-bottom: 1rem">
                <div>
                    <h2 style="font-weight: 600">AI Assistant Gizi</h2>
                    <p style="color: var(--text-secondary); font-size: 0.9rem">
                        Konsultasi pintar gejala anak & resep MPASI lokal
                    </p>
                </div>
            </header>

            <!-- Chat Interface Layout -->
            <div class="glass-panel" style="
            padding: 1.5rem;
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
            margin-bottom: 1rem;
          ">
                <div class="chat-messages" id="chatMessages">
                    <div class="chat-bubble chat-ai">Selamat datang pada Layanan Asisten Pakar Gizi KASEP. Silakan jabarkan keluhan kesehatan klinis balita Anda atau ajukan konsultasi pedoman perancangan MPASI bergizi berbahan dasar pangan lokal.</div>
                </div>

                <div class="chat-typing" id="typingIndicator">
                    AI sedang mengetik balasan...
                </div>

                <form id="chatForm" class="chat-input-area">
                    <input type="text" id="chatInput" class="glass-input"
                        placeholder="Ketik keluhan gejala atau tanya resep MPASI..." autocomplete="off" required />
                    <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem; border-radius: 50px">
                        Kirim ➔
                    </button>
                </form>
            </div>
        </main>
    </div>

    <!-- Gunakan script utama -->
    <script src="../public/js/main.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const userStr = localStorage.getItem("kasep_user");
        if (userStr) {
          currentUser = JSON.parse(userStr);
          
          if (currentUser.role === 'kader' || currentUser.role === 'admin') {
        }
      });
    </script>
</body>

</html>
