<?php
session_start();
include 'koneksi.php';

// Validasi: apakah user_id tersedia di URL
if (!isset($_GET['user_id'])) {
  echo "<script>alert('User ID tidak ditemukan di URL!'); window.location.href='kelola_siswa2.php';</script>";
  exit;
}

$user_id = $_GET['user_id'];
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE user_id=$user_id");
$data = mysqli_fetch_assoc($query);

// Validasi: apakah data ditemukan
if (!$data) {
  echo "<script>alert('Data siswa tidak ditemukan!'); window.location.href='kelola_siswa2.php';</script>";
  exit;
}

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama'];
  $kelas = $_POST['kelas'];
  $jenis_kelamin = $_POST['jenis_kelamin'];

  mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas', jenis_kelamin='$jenis_kelamin' WHERE user_id=$user_id");
  header("Location: kelola_siswa2.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-50 min-h-screen items-center justify-center">

<main class="w-full max-w-2xl mx-auto p-8 bg-white rounded shadow">
  <h2 class="text-2xl font-bold mb-6">Edit Siswa</h2>

  <form method="POST">
    <div class="mb-4">
      <label class="block font-semibold">Nama</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required class="w-full border px-3 py-2 rounded">
    </div>
  
    <div class="mb-4">
      <label class="block font-semibold">Kelas</label>
      <input type="text" name="kelas" value="<?= htmlspecialchars($data['kelas']) ?>" required class="w-full border px-3 py-2 rounded">
    </div>
    <div class="mb-4">
      <label class="block font-semibold">Jenis Kelamin</label>
      <select name="jenis_kelamin" required class="w-full border px-3 py-2 rounded">
        <option value="L" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
        <option value="P" <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
      </select>
    </div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
  </form>

  <!-- Tampilan data lama -->

</main>

</body>
</html>
