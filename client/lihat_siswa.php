<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'guru') {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-teal-100 min-h-screen font-sans">

<nav class="bg-indigo-50 shadow py-4 px-6 flex justify-between items-center">
  <h1 class="text-xl font-bold text-indigo-800">Data Siswa</h1>
  <div class="space-x-5 text-sm font-semibold">
    <a href="guru.php" class="text-indigo-700 hover:text-indigo-900">Dashboard</a>
    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
  </div>
</nav>

<div class="text-center mt-10">
  <h2 class="text-3xl font-bold text-indigo-800 mb-3">Daftar Siswa</h2>
  <p class="text-gray-600">Data siswa yang telah mengikuti kuesioner ditampilkan di sini.</p>
</div>

</body>
</html>
