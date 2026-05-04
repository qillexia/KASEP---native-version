<?php
require_once '../config/database.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

// Helper for parsing raw JSON if not multipart
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

// Determine the type of request (paket or soal)
$type = isset($_GET['type']) ? $_GET['type'] : (isset($_POST['type']) ? $_POST['type'] : (isset($input['type']) ? $input['type'] : 'soal'));
$action = isset($_POST['action']) ? $_POST['action'] : (isset($input['action']) ? $input['action'] : '');

// ==========================================
// HANDLE REQUESTS FOR KUIS_PAKET
// ==========================================
if ($type === 'paket') {
    if ($method === 'GET') {
        try {
            // Fetch packages along with the count of questions
            $query = "SELECT p.*, (SELECT COUNT(*) FROM kuis_soal WHERE id_paket = p.id_paket) as total_soal 
                      FROM kuis_paket p ORDER BY id_paket DESC";
            $result = $conn->query($query);
            $paket = [];
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $paket[] = $row;
                }
            }
            echo json_encode($paket);
        } catch(Exception $e) {
            echo json_encode(["success" => false, "message" => "Gagal mengambil data paket: " . $e->getMessage()]);
        }
        exit;
    }

    if ($method === 'POST') {
        if ($action === 'create') {
            $judul = $input['judul'] ?? '';
            $deskripsi = $input['deskripsi'] ?? '';
            
            $stmt = $conn->prepare("INSERT INTO kuis_paket (judul, deskripsi) VALUES (?, ?)");
            $stmt->bind_param("ss", $judul, $deskripsi);
            if($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Paket kuis berhasil dibuat!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal eksekusi: " . $stmt->error]);
            }
        } elseif ($action === 'update') {
            $id_paket = (int)($input['id_paket'] ?? 0);
            $judul = $input['judul'] ?? '';
            $deskripsi = $input['deskripsi'] ?? '';
            
            $stmt = $conn->prepare("UPDATE kuis_paket SET judul=?, deskripsi=? WHERE id_paket=?");
            $stmt->bind_param("ssi", $judul, $deskripsi, $id_paket);
            if($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Paket kuis berhasil diperbarui!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal eksekusi: " . $stmt->error]);
            }
        } elseif ($action === 'delete') {
            $id_paket = (int)($input['id_paket'] ?? 0);
            
            // Delete associated images first
            $stmt = $conn->prepare("SELECT gambar FROM kuis_soal WHERE id_paket = ?");
            $stmt->bind_param("i", $id_paket);
            $stmt->execute();
            $res = $stmt->get_result();
            while($row = $res->fetch_assoc()) {
                if ($row['gambar'] && file_exists("../" . $row['gambar'])) {
                    unlink("../" . $row['gambar']);
                }
            }
            
            // Delete associated questions
            $stmtDelSoal = $conn->prepare("DELETE FROM kuis_soal WHERE id_paket = ?");
            $stmtDelSoal->bind_param("i", $id_paket);
            $stmtDelSoal->execute();
            
            // Delete package
            $stmtDelPaket = $conn->prepare("DELETE FROM kuis_paket WHERE id_paket = ?");
            $stmtDelPaket->bind_param("i", $id_paket);
            
            if($stmtDelPaket->execute()) {
                echo json_encode(["success" => true, "message" => "Paket beserta seluruh soal berhasil dihapus!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal menghapus paket."]);
            }
        }
        exit;
    }
}

