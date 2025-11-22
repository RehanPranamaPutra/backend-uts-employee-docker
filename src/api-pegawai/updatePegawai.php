<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'koneksi.php';

// Ambil data dari POST
$id         = trim($_POST['id'] ?? '');
$name       = trim($_POST['name'] ?? '');
$position   = trim($_POST['position'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$email      = trim($_POST['email'] ?? '');
$address    = trim($_POST['address'] ?? '');
$update_add = date("Y-m-d H:i:s"); // otomatis update waktu saat edit

// Validasi input
if (empty($id) || empty($name) || empty($position) || empty($phone) || empty($email)) {
    echo json_encode([
        "status" => "error",
        "code" => 400,
        "message" => "Semua field wajib diisi!",
        "data" => null
    ], JSON_PRETTY_PRINT);
    exit;
}

// Cek apakah data pegawai ada
$check = $con->prepare("SELECT id FROM employess WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "code" => 404,
        "message" => "Data pegawai dengan ID tersebut tidak ditemukan",
        "data" => null
    ], JSON_PRETTY_PRINT);
    exit;
}
$check->close();

// Lakukan update data
$stmt = $con->prepare("UPDATE employess 
    SET name = ?, position = ?, phone = ?, email = ?, address = ?, update_add = ?
    WHERE id = ?");
$stmt->bind_param("ssssssi", $name, $position, $phone, $email, $address, $update_add, $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "code" => 200,
        "message" => "Data pegawai berhasil diperbarui",
        "data" => [
            "id" => $id,
            "name" => $name,
            "position" => $position,
            "phone" => $phone,
            "email" => $email,
            "address" => $address,
            "update_add" => $update_add
        ]
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status" => "error",
        "code" => 500,
        "message" => "Terjadi kesalahan saat memperbarui data pegawai",
        "error_detail" => $stmt->error,
        "data" => null
    ], JSON_PRETTY_PRINT);
}

$stmt->close();
$con->close();
?>
