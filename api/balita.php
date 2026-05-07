<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $lingkungan = $_GET['lingkungan'] ?? 'all';
    $where = "";
    if ($lingkungan !== 'all') {
        $where = " WHERE lingkungan = '" . $conn->real_escape_string($lingkungan) . "'";
    }
    
    $result = $conn->query("SELECT * FROM balita $where ORDER BY nama_balita ASC");
    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} 
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (isset($data['action']) && $data['action'] === 'update') {
        $id_balita = $data['id_balita'];
        $nama_balita = $data['nama_balita'];
        $tgl_lahir = $data['tgl_lahir'];
        $jenis_kelamin = $data['jenis_kelamin'];
        $nama_ortu = $data['nama_ortu'];
        $alamat = $data['alamat'] ?? '';
        $lingkungan = $data['lingkungan'] ?? '';
        
        $stmt = $conn->prepare("UPDATE balita SET nama_balita=?, tgl_lahir=?, jenis_kelamin=?, nama_ortu=?, alamat=?, lingkungan=? WHERE id_balita=?");
        $stmt->bind_param("ssssssi", $nama_balita, $tgl_lahir, $jenis_kelamin, $nama_ortu, $alamat, $lingkungan, $id_balita);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Data berhasil diupdate"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal update data"]);
        }
    } 
    elseif (isset($data['action']) && $data['action'] === 'delete') {
        $id_balita = $data['id_balita'];
        $stmt = $conn->prepare("DELETE FROM balita WHERE id_balita=?");
        $stmt->bind_param("i", $id_balita);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal menghapus data"]);
        }
    }
    else {
        // CREATE
        $nama_balita = $data['nama_balita'];
        $tgl_lahir = $data['tgl_lahir'];
        $jenis_kelamin = $data['jenis_kelamin'];
        $nama_ortu = $data['nama_ortu'];
        $alamat = $data['alamat'] ?? '';
        $lingkungan = $data['lingkungan'] ?? '';
        
        $stmt = $conn->prepare("INSERT INTO balita (nama_balita, tgl_lahir, jenis_kelamin, nama_ortu, alamat, lingkungan) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nama_balita, $tgl_lahir, $jenis_kelamin, $nama_ortu, $alamat, $lingkungan);
        
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Data berhasil ditambahkan"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal menambah data"]);
        }
    }
}
?>
