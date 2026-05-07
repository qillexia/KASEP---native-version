<aside class="sidebar" id="kasepSidebar">
  <div class="sidebar-brand" style="margin-bottom: 0.5rem; padding: 1.5rem 1.5rem; text-align: center;">
    <svg width="160" height="45" viewBox="0 0 200 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="kasep-logo" onclick="window.location.href='dashboard.php'" style="cursor: pointer; filter: drop-shadow(0 0 10px rgba(16, 185, 129, 0.2));">
      <g>
        <circle cx="24" cy="24" r="22" stroke="#059669" stroke-width="3" />
        <path d="M 20 9 C 10 9, 7 22, 11 34 C 12 39, 16 44, 16 44" stroke="#059669" stroke-width="4" stroke-linecap="round"/>
        <path d="M 20 9 C 27 9, 30 16, 26 21 C 22 27, 17 28, 18 35 C 19 41, 25 44, 31 44 C 37 44, 40 37, 40 37" stroke="#059669" stroke-width="3.6" stroke-linecap="round"/>
        <circle cx="33" cy="23" r="4.4" fill="#059669"/>
        <path d="M 26 30 C 30 25, 39 27, 39 35 C 39 39, 35 43, 35 43" stroke="#059669" stroke-width="3.6" stroke-linecap="round"/>
      </g>
      <text x="60" y="36" style="font-family: 'Manrope', 'Inter', sans-serif; font-size: 30px; letter-spacing: 2px; font-weight: 800;" fill="#059669">KASEP</text>
    </svg>
  </div>
  <ul class="nav-links" id="sidebarNav">
    <li data-role="admin,kader,kades,ortua"><a href="dashboard.php">Dashboard</a></li>
    <li data-role="admin,kader,kades"><a href="data-balita.php">Data Balita</a></li>
    <li data-role="admin,kader"><a href="zscore.php">Kalkulator Z-Score</a></li>
    <li data-role="admin,kader"><a href="pemeriksaan-input.php">Input Pemeriksaan</a></li>
    <li data-role="admin,kader,kades,ortua"><a href="pemeriksaan-riwayat.php">Riwayat Pemeriksaan</a></li>
    <li data-role="admin,kader,kades,ortua"><a href="jadwal-posyandu.php">Jadwal Posyandu</a></li>
    <li data-role="admin,kader,kades,ortua"><a href="ai-assistant.php">AI Assistant</a></li>
    <li data-role="admin,kader"><a href="kuis-kader.php">Kelola Kuis</a></li>
    <li data-role="ortua"><a href="kuis-play.php">Mulai Kuis (Ortu)</a></li>
    <li data-role="admin,kader,kades,ortua"><a href="kelola-akun.php">Kelola Akun</a></li>
    <li data-role="admin,kader,kades"><a href="laporan-posyandu.php">Laporan Posyandu</a></li>
  </ul>

  <div class="sidebar-footer">
    <a href="#" id="btnLogout">Logout</a>
  </div>
</aside>

<!-- Mobile Toggle & Overlay -->
<div class="mobile-toggle" id="mobileToggle">
  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
  // Simple Role-Based Navigation Filter
  document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.getElementById("kasepSidebar");
    const toggle = document.getElementById("mobileToggle");
    const overlay = document.getElementById("sidebarOverlay");

    // Hamburger Toggle Logic
    const toggleSidebar = () => {
      sidebar.classList.toggle("active");
      overlay.classList.toggle("active");
    };

    if(toggle) toggle.addEventListener("click", toggleSidebar);
    if(overlay) overlay.addEventListener("click", toggleSidebar);

    const userStr = localStorage.getItem("kasep_user");
    if (userStr) {
      const user = JSON.parse(userStr);
      const role = user.role;
      const navItems = document.querySelectorAll("#sidebarNav li");

      navItems.forEach(item => {
        const allowedRoles = item.getAttribute("data-role").split(",");
        if (!allowedRoles.includes(role)) {
          item.style.display = "none";
        }
      });
      
      // Auto-active tab highlighting
      const currentPath = window.location.pathname.split("/").pop() || "dashboard.php";
      const links = document.querySelectorAll(".nav-links a");
      links.forEach(link => {
        if (link.getAttribute("href") === currentPath) {
          link.classList.add("active");
          // Close sidebar on mobile after clicking (if needed)
          link.addEventListener("click", () => {
            if(window.innerWidth <= 768) toggleSidebar();
          });
        }
      });
    } else {
      if (!window.location.pathname.includes("login.php")) {
        window.location.href = "login.php";
      }
    }
  });
</script>
