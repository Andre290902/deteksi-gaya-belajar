<?php
session_start();


include 'koneksi.php'; // koneksi ke DB

$query = "SELECT kode, teks FROM pertanyaan";
$result = mysqli_query($conn, $query);

$pertanyaan = [];

while ($row = mysqli_fetch_assoc($result)) {
  $pertanyaan[] = $row;
}

header('Content-Type: application/json');
echo json_encode($pertanyaan);
?>
