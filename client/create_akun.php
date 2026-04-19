<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buat Akun Baru</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-teal-100 min-h-screen font-sans">

<nav class="bg-indigo-50 shadow py-4 px-6 flex justify-between items-center">
  <h1 class="text-xl font-bold text-indigo-800">Buat Akun Baru</h1>
  <div class="space-x-5 text-sm font-semibold">
    <a href="admin.php" class="text-indigo-700 hover:text-indigo-900">Dashboard</a>
    <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
  </div>
</nav>

<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-3xl shadow-xl">
  <h2 class="text-2xl font-bold text-indigo-800 mb-6 text-center">Form Tambah Akun</h2>
  <form action="proses_create_akun.php" method="POST" class="space-y-5">
    <div>
      <label class="block font-semibold mb-1">Username</label>
      <input type="text" name="username" required class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
    </div>
    <div>
      <label class="block font-semibold mb-1">Password</label>
      <input type="password" name="password" required class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
    </div>
    <div>
      <label class="block font-semibold mb-1">Role</label>
      <select name="role" required class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
        <option value="">-- Pilih Role --</option>
        <option value="admin">Admin</option>
        <option value="guru">Guru</option>
        <option value="siswa">Siswa</option>
      </select>
    </div>
    <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">Simpan Akun</button>
  </form>
</div>

</body>
</html>
 