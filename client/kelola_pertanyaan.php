<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM pertanyaan ORDER BY kode_pertanyaan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pertanyaan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gradient-to-br from-green-100 to-blue-50 min-h-screen p-6">

  <!-- Header -->
  <div class="max-w-6xl mx-auto mb-6 flex justify-between items-center">
    <h1 class="text-3xl font-bold text-green-800">📋 Kelola Pertanyaan</h1>
    <a href="akses_guru.php" class="bg-green-600 text-white px-5 py-2 rounded-lg shadow hover:bg-green-700 transition">
      ⬅ Kembali ke Halaman Guru
    </a>
  </div>

  <!-- Konten Tabel -->
  <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-6 border border-green-200">
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs uppercase bg-green-100 text-green-800">
          <tr>
            <th scope="col" class="px-6 py-3 border">No</th>
            <th scope="col" class="px-6 py-3 border">Kode</th>
            <th scope="col" class="px-6 py-3 border">Isi Pertanyaan</th>
            <th scope="col" class="px-6 py-3 border text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
            <tr class="hover:bg-green-50 transition">
              <td class="px-6 py-4 border"><?php echo $no++; ?></td>
              <td class="px-6 py-4 border font-semibold text-blue-800"><?php echo htmlspecialchars($row['kode_pertanyaan']); ?></td>
              <td class="px-6 py-4 border"><?php echo htmlspecialchars($row['isi_pertanyaan']); ?></td>
              <td class="px-6 py-4 border text-center">
                <a href="edit_pertanyaan.php?kode=<?php echo urlencode($row['kode_pertanyaan']); ?>"
                   class="text-indigo-600 hover:underline mr-4 font-medium">Edit</a>t
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
