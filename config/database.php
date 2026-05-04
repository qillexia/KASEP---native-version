<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kasep_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi database gagal: " . $conn->connect_error]));
}
$conn->set_charset("utf8");
?>
