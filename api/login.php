<?php
header("Content-Type: application/json");
require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if ($user['password'] === $password) {
        echo json_encode([
            "success" => true,
            "message" => "Login berhasil! Mengalihkan...",
            "user" => [
                "id_user" => $user['id_user'], 
                "role" => $user['role'], 
                "username" => $user['username'],
                "nama" => $user['nama']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Password salah, silakan coba lagi"
        ]);
    }
} else {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Username tidak ditemukan"
    ]);
}
?>
