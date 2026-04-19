<?php
session_start();
include 'koneksi.php';
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$message = "";

// Tambah akun manual
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_akun'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $role = $_POST['role'];
  $jenis_kelamin = $_POST['jenis_kelamin'] ?? null;

  if ($password !== $confirm_password) {
    $message = "<div class='bg-red-100 text-red-700 p-3 rounded'>Password tidak cocok.</div>";
  } else {
    $check = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
      $message = "<div class='bg-red-100 text-red-700 p-3 rounded'>Username sudah terdaftar.</div>";
    } else {
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      $insert = mysqli_query($conn, "INSERT INTO user (username, password, role) VALUES ('$username', '$hashed_password', '$role')");
      $user_id = mysqli_insert_id($conn);

      if ($role == "Siswa") {
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        mysqli_query($conn, "INSERT INTO siswa (user_id, nama, jenis_kelamin, kelas) VALUES ('$user_id', '$nama', '$jenis_kelamin', '$kelas')");
      }

      $message = "<div class='bg-green-100 text-green-700 p-3 rounded'>Akun berhasil ditambahkan.</div>";
    }
  }
}

// Reset password
if (isset($_GET['reset'])) {
  $user_id = $_GET['reset'];
  $get_user = mysqli_query($conn, "SELECT * FROM user WHERE user_id='$user_id'");
  $data = mysqli_fetch_assoc($get_user);
  $new_password = password_hash($data['username'] . "123", PASSWORD_DEFAULT);
  mysqli_query($conn, "UPDATE user SET password='$new_password' WHERE user_id='$user_id'");
  header("Location: registrasi.php");
  exit();
}

// Hapus akun
if (isset($_GET['hapus'])) {
  $user_id = $_GET['hapus'];
  mysqli_query($conn, "DELETE FROM user WHERE user_id='$user_id'");
  mysqli_query($conn, "DELETE FROM siswa WHERE user_id='$user_id'");
  header("Location: registrasi.php");
  exit();
}

// Upload Excel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_excel'])) {
  if (isset($_FILES['file_excel']) && $_FILES['file_excel']['error'] === 0) {
    $file_tmp = $_FILES['file_excel']['tmp_name'];
    $ext = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);
    if (!in_array(strtolower($ext), ['xls', 'xlsx'])) {
      $message = "<div class='bg-red-100 text-red-700 p-3 rounded'>File harus .xls / .xlsx</div>";
    } else {
      try {
        $spreadsheet = IOFactory::load($file_tmp);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();
        $success = $fail = 0;
        for ($i = 0; $i < count($rows); $i++) {
          $nama = trim($rows[$i][0]);
          $jk = trim($rows[$i][1]);
          $kelas = trim($rows[$i][2]);

          if ($nama == "" || $jk == "" || $kelas == "") continue;

          $username = strtolower(preg_replace('/\s+/', '', substr($nama, 0, 6))) . rand(100, 999);
          $password = password_hash($username, PASSWORD_DEFAULT);

          $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
          if (mysqli_num_rows($cek)) {
            $fail++;
            continue;
          }

          $insert_user = mysqli_query($conn, "INSERT INTO user (username, password, role) VALUES ('$username', '$password', 'Siswa')");
          if ($insert_user) {
            $uid = mysqli_insert_id($conn);
            $insert_siswa = mysqli_query($conn, "INSERT INTO siswa (user_id, nama, jenis_kelamin, kelas) VALUES ('$uid', '$nama', '$jk', '$kelas')");
            if ($insert_siswa) $success++; else $fail++;
          } else {
            $fail++;
          }
        }
        $message = "<div class='bg-green-100 text-green-700 p-3 rounded'>Upload selesai! Berhasil: $success, Gagal: $fail</div>";
      } catch (Exception $e) {
        $message = "<div class='bg-red-100 text-red-700 p-3 rounded'>Error: " . $e->getMessage() . "</div>";
      }
    }
  }
}

