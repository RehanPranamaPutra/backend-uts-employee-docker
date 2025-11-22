<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Koneksi database
include 'koneksi.php';

$response = [];

// Ambil data dari POST
$username = $_POST['username'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$password = $_POST['password'] ?? '';

// Validasi input
if (empty($username) || empty($fullname) || empty($password)) {
    $response = [
        "status" => false,
        "code" => 400,
        "message" => "Username, Fullname, dan Password wajib diisi!",
        "data" => null
    ];
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
}

// Enkripsi password
$encrypted_password = md5($password);

// Cek apakah username sudah terdaftar
$check = $con->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $response = [
        "status" => false,
        "code" => 409,
        "message" => "Username sudah terdaftar, silakan gunakan yang lain.",
        "data" => null
    ];
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
}

// Simpan user baru
$stmt = $con->prepare("INSERT INTO users (username, fullname, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $fullname, $encrypted_password);

if ($stmt->execute()) {
    $newUserId = $stmt->insert_id;

    $response = [
        "status" => true,
        "code" => 201,
        "message" => "Registrasi berhasil!",
        "data" => [
            "id" => $newUserId,
            "username" => $username,
            "fullname" => $fullname
        ]
    ];
} else {
    $response = [
        "status" => false,
        "code" => 500,
        "message" => "Terjadi kesalahan pada server saat registrasi.",
        "data" => null
    ];
}

// Output JSON
echo json_encode($response, JSON_PRETTY_PRINT);
?>
