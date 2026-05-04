<?php
header("Content-Type: application/json");
require_once "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id_balita = $_GET['id_balita'] ?? '';
    if ($id_balita) {
        $query = "SELECT p.*, b.nama_balita, b.tgl_lahir, b.jenis_kelamin 
                  FROM pemeriksaan p 
                  JOIN balita b ON p.id_balita = b.id_balita 
                  WHERE p.id_balita = ? 
                  ORDER BY tgl_periksa ASC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_balita);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $query = "SELECT p.*, b.nama_balita, b.tgl_lahir 
                  FROM pemeriksaan p 
                  JOIN balita b ON p.id_balita = b.id_balita 
                  ORDER BY tgl_periksa DESC";
        $result = $conn->query($query);
    }
    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $id_balita = $data['id_balita'] ?? '';
    $berat_badan = $data['berat_badan'] ?? 0;
    $tinggi_badan = $data['tinggi_badan'] ?? 0;
    $status_gizi = $data['status_gizi'] ?? '';
    $tgl_periksa = $data['tgl_periksa'] ?? '';
    $tekanan_darah = $data['tekanan_darah'] ?? '';
    $lingkar_lengan = $data['lingkar_lengan'] ?? 0;
    $lingkar_perut = $data['lingkar_perut'] ?? 0;

    $stmt = $conn->prepare("INSERT INTO pemeriksaan (id_balita, berat_badan, tinggi_badan, status_gizi, tgl_periksa, tekanan_darah, lingkar_lengan, lingkar_perut) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iddsssss", $id_balita, $berat_badan, $tinggi_badan, $status_gizi, $tgl_periksa, $tekanan_darah, $lingkar_lengan, $lingkar_perut);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "message" => "Data pemeriksaan berhasil ditambahkan"
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Database error"]);
    }
}
?>
