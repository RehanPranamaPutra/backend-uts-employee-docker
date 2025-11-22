<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'koneksi.php';

// Ambil ID dari request
$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (empty($id)) {
    echo json_encode([
        "status" => "error",
        "code" => 400,
        "message" => "ID pegawai tidak boleh kosong",
        "data" => (object)[]
    ], JSON_PRETTY_PRINT);
    exit;
}

// Cek apakah data dengan ID tersebut ada
$check = $con->prepare("SELECT id, name FROM employess WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "code" => 404,
        "message" => "Data pegawai dengan ID tersebut tidak ditemukan",
        "data" => (object)[]
    ], JSON_PRETTY_PRINT);
    exit;
}

$row = $result->fetch_assoc();
$check->close();

// Hapus data
$stmt = $con->prepare("DELETE FROM employess WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "code" => 200,
        "message" => "Data pegawai berhasil dihapus",
        "data" => [
            "id" => $id,
            "name" => $row['name']
        ]
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        "status" => "error",
        "code" => 500,
        "message" => "Terjadi kesalahan saat menghapus data pegawai",
        "error_detail" => $stmt->error,
        "data" => (object)[]
    ], JSON_PRETTY_PRINT);
}

$stmt->close();
$con->close();
?>
