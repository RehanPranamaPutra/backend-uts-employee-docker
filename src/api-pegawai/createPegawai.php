<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'koneksi.php';

// Ambil data dari POST
$name      = trim($_POST['name'] ?? '');
$position  = trim($_POST['position'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$email     = trim($_POST['email'] ?? '');
$address   = trim($_POST['address'] ?? '');
$create_at = date("Y-m-d H:i:s"); // otomatis waktu sekarang

// Validasi input
if (empty($name) || empty($position) || empty($phone) || empty($email)) {
    echo json_encode([
        "status" => "error",
        "code" => 400,
        "message" => "Semua field wajib diisi!",
        "data" => null
    ], JSON_PRETTY_PRINT);
    exit;
}

// Siapkan query (pastikan nama tabel benar, misal: employees)
$query = "INSERT INTO employess (name, position, phone, email, address, create_at) 
          VALUES (?, ?, ?, ?, ?, ?)";


$stmt = $con->prepare($query);
$stmt->bind_param("ssssss", $name, $position, $phone, $email, $address, $create_at);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "code" => 201,
        "message" => "Data pegawai berhasil ditambahkan",
        "data" => [
            "id" => $stmt->insert_id,
            "name" => $name,
            "position" => $position,
            "phone" => $phone,
            "email" => $email,
            "address" => $address,
            "create_at" => $create_at
        ]
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status" => "error",
        "code" => 500,
        "message" => "Terjadi kesalahan saat menambahkan data pegawai",
        "error_detail" => $stmt->error,
        "data" => null
    ], JSON_PRETTY_PRINT);
}

$stmt->close();
$con->close();
