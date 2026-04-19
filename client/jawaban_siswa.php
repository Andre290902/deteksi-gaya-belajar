<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
include 'koneksi.php';
function fmt($v) {
  return number_format($v, 4, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Jawaban & Perhitungan NB | Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function toggleDetail(id) {
      const detail = document.getElementById("detail-" + id);
      detail.classList.toggle("hidden");
    }
  </script>
</head>
<body class="bg-gray-50 flex">

<!-- Sidebar -->
<aside class="fixed top-0 left-0 w-64 h-screen bg-blue-900 text-white flex flex-col shadow-lg">
  <div class="flex items-center space-x-3 px-6 py-5 border-b border-blue-700">
    <img src="assets/img/logo.png" class="w-10 h-10 rounded-full border-2 border-white" alt="Logo" />
    <div>
      <h1 class="text-lg font-bold">SMPN 1 Kandat</h1>
      <p class="text-sm text-blue-300">Admin Panel</p>
    </div>
  </div>
  <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
    <a href="akses_admin.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">🏠 Beranda</a>
    <a href="kelola_siswa.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">👥 Data Siswa</a>
    <a href="jawaban_siswa.php" class="block px-4 py-2 rounded bg-blue-700 font-medium">📋 Jawaban Siswa</a>
    <a href="registrasi.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">🔐 Kelola Akun</a>
  </nav>
  <div class="px-4 py-4 border-t border-blue-700">
    <a href="logout.php" class="block bg-red-500 text-center py-2 rounded hover:bg-red-600 transition">Logout</a>
  </div>
</aside>

<!-- Konten Utama -->
<main class="ml-64 w-full p-8">
  <h2 class="text-3xl font-bold text-gray-800 mb-6">📊 Data Jawaban & Perhitungan NB</h2>

  <!-- Form Upload Excel -->
  <div class="mb-8 p-6 bg-white rounded-lg shadow-md border border-blue-200">
    <h3 class="text-lg font-semibold text-blue-800 mb-3">📤 Upload File Excel Jawaban Siswa</h3>
    <form action="upload_jawaban.php" method="post" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih File Excel:</label>
        <input type="file" name="file_excel" accept=".xls,.xlsx" required class="block w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none">
      </div>
      <div class="text-sm text-gray-600 bg-blue-50 border border-blue-200 p-3 rounded">
        📄 <strong>Format Excel:</strong><br>
        Baris pertama harus berisi header:<br>
        <code class="text-blue-700">user_id, v1–v15, a1–a15, k1–k15, hasil</code><br>
        Contoh:<br>
        <code class="text-blue-700">101, 1,2,3..., Visual</code>
      </div>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Upload & Proses</button>
    </form>
  </div>
    <!-- Form Search -->
<form method="GET" class="mb-4 flex items-center gap-3">
  <input type="text" name="search" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" 
         placeholder="Cari nama siswa..." 
         class="border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-200" />
  <button type="submit" 
          class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Cari</button>
  <?php if (isset($_GET['search']) && $_GET['search'] != ''): ?>
    <a href="jawaban_siswa.php" 
       class="text-sm text-red-600 hover:underline">Reset</a>
  <?php endif; ?>
</form>

  <!-- Tabel Jawaban -->
  <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
    <table class="w-full text-sm text-left text-gray-800">
      <thead class="bg-blue-100 text-blue-800 border-b">
        <tr>
          <th class="p-3 text-center">No</th>
          <th class="p-3 text-center">ID Siswa</th>
          <th class="p-3">Nama</th>
          <th class="p-3">V1–V15</th>
          <th class="p-3">A1–A15</th>
          <th class="p-3">K1–K15</th>
          <th class="p-3 text-center">Hasil</th>
          <th class="p-3 text-center">Detail NB</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
        $query = "SELECT jawaban_siswa.*, siswa.nama FROM jawaban_siswa 
          JOIN siswa ON jawaban_siswa.user_id = siswa.user_id";
          if ($search != '') {
           $query .= " WHERE siswa.nama LIKE '%$search%'";
          }

        $data = mysqli_query($conn, $query);
        while ($d = mysqli_fetch_array($data)) {
          $user_id = $d['user_id'];
          $nama = htmlspecialchars($d['nama']);

          $jawaban_v = $jawaban_a = $jawaban_k = "";
          for ($i = 1; $i <= 15; $i++) {
            $jawaban_v .= (isset($d["v$i"]) ? $d["v$i"] : "-") . ", ";
            $jawaban_a .= (isset($d["a$i"]) ? $d["a$i"] : "-") . ", ";
            $jawaban_k .= (isset($d["k$i"]) ? $d["k$i"] : "-") . ", ";
          }

          $jawaban_v = rtrim($jawaban_v, ", ");
          $jawaban_a = rtrim($jawaban_a, ", ");
          $jawaban_k = rtrim($jawaban_k, ", ");

          $hasil_badge = "<span class='inline-block px-2 py-1 text-xs font-semibold rounded ";
          switch (strtolower($d['hasil'])) {
            case 'visual':
              $hasil_badge .= "bg-blue-100 text-blue-700'>Visual</span>";
              break;
            case 'auditori':
              $hasil_badge .= "bg-green-100 text-green-700'>Auditori</span>";
              break;
            case 'kinestetik':
              $hasil_badge .= "bg-yellow-100 text-yellow-800'>Kinestetik</span>";
              break;
            default:
              $hasil_badge .= "bg-gray-100 text-gray-600'>Belum</span>";
          }

          $hasil_nb = "<span class='italic text-gray-500'>Belum diproses</span>";
          $perhitungan = mysqli_query($conn, "SELECT * FROM perhitungan_nb WHERE user_id='$user_id'");
              if (mysqli_num_rows($perhitungan) > 0) {
                $nb = mysqli_fetch_array($perhitungan);
                $hasil_nb = "🧮 Perhitungan Naive Bayes 
              📊 Nilai Probabilitas:

              ► P(Ck) - Prior:
              - P(Visual)      = " . fmt($nb['peh_visual']) . "
              - P(Auditori)    = " . fmt($nb['peh_auditori']) . "
              - P(Kinestetik)  = " . fmt($nb['peh_kinestetik']) . "

              ► P(x|Ck) - Likelihood:
              - P(x|Visual)      = " . fmt($nb['peh_p_visual']) . "
              - P(x|Auditori)    = " . fmt($nb['peh_p_auditori']) . "
              - P(x|Kinestetik)  = " . fmt($nb['peh_p_kinestetik']) . "

              ► P(Ck) × P(x|Ck):
              - Visual      = " . fmt($nb['phe_visual']) . "
              - Auditori    = " . fmt($nb['phe_auditori']) . "
              - Kinestetik  = " . fmt($nb['phe_kinestetik']) . "

              ✅ Hasil Akhir Prediksi: {$nb['hasil']}
                ";
            }


          echo "<tr class='border-b hover:bg-gray-50'>";
          echo "<td class='p-3 text-center'>{$no}</td>";
          echo "<td class='p-3 text-center'>{$user_id}</td>";
          echo "<td class='p-3'>{$nama}</td>";
          echo "<td class='p-3 whitespace-pre-wrap'>{$jawaban_v}</td>";
          echo "<td class='p-3 whitespace-pre-wrap'>{$jawaban_a}</td>";
          echo "<td class='p-3 whitespace-pre-wrap'>{$jawaban_k}</td>";
          echo "<td class='p-3 text-center'>{$hasil_badge}</td>";
          echo "<td class='p-3 text-center'>";
          echo "<button onclick=\"toggleDetail('$user_id')\" class='bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600'>Lihat</button>";
          echo "<div id='detail-{$user_id}' class='mt-2 hidden bg-blue-50 border border-blue-200 p-2 rounded text-xs text-left whitespace-pre-wrap'>{$hasil_nb}</div>";
          echo "</td>";
          echo "</tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>
