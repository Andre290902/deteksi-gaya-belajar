<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

include 'koneksi.php';
$username = $_SESSION['username'];
$siswa_query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
$siswa_data = mysqli_fetch_assoc($siswa_query);

$user_id = $siswa_data['user_id'];

if (!$user_id) {
  echo "<p class='text-red-500 text-center mt-10'>User tidak ditemukan.</p>";
  exit();
}

// Ambil data siswa berdasarkan user_id
$siswaQuery = mysqli_query($conn, "SELECT * FROM siswa WHERE user_id = '$user_id'");
$siswa = mysqli_fetch_assoc($siswaQuery);

if (!$siswa) {
  echo "<p class='text-red-500 text-center mt-10'>Data siswa tidak ditemukan.</p>";
  exit();
}

$namaLengkap = $siswa['nama'];

// Ambil hasil terbaru dari jawaban_siswa
$query = mysqli_query($conn, "SELECT * FROM jawaban_siswa WHERE user_id = '$user_id' ");
$data = mysqli_fetch_assoc($query);
$hasil = $data['hasil'] ?? null;

$rekomendasi = [
  'Visual' => [
    'color' => 'indigo',
    'judul' => 'Gaya Belajar Visual',
    'ikon' => '🖼️',
    'pengertian' => 'Siswa dengan gaya belajar visual lebih mudah memahami informasi melalui gambar, warna, diagram, grafik, peta pikiran, dan media visual lainnya.',
    'ciri' => [
      'Suka membaca buku bergambar, diagram, atau infografis.',
      'Mudah memahami pelajaran lewat ilustrasi.',
      'Cenderung memperhatikan detail visual seperti warna atau bentuk.',
      'Lebih suka melihat demonstrasi daripada mendengarkan penjelasan verbal.'
    ],
    'pembelajaran' => [
      'Gunakan media gambar, video, dan animasi saat pembelajaran.',
      'Buat mind mapping atau peta konsep.',
      'Gunakan slide presentasi penuh ilustrasi.',
      'Paparkan materi dengan bagan atau peta lokasi.',
      'Beri kesempatan membuat poster atau karya visual.'
    ]
  ],
  'Auditori' => [
    'color' => 'emerald',
    'judul' => 'Gaya Belajar Auditori',
    'ikon' => '🎧',
    'pengertian' => 'Siswa dengan gaya belajar auditori lebih cepat memahami informasi melalui pendengaran. Mereka lebih mudah mengingat sesuatu yang didengar.',
    'ciri' => [
      'Suka mendengarkan penjelasan guru.',
      'Senang berdiskusi atau mendengarkan musik.',
      'Mudah memahami lewat ceramah atau lagu.',
      'Kadang berbicara sendiri saat belajar.'
    ],
    'pembelajaran' => [
      'Gunakan diskusi kelompok atau presentasi verbal.',
      'Sediakan rekaman audio atau podcast.',
      'Gunakan teknik membaca keras.',
      'Gunakan lagu untuk mengingat materi.',
      'Sampaikan materi secara lisan.'
    ]
  ],
  'Kinestetik' => [
    'color' => 'rose',
    'judul' => 'Gaya Belajar Kinestetik',
    'ikon' => '🏃‍♂️',
    'pengertian' => 'Siswa dengan gaya belajar kinestetik belajar paling efektif melalui aktivitas fisik, sentuhan, dan pengalaman langsung.',
    'ciri' => [
      'Suka bergerak dan menyentuh benda.',
      'Sulit fokus saat duduk lama.',
      'Lebih paham lewat praktik langsung.',
      'Suka aktivitas fisik dalam belajar.'
    ],
    'pembelajaran' => [
      'Gunakan praktek langsung dan eksperimen.',
      'Ajak bermain peran atau proyek sederhana.',
      'Sediakan alat peraga nyata.',
      'Gunakan media interaktif dan permainan.',
      'Beri tugas yang melibatkan gerakan.'
    ]
  ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Hasil Gaya Belajar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-slate-100 to-slate-200 min-h-screen flex items-center justify-center py-10 px-6">

<div class="bg-white rounded-3xl shadow-2xl w-full max-w-5xl p-10 transition-all duration-300 hover:shadow-amber-200">
  <div class="text-center mb-8">
    <h1 class="text-4xl font-bold text-slate-700 mb-2">📚 Hasil Klasifikasi Gaya Belajar</h1>
    <p class="text-slate-500">Berikut hasil dan rekomendasi berdasarkan kuesioner yang telah Anda isi</p>
  </div>

  <?php if ($hasil): ?>
    <?php
      $gaya = ucfirst(strtolower($hasil));
      $info = $rekomendasi[$gaya] ?? null;
    ?>
    <div class="flex flex-col items-center mb-6">
      <p class="text-lg text-slate-700 mb-2">👋 Halo, <span class="font-semibold"><?= htmlspecialchars($namaLengkap) ?></span>!</p>
      <div class="text-6xl mb-2"><?= htmlspecialchars($info['ikon']) ?></div>
      <h2 class="text-3xl font-semibold text-<?= $info['color'] ?>-600"><?= htmlspecialchars($info['judul']) ?></h2>
      <p class="text-gray-600 mt-2 italic">Hasil gaya belajarmu adalah <b><?= htmlspecialchars($gaya) ?></b></p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-gray-700 mt-8">
      <div class="bg-<?= $info['color'] ?>-50 border-l-4 border-<?= $info['color'] ?>-500 p-6 rounded-xl shadow">
        <h3 class="text-lg font-bold mb-2">📖 Pengertian</h3>
        <p><?= htmlspecialchars($info['pengertian']) ?></p>
      </div>

      <div class="bg-<?= $info['color'] ?>-50 border-l-4 border-<?= $info['color'] ?>-500 p-6 rounded-xl shadow">
        <h3 class="text-lg font-bold mb-2">📌 Ciri-ciri</h3>
        <ul class="list-disc ml-4 space-y-1">
          <?php foreach ($info['ciri'] as $ciri): ?>
            <li><?= htmlspecialchars($ciri) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="bg-<?= $info['color'] ?>-50 border-l-4 border-<?= $info['color'] ?>-500 p-6 rounded-xl shadow">
        <h3 class="text-lg font-bold mb-2">🎓 Rekomendasi Belajar</h3>
        <ul class="list-disc ml-4 space-y-1">
          <?php foreach ($info['pembelajaran'] as $pb): ?>
            <li><?= htmlspecialchars($pb) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <div class="mt-10 text-center">
      <a href="index.php" class="bg-<?= $info['color'] ?>-600 hover:bg-<?= $info['color'] ?>-700 text-white px-6 py-3 rounded-xl shadow-lg transition">⬅ Kembali ke Beranda</a>
    </div>

  <?php else: ?>
    <div class="text-center text-red-600 text-lg">Data tidak ditemukan. Silakan isi kuesioner terlebih dahulu.</div>
  <?php endif; ?>
</div>

</body>
</html>
