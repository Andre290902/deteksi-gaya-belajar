<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 25;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$kelasResult = mysqli_query($conn, "SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC");

$whereClauses = [];
if ($search != '') $whereClauses[] = "nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
if ($filter_kelas != '') $whereClauses[] = "kelas = '" . mysqli_real_escape_string($conn, $filter_kelas) . "'";
$whereSQL = count($whereClauses) > 0 ? "WHERE " . implode(" AND ", $whereClauses) : '';

$totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM siswa $whereSQL");
$totalRows = mysqli_fetch_assoc($totalResult)['total'];
$totalPages = ceil($totalRows / $limit);

$result = mysqli_query($conn, "SELECT * FROM siswa $whereSQL ORDER BY nama ASC LIMIT $limit OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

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
    <a href="kelola_siswa.php" class="block px-4 py-2 rounded bg-blue-700 font-medium">👥 Data Siswa</a>
    <a href="jawaban_siswa.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">📋 Jawaban Siswa</a>
    <a href="registrasi.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">🔐 Kelola Akun</a>
  </nav>
  <div class="px-4 py-4 border-t border-blue-700">
    <a href="logout.php" class="block bg-red-500 text-center py-2 rounded hover:bg-red-600 transition">Logout</a>
  </div>
</aside>

<!-- Konten -->
<main class="ml-64 w-full p-8">

  <!-- Notifikasi -->
  <?php if (isset($_GET['message'])): ?>
    <?php
      $message = $_GET['message'];
      $alertClass = 'bg-green-100 text-green-800 border-green-300';
      $text = '';

      if ($message == 'hapus_sukses') {
        $text = 'Data siswa berhasil dihapus.';
      } elseif ($message == 'hapus_gagal') {
        $alertClass = 'bg-red-100 text-red-800 border-red-300';
        $text = 'Gagal menghapus data siswa.';
      } elseif ($message == 'tidak_ditemukan') {
        $alertClass = 'bg-yellow-100 text-yellow-800 border-yellow-300';
        $text = 'Data siswa tidak ditemukan.';
      } elseif ($message == 'invalid_request') {
        $alertClass = 'bg-yellow-100 text-yellow-800 border-yellow-300';
        $text = 'Permintaan tidak valid.';
      }
    ?>

    <?php if ($text != ''): ?>
      <div class="mb-6 p-4 rounded border <?= $alertClass; ?>">
        <?= $text; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <h2 class="text-3xl font-bold text-gray-800 mb-6">👥 Daftar Siswa</h2>

  <!-- Form Filter -->
  <form method="GET" class="flex flex-wrap gap-4 mb-6 items-center">
    <input type="text" name="search" placeholder="Cari nama siswa..." value="<?= htmlspecialchars($search); ?>"
           class="border-gray-300 border rounded-lg p-2 shadow-sm w-60 focus:ring-blue-500 focus:outline-none" />
    <select name="kelas" class="border-gray-300 border rounded-lg p-2 shadow-sm">
      <option value="">Semua Kelas</option>
      <?php while($kls = mysqli_fetch_assoc($kelasResult)): ?>
        <option value="<?= $kls['kelas']; ?>" <?= ($filter_kelas == $kls['kelas']) ? 'selected' : ''; ?>>
          <?= $kls['kelas']; ?>
        </option>
      <?php endwhile; ?>
    </select>
    <select name="limit" class="border-gray-300 border rounded-lg p-2 shadow-sm">
      <?php foreach ([25, 50, 100, 500] as $opt): ?>
        <option value="<?= $opt; ?>" <?= ($limit == $opt) ? 'selected' : ''; ?>>
          Tampilkan <?= $opt; ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
      Terapkan
    </button>
  </form>

  <!-- Data Table -->
  <div class="overflow-x-auto bg-white shadow-md rounded-lg">
    <table class="w-full text-sm text-left text-gray-700">
      <thead class="bg-blue-100 text-blue-800">
        <tr>
          <th class="p-3">No</th>
          <th class="p-3">Nama</th>
          <th class="p-3">Kelas</th>
          <th class="p-3">Jenis Kelamin</th>
          <th class="p-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($result)): ?>
        <tr class="border-t hover:bg-gray-50">
          <td class="p-3"><?= $no++; ?></td>
          <td class="p-3"><?= htmlspecialchars($row['nama']); ?></td>
          <td class="p-3">
            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs"><?= htmlspecialchars($row['kelas']); ?></span>
          </td>
          <td class="p-3"><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
          <td class="p-3 text-center">
            <a href="edit_siswa.php?user_id=<?= $row['user_id']; ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
            <a href="hapus_siswa.php?user_id=<?= $row['user_id']; ?>" class="text-red-600 hover:underline"
               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="mt-6 flex justify-between items-center">
    <p class="text-sm text-gray-600">
      Menampilkan <?= min($offset+1, $totalRows); ?> - <?= min($offset+$limit, $totalRows); ?> dari <?= $totalRows; ?> siswa
    </p>
    <div class="flex gap-2">
      <?php for($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?search=<?= urlencode($search); ?>&kelas=<?= urlencode($filter_kelas); ?>&limit=<?= $limit; ?>&page=<?= $i; ?>"
           class="px-3 py-1 border rounded-md <?= ($i == $page) ? 'bg-blue-600 text-white' : 'hover:bg-blue-100'; ?>">
          <?= $i; ?>
        </a>
      <?php endfor; ?>
    </div>
  </div>
</main>

</body>
</html>
