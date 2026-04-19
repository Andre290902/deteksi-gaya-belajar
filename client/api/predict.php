<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Ambil data terbaru dari database
include '../koneksi.php';
$nama = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT * FROM jawaban_siswa WHERE nama='$nama' ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo json_encode(['error' => 'Data tidak ditemukan']);
    exit;
}

// Kirim ke Flask API
$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode(['data' => json_decode($data['jawaban'], true)])
    ]
];

$context = stream_context_create($options);
$response = file_get_contents('http://localhost:5000/predict', false, $context);

echo $response;