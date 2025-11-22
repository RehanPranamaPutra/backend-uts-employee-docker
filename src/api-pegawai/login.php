<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once 'koneksi.php'; // pastikan koneksi mysqli $con aktif

$response = [];

// Ambil input dari POST (bisa juga pakai raw input JSON)
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validasi input
if (empty($username) || empty($password)) {
    $response = [
        "isSuccess" => false,
        "message" => "Username dan password harus diisi!",
        "data" => null
    ];
    echo json_encode($response);
    exit;
}

// Enkripsi password (sesuai dengan database kamu, misal MD5)
$encrypted_password = md5($password);

// Query aman pakai prepared statement (hindari SQL Injection)
$stmt = $con->prepare("SELECT id, username FROM users WHERE username = ? AND password = ? LIMIT 1");
$stmt->bind_param("ss", $username, $encrypted_password);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    $response = [
        "isSuccess" => true,
        "message" => "Login berhasil",
        "data" => [
            "id" => $row['id'],
            "username" => $row['username']
        ]
    ];
} else {
    $response = [
        "isSuccess" => false,
        "message" => "Username atau password salah!",
        "data" => null
    ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
