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
  <title>Beranda - Gaya Belajar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-white to-teal-100 min-h-screen font-sans">

  <!-- Navbar Minimal -->
  <nav class="bg-white shadow-md py-3 px-6 flex items-center justify-between">
    <div class="flex items-center space-x-3">
      <img src="assets/img/logo.png" alt="Logo Sekolah" class="w-10 h-10 object-cover rounded-full">
      <div>
        <h1 class="text-lg font-bold text-indigo-800">SMP Negeri 1 Kandat</h1>
        <p class="text-xs text-gray-500">Klasifikasi Gaya Belajar</p>
      </div>
    </div>
    <p class="text-sm text-gray-600 font-medium">Halo, <?php echo $_SESSION['username']; ?>!</p>
  </nav>

  <!-- Konten -->
  <div class="flex flex-col items-center justify-center mt-16 px-4 text-center">
    <h2 class="text-4xl font-extrabold text-indigo-800 mb-4 drop-shadow-md">Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
    <p class="text-gray-700 text-lg mb-8 max-w-xl leading-relaxed">
      Sistem ini membantu mengklasifikasikan gaya belajar siswa di SMP Negeri 1 Kandat.
      Silakan isi kuesioner dan temukan rekomendasi gaya belajar yang sesuai dengan dirimu!
    </p>

    <!-- Tombol Navigasi Tengah -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-2 w-full max-w-2xl">
      <a href="kuesioner.php" class="bg-indigo-600 hover:bg-indigo-700 text-white py-4 px-6 rounded-2xl text-lg font-semibold shadow-lg transform hover:scale-105 transition">
        📋 Isi Kuesioner
      </a>
      <a href="hasil.php" class="bg-green-600 hover:bg-green-700 text-white py-4 px-6 rounded-2xl text-lg font-semibold shadow-lg transform hover:scale-105 transition">
        📊 Lihat Hasil
      </a>
      <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white py-4 px-6 rounded-2xl text-lg font-semibold shadow-lg transform hover:scale-105 transition">
        🚪 Logout
      </a>
    </div>
  </div>

  <footer class="mt-24 text-center text-sm text-gray-500 py-6">
    &copy; <?php echo date('Y'); ?> SMP Negeri 1 Kandat. All rights reserved.
  </footer>

</body>
</html>
