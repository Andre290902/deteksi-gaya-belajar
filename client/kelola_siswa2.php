<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}

// Ambil parameter GET
$search = $_GET['search'] ?? '';
$filter_kelas = $_GET['kelas'] ?? '';
$filter_isi = $_GET['isi'] ?? 'semua'; // Tambahan filter isi
$limit = intval($_GET['limit'] ?? 25);
$page = intval($_GET['page'] ?? 1);
$offset = ($page - 1) * $limit;

// Untuk sorting
$sortable_columns = ['nama', 'kelas', 'jenis_kelamin', 'hasil'];
$sort = in_array($_GET['sort'] ?? '', $sortable_columns) ? $_GET['sort'] : 'nama';
$order = ($_GET['order'] ?? 'asc') === 'desc' ? 'desc' : 'asc';

// Untuk dropdown kelas
$kelasResult = mysqli_query($conn, "SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC");

// WHERE clause
$whereClauses = [];
if ($search != '') $whereClauses[] = "siswa.nama LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
if ($filter_kelas != '') $whereClauses[] = "siswa.kelas = '" . mysqli_real_escape_string($conn, $filter_kelas) . "'";
if ($filter_isi === 'sudah') {
    $whereClauses[] = "jawaban_siswa.hasil IS NOT NULL";
} elseif ($filter_isi === 'belum') {
    $whereClauses[] = "jawaban_siswa.hasil IS NULL";
}
$whereSQL = count($whereClauses) ? "WHERE " . implode(" AND ", $whereClauses) : '';