// Tampilkan akun
$akun = mysqli_query($conn, "SELECT u.user_id, u.username, u.role, s.nama 
                             FROM user u 
                             LEFT JOIN siswa s ON u.user_id = s.user_id 
                             ORDER BY u.user_id ASC");

// Handle bulk actions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
  $action = $_POST['action'];
  $user_ids = $_POST['user_ids'] ?? [];

  if (empty($user_ids)) {
    $message = "<div class='bg-red-100 text-red-700 p-3 rounded'>Tidak ada akun yang dipilih.</div>";
  } else {
    if ($action == 'reset') {
      foreach ($user_ids as $user_id) {
        $get_user = mysqli_query($conn, "SELECT * FROM user WHERE user_id='$user_id'");
        $data = mysqli_fetch_assoc($get_user);
        $new_password = password_hash($data['username'] . "123", PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE user SET password='$new_password' WHERE user_id='$user_id'");
      }
      $message = "<div class='bg-green-100 text-green-700 p-3 rounded'>Password berhasil direset untuk akun yang dipilih.</div>";
    } elseif ($action == 'delete') {
      foreach ($user_ids as $user_id) {
        mysqli_query($conn, "DELETE FROM user WHERE user_id='$user_id'");
        mysqli_query($conn, "DELETE FROM siswa WHERE user_id='$user_id'");
      }
      $message = "<div class='bg-green-100 text-green-700 p-3 rounded'>Akun berhasil dihapus.</div>";
    } else {
      $message = "<div class='bg-red-100 text-red-700 p-3 rounded'>Aksi tidak valid.</div>";
    }
  }
}

// Download Excel
if (isset($_GET['download'])) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('User  Data');

    // Set header row
    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'Username');
    $sheet->setCellValue('C1', 'Role');
    $sheet->setCellValue('D1', 'Nama');

    $akun = mysqli_query($conn, "SELECT u.user_id, u.username, u.role, s.nama 
                                 FROM user u 
                                 LEFT JOIN siswa s ON u.user_id = s.user_id 
                                 ORDER BY u.user_id ASC");

    $row = 2; // Start from the second row
    $no = 1;
    while ($r = mysqli_fetch_assoc($akun)) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $r['username']);
        $sheet->setCellValue('C' . $row, $r['role']);
        $sheet->setCellValue('D' . $row, $r['nama'] ?? '-');
        $row++;
    }

    // Set headers for download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="user_data.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Akun</title>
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
    <a href="kelola_siswa.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">👥 Data Siswa</a>
    <a href="jawaban_siswa.php" class="block px-4 py-2 rounded hover:bg-blue-700 transition">📋 Jawaban Siswa</a>
    <a href="registrasi.php" class="block px-4 py-2 rounded bg-blue-700 font-medium">🔐 Kelola Akun</a>
  </nav>
  <div class="px-4 py-4 border-t border-blue-700">
    <a href="logout.php" class="block bg-red-500 text-center py-2 rounded hover:bg-red-600 transition">Logout</a>
  </div>
