<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kelola Akun Pengguna - KASEP</title>
    <link rel="stylesheet" href="../public/css/style.css?v=4" />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <style>
      .role-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
      }
      .role-kader {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
      }
      .role-ortu {
        background: rgba(59, 130, 246, 0.2);
        color: #60a5fa;
        border: 1px solid rgba(59, 130, 246, 0.3);
      }
      .role-admin {
        background: rgba(139, 92, 246, 0.2);
        color: #a78bfa;
        border: 1px solid rgba(139, 92, 246, 0.3);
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
            <h2 style="font-weight: 600" id="mainHeader">Manajemen Akun Pengguna</h2>
            <p style="color: var(--text-secondary); font-size: 0.9rem" id="mainSubHeader">
              Buat dan atur hak akses untuk Kader dan Orang Tua Balita
            </p>
          </div>
        </header>

        <div class="dashboard-layout-main" style="grid-template-columns: 1fr;">
          <!-- Panel Form Input -->
          <div class="glass-panel" style="padding: 1.5rem;">
            <h3 class="card-title" id="formTitle">Buat Akun Baru</h3>
            <form id="formUser">
              <input type="hidden" id="userId" />
              <input type="hidden" id="formAction" value="create" />
              
              <div class="form-grid">
                <div class="form-group">
                  <label for="username">Username</label>
                  <input type="text" id="username" class="glass-input" required placeholder="Contoh: ibubudi_ortu" />
                </div>
                <div class="form-group">
                  <label for="nama">Nama Lengkap</label>
                  <input type="text" id="nama" class="glass-input" required placeholder="Masukkan Nama Lengkap" />
                </div>
                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="text" id="password" class="glass-input" required placeholder="Masukkan password kuat" />
                </div>
                <div class="form-group" id="roleGroup">
                  <label for="role">Hak Akses (Role)</label>
                  <select id="role" class="glass-input" required>
                    <option value="ortu">Orang Tua (Ortu)</option>
                    <option value="kader">Kader Posyandu</option>
                    <option value="admin">Administrator</option>
                  </select>
                </div>
              </div>
              <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan Akun</button>
                <button type="button" class="btn" id="btnCancel" style="display: none; background: rgba(255,255,255,0.1); color: white;">Batal Edit</button>
              </div>
            </form>
          </div>

          <!-- Tabel Data User -->
          <div class="glass-panel" id="userListPanel" style="padding: 1.5rem; overflow-x: auto;">
            <h3 class="card-title" style="margin-bottom: 1rem">Daftar Akun Terdaftar</h3>
            <table>
              <thead>
                <tr>
                  <th>No</th>
                  <th>Username</th>
                  <th>Nama Lengkap</th>
                  <th>Role Akses</th>
                  <th style="text-align: center;">Aksi</th>
                </tr>
              </thead>
              <tbody id="tableUsers">
                <!-- Data dari API diload di sini -->
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <script src="../public/js/main.js"></script>
    <script>
      let currentUsers = [];
      let currentUserSession = JSON.parse(localStorage.getItem("kasep_user") || "{}");
      const formUser = document.getElementById('formUser');
      const btnCancel = document.getElementById('btnCancel');

      document.addEventListener('DOMContentLoaded', () => {
          if (currentUserSession.role === 'ortu' || currentUserSession.role === 'ortua') {
              setupParentView();
          } else {
              loadUsers();
          }
      });

      async function setupParentView() {
          // Hide list panel
          const listPanel = document.getElementById('userListPanel');
          if (listPanel) listPanel.style.display = 'none';
          
          document.getElementById('mainHeader').textContent = "Kelola Profil Saya";
          document.getElementById('mainSubHeader').textContent = "Perbarui informasi akun dan keamanan Anda.";
          document.getElementById('formTitle').textContent = "Data Akun Anda";
          document.getElementById('roleGroup').style.display = 'none'; // Parents can't change roles
          
          // Fetch current user data
          try {
              const userId = currentUserSession.id_user || currentUserSession.id;
              const res = await fetch(`../api/users.php?action=read_single&id=${userId}`);
              if(res.ok) {
                  const u = await res.json();
                  document.getElementById('formAction').value = "update";
                  document.getElementById('userId').value = u.id;
                  document.getElementById('username').value = u.username;
                  document.getElementById('nama').value = u.nama || "";
                  document.getElementById('password').value = u.password;
                  document.getElementById('role').value = u.role;
                  document.getElementById('btnSubmit').textContent = "Simpan Perubahan";
              }
          } catch(e) { console.error(e); }
      }

      async function loadUsers() {
        try {
          const res = await fetch("../api/users.php?action=read");
          if(res.ok) {
            currentUsers = await res.json();
            renderTable();
          }
        } catch(e) {
          console.error(e);
        }
      }

      function renderTable() {
        const tbody = document.getElementById('tableUsers');
        tbody.innerHTML = '';
        currentUsers.forEach((u, index) => {
          const tr = document.createElement('tr');
          
          let roleClass = 'role-ortu';
          let roleLabel = 'Orang Tua';
          
          if(u.role === 'kader') {
              roleClass = 'role-kader';
              roleLabel = 'Kader';
          } else if(u.role === 'admin') {
              roleClass = 'role-admin';
              roleLabel = 'Admin';
          }

          tr.innerHTML = `
            <td>${index + 1}</td>
            <td style="font-weight: 500;">${u.username}</td>
            <td>${u.nama || '-'}</td>
            <td><span class="role-badge ${roleClass}">${roleLabel}</span></td>
            <td style="text-align: center;">
              <button class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(59, 130, 246, 0.2); color: #60a5fa;" onclick="editUser(${u.id})">Edit</button>
              <button class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.2); color: #f87171; margin-left: 0.5rem;" onclick="deleteUser(${u.id})">Hapus</button>
            </td>
          `;
          tbody.appendChild(tr);
        });
      }

      formUser.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const payload = {
          action: document.getElementById('formAction').value,
          username: document.getElementById('username').value,
          nama: document.getElementById('nama').value,
          password: document.getElementById('password').value,
          role: document.getElementById('role').value
        };
        
        if(payload.action === 'update') {
            payload.id = document.getElementById('userId').value;
        }

        try {
          const res = await fetch("../api/users.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          if(data.success) {
            alert(data.message);
            if (currentUserSession.role === 'ortu' || currentUserSession.role === 'ortua') {
                setupParentView();
            } else {
                resetForm();
                loadUsers();
            }
          } else {
            alert(data.message || "Gagal menyimpan akun.");
          }
        } catch(err) {
          console.error(err);
          alert("Terjadi kesalahan jaringan saat menyimpan data.");
        }
      });

      function editUser(id) {
        const u = currentUsers.find(x => x.id == id);
        if(!u) return;

        document.getElementById('formTitle').textContent = "Edit Akun Pengguna";
        document.getElementById('formAction').value = "update";
        document.getElementById('userId').value = u.id;
        document.getElementById('username').value = u.username;
        document.getElementById('nama').value = u.nama || "";
        document.getElementById('password').value = u.password; 
        document.getElementById('role').value = u.role;
        document.getElementById('btnSubmit').textContent = "Simpan Perubahan";
        btnCancel.style.display = "inline-flex";
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      function resetForm() {
        formUser.reset();
        document.getElementById('formTitle').textContent = "Buat Akun Baru";
        document.getElementById('formAction').value = "create";
        document.getElementById('userId').value = "";
        document.getElementById('btnSubmit').textContent = "Simpan Akun";
        btnCancel.style.display = "none";
      }

      btnCancel.addEventListener('click', resetForm);

      async function deleteUser(id) {
        if(confirm("Apakah Anda yakin ingin menghapus akun ini secara permanen?")) {
          try {
            const res = await fetch("../api/users.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ action: "delete", id: id })
            });
            const data = await res.json();
            if(data.success) {
              alert("Akun berhasil dihapus.");
              loadUsers();
            } else {
              alert(data.message || "Gagal menghapus akun.");
            }
          } catch(err) {
            console.error(err);
            alert("Terjadi kesalahan jaringan.");
          }
        }
      }
    </script>
  </body>
</html>
