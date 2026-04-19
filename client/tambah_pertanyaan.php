<?php
session_start();
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = $_POST['kode'];
  $teks = $_POST['teks'];
  mysqli_query($conn, "INSERT INTO pertanyaan (kode, teks) VALUES ('$kode','$teks')");
  header("Location: kelola_pertanyaan.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Tambah Pertanyaan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-50">

<main class="max-w-xl mx-auto p-8 mt-20 bg-white rounded shadow">
  <h2 class="text-2xl font-bold mb-6">Tambah Pertanyaan</h2>
  <form method="POST">
    <div class="mb-4">
      <label>Kode</label>
      <input type="text" name="kode" required class="w-full border px-3 py-2 rounded">
    </div>
    <div class="mb-4">
      <label>Pertanyaan</label>
      <textarea name="teks" required class="w-full border px-3 py-2 rounded"></textarea>
    </div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
  </form>
</main>

</body>
</html>
