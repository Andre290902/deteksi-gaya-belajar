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
  <title>Dashboard Admin | Gaya Belajar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-green-100 to-white font-sans min-h-screen">

  <!-- Navbar -->
  <header class="flex items-center justify-between bg-gradient-to-r from-blue-800 to-green-700 text-white p-4 shadow-lg">
    <div class="flex items-center space-x-3">
      <img src="assets/img/logo.png" alt="Logo Sekolah" class="w-10 h-10 object-cover rounded-full border-2 border-white" />
      <div>
        <h1 class="text-lg font-bold">SMPN 1 Kandat</h1>
        <p class="text-xs text-green-100">Admin Panel</p>
      </div>
    </div>
    <div class="flex items-center space-x-4">
      <span class="font-semibold">👤 <?php echo $_SESSION['username']; ?></span>
      <a href="logout.php" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600 transition text-sm font-medium shadow-md">Logout</a>
    </div>
  </header>

  <!-- Konten Utama -->
  <main class="p-10">
    <h2 class="text-4xl font-bold text-center text-blue-800 mb-10 drop-shadow-md">Selamat Datang, Admin!</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Data Siswa -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 transform hover:scale-105 p-6 text-center">
        <div class="text-5xl mb-3">📚</div>
        <h3 class="text-2xl font-semibold text-green-700">Data Siswa</h3>
        <p class="text-gray-600 mt-2">Kelola data siswa dan hasil kuesioner mereka.</p>
        <a href="kelola_siswa.php" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">Lihat Data</a>
      </div>

      <!-- Kelola Akun -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 transform hover:scale-105 p-6 text-center">
        <div class="text-5xl mb-3">🛠️</div>
        <h3 class="text-2xl font-semibold text-green-700">Kelola Akun</h3>
        <p class="text-gray-600 mt-2">Buat dan atur akun Admin, Guru, dan Siswa.</p>
        <a href="registrasi.php" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">Kelola Akun</a>
      </div>

      <!-- Jawaban Siswa -->
      <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition duration-300 transform hover:scale-105 p-6 text-center">
        <div class="text-5xl mb-3">📝</div>
        <h3 class="text-2xl font-semibold text-green-700">Jawaban Siswa</h3>
        <p class="text-gray-600 mt-2">Lihat semua jawaban kuesioner siswa.</p>
        <a href="jawaban_siswa.php" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">Lihat Jawaban</a>
      </div>
    </div>
  </main>

</body>
</html>
