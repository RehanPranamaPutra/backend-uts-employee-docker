<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include 'index.php'; // koneksi ke database

$sql = "SELECT * FROM berita";
$result = $con->query($sql);

$response = array();

if ($result && $result->num_rows > 0) {
    $response['isSuccess'] = true;
    $response['message'] = 'Berhasil menampilkan Berita';
    $response['data'] = array();

    while ($row = $result->fetch_assoc()) {
        $response['data'][] = $row;
    }
} else {
    $response['isSuccess'] = false;
    $response['message'] = 'Gagal menampilkan Berita';
    $response['data'] = null;
}

echo json_encode($response);
?>
