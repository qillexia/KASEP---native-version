<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // READ
        $sql = "SELECT * FROM jadwal_posyandu ORDER BY tgl_pelaksanaan ASC";
        $result = $conn->query($sql);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) { $data[] = $row; }
        }
        echo json_encode($data);
        break;

    case 'POST':
        // CREATE or UPDATE
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id_jadwal'] ?? null;
        $nama = $conn->real_escape_string($input['nama_posyandu']);
        $lingk = $conn->real_escape_string($input['lingkungan']);
        $tgl = $conn->real_escape_string($input['tgl_pelaksanaan']);
        $jenis = $conn->real_escape_string($input['jenis_kegiatan']);

        if ($id) {
            // UPDATE
            $sql = "UPDATE jadwal_posyandu SET nama_posyandu='$nama', lingkungan='$lingk', tgl_pelaksanaan='$tgl', jenis_kegiatan='$jenis' WHERE id_jadwal=$id";
        } else {
            // CREATE
            $sql = "INSERT INTO jadwal_posyandu (nama_posyandu, lingkungan, tgl_pelaksanaan, jenis_kegiatan) VALUES ('$nama', '$lingk', '$tgl', '$jenis')";
        }

        if ($conn->query($sql)) {
            echo json_encode(["success" => true, "message" => "Jadwal berhasil disimpan"]);
        } else {
            echo json_encode(["success" => false, "message" => $conn->error]);
        }
        break;

    case 'DELETE':
        // DELETE
        $id = $_GET['id'] ?? null;
        if ($id) {
            $sql = "DELETE FROM jadwal_posyandu WHERE id_jadwal=$id";
            if ($conn->query($sql)) {
                echo json_encode(["success" => true, "message" => "Jadwal berhasil dihapus"]);
            } else {
                echo json_encode(["success" => false, "message" => $conn->error]);
            }
        }
        break;
}

$conn->close();
?>