// Jika parameter export=excel dipanggil
if (isset($_GET['export']) && $_GET['export'] === 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=data_siswa.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $exportQuery = mysqli_query($conn, "
        SELECT siswa.*, jawaban_siswa.hasil 
        FROM siswa 
        LEFT JOIN jawaban_siswa ON siswa.user_id = jawaban_siswa.user_id 
        $whereSQL 
        ORDER BY $sort $order
    ");

    echo "No\tNama\tKelas\tJenis Kelamin\tGaya Belajar\n";
    $no = 1;
    while ($row = mysqli_fetch_assoc($exportQuery)) {
        $hasil = $row['hasil'] ?? 'Belum Ada';
        echo "$no\t{$row['nama']}\t{$row['kelas']}\t{$row['jenis_kelamin']}\t$hasil\n";
        $no++;
    }
    exit;
}

// Hitung total halaman
$totalResult = mysqli_query($conn, "
  SELECT COUNT(*) AS total 
  FROM siswa 
  LEFT JOIN jawaban_siswa ON siswa.user_id = jawaban_siswa.user_id 
  $whereSQL
");
$totalRows = mysqli_fetch_assoc($totalResult)['total'];
$totalPages = ceil($totalRows / $limit);

// Ambil data siswa + hasil
$result = mysqli_query($conn, "
  SELECT siswa.*, jawaban_siswa.hasil
  FROM siswa 
  LEFT JOIN jawaban_siswa ON siswa.user_id = jawaban_siswa.user_id 
  $whereSQL 
  ORDER BY $sort $order 
  LIMIT $limit OFFSET $offset
");

// Fungsi badge gaya belajar
function badgeGayaBelajar($gaya) {
  $colors = [
    'Visual' => 'bg-blue-200 text-blue-800',
    'Auditori' => 'bg-yellow-200 text-yellow-800',
    'Kinestetik' => 'bg-red-200 text-red-800'
  ];
  $class = $colors[$gaya] ?? 'bg-gray-200 text-gray-800';
  return "<span class='px-2 py-1 rounded-full text-xs font-semibold $class'>$gaya</span>";
}

// Fungsi sorting link
function sortLink($label, $column, $currentSort, $currentOrder, $search, $kelas, $limit, $page, $isi) {
  $nextOrder = ($currentSort === $column && $currentOrder === 'asc') ? 'desc' : 'asc';
  $url = "?search=" . urlencode($search) .
         "&kelas=" . urlencode($kelas) .
         "&isi=" . urlencode($isi) .
         "&limit=$limit&page=$page" .
         "&sort=$column&order=$nextOrder";
  $icon = ($currentSort === $column) ? ($currentOrder === 'asc' ? '▲' : '▼') : '';
  return "<a href='$url' class='hover:underline text-green-900'>$label $icon</a>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    @media print {
      body * { visibility: hidden; }
      .print-area, .print-area * { visibility: visible; }
      .print-area { position: absolute; top: 0; left: 0; width: 100%; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-100 min-h-screen p-6">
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


<div class="mb-6 no-print">
  <a href="akses_guru.php" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition duration-300">
    🔙 Kembali ke Beranda Guru
  </a>
</div>

<h2 class="text-3xl font-bold text-green-800 mb-6 text-center no-print">📋 Data Siswa</h2>

<form method="GET" class="bg-white p-6 rounded-xl shadow-md flex flex-wrap items-center gap-4 mb-6 no-print">
  <input type="text" name="search" placeholder="Cari nama siswa..." value="<?= htmlspecialchars($search); ?>"
         class="border border-gray-300 rounded-lg px-4 py-2 w-60 shadow-sm focus:outline-none focus:ring focus:ring-green-200" />
  
  <select name="kelas" class="border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
    <option value="">Semua Kelas</option>
    <?php mysqli_data_seek($kelasResult, 0); while($kls = mysqli_fetch_assoc($kelasResult)): ?>
      <option value="<?= $kls['kelas']; ?>" <?= $filter_kelas == $kls['kelas'] ? 'selected' : ''; ?>>
        <?= $kls['kelas']; ?>
      </option>
    <?php endwhile; ?>
  </select>

  <select name="isi" class="border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
    <option value="semua" <?= $filter_isi === 'semua' ? 'selected' : ''; ?>>Semua</option>
    <option value="sudah" <?= $filter_isi === 'sudah' ? 'selected' : ''; ?>>Sudah Mengisi</option>
    <option value="belum" <?= $filter_isi === 'belum' ? 'selected' : ''; ?>>Belum Mengisi</option>
  </select>

  <select name="limit" class="border border-gray-300 rounded-lg px-4 py-2 shadow-sm">
    <?php foreach ([25, 50, 100, 500] as $opt): ?>
      <option value="<?= $opt; ?>" <?= $limit == $opt ? 'selected' : ''; ?>>Tampilkan <?= $opt; ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow transition">Terapkan</button>
</form>

<div class="mb-4 flex gap-4 no-print">
  <a href="?export=excel&search=<?= urlencode($search); ?>&kelas=<?= urlencode($filter_kelas); ?>&isi=<?= urlencode($filter_isi); ?>" 
     class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg shadow transition">
    📥 Download Excel
  </a>
  <button onclick="window.print()" 
     class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition">
    🖨️ Cetak
  </button>
</div>

<div class="overflow-x-auto bg-white rounded-xl shadow-md print-area p-6">
  <div class="text-center mb-4">
    <h3 class="text-lg font-bold text-gray-800">
      Data Gaya Belajar Siswa <?= $filter_kelas ? "Kelas $filter_kelas" : "Semua Kelas" ?>
    </h3>
  </div>

  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-green-200 text-green-900 font-semibold text-sm uppercase tracking-wider">
      <tr>
        <th class="px-4 py-3 text-left">No</th>
        <th class="px-4 py-3 text-left"><?= sortLink('Nama', 'nama', $sort, $order, $search, $filter_kelas, $limit, $page, $filter_isi); ?></th>
        <th class="px-4 py-3 text-left"><?= sortLink('Kelas', 'kelas', $sort, $order, $search, $filter_kelas, $limit, $page, $filter_isi); ?></th>
        <th class="px-4 py-3 text-left"><?= sortLink('Jenis Kelamin', 'jenis_kelamin', $sort, $order, $search, $filter_kelas, $limit, $page, $filter_isi); ?></th>
        <th class="px-4 py-3 text-left"><?= sortLink('Gaya Belajar', 'hasil', $sort, $order, $search, $filter_kelas, $limit, $page, $filter_isi); ?></th>
        <th class="px-4 py-3 text-center no-print">Aksi</th>
      </tr>
    </thead>
    <tbody class="text-gray-700">
      <?php $no = $offset + 1; while($row = mysqli_fetch_assoc($result)): ?>
      <tr class="hover:bg-green-50 border-b border-gray-100 transition">
        <td class="px-4 py-2"><?= $no++; ?></td>
        <td class="px-4 py-2"><?= htmlspecialchars($row['nama']); ?></td>
        <td class="px-4 py-2"><?= htmlspecialchars($row['kelas']); ?></td>
        <td class="px-4 py-2"><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
        <td class="px-4 py-2">
          <?= $row['hasil'] ? badgeGayaBelajar($row['hasil']) : '<span class="text-gray-400">Belum Ada</span>'; ?>
        </td>
        <td class="px-4 py-2 text-center no-print">
          <div class="flex justify-center gap-2">
            <a href="edit_siswa2.php?user_id=<?= $row['user_id']; ?>" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm shadow transition">✏️ Edit</a>
            <a href="hapus_siswa2.php?user_id=<?= $row['user_id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm shadow transition">🗑️ Hapus</a>
          </div>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<div class="mt-6 flex flex-col sm:flex-row justify-between items-center text-sm text-gray-600 no-print">
  <div>
    Menampilkan <b><?= min($offset+1, $totalRows); ?></b> - <b><?= min($offset+$limit, $totalRows); ?></b> dari <b><?= $totalRows; ?></b> siswa
  </div>
  <div class="flex gap-1 flex-wrap mt-3 sm:mt-0">
    <?php for($i = 1; $i <= $totalPages; $i++): ?>
      <a href="?search=<?= urlencode($search); ?>&kelas=<?= urlencode($filter_kelas); ?>&isi=<?= urlencode($filter_isi); ?>&limit=<?= $limit; ?>&page=<?= $i; ?>&sort=<?= $sort; ?>&order=<?= $order; ?>"
         class="px-3 py-1 rounded-lg border border-green-300 <?= ($i == $page) ? 'bg-green-600 text-white' : 'bg-white hover:bg-green-100'; ?> transition">
        <?= $i; ?>
      </a>
    <?php endfor; ?>
  </div>
</div>

</body>
</html>