// ==========================================
// HANDLE REQUESTS FOR KUIS_SOAL
// ==========================================
if ($type === 'soal') {
    if ($method === 'GET') {
        $id_paket = isset($_GET['id_paket']) ? (int)$_GET['id_paket'] : 0;
        try {
            $stmt = $conn->prepare("SELECT * FROM kuis_soal WHERE id_paket = ? ORDER BY id_soal ASC");
            $stmt->bind_param("i", $id_paket);
            $stmt->execute();
            $result = $stmt->get_result();
            $soal = [];
            while ($row = $result->fetch_assoc()) {
                $soal[] = $row;
            }
            echo json_encode($soal);
        } catch(Exception $e) {
            echo json_encode(["success" => false, "message" => "Gagal mengambil data soal: " . $e->getMessage()]);
        }
        exit;
    }

    if ($method === 'POST') {
        if ($action === 'delete') {
            $id = isset($_POST['id_soal']) ? (int)$_POST['id_soal'] : (isset($input['id_soal']) ? (int)$input['id_soal'] : null);
            if ($id) {
                try {
                    $stmt = $conn->prepare("SELECT gambar FROM kuis_soal WHERE id_soal = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();
                    
                    if ($row && $row['gambar'] && file_exists("../" . $row['gambar'])) {
                        unlink("../" . $row['gambar']);
                    }

                    $stmt = $conn->prepare("DELETE FROM kuis_soal WHERE id_soal = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    echo json_encode(["success" => true, "message" => "Soal berhasil dihapus!"]);
                } catch(Exception $e) {
                    echo json_encode(["success" => false, "message" => "Gagal menghapus: " . $e->getMessage()]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "ID Soal tidak ditemukan."]);
            }
            exit;
        }

        // Handle Create / Update Soal (Using FormData)
        $id_paket = isset($_POST['id_paket']) ? (int)$_POST['id_paket'] : 0;
        $id_soal = isset($_POST['id_soal']) ? (int)$_POST['id_soal'] : null;
        $tipe_soal = $_POST['tipe_soal'] ?? 'pg';
        $pertanyaan = $_POST['pertanyaan'] ?? '';
        $opsi_a = $_POST['opsi_a'] ?? null;
        $opsi_b = $_POST['opsi_b'] ?? null;
        $opsi_c = $_POST['opsi_c'] ?? null;
        $opsi_d = $_POST['opsi_d'] ?? null;
        $jawaban_benar = $_POST['jawaban_benar'] ?? '';
        
        // Handle File Upload
        $gambarPath = isset($_POST['gambar_lama']) ? $_POST['gambar_lama'] : null;
        
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            $uploadDir = '../public/uploads/kuis/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = time() . '_' . basename($_FILES['gambar']['name']);
            $targetFilePath = $uploadDir . $fileName;
            
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
            $allowTypes = array('jpg','png','jpeg','gif');
            if (in_array(strtolower($fileType), $allowTypes)) {
                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath)) {
                    if ($gambarPath && file_exists("../" . $gambarPath)) {
                        unlink("../" . $gambarPath);
                    }
                    $gambarPath = "public/uploads/kuis/" . $fileName;
                } else {
                    echo json_encode(["success" => false, "message" => "Gagal mengunggah gambar."]);
                    exit;
                }
            } else {
                echo json_encode(["success" => false, "message" => "Format gambar tidak didukung."]);
                exit;
            }
        }

        try {
            if ($action === 'create') {
                $sql = "INSERT INTO kuis_soal (id_paket, tipe_soal, pertanyaan, gambar, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("issssssss", $id_paket, $tipe_soal, $pertanyaan, $gambarPath, $opsi_a, $opsi_b, $opsi_c, $opsi_d, $jawaban_benar);
                if($stmt->execute()) {
                    echo json_encode(["success" => true, "message" => "Soal berhasil ditambahkan!"]);
                } else {
                    echo json_encode(["success" => false, "message" => "Gagal eksekusi: " . $stmt->error]);
                }
            } elseif ($action === 'update') {
                $sql = "UPDATE kuis_soal SET tipe_soal=?, pertanyaan=?, gambar=?, opsi_a=?, opsi_b=?, opsi_c=?, opsi_d=?, jawaban_benar=? 
                        WHERE id_soal=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssssssi", $tipe_soal, $pertanyaan, $gambarPath, $opsi_a, $opsi_b, $opsi_c, $opsi_d, $jawaban_benar, $id_soal);
                if($stmt->execute()) {
                    echo json_encode(["success" => true, "message" => "Soal berhasil diperbarui!"]);
                } else {
                    echo json_encode(["success" => false, "message" => "Gagal eksekusi: " . $stmt->error]);
                }
            }
        } catch(Exception $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
    }
}

// ==========================================
// HANDLE REQUESTS FOR KUIS_HASIL
// ==========================================
if ($type === 'hasil') {
    if ($method === 'GET') {
        $id_paket = isset($_GET['id_paket']) ? (int)$_GET['id_paket'] : 0;
        try {
            if ($id_paket > 0) {
                $query = "SELECT h.*, u.username FROM kuis_hasil h JOIN users u ON h.id_user = u.id_user WHERE h.id_paket = ? ORDER BY h.tgl_kuis DESC";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $id_paket);
                $stmt->execute();
                $result = $stmt->get_result();
            } else {
                $query = "SELECT h.*, u.username, p.judul as paket_judul FROM kuis_hasil h JOIN users u ON h.id_user = u.id_user JOIN kuis_paket p ON h.id_paket = p.id_paket ORDER BY h.tgl_kuis DESC";
                $result = $conn->query($query);
            }
            
            $hasil = [];
            while ($row = $result ? $result->fetch_assoc() : []) {
                if ($row) $hasil[] = $row;
            }
            echo json_encode($hasil);
        } catch(Exception $e) {
            echo json_encode(["success" => false, "message" => "Gagal mengambil data hasil: " . $e->getMessage()]);
        }
        exit;
    }

    if ($method === 'POST') {
        $id_user = isset($input['id_user']) ? (int)$input['id_user'] : 0;
        $id_paket = isset($input['id_paket']) ? (int)$input['id_paket'] : 0;
        $skor = isset($input['skor']) ? (int)$input['skor'] : 0;
        
        try {
            $stmt = $conn->prepare("INSERT INTO kuis_hasil (id_user, id_paket, skor, tgl_kuis) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("iii", $id_user, $id_paket, $skor);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Hasil kuis berhasil disimpan!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Gagal menyimpan hasil: " . $stmt->error]);
            }
        } catch(Exception $e) {
            echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
        }
        exit;
    }
}
?>
