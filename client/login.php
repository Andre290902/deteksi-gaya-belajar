<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Gaya Belajar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-300 via-blue-100 to-teal-200 min-h-screen flex items-center justify-center">

  <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-sm">
    <div class="text-center mb-6">
      <img src="assets/img/logo.png" alt="Logo" class="w-20 h-20 mx-auto mb-2 rounded-full">
      <h1 class="text-3xl font-bold text-indigo-700">Login Sistem</h1>
      <p class="text-sm text-gray-500">Gaya Belajar Siswa</p>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="bg-red-100 text-red-700 p-3 mb-4 rounded-lg text-center font-semibold shadow">
        <?php 
          echo htmlspecialchars($_SESSION['error']); 
          unset($_SESSION['error']); 
        ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="proses_login.php" class="space-y-4">
      <div>
        <label class="block text-sm font-semibold mb-1">Username</label>
        <input type="text" name="username" class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none" required>
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Password</label>
        <input type="password" name="password" class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none" required>
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Pilih Role</label>
        <select name="role" class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none" required>
          <option value="">-- Pilih Role --</option>
          <option value="Admin">Admin</option>
          <option value="Guru">Guru</option>
          <option value="Siswa">Siswa</option>
        </select>
      </div>
      <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">Masuk</button>
    </form>
  </div>

</body>
</html>
