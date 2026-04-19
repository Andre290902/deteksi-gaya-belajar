<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Beranda Guru</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-100 min-h-screen">

  <!-- Header -->
  <header class="bg-gradient-to-r from-blue-800 to-green-700 text-white px-6 py-4 shadow-lg flex justify-between items-center">
    <div class="flex items-center gap-4">
      <img src="assets/img/logo.png" alt="Logo Sekolah" class="w-12 h-12 rounded-full border-2 border-white">
      <div>
        <h1 class="text-xl font-bold">SMPN 1 Kandat</h1>
        <p class="text-sm text-green-100">Selamat datang, Guru! 👋</p>
      </div>
    </div>
    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 text-sm rounded shadow">Logout</a>
  </header>

  <!-- Konten -->
  <main class="max-w-5xl mx-auto py-10 px-6">
    <h2 class="text-3xl font-bold text-blue-800 mb-8 text-center">📚 Akses Guru - Sistem Klasifikasi Gaya Belajar Siswa</h2>

    <div class="grid gap-8 sm:grid-cols-2">
      <!-- Menu Cek Siswa -->
      <a href="kelola_siswa2.php" class="group block p-6 bg-white rounded-3xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 border border-green-100">
        <div class="flex items-center gap-4 mb-3">
          <div class="text-4xl">👥</div>
          <h3 class="text-xl font-semibold text-green-700 group-hover:underline">Cek Data Siswa</h3>
        </div>
        <p class="text-gray-700">Lihat hasil klasifikasi gaya belajar dan ekspor data siswa ke Excel.</p>
      </a>

      <!-- Menu Pertanyaan -->
      <a href="kelola_pertanyaan.php" class="group block p-6 bg-white rounded-3xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 border border-green-100">
        <div class="flex items-center gap-4 mb-3">
          <div class="text-4xl">📝</div>
          <h3 class="text-xl font-semibold text-green-700 group-hover:underline">Lihat Pertanyaan</h3>
        </div>
        <p class="text-gray-700">Tinjau pertanyaan kuesioner sesuai kategori gaya belajar siswa.</p>
      </a>
    </div>
  </main>

</body>
</html>
