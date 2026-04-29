<?php

$host     = "localhost";
$user     = "root";
$password = "";
$database = "akselerasi_sma_spk";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die(json_encode([
        'error'   => true,
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]));
}

mysqli_set_charset($conn, 'utf8mb4');
?>
