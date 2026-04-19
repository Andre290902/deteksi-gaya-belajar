<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
  echo json_encode(['status' => 'kosong']);
  exit();
}

// Misal ambil data siswa dari database
include 'koneksi.php'; // pastikan file koneksi ada
$username = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data) {
  echo json_encode(['status' => 'ada', 'data' => $data]);
} else {
  echo json_encode(['status' => 'kosong']);
}
