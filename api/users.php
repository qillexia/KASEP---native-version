<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $action = $_GET['action'] ?? 'read';
    if ($action === 'read') {
        try {
            $result = $conn->query("SELECT id_user as id, username, nama, password, role FROM users ORDER BY id_user DESC");
            $users = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $users[] = $row;
                }
            }
            echo json_encode($users);
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Gagal mengambil data pengguna."]);
        }
        exit;
    } elseif ($action === 'read_single') {
        $id = (int)($_GET['id'] ?? 0);
        try {
            $stmt = $conn->prepare("SELECT id_user as id, username, nama, password, role FROM users WHERE id_user = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows > 0) {
                echo json_encode($res->fetch_assoc());
            } else {
                echo json_encode(["success" => false, "message" => "Pengguna tidak ditemukan."]);
            }
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Kesalahan server."]);
        }
        exit;
    }
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action'] ?? '';

    if ($action === 'create') {
        $username = trim($data['username'] ?? '');
        $nama = trim($data['nama'] ?? '');
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? 'ortu';

        if (empty($username) || empty($password)) {
            echo json_encode(["success" => false, "message" => "Username dan Password tidak boleh kosong."]);
            exit;
        }

        try {
            // Cek username unik
            $cek = $conn->prepare("SELECT id_user FROM users WHERE username = ?");
            $cek->bind_param("s", $username);
            $cek->execute();
            if ($cek->get_result()->num_rows > 0) {
                echo json_encode(["success" => false, "message" => "Username sudah digunakan, pilih yang lain."]);
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO users (username, nama, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $nama, $password, $role);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Akun berhasil dibuat!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal menyimpan ke database."]);
            }
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Terjadi kesalahan sistem: " . $e->getMessage()]);
        }
    } elseif ($action === 'update') {
        $id = (int)($data['id'] ?? 0);
        $username = trim($data['username'] ?? '');
        $nama = trim($data['nama'] ?? '');
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? 'ortu';

        try {
            // Cek username unik selain id ini
            $cek = $conn->prepare("SELECT id_user FROM users WHERE username = ? AND id_user != ?");
            $cek->bind_param("si", $username, $id);
            $cek->execute();
            if ($cek->get_result()->num_rows > 0) {
                echo json_encode(["success" => false, "message" => "Username sudah digunakan oleh akun lain."]);
                exit;
            }

            $stmt = $conn->prepare("UPDATE users SET username=?, nama=?, password=?, role=? WHERE id_user=?");
            $stmt->bind_param("ssssi", $username, $nama, $password, $role, $id);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Perubahan akun berhasil disimpan!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal memperbarui akun."]);
            }
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Terjadi kesalahan sistem: " . $e->getMessage()]);
        }
    } elseif ($action === 'delete') {
        $id = (int)($data['id'] ?? 0);
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE id_user=?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Akun berhasil dihapus!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal menghapus akun."]);
            }
        } catch (Exception $e) {
            echo json_encode(["success" => false, "message" => "Terjadi kesalahan sistem."]);
        }
    }
}
?>
