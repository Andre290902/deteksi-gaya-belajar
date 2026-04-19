<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['kode'])) {
  echo "Kode pertanyaan tidak ditemukan.";
  exit;
}

$kode = $_GET['kode'];
$query = mysqli_query($conn, "SELECT * FROM pertanyaan WHERE kode_pertanyaan = '$kode'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "Pertanyaan tidak ditemukan.";
  exit;
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $isi = mysqli_real_escape_string($conn, $_POST['isi_pertanyaan']);

  $update = mysqli_query($conn, "UPDATE pertanyaan SET isi_pertanyaan = '$isi' WHERE kode_pertanyaan = '$kode'");

  if ($update) {
    header("Location: kelola_pertanyaan.php");
    exit;
  } else {
    $error = "Gagal mengupdate pertanyaan.";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pertanyaan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 font-sans min-h-screen flex items-center justify-center">

  <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-xl">
    <h2 class="text-2xl font-bold text-blue-700 mb-4">Edit Pertanyaan</h2>

    <?php if (isset($error)): ?>
      <p class="text-red-500 mb-4"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pertanyaan</label>
        <input type="text" name="kode_pertanyaan" value="<?php echo htmlspecialchars($data['kode_pertanyaan']); ?>" readonly class="w-full bg-gray-100 border border-gray-300 rounded px-3 py-2" />
      </div>

      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Pertanyaan</label>
        <textarea name="isi_pertanyaan" rows="4" class="w-full border border-gray-300 rounded px-3 py-2" required><?php echo htmlspecialchars($data['isi_pertanyaan']); ?></textarea>
      </div>

      <div class="flex justify-between">
        <a href="kelola_pertanyaan.php" class="text-gray-600 hover:underline">← Kembali</a>
        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">Simpan Perubahan</button>
      </div>
    </form>
  </div>

</body>
</html>
