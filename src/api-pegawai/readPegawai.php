<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'koneksi.php';

// Ambil semua data pegawai dari tabel employess
$query = "SELECT * FROM employess ORDER BY id DESC";
$result = $con->query($query);

if (!$result) {
    echo json_encode([
        "status" => "error",
        "code" => 500,
        "message" => "Gagal mengambil data pegawai",
        "error_detail" => $con->error,
        "data" => null
    ], JSON_PRETTY_PRINT);
    exit;
}

// Jika data kosong
if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "success",
        "code" => 200,
        "message" => "Tidak ada data pegawai yang ditemukan",
        "total" => 0,
        "data" => []
    ], JSON_PRETTY_PRINT);
    exit;
}

// Jika ada data
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id"         => (int)$row['id'],
        "name"       => $row['name'],
        "position"   => $row['position'],
        "phone"      => $row['phone'],
        "email"      => $row['email'],
        "address"    => $row['address'],
        "create_at"  => $row['create_at'],
        "update_add" => $row['update_add']
    ];
}

echo json_encode([
    "status" => "success",
    "code" => 200,
    "message" => "Data pegawai berhasil diambil",
    "total" => count($data),
    "data" => $data
], JSON_PRETTY_PRINT);

$con->close();
?>
