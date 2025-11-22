<?php

// $host = "db";
// $db = "db_berita";
// $user = "userku";
// $pass = "passku";

// try {
//     $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4",
//      $user, $pass,[
//         PDO::=> PDO::ERRMODE_EXCEPTION
//      ]);
//     echo "Koneksi Berhasil";
// } catch (PDOException $e) {
//     echo "Koneksi Gagal: " . $e->getMessage();
// }

$con = new mysqli('db', 'root', 'root123', 'uts_microservice_rehan');
