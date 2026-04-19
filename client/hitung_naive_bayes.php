<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hitung Naive Bayes</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-50">

<!-- Sidebar -->
<aside class="w-64 bg-blue-800 text-white p-6 space-y-4 h-screen">
  <h1 class="text-2xl font-bold mb-6">Guru Panel</h1>
  <a href="akses_guru.php" class="block py-2 px-3 hover:bg-blue-700 rounded">🏠 Beranda</a>
  <a href="kelola_siswa.php" class="block py-2 px-3 hover:bg-blue-700 rounded">👥 Data Siswa</a>
  <a href="hitung_naive_bayes.php" class="block py-2 px-3 bg-blue-700 rounded">📊 Hitung Naive Bayes</a>
  <a href="logout.php" class="block bg-red-600 text-center rounded py-2 mt-auto">Logout</a>
</aside>

<!-- Konten -->
<main class="flex-1 p-8">
  <h2 class="text-2xl font-bold text-blue-800 mb-6">Upload Data Excel/CSV untuk Perhitungan Naive Bayes</h2>

  <form action="proses_naive_bayes.php" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-xl shadow-md max-w-xl">
    <div>
      <label class="block font-semibold mb-2">Pilih File (.xlsx / .xls / .csv):</label>
      <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full border border-gray-300 p-2 rounded-lg">
    </div>
    <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 font-semibold">Proses</button>
  </form>
</main>

</body>
</html>