</aside>
<!-- Main Content -->
<main class="ml-64 p-8 w-full">
  <h1 class="text-2xl font-bold mb-4">Kelola Akun Pengguna</h1>
  <?= $message ?>

  <!-- Download Button -->
  <div class="mb-6">
    <a href="?download=1" class="bg-green-600 text-white px-4 py-2 rounded">📥 Download Data Pengguna (Excel)</a>
  </div>

  <!-- Input Manual -->
  <div class="mb-2 p-3 bg-blue-50 text-blue-700 rounded">
    📝 <strong>Tambah Akun Manual:</strong> Isi formulir di bawah ini untuk menambahkan pengguna baru. Jika memilih "Siswa", isi juga nama lengkap, jenis kelamin, dan kelas.
  </div>
  <div class="mb-6 bg-white p-4 rounded shadow">
    <h2 class="text-lg font-semibold mb-2"> ➕ Tambah Akun </h2>
    <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <input type="hidden" name="tambah_akun" value="1">
      <input type="text" name="username" required placeholder="Username" class="p-2 border rounded">
      <input type="password" name="password" required placeholder="Password" class="p-2 border rounded">
      <input type="password" name="confirm_password" required placeholder="Ulangi Password" class="p-2 border rounded">
      <select name="role" required onchange="toggleSiswaForm(this.value)" class="p-2 border rounded">
        <option value="">-- Pilih Role --</option>
        <option value="Admin">Admin</option>
        <option value="Guru">Guru</option>
        <option value="Siswa">Siswa</option>
      </select>
      <div id="namaField" class="hidden md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="text" name="nama" placeholder="Nama Lengkap" class="p-2 border rounded">
        <select name="jenis_kelamin" class="p-2 border rounded">
          <option value="">-- Jenis Kelamin --</option>
          <option value="L">Laki-laki</option>
          <option value="P">Perempuan</option>
        </select>
        <input type="text" name="kelas" placeholder="Kelas" class="p-2 border rounded">
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded md:col-span-2">Tambah Akun</button>
    </form>
  </div>

  <!-- Upload Excel -->
  <div class="mb-2 p-3 bg-green-50 text-green-700 rounded">
    📁 <strong>Upload Excel:</strong> Format file: Nama, Jenis Kelamin (L/P), Kelas. Format file harus .xls atau .xlsx.
  </div>

  <div class="mb-6 bg-white p-4 rounded shadow">
    <h2 class="text-lg font-semibold mb-2">📤 Upload Data Siswa (Excel)</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="file" name="file_excel" accept=".xls,.xlsx" required class="mb-3">
      <button type="submit" name="upload_excel" class="bg-indigo-600 text-white px-4 py-2 rounded">Upload</button>
    </form>
  </div>

  <!-- Tabel Akun -->
   
  <div class="bg-white rounded shadow overflow-auto">
    <form method="POST">
      <table class="w-full text-sm text-left">
        <thead class="bg-indigo-100">
          <tr>
            <th class="p-2 border"><input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)"></th> <!-- Select All Checkbox -->
            <th class="p-2 border">No</th>
            <th class="p-2 border">Username</th>
            <th class="p-2 border">Role</th>
            <th class="p-2 border">Nama</th>
            <th class="p-2 border text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; while ($r = mysqli_fetch_assoc($akun)): ?>
          <tr class="hover:bg-gray-50">
            <td class="p-2 border"><input type="checkbox" name="user_ids[]" value="<?= $r['user_id'] ?>"></td> <!-- Checkbox for each user -->
            <td class="p-2 border"><?= $no++ ?></td>
            <td class="p-2 border"><?= $r['username'] ?></td>
            <td class="p-2 border"><?= $r['role'] ?></td>
            <td class="p-2 border"><?= $r['nama'] ?? '-' ?></td>
            <td class="p-2 border text-center space-x-1">
              <a href="?reset=<?= $r['user_id'] ?>" class="bg-yellow-400 text-white px-2 py-1 rounded">Reset</a>
              <a href="?hapus=<?= $r['user_id'] ?>" onclick="return confirm('Yakin hapus akun ini?')" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</a>
            </td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
      <div class="mt-4 flex justify-between">
        <select name="action" class="p-2 border rounded">
          <option value="">-- Pilih Aksi --</option>
          <option value="reset">Reset Password</option>
          <option value="delete">Hapus Akun</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Terapkan</button>
      </div>
    </form>
  </div>
</main>

<script>
function toggleSiswaForm(role) {
  document.getElementById('namaField').classList.toggle('hidden', role !== 'Siswa');
}

function toggleSelectAll(selectAllCheckbox) {
  const checkboxes = document.querySelectorAll('input[name="user_ids[]"]');
  checkboxes.forEach(checkbox => {
    checkbox.checked = selectAllCheckbox.checked;
  });
}
</script>

</body>
</html>
